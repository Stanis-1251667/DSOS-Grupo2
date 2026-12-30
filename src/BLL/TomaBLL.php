<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\Interfaces\ITomaDAL;
use App\DAL\TomaDAL;
use App\Model\Enums\EstadoToma;
use App\Model\TomaPlano;
use DateTimeImmutable;

/**
 * Regras das tomas. O técnico só vê as dos utentes do seu lar.
 */
final class TomaBLL
{
    private ITomaDAL $dal;
    private int $idLar;

    /** @param array $utilizador o utilizador da sessão */
    public function __construct(array $utilizador, ?ITomaDAL $dal = null)
    {
        $this->idLar = (int) $utilizador['id_lar'];
        $this->dal = $dal ?? new TomaDAL();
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
