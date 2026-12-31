<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\Interfaces\IMedicamentoDAL;
use App\DAL\MedicamentoDAL;
use App\Exception\AcessoRecusadoException;
use App\Exception\CamposInvalidosException;
use App\Exception\DataAccessException;
use App\Exception\MedicamentoRepetidoException;
use App\Exception\ValidacaoException;
use App\Model\Enums\Forma;
use App\Model\Enums\ViaToma;
use App\Model\Medicamento;

/**
 * Regras dos medicamentos. São comuns a todos os lares, por isso qualquer administrador os gere.
 * O técnico só consulta.
 */
final class MedicamentoBLL
{
    private const MYSQL_VALOR_REPETIDO = 1062;

    private IMedicamentoDAL $dal;
    private bool $podeGerir; // falso no técnico, que só consulta

    /** @param array|null $utilizador o utilizador da sessão */
    public function __construct(?array $utilizador, ?IMedicamentoDAL $dal = null)
    {
        $perfil = $utilizador['perfil'] ?? '';
        if ($perfil !== 'ADMIN_GERAL' && $perfil !== 'ADMIN_LAR' && $perfil !== 'TECNICO') {
            throw new AcessoRecusadoException('Não tem permissão para consultar medicamentos.');
        }

        $this->podeGerir = $perfil !== 'TECNICO';
        $this->dal = $dal ?? new MedicamentoDAL();
    }

    public function podeGerir(): bool
    {
        return $this->podeGerir;
    }

    /** Lança AcessoRecusadoException se o utilizador só puder consultar. */
    public function exigirGestao(): void
    {
        if (!$this->podeGerir) {
            throw new AcessoRecusadoException('Não tem permissão para gerir medicamentos.');
        }
    }

    /** Medicamentos ativos, que são os que se podem escolher ao criar uma terapêutica. */
    public function listar(): array
    {
        return $this->dal->pesquisar('', null, null, true);
    }

    /**
     * Medicamentos que passam nos filtros do ecrã: pesquisa, via, forma e estado.
     * Se o estado não vier, são só os ativos.
     */
    public function pesquisar(array $filtros): array
    {
        $ativo = match ($this->texto($filtros, 'estado')) {
            'todos' => null,
            'desativados' => false,
            default => true,
        };

        return $this->dal->pesquisar(
            $this->texto($filtros, 'pesquisa'),
            ViaToma::tryFrom($this->texto($filtros, 'via')),
            Forma::tryFrom($this->texto($filtros, 'forma')),
            $ativo
        );
    }

    public function obter(int $idMedicamento): ?Medicamento
    {
        return $this->dal->procurarPorId($idMedicamento);
    }

    public function contarTerapeuticas(Medicamento $medicamento): int
    {
        return $this->dal->contarTerapeuticas($medicamento->idMedicamento);
    }

    public function contarTerapeuticasAtivas(Medicamento $medicamento): int
    {
        return $this->dal->contarTerapeuticasAtivas($medicamento->idMedicamento);
    }

    /** Desativa ou reativa. As terapêuticas que já usam o medicamento não mudam (RF2.10). */
    public function mudarEstado(Medicamento $medicamento, bool $ativo): void
    {
        $this->exigirGestao();
        $this->dal->mudarEstado($medicamento->idMedicamento, $ativo);
    }

    /**
     * Regista um medicamento com os dados do formulário, ou de uma linha do CSV, e devolve o id.
     * $idImportacao só vem quando o medicamento é criado por uma importação.
     */
    public function registar(array $dados, ?int $idImportacao = null): int
    {
        $this->exigirGestao();
        $medicamento = new Medicamento();
        $medicamento->idImportacao = $idImportacao;
        $erros = $this->preencherPrincipioEMarca($medicamento, $dados);
        $erros += $this->preencherNomeDoseViaEForma($medicamento, $dados);

        return $this->validarEGravar($medicamento, $erros);
    }

    /** Se o medicamento já estiver numa terapêutica, só muda o princípio ativo e a marca (RF2.08). */
    public function editar(Medicamento $medicamento, array $dados): void
    {
        $this->exigirGestao();
        $erros = $this->preencherPrincipioEMarca($medicamento, $dados);
        if ($this->contarTerapeuticas($medicamento) === 0) {
            $erros += $this->preencherNomeDoseViaEForma($medicamento, $dados);
        }

        $this->validarEGravar($medicamento, $erros);
    }

    // Os métodos preencher... passam os dados para o medicamento e devolvem os erros, no formato campo => mensagem.

    private function preencherPrincipioEMarca(Medicamento $medicamento, array $dados): array
    {
        $medicamento->principioAtivo = $this->texto($dados, 'principio_ativo');
        $medicamento->marca = $this->texto($dados, 'marca');
        $erros = [];

        // \p{L} é qualquer letra, com ou sem acento.
        if ($medicamento->principioAtivo === '') {
            $erros['principio_ativo'] = 'Indique o princípio ativo.';
        } elseif (mb_strlen($medicamento->principioAtivo) > 150) {
            $erros['principio_ativo'] = 'O princípio ativo tem no máximo 150 caracteres.';
        } elseif (!preg_match('/^\p{L}[\p{L} +-]*$/u', $medicamento->principioAtivo)) {
            $erros['principio_ativo'] = 'O princípio ativo só pode ter letras, espaços, hífen e o sinal +.';
        }

        if ($medicamento->marca === '') {
            $erros['marca'] = 'Indique a marca.';
        } elseif (mb_strlen($medicamento->marca) > 100) {
            $erros['marca'] = 'A marca tem no máximo 100 caracteres.';
        } elseif (!preg_match('/^[\p{L}0-9][\p{L}0-9 .&-]*$/u', $medicamento->marca)) {
            $erros['marca'] = 'A marca só pode ter letras, números, espaços, hífen, ponto e &.';
        }

        return $erros;
    }

    private function preencherNomeDoseViaEForma(Medicamento $medicamento, array $dados): array
    {
        $medicamento->nome = $this->texto($dados, 'nome');
        $medicamento->dose = $this->arrumarDose($this->texto($dados, 'dose'));
        $via = ViaToma::tryFrom($this->texto($dados, 'via_toma'));
        $forma = Forma::tryFrom($this->texto($dados, 'forma'));
        $erros = [];

        if ($medicamento->nome === '') {
            $erros['nome'] = 'Indique o nome.';
        } elseif (mb_strlen($medicamento->nome) < 2 || mb_strlen($medicamento->nome) > 100) {
            $erros['nome'] = 'O nome tem de 2 a 100 caracteres.';
        } elseif (!preg_match('/^[\p{L}0-9][\p{L}0-9 .-]*$/u', $medicamento->nome)) {
            $erros['nome'] = 'O nome só pode ter letras, números, espaços, hífen e ponto.';
        }

        if ($medicamento->dose === '') {
            $erros['dose'] = 'Indique a dose.';
        } elseif (!preg_match('/^[0-9]{1,7}(,[0-9]{1,4})? (mg\/ml|mg|g|mcg|ml|UI)$/', $medicamento->dose)) {
            $erros['dose'] = 'A dose tem de ter um número e uma unidade, por exemplo 500 mg ou 0,5 mg.';
        } elseif (preg_match('/^[0,]+ /', $medicamento->dose)) {
            $erros['dose'] = 'A dose tem de ser maior do que 0.';
        }

        if ($via === null) {
            $erros['via_toma'] = 'Escolha a via de toma.';
        } else {
            $medicamento->viaToma = $via;
        }
        if ($forma === null) {
            $erros['forma'] = 'Escolha a forma.';
        } else {
            $medicamento->forma = $forma;
        }

        return $erros;
    }

    /**
     * Escreve a dose sempre da mesma maneira, para se detetarem os repetidos:
     * "500MG", "0500 mg" e "500,0 mg" ficam "500 mg".
     */
    private function arrumarDose(string $dose): string
    {
        // Partes: 1 = parte inteira, 2 = vírgula e casas decimais (se houver), 3 = unidade.
        if (!preg_match('/^([0-9]+)(,[0-9]+)? ?([a-z\/]+)$/i', $dose, $partes)) {
            return $dose;
        }
        $inteiro = ltrim($partes[1], '0');
        if ($inteiro === '') {
            $inteiro = '0';
        }
        $decimais = rtrim(rtrim($partes[2], '0'), ',');
        $unidade = strtolower($partes[3]);
        if ($unidade === 'ui') {
            $unidade = 'UI';
        }
        return $inteiro . $decimais . ' ' . $unidade;
    }

    private function validarEGravar(Medicamento $medicamento, array $erros): int
    {
        if (count($erros) > 0) {
            throw new CamposInvalidosException($erros);
        }

        $igual = $this->dal->procurarIgual($medicamento);
        if ($igual !== null) {
            throw new MedicamentoRepetidoException($igual);
        }

        try {
            if ($medicamento->idMedicamento === null) {
                return $this->dal->inserir($medicamento);
            }
            $this->dal->atualizar($medicamento);
            return $medicamento->idMedicamento;
        } catch (DataAccessException $e) {
            // Dois registos iguais ao mesmo tempo: é a base de dados que recusa o segundo.
            if ($e->getCode() === self::MYSQL_VALOR_REPETIDO) {
                throw new ValidacaoException('Já existe o medicamento ' . $medicamento->descricao() . '. Não foi gravado.');
            }
            throw $e;
        }
    }

    /** Valor de um campo do formulário, sem espaços a mais; '' se não vier. */
    private function texto(array $dados, string $campo): string
    {
        $valor = $dados[$campo] ?? '';
        if (!is_string($valor)) {
            return '';
        }
        return trim(preg_replace('/ +/', ' ', $valor));
    }
}
