<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\Interfaces\ITerapeuticaDAL;
use App\DAL\TerapeuticaDAL;
use App\Exception\CamposInvalidosException;
use App\Exception\ValidacaoException;
use App\Model\Enums\EstadoTerapeutica;
use App\Model\Enums\TipoTerapeutica;
use App\Model\HorarioToma;
use App\Model\Terapeutica;
use DateTimeImmutable;

/**
 * Regras das terapêuticas. O técnico só trata das dos utentes do seu lar.
 */
final class TerapeuticaBLL
{
    private ITerapeuticaDAL $dal;
    private int $idLar;
    private int $idUtilizador;

    /** @param array $utilizador o utilizador da sessão */
    public function __construct(array $utilizador, ?ITerapeuticaDAL $dal = null)
    {
        $this->idLar = (int) $utilizador['id_lar'];
        $this->idUtilizador = (int) $utilizador['id_utilizador'];
        $this->dal = $dal ?? new TerapeuticaDAL();
    }

    /** Utentes ativos do lar do técnico, no formato id => nome e quarto. */
    public function listarUtentes(): array
    {
        return $this->dal->listarUtentes($this->idLar);
    }

    public function listarMedicamentos(): array
    {
        return $this->dal->listarMedicamentos();
    }

    /** Valida os dados do formulário. Se houver erros, lança CamposInvalidosException. */
    public function preparar(array $dados): Terapeutica
    {
        $terapeutica = new Terapeutica();
        $terapeutica->idUtilizador = $this->idUtilizador;
        $erros = [];

        $tipo = TipoTerapeutica::tryFrom($this->texto($dados, 'tipo'));
        if ($tipo === null) {
            $erros['tipo'] = 'Escolha o tipo.';
        } else {
            $terapeutica->tipo = $tipo;
        }

        $terapeutica->idUtente = (int) $this->texto($dados, 'id_utente');
        if (!isset($this->listarUtentes()[$terapeutica->idUtente])) {
            $erros['id_utente'] = 'Escolha o utente.';
        }

        $terapeutica->idMedicamento = (int) $this->texto($dados, 'id_medicamento');
        if (!isset($this->listarMedicamentos()[$terapeutica->idMedicamento])) {
            $erros['id_medicamento'] = 'Escolha o medicamento.';
        }

        $inicio = $this->texto($dados, 'data_inicio');
        if (!$this->dataValida($inicio)) {
            $erros['data_inicio'] = 'Indique a data de início.';
        }
        $terapeutica->dataInicio = $inicio;

        $this->lerCampos($terapeutica, $tipo, $dados, $erros);
        return $terapeutica;
    }

    /** Diz se o utente já toma este medicamento noutra terapêutica ativa, para o técnico confirmar. */
    public function jaExisteAtiva(Terapeutica $terapeutica): bool
    {
        return $this->dal->existeAtiva($terapeutica->idUtente, $terapeutica->idMedicamento);
    }

    public function criar(Terapeutica $terapeutica): void
    {
        $terapeutica->idTerapeutica = $this->dal->inserir($terapeutica);
    }

    /** @return Terapeutica[] todas as terapêuticas do utente, incluindo as terminadas */
    public function listarDoUtente(int $idUtente): array
    {
        return $this->dal->listarDoUtente($idUtente, $this->idLar);
    }

    /** Terapêutica que ainda se pode mudar. Uma terminada fica fechada. */
    public function obterPorMudar(int $idTerapeutica): Terapeutica
    {
        $terapeutica = $this->dal->obter($idTerapeutica, $this->idLar);
        if ($terapeutica === null) {
            throw new ValidacaoException('Terapêutica não encontrada.');
        }
        if ($terapeutica->estado === EstadoTerapeutica::TERMINADA) {
            throw new ValidacaoException('Esta terapêutica está terminada e já não se pode mudar.');
        }
        return $terapeutica;
    }

    /** Muda a quantidade, os horários ou os limites, a data de fim e as observações. O resto não muda. */
    public function alterar(Terapeutica $terapeutica, array $dados): void
    {
        $this->lerCampos($terapeutica, $terapeutica->tipo, $dados, []);
        if (!$this->dal->alterar($terapeutica)) {
            throw new ValidacaoException('Esta terapêutica foi terminada por outro técnico.');
        }
    }

    /** Suspende, retoma ou termina, sempre com um motivo. Terminar põe a data de fim em hoje. */
    public function mudarEstado(Terapeutica $terapeutica, EstadoTerapeutica $novo, array $dados): void
    {
        $motivo = $this->texto($dados, 'motivo');
        if ($motivo === '' || mb_strlen($motivo) > 200) {
            throw new CamposInvalidosException(['motivo' => 'Indique o motivo, até 200 caracteres.']);
        }
        if (!$terapeutica->estado->podePassarA($novo)) {
            throw new ValidacaoException('A terapêutica já está nesse estado.');
        }
        if ($novo === EstadoTerapeutica::ATIVA && !isset($this->listarMedicamentos()[$terapeutica->idMedicamento])) {
            throw new ValidacaoException('Este medicamento foi desativado, por isso a terapêutica não se pode retomar.');
        }

        $dataFim = $terapeutica->dataFim;
        if ($novo === EstadoTerapeutica::TERMINADA && ($dataFim === null || $dataFim > date('Y-m-d'))) {
            // Se ainda nem tinha começado, acaba no dia em que ia começar.
            $dataFim = max($terapeutica->dataInicio, date('Y-m-d'));
        }
        if (!$this->dal->mudarEstado($terapeutica, $novo, $motivo, $dataFim)) {
            throw new ValidacaoException('O estado desta terapêutica foi mudado por outro técnico. Atualize a página.');
        }
    }

    /**
     * Valida e preenche os campos que se podem mudar depois de criada: quantidade, data de fim,
     * observações e horários ou limites. Junta os erros aos que já houver e lança CamposInvalidosException.
     */
    private function lerCampos(Terapeutica $terapeutica, ?TipoTerapeutica $tipo, array $dados, array $erros): void
    {
        $quantidade = str_replace(',', '.', $this->texto($dados, 'quantidade'));
        if (preg_match('/^[0-9]{1,5}(\.[0-9]{1,2})?$/', $quantidade) && (float) $quantidade > 0) {
            $terapeutica->quantidade = (float) $quantidade;
        } else {
            $erros['quantidade'] = 'Indique um número maior do que 0, até 2 casas decimais.';
        }

        $fim = $this->texto($dados, 'data_fim');
        if ($fim !== '' && !$this->dataValida($fim)) {
            $erros['data_fim'] = 'A data de fim não é válida.';
        } elseif ($fim !== '' && !isset($erros['data_inicio']) && $fim < $terapeutica->dataInicio) {
            $erros['data_fim'] = 'A data de fim não pode ser anterior à data de início.';
        }
        $terapeutica->dataFim = $fim === '' ? null : $fim;

        $observacoes = $this->texto($dados, 'observacoes');
        if (mb_strlen($observacoes) > 500) {
            $erros['observacoes'] = 'As observações têm de ter até 500 caracteres.';
        }
        $terapeutica->observacoes = $observacoes === '' ? null : $observacoes;

        // Uma FIXA tem horários; uma SOS tem limites. Os campos do outro tipo são ignorados.
        $horas = [];
        $dias = [];
        if ($tipo === TipoTerapeutica::FIXA) {
            $horas = $this->lista($dados, 'horas');
            $dias = $this->lista($dados, 'dias');
            $erros['horas'] = $this->validarHoras($horas);
            $erros['dias'] = $this->validarDias($dias);
        } elseif ($tipo === TipoTerapeutica::SOS) {
            $terapeutica->maxTomasDia = $this->inteiro($dados, 'max_tomas_dia', 1, 24);
            if ($terapeutica->maxTomasDia === null) {
                $erros['max_tomas_dia'] = 'Indique um número inteiro de 1 a 24.';
            }
            $terapeutica->intervaloMinHoras = $this->inteiro($dados, 'intervalo_min_horas', 0, 72);
            if ($terapeutica->intervaloMinHoras === null) {
                $erros['intervalo_min_horas'] = 'Indique um número inteiro de 0 a 72.';
            }
        }

        // Os campos certos ficaram com '' e o array_filter tira-os.
        $erros = array_filter($erros);
        if ($erros !== []) {
            throw new CamposInvalidosException($erros);
        }

        $terapeutica->horarios = [];
        foreach ($dias as $dia) {
            foreach ($horas as $hora) {
                $terapeutica->horarios[] = new HorarioToma((int) $dia, $hora);
            }
        }
    }

    // Os métodos validar... devolvem a mensagem de erro, ou '' se o valor estiver certo.

    private function validarHoras(array $horas): string
    {
        if ($horas === []) {
            return 'Indique pelo menos uma hora.';
        }
        foreach ($horas as $hora) {
            if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/D', $hora)) {
                return 'Indique as horas no formato 08:00.';
            }
        }
        if (count(array_unique($horas)) < count($horas)) {
            return 'Há horas repetidas.';
        }
        return '';
    }

    private function validarDias(array $dias): string
    {
        if ($dias === []) {
            return 'Escolha pelo menos um dia da semana.';
        }
        foreach ($dias as $dia) {
            if (!preg_match('/^[1-7]$/D', $dia)) {
                return 'Os dias da semana não são válidos.';
            }
        }
        if (count(array_unique($dias)) < count($dias)) {
            return 'Há dias repetidos.';
        }
        return '';
    }

    private function dataValida(string $data): bool
    {
        if (!preg_match('/^20[0-9]{2}-[0-9]{2}-[0-9]{2}$/', $data)) {
            return false;
        }
        // O PHP passa 2027-02-30 para 2 de março; se a data mudou, não existia.
        return DateTimeImmutable::createFromFormat('!Y-m-d', $data)->format('Y-m-d') === $data;
    }

    /** Valor de um campo do formulário, sem espaços nas pontas; '' se não vier ou não for texto. */
    private function texto(array $dados, string $campo): string
    {
        $valor = $dados[$campo] ?? '';
        return is_string($valor) && mb_check_encoding($valor, 'UTF-8') ? trim($valor) : '';
    }

    /** Número inteiro entre $minimo e $maximo; null se não for válido. */
    private function inteiro(array $dados, string $campo, int $minimo, int $maximo): ?int
    {
        $valor = $this->texto($dados, $campo);
        if (!preg_match('/^[0-9]{1,3}$/D', $valor) || (int) $valor < $minimo || (int) $valor > $maximo) {
            return null;
        }
        return (int) $valor;
    }

    /** Valores preenchidos de um campo repetido, como horas[]. */
    private function lista(array $dados, string $campo): array
    {
        $valores = $dados[$campo] ?? [];
        if (!is_array($valores)) {
            return [];
        }
        return array_values(array_filter($valores, fn($valor) => is_string($valor) && $valor !== ''));
    }
}
