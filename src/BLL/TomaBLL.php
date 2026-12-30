<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\Interfaces\ITomaDAL;
use App\DAL\TomaDAL;
use App\Exception\CamposInvalidosException;
use App\Exception\DataAccessException;
use App\Exception\ValidacaoException;
use App\Model\Enums\EstadoToma;
use App\Model\Enums\MotivoNaoAdministrada;
use App\Model\Enums\MotivoSos;
use App\Model\TerapeuticaSos;
use App\Model\TomaPlano;
use App\Util\Formato;
use DateTimeImmutable;

/**
 * Regras das tomas. O técnico só trata das dos utentes do seu lar.
 */
final class TomaBLL
{
    private const MYSQL_VALOR_REPETIDO = 1062;
    private const DIAS_HISTORICO = 7;
    private const DIAS_SOS = 4; // chega para o maior intervalo mínimo, que é de 72 horas

    private ITomaDAL $dal;
    private StockBLL $stock;
    private int $idLar;
    private int $idUtilizador;

    /** @param array $utilizador o utilizador da sessão */
    public function __construct(array $utilizador, ?ITomaDAL $dal = null)
    {
        $this->idLar = (int) $utilizador['id_lar'];
        $this->idUtilizador = (int) $utilizador['id_utilizador'];
        $this->dal = $dal ?? new TomaDAL();
        $this->stock = new StockBLL($utilizador);
    }

    /** Dia pedido no endereço (AAAA-MM-DD). Se não vier ou não for válido, é o de hoje. */
    public function lerDia(mixed $dia): string
    {
        if (!is_string($dia) || !preg_match('/^20[0-9]{2}-[0-9]{2}-[0-9]{2}$/D', $dia)) {
            return date('Y-m-d');
        }
        // O PHP passa 2027-02-30 para 2 de março; se a data mudou, não existia.
        $valido = DateTimeImmutable::createFromFormat('!Y-m-d', $dia)->format('Y-m-d') === $dia;
        return $valido ? $dia : date('Y-m-d');
    }

    /** @return TomaPlano[] tomas do lar no dia, por ordem da hora */
    public function planoDoDia(string $dia): array
    {
        $tomas = [...$this->dal->listarRegistadas($this->idLar, $dia), ...$this->dal->listarPendentes($this->idLar, $dia)];
        usort($tomas, fn(TomaPlano $a, TomaPlano $b) =>
            [$a->dataHoraPrevista, $a->nomeUtente, $a->nomeMedicamento]
            <=> [$b->dataHoraPrevista, $b->nomeUtente, $b->nomeMedicamento]);
        return $tomas;
    }

    /**
     * Datas do histórico pedidas no endereço. Sem datas válidas, são os últimos 7 dias.
     *
     * @return string[] primeiro e último dia (AAAA-MM-DD)
     */
    public function lerPeriodo(mixed $de, mixed $ate): array
    {
        $ate = $this->lerDia($ate);
        $inicio = $this->lerDia($de);
        if ($inicio !== $de) {
            $inicio = date('Y-m-d', strtotime($ate . ' -' . (self::DIAS_HISTORICO - 1) . ' days'));
        }
        return [$inicio, $ate];
    }

    /** @return TomaPlano[] tomas registadas do utente entre os dois dias, das mais recentes para as mais antigas */
    public function historico(int $idUtente, string $de, string $ate): array
    {
        if ($de > $ate) {
            throw new ValidacaoException('A primeira data não pode ser depois da segunda.');
        }
        return $this->dal->listarHistorico($idUtente, $this->idLar, $de, $ate);
    }

    /** Fica só com as tomas do utente e do estado escolhidos. 0 e '' não filtram. */
    public function filtrar(array $tomas, int $idUtente, string $estado): array
    {
        return array_filter($tomas, fn(TomaPlano $toma) =>
            ($idUtente === 0 || $toma->idUtente === $idUtente) && $this->temEstado($toma, $estado));
    }

    /** Totais do dia. As SOS contam à parte, porque não estavam previstas. */
    public function resumir(array $tomas): array
    {
        $previstas = array_filter($tomas, fn(TomaPlano $toma) => !$toma->sos);

        return [
            'Tomas previstas' => count($previstas),
            'Administradas' => count($this->filtrar($previstas, 0, 'administrada')),
            'Não administradas' => count($this->filtrar($previstas, 0, 'nao-administrada')),
            'Em atraso' => count($this->filtrar($previstas, 0, 'atraso')),
            'SOS' => count($tomas) - count($previstas),
        ];
    }

    /**
     * Toma que ainda se pode registar. Só o é se estiver pendente no plano desse dia, por isso ficam de fora
     * as já registadas, as de outro lar e as de terapêuticas suspensas, terminadas ou fora do prazo.
     */
    public function obterPendente(int $idTerapeutica, string $prevista): TomaPlano
    {
        $dia = substr($prevista, 0, 10);
        if ($this->lerDia($dia) !== $dia) {
            throw new ValidacaoException('Toma não encontrada.');
        }
        if (!$this->podeRegistar($dia)) {
            throw new ValidacaoException('Esta toma ainda não é para hoje.');
        }
        foreach ($this->dal->listarPendentes($this->idLar, $dia) as $toma) {
            if ($toma->idTerapeutica === $idTerapeutica && $toma->dataHoraPrevista === $prevista) {
                return $toma;
            }
        }
        throw new ValidacaoException('Esta toma já foi registada ou já não está no plano.');
    }

    /** As tomas dos dias seguintes veem-se no plano, mas ainda não se registam. */
    public function podeRegistar(string $dia): bool
    {
        return $dia <= date('Y-m-d');
    }

    public function administrar(TomaPlano $toma, array $dados): void
    {
        $erros = [];
        $real = $this->lerDataHora($this->texto($dados, 'data_hora_real'));
        if ($real === null) {
            $erros['data_hora_real'] = 'Indique a data e a hora em que foi dada.';
        } elseif ($real > date('Y-m-d H:i:s')) {
            $erros['data_hora_real'] = 'A hora não pode ser no futuro.';
        } elseif (substr($real, 0, 10) < substr($toma->dataHoraPrevista, 0, 10)) {
            $erros['data_hora_real'] = 'A data não pode ser anterior ao dia da toma.';
        }
        $toma->dataHoraReal = $real;
        $toma->estado = EstadoToma::ADMINISTRADA;

        $this->gravar($toma, $dados, $erros);
    }

    public function naoAdministrar(TomaPlano $toma, array $dados): void
    {
        $erros = [];
        $motivo = MotivoNaoAdministrada::tryFrom($this->texto($dados, 'motivo'));
        if ($motivo === null) {
            $erros['motivo'] = 'Escolha o motivo.';
        } elseif ($motivo === MotivoNaoAdministrada::OUTRO && $this->texto($dados, 'observacoes') === '') {
            $erros['observacoes'] = 'Explique o motivo nas observações.';
        }
        $toma->motivo = $motivo?->value;
        $toma->dataHoraReal = date('Y-m-d H:i:s');
        $toma->estado = EstadoToma::NAO_ADMINISTRADA;

        $this->gravar($toma, $dados, $erros);
    }

    /** @return TerapeuticaSos[] terapêuticas SOS ativas do utente, com o id como chave */
    public function listarTerapeuticasSos(int $idUtente): array
    {
        $terapeuticas = $this->dal->listarTerapeuticasSos($this->idLar, $idUtente);
        foreach ($terapeuticas as $terapeutica) {
            $this->lerHorasSos($terapeutica, date('Y-m-d H:i:s'));
        }
        return $terapeuticas;
    }

    /** Regista uma toma SOS já dada. Fica administrada e por validar, como as outras. */
    public function registarSos(int $idUtente, array $dados): TomaPlano
    {
        $terapeutica = $this->dal->listarTerapeuticasSos($this->idLar, $idUtente)[(int) $this->texto($dados, 'id_terapeutica')] ?? null;
        if ($terapeutica === null) {
            throw new CamposInvalidosException(['id_terapeutica' => 'Escolha a terapêutica SOS.']);
        }
        $toma = $terapeutica->toma;
        $erros = [];

        $quantidade = str_replace(',', '.', $this->texto($dados, 'quantidade'));
        if (preg_match('/^[0-9]{1,5}(\.[0-9]{1,2})?$/D', $quantidade) && (float) $quantidade > 0) {
            $toma->quantidade = (float) $quantidade;
        } else {
            $erros['quantidade'] = 'Indique um número maior do que 0, até 2 casas decimais.';
        }

        $motivo = MotivoSos::tryFrom($this->texto($dados, 'motivo'));
        if ($motivo === null) {
            $erros['motivo'] = 'Escolha o motivo.';
        } elseif ($motivo === MotivoSos::OUTRO && $this->texto($dados, 'observacoes') === '') {
            $erros['observacoes'] = 'Explique o motivo nas observações.';
        }

        $real = $this->lerDataHora($this->texto($dados, 'data_hora_real'));
        if ($real === null) {
            $erros['data_hora_real'] = 'Indique a data e a hora em que foi dada.';
        } elseif ($real > date('Y-m-d H:i:s')) {
            $erros['data_hora_real'] = 'A hora não pode ser no futuro.';
        } elseif (substr($real, 0, 10) < $terapeutica->dataInicio) {
            $erros['data_hora_real'] = 'A terapêutica ainda não tinha começado nessa data.';
        }

        $toma->motivo = $motivo?->value;
        $toma->dataHoraReal = $real;
        $toma->dataHoraPrevista = $real ?? '';
        $toma->estado = EstadoToma::ADMINISTRADA;

        $this->gravar($toma, $dados, $erros, fn() => $this->verificarLimites($terapeutica, $real));
        return $toma;
    }

    /** Recusa a toma se passar o máximo do dia ou o intervalo mínimo, e diz quando pode ser (RF3.18). */
    private function verificarLimites(TerapeuticaSos $terapeutica, string $momento): void
    {
        $this->lerHorasSos($terapeutica, $momento);
        $proxima = $terapeutica->proximaHora($momento);
        if ($proxima === $momento) {
            return;
        }
        $motivo = $terapeutica->tomasNoDia(substr($momento, 0, 10)) >= $terapeutica->maxTomasDia
            ? "Já chegou ao máximo de tomas por dia ({$terapeutica->maxTomasDia})."
            : "Ainda não passou o intervalo mínimo entre tomas ({$terapeutica->intervaloMinHoras} h).";
        throw new ValidacaoException("$motivo Pode tomar a partir de " . Formato::dataHora($proxima) . '.');
    }

    private function lerHorasSos(TerapeuticaSos $terapeutica, string $momento): void
    {
        $desde = date('Y-m-d', strtotime($momento . ' -' . self::DIAS_SOS . ' days'));
        $terapeutica->horas = $this->dal->listarHorasSos($terapeutica->toma->idTerapeutica, $desde);
    }

    /** Toma registada que ainda se pode validar. Uma validada fica fechada (RN3.05). */
    public function obterPorValidar(int $idToma): TomaPlano
    {
        $toma = $this->dal->obterRegistada($idToma, $this->idLar);
        if ($toma === null) {
            throw new ValidacaoException('Toma não encontrada.');
        }
        if ($toma->validada) {
            throw new ValidacaoException('Esta toma já foi validada.');
        }
        if (!$toma->utenteAtivo) {
            throw new ValidacaoException('Este utente está desativado, por isso a toma não se pode validar.');
        }
        $this->marcarSemStock([$toma]);
        return $toma;
    }

    /** Só desconta se o medicamento foi gasto: administrada, vomitou ou dose perdida (RF3.13 e RF3.14). */
    public function desconta(TomaPlano $toma): bool
    {
        return $this->stock->medicamentoFoiGasto($toma->estado->value, $toma->motivo);
    }

    /** Valida a toma e desconta o stock do utente. Se o stock não chegar, não faz nenhum dos dois. */
    public function validar(TomaPlano $toma): void
    {
        $validou = $this->dal->validar($toma->idToma, $this->idUtilizador, function () use ($toma): void {
            if ($this->desconta($toma)) {
                $this->stock->descontar($toma->idUtente, $toma->idMedicamento, $toma->quantidade, $toma->idToma);
            }
        });
        if (!$validou) {
            throw new ValidacaoException('Esta toma já foi validada por outro técnico.');
        }
    }

    /**
     * Assinala as tomas por dar ou por validar em que o stock do utente não chega (RF3.21).
     *
     * @param TomaPlano[] $tomas
     */
    public function marcarSemStock(array $tomas): void
    {
        foreach ($tomas as $toma) {
            $precisa = $toma->pendente() || (!$toma->validada && $this->desconta($toma));
            $toma->semStock = $precisa && $toma->utenteAtivo
                && !$this->stock->temStock($toma->idUtente, $toma->idMedicamento, $toma->quantidade);
        }
    }

    /** @param ?callable $limitesSos só numa SOS: verifica os limites antes de gravar */
    private function gravar(TomaPlano $toma, array $dados, array $erros, ?callable $limitesSos = null): void
    {
        $observacoes = $this->texto($dados, 'observacoes');
        if (mb_strlen($observacoes) > 500) {
            $erros['observacoes'] = 'As observações têm de ter até 500 caracteres.';
        }
        $toma->observacoes = $observacoes === '' ? null : $observacoes;

        if ($erros !== []) {
            throw new CamposInvalidosException($erros);
        }
        try {
            $toma->idToma = $limitesSos === null
                ? $this->dal->inserir($toma, $this->idUtilizador)
                : $this->dal->inserirSos($toma, $this->idUtilizador, $limitesSos);
        } catch (DataAccessException $e) {
            // Dois técnicos registaram a mesma toma ao mesmo tempo: a base de dados recusa a segunda.
            if ($e->getCode() === self::MYSQL_VALOR_REPETIDO) {
                throw new ValidacaoException($toma->sos
                    ? 'Já há uma toma SOS desta terapêutica registada a essa hora.'
                    : 'Esta toma já foi registada por outro técnico.');
            }
            throw $e;
        }
    }

    /** Passa o valor de um campo datetime-local para o formato da base de dados; null se não for válido. */
    private function lerDataHora(string $texto): ?string
    {
        if (!preg_match('/^(20[0-9]{2}-[0-9]{2}-[0-9]{2})T([01][0-9]|2[0-3]):([0-5][0-9])$/D', $texto, $partes)) {
            return null;
        }
        return $this->lerDia($partes[1]) === $partes[1] ? "$partes[1] $partes[2]:$partes[3]:00" : null;
    }

    /** Valor de um campo do formulário, sem espaços nas pontas; '' se não vier ou não for texto. */
    private function texto(array $dados, string $campo): string
    {
        $valor = $dados[$campo] ?? '';
        return is_string($valor) && mb_check_encoding($valor, 'UTF-8') ? trim($valor) : '';
    }

    private function temEstado(TomaPlano $toma, string $estado): bool
    {
        return match ($estado) {
            'pendente' => $toma->pendente(),
            'atraso' => $toma->emAtraso(),
            'administrada' => $toma->estado === EstadoToma::ADMINISTRADA,
            'nao-administrada' => $toma->estado === EstadoToma::NAO_ADMINISTRADA,
            'validada' => $toma->validada,
            'sos' => $toma->sos,
            default => true,
        };
    }
}
