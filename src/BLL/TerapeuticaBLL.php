<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\Interfaces\ITerapeuticaDAL;
use App\DAL\TerapeuticaDAL;
use App\Exception\CamposInvalidosException;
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
        $terapeutica->tipo = TipoTerapeutica::FIXA;
        $erros = [];

        $terapeutica->idUtente = (int) $this->texto($dados, 'id_utente');
        if (!isset($this->listarUtentes()[$terapeutica->idUtente])) {
            $erros['id_utente'] = 'Escolha o utente.';
        }

        $terapeutica->idMedicamento = (int) $this->texto($dados, 'id_medicamento');
        if (!isset($this->listarMedicamentos()[$terapeutica->idMedicamento])) {
            $erros['id_medicamento'] = 'Escolha o medicamento.';
        }

        $quantidade = str_replace(',', '.', $this->texto($dados, 'quantidade'));
        if (preg_match('/^[0-9]{1,5}(\.[0-9]{1,2})?$/', $quantidade) && (float) $quantidade > 0) {
            $terapeutica->quantidade = (float) $quantidade;
        } else {
            $erros['quantidade'] = 'Indique um número maior do que 0, até 2 casas decimais.';
        }

        $inicio = $this->texto($dados, 'data_inicio');
        if (!$this->dataValida($inicio)) {
            $erros['data_inicio'] = 'Indique a data de início.';
        }
        $terapeutica->dataInicio = $inicio;

        $fim = $this->texto($dados, 'data_fim');
        if ($fim !== '' && !$this->dataValida($fim)) {
            $erros['data_fim'] = 'A data de fim não é válida.';
        } elseif ($fim !== '' && !isset($erros['data_inicio']) && $fim < $inicio) {
            $erros['data_fim'] = 'A data de fim não pode ser anterior à data de início.';
        }
        $terapeutica->dataFim = $fim === '' ? null : $fim;

        $observacoes = $this->texto($dados, 'observacoes');
        if (mb_strlen($observacoes) > 500) {
            $erros['observacoes'] = 'As observações têm de ter até 500 caracteres.';
        }
        $terapeutica->observacoes = $observacoes === '' ? null : $observacoes;

        $horas = $this->lista($dados, 'horas');
        $dias = $this->lista($dados, 'dias');
        $erros['horas'] = $this->validarHoras($horas);
        $erros['dias'] = $this->validarDias($dias);

        // Os campos certos ficaram com '' e o array_filter tira-os.
        $erros = array_filter($erros);
        if ($erros !== []) {
            throw new CamposInvalidosException($erros);
        }

        foreach ($dias as $dia) {
            foreach ($horas as $hora) {
                $terapeutica->horarios[] = new HorarioToma((int) $dia, $hora);
            }
        }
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
