<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\Interfaces\ITerapeuticaDAL;
use App\DAL\Interfaces\IUtenteDAL;
use App\DAL\TerapeuticaDAL;
use App\DAL\UtenteDAL;
use App\Exception\AcessoRecusadoException;
use App\Exception\CamposInvalidosException;
use App\Exception\DataAccessException;
use App\Exception\ValidacaoException;
use App\Model\Enums\EstadoTerapeutica;
use App\Model\Terapeutica;
use App\Model\Utente;

/**
 * Regras dos utentes. O administrador do lar só mexe nos utentes do seu lar;
 * o administrador geral mexe nos de todos os lares. O técnico só consulta os do seu lar.
 */
final class UtenteBLL
{
    private const IDADE_MAXIMA = 120;
    private const MYSQL_VALOR_REPETIDO = 1062;

    private IUtenteDAL $dal;
    private ITerapeuticaDAL $terapeuticaDal;
    private bool $adminGeral;
    private bool $podeGerir; // falso no técnico, que só consulta
    private ?int $idLar; // lar do utilizador; null no administrador geral

    /** @param array|null $utilizador o utilizador da sessão */
    public function __construct(?array $utilizador, ?IUtenteDAL $dal = null, ?ITerapeuticaDAL $terapeuticaDal = null)
    {
        $perfil = $utilizador['perfil'] ?? '';
        if ($perfil !== 'ADMIN_GERAL' && $perfil !== 'ADMIN_LAR' && $perfil !== 'TECNICO') {
            throw new AcessoRecusadoException('Não tem permissão para consultar utentes.');
        }

        $this->adminGeral = $perfil === 'ADMIN_GERAL';
        $this->podeGerir = $perfil !== 'TECNICO';
        $this->idLar = $this->adminGeral ? null : (int) $utilizador['id_lar'];
        $this->dal = $dal ?? new UtenteDAL();
        $this->terapeuticaDal = $terapeuticaDal ?? new TerapeuticaDAL();
    }

    public function podeGerir(): bool
    {
        return $this->podeGerir;
    }

    /** Lança AcessoRecusadoException se o utilizador só puder consultar. */
    public function exigirGestao(): void
    {
        if (!$this->podeGerir) {
            throw new AcessoRecusadoException('Não tem permissão para gerir utentes.');
        }
    }

    public function podeMudarLar(): bool
    {
        return $this->adminGeral;
    }

    /** Lança AcessoRecusadoException se o utilizador não for o administrador geral (RF2.19). */
    public function exigirMudarLar(): void
    {
        if (!$this->adminGeral) {
            throw new AcessoRecusadoException('Só o administrador geral pode mudar um utente de lar.');
        }
    }

    /** Utentes ativos do lar do utilizador, ou de todos os lares no administrador geral. */
    public function listar(): array
    {
        return $this->dal->pesquisar('', true, $this->idLar);
    }

    /**
     * Utentes que passam nos filtros do ecrã: pesquisa e estado. Se o estado não vier, são só os ativos.
     * O lar é sempre o do utilizador, exceto no administrador geral, que vê todos.
     */
    public function pesquisar(array $filtros): array
    {
        $ativo = match ($this->texto($filtros, 'estado')) {
            'todos' => null,
            'desativados' => false,
            default => true,
        };

        return $this->dal->pesquisar($this->texto($filtros, 'pesquisa'), $ativo, $this->idLar);
    }

    /** Devolve null se o utente não existir ou se for de outro lar. */
    public function obter(int $idUtente): ?Utente
    {
        $utente = $this->dal->procurarPorId($idUtente);
        if ($utente === null) {
            return null;
        }
        if (!$this->adminGeral && $utente->idLar !== $this->idLar) {
            return null;
        }
        return $utente;
    }

    /** @return Terapeutica[] as que estão ativas, para mostrar na ficha (RF2.04) */
    public function terapeuticasAtivas(Utente $utente): array
    {
        $ativas = [];
        foreach ($this->terapeuticaDal->listarDoUtente($utente->idUtente, $utente->idLar) as $terapeutica) {
            if ($terapeutica->estado === EstadoTerapeutica::ATIVA) {
                $ativas[] = $terapeutica;
            }
        }
        return $ativas;
    }

    /** Só o administrador geral escolhe o lar; para o administrador do lar a lista vem vazia. */
    public function laresParaEscolher(): array
    {
        return $this->adminGeral ? $this->dal->listarLaresAtivos() : [];
    }

    /** Regista um utente com os dados do formulário e devolve o id. */
    public function registar(array $dados): int
    {
        $this->exigirGestao();
        $utente = new Utente();
        $erros = [];

        if ($this->adminGeral) {
            $utente->idLar = (int) $this->texto($dados, 'id_lar');
            if (!isset($this->laresParaEscolher()[$utente->idLar])) {
                $erros['id_lar'] = 'Escolha o lar do utente.';
            }
        } else {
            $utente->idLar = $this->idLar;
        }

        $this->preencherEValidar($utente, $dados, $erros);
        return $this->gravar($utente);
    }

    /** O utente fica sempre no lar que já tem, mesmo que o formulário traga outro. */
    public function editar(Utente $utente, array $dados): void
    {
        $this->exigirGestao();
        $this->preencherEValidar($utente, $dados, []);
        $this->gravar($utente);
    }

    /** Desativa ou reativa. Nada se apaga: as terapêuticas, as tomas e o stock mantêm-se. */
    public function mudarEstado(Utente $utente, bool $ativo): void
    {
        $this->exigirGestao();
        if (!$ativo) {
            $this->verificarDesativar($utente);
        }
        $this->dal->mudarEstado($utente->idUtente, $ativo);
    }

    /** Lança ValidacaoException se o utente tiver terapêuticas ativas (RF2.05). */
    public function verificarDesativar(Utente $utente): void
    {
        $total = $this->dal->contarTerapeuticasAtivas($utente->idUtente);
        if ($total === 1) {
            throw new ValidacaoException("Não é possível desativar $utente->nome porque tem 1 terapêutica ativa. Termine-a primeiro.");
        }
        if ($total > 1) {
            throw new ValidacaoException("Não é possível desativar $utente->nome porque tem $total terapêuticas ativas. Termine-as primeiro.");
        }
    }

    /** Lares ativos para onde o utente pode mudar, ou seja, todos menos o dele. */
    public function outrosLares(Utente $utente): array
    {
        $lares = $this->laresParaEscolher();
        unset($lares[$utente->idLar]);
        return $lares;
    }

    /** Só muda o lar. As terapêuticas, as tomas e o stock estão ligados ao utente, por isso vão com ele. */
    public function mudarLar(Utente $utente, array $dados): void
    {
        $this->exigirMudarLar();
        if (!$utente->ativo) {
            throw new ValidacaoException('Um utente desativado não pode mudar de lar.');
        }
        $idLar = (int) $this->texto($dados, 'id_lar');
        if (!isset($this->outrosLares($utente)[$idLar])) {
            throw new ValidacaoException('Escolha o lar novo.');
        }
        $this->dal->mudarLar($utente->idUtente, $idLar);
    }

    /** Passa os dados do formulário para o utente. Se algum campo estiver errado, lança CamposInvalidosException. */
    private function preencherEValidar(Utente $utente, array $dados, array $erros): void
    {
        $utente->nome = $this->arrumarNome($this->texto($dados, 'nome'));
        $utente->dataNascimento = $this->texto($dados, 'data_nascimento');
        $utente->numeroUtente = str_replace(' ', '', $this->texto($dados, 'numero_utente'));
        $utente->dataEntrada = $this->texto($dados, 'data_entrada');
        $utente->quarto = $this->textoOuNull($dados, 'quarto');
        $utente->contactoNome = $this->textoOuNull($dados, 'contacto_nome');
        $utente->contactoTelefone = $this->textoOuNull($dados, 'contacto_telefone');
        $utente->observacoes = $this->textoOuNull($dados, 'observacoes');

        $erros['nome'] = $this->validarNome($utente->nome);
        $erros['data_nascimento'] = $this->validarNascimento($utente->dataNascimento);
        $erros['numero_utente'] = $this->validarNumero($utente);
        $erros['data_entrada'] = $this->validarEntrada($utente->dataEntrada, $utente->dataNascimento);

        // Campos opcionais: só se validam se estiverem preenchidos.
        if ($utente->quarto !== null && !preg_match('/^[\p{L}0-9]{1,10}$/u', $utente->quarto)) {
            $erros['quarto'] = 'O quarto tem até 10 letras ou números.';
        }
        if ($utente->contactoNome !== null) {
            $utente->contactoNome = $this->arrumarNome($utente->contactoNome);
            $erros['contacto_nome'] = $this->validarNome($utente->contactoNome);
        }
        if ($utente->contactoTelefone !== null) {
            $utente->contactoTelefone = str_replace(' ', '', $utente->contactoTelefone);
            if (!preg_match('/^[29][0-9]{8}$/', $utente->contactoTelefone)) {
                $erros['contacto_telefone'] = 'O telefone tem 9 dígitos e começa por 2 ou 9.';
            }
        }
        if ($utente->observacoes !== null && mb_strlen($utente->observacoes) > 500) {
            $erros['observacoes'] = 'As observações têm no máximo 500 caracteres.';
        }

        // Os campos certos ficaram com '' e o array_filter tira-os.
        $erros = array_filter($erros);
        if (count($erros) > 0) {
            throw new CamposInvalidosException($erros);
        }
    }

    // Os métodos validar... devolvem a mensagem de erro, ou '' se o valor estiver certo.

    private function validarNome(string $nome): string
    {
        if ($nome === '') {
            return 'Indique o nome.';
        }
        if (mb_strlen($nome) < 3 || mb_strlen($nome) > 100) {
            return 'O nome tem de 3 a 100 caracteres.';
        }
        // \p{L} é qualquer letra, com ou sem acento.
        if (!preg_match("/^\p{L}[\p{L}' -]*$/u", $nome)) {
            return 'O nome só pode ter letras, espaços, hífen e apóstrofo.';
        }
        return '';
    }

    private function validarNascimento(string $data): string
    {
        if ($data === '') {
            return 'Indique a data de nascimento.';
        }
        if (!$this->dataExiste($data)) {
            return 'A data de nascimento não é válida.';
        }
        // No formato AAAA-MM-DD as datas comparam-se como texto.
        if ($data > date('Y-m-d')) {
            return 'A data de nascimento não pode ser no futuro.';
        }
        if ($data < date('Y-m-d', strtotime('-' . self::IDADE_MAXIMA . ' years'))) {
            return 'O utente não pode ter mais de ' . self::IDADE_MAXIMA . ' anos.';
        }
        return '';
    }

    private function validarEntrada(string $data, string $nascimento): string
    {
        if ($data === '') {
            return 'Indique a data de entrada.';
        }
        if (!$this->dataExiste($data)) {
            return 'A data de entrada não é válida.';
        }
        if ($data > date('Y-m-d')) {
            return 'A data de entrada não pode ser no futuro.';
        }
        if ($this->validarNascimento($nascimento) === '' && $data < $nascimento) {
            return 'A data de entrada não pode ser anterior à data de nascimento.';
        }
        return '';
    }

    /** Só diz de quem é um número repetido se for de um utente do mesmo lar (RF2.06). */
    private function validarNumero(Utente $utente): string
    {
        if ($utente->numeroUtente === '') {
            return 'Indique o número de utente.';
        }
        if (!preg_match('/^[0-9]{9}$/', $utente->numeroUtente)) {
            return 'O número de utente tem 9 dígitos.';
        }

        $outro = $this->dal->procurarPorNumero($utente->numeroUtente);
        if ($outro === null || $outro->idUtente === $utente->idUtente) {
            return '';
        }
        if ($outro->idLar !== $utente->idLar) {
            return 'Este número de utente já está registado.';
        }

        $detalhes = [];
        if ($outro->quarto !== null) {
            $detalhes[] = "quarto $outro->quarto";
        }
        if (!$outro->ativo) {
            $detalhes[] = 'desativado';
        }
        $parenteses = count($detalhes) > 0 ? ' (' . implode(', ', $detalhes) . ')' : '';
        return "Já pertence a $outro->nome$parenteses.";
    }

    /**
     * Grava o utente e devolve o id. Se dois utentes com o mesmo número forem gravados ao mesmo tempo,
     * passam os dois na validação e é a base de dados que recusa o segundo.
     */
    private function gravar(Utente $utente): int
    {
        try {
            if ($utente->idUtente === null) {
                return $this->dal->inserir($utente);
            }
            $this->dal->atualizar($utente);
            return $utente->idUtente;
        } catch (DataAccessException $e) {
            if ($e->getCode() === self::MYSQL_VALOR_REPETIDO) {
                throw new CamposInvalidosException(['numero_utente' => 'Este número de utente já está registado.']);
            }
            throw $e;
        }
    }

    /** Recusa datas mal escritas e datas que não existem, como 31 de fevereiro. */
    private function dataExiste(string $data): bool
    {
        if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $data)) {
            return false;
        }
        [$ano, $mes, $dia] = explode('-', $data);
        return checkdate((int) $mes, (int) $dia, (int) $ano);
    }

    /** Tira os espaços repetidos e troca o apóstrofo curvo dos telemóveis pelo normal. */
    private function arrumarNome(string $nome): string
    {
        return preg_replace('/ +/', ' ', str_replace('’', "'", $nome));
    }

    /** Valor de um campo do formulário, sem espaços nas pontas; '' se não vier. */
    private function texto(array $dados, string $campo): string
    {
        $valor = $dados[$campo] ?? '';
        if (!is_string($valor)) {
            return '';
        }
        // O browser envia as mudanças de linha como \r\n, que contariam como 2 caracteres.
        return trim(str_replace("\r\n", "\n", $valor));
    }

    private function textoOuNull(array $dados, string $campo): ?string
    {
        $valor = $this->texto($dados, $campo);
        return $valor === '' ? null : $valor;
    }
}
