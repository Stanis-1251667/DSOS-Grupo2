<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\ImportacaoDAL;
use App\DAL\Interfaces\IImportacaoDAL;
use App\Exception\CamposInvalidosException;
use App\Exception\DataAccessException;
use App\Exception\ValidacaoException;
use App\Model\Importacao;

/**
 * Importa medicamentos de um ficheiro CSV. Cada linha segue as regras do registo manual (MedicamentoBLL).
 * O formato do ficheiro está em Documentacao/CSV/formato-csv-dinis.md.
 */
final class ImportacaoCsvBLL
{
    private const TAMANHO_MAXIMO = 2 * 1024 * 1024; // 2 MB
    private const COLUNAS = ['nome', 'principio_ativo', 'marca', 'dose', 'via_toma', 'forma'];

    private MedicamentoBLL $medicamentos;
    private IImportacaoDAL $dal;
    private int $idUtilizador;

    /** @param array|null $utilizador o utilizador da sessão */
    public function __construct(?array $utilizador, ?IImportacaoDAL $dal = null)
    {
        $this->medicamentos = new MedicamentoBLL($utilizador);
        $this->medicamentos->exigirGestao();
        $this->idUtilizador = (int) $utilizador['id_utilizador'];
        $this->dal = $dal ?? new ImportacaoDAL();
    }

    /** Histórico das importações, comum a todos os lares, tal como os medicamentos. */
    public function listar(): array
    {
        return $this->dal->listar();
    }

    /**
     * Grava as linhas válidas e devolve o relatório.
     * Se o ficheiro não servir, lança ValidacaoException e nada é gravado.
     *
     * @param array $ficheiro o ficheiro recebido em $_FILES
     */
    public function importar(array $ficheiro): Importacao
    {
        $linhas = $this->lerLinhas($ficheiro);

        $importacao = new Importacao();
        $importacao->idUtilizador = $this->idUtilizador;
        $importacao->nomeFicheiro = mb_substr($ficheiro['name'], 0, 255);

        // Se a base de dados falhar a meio, desfaz-se tudo, para não ficar meio ficheiro importado.
        $this->dal->iniciarTransacao();
        try {
            $importacao->idImportacao = $this->dal->registar($importacao);
            foreach ($linhas as $numero => $valores) {
                $this->importarLinha($importacao, $numero, $valores);
            }
            $this->dal->atualizarTotais($importacao);
            $this->dal->confirmar();
        } catch (DataAccessException $e) {
            $this->dal->cancelar();
            throw $e;
        }

        return $importacao;
    }

    /** Verifica o ficheiro e devolve as linhas com dados, no formato número da linha => valores. */
    private function lerLinhas(array $ficheiro): array
    {
        $this->verificarFicheiro($ficheiro);

        $texto = file_get_contents($ficheiro['tmp_name']);
        if (!mb_check_encoding($texto, 'UTF-8')) {
            throw new ValidacaoException('O ficheiro não está em UTF-8. No Excel, guarde como "CSV UTF-8".');
        }
        // O Excel põe 3 bytes no início do ficheiro (BOM), que não fazem parte do cabeçalho.
        if (str_starts_with($texto, "\xEF\xBB\xBF")) {
            $texto = substr($texto, 3);
        }

        $linhas = [];
        foreach (preg_split('/\r\n|\r|\n/', $texto) as $indice => $linha) {
            if (trim($linha) === '') {
                continue;
            }
            $valores = array_map('trim', str_getcsv($linha, ';', '"', ''));
            // Ignora também as linhas que só têm separadores.
            if (implode('', $valores) !== '') {
                $linhas[$indice + 1] = $valores;
            }
        }

        if (($linhas[1] ?? []) !== self::COLUNAS) {
            throw new ValidacaoException('A primeira linha tem de ser o cabeçalho: ' . implode(';', self::COLUNAS));
        }
        unset($linhas[1]);
        if (count($linhas) === 0) {
            throw new ValidacaoException('O ficheiro só tem o cabeçalho.');
        }
        return $linhas;
    }

    private function verificarFicheiro(array $ficheiro): void
    {
        $erro = $ficheiro['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($erro === UPLOAD_ERR_NO_FILE) {
            throw new ValidacaoException('Escolha um ficheiro .csv até 2 MB.');
        }
        // UPLOAD_ERR_INI_SIZE: o ficheiro passa do limite do próprio PHP.
        if ($erro === UPLOAD_ERR_INI_SIZE || ($erro === UPLOAD_ERR_OK && $ficheiro['size'] > self::TAMANHO_MAXIMO)) {
            throw new ValidacaoException('O ficheiro tem mais de 2 MB.');
        }
        if ($erro !== UPLOAD_ERR_OK) {
            throw new ValidacaoException('O ficheiro não foi recebido. Tente outra vez.');
        }
        if (strtolower(pathinfo($ficheiro['name'], PATHINFO_EXTENSION)) !== 'csv') {
            throw new ValidacaoException('O ficheiro tem de ser .csv.');
        }
    }

    /** Grava a linha ou junta-a ao relatório, com o motivo. */
    private function importarLinha(Importacao $importacao, int $numero, array $valores): void
    {
        if (count($valores) !== count(self::COLUNAS)) {
            $importacao->juntarErro($numero, 'A linha tem de ter ' . count(self::COLUNAS) . ' colunas e tem ' . count($valores) . '.');
            return;
        }

        $dados = array_combine(self::COLUNAS, $valores);
        $dados['via_toma'] = $this->semAcentos($dados['via_toma']);
        $dados['forma'] = $this->semAcentos($dados['forma']);

        try {
            $this->medicamentos->registar($dados, $importacao->idImportacao);
            $importacao->importadas++;
        } catch (CamposInvalidosException $e) {
            $importacao->juntarErro($numero, $this->motivo($e->getErros()));
        } catch (ValidacaoException $e) {
            // Os campos estão certos, mas o medicamento já existe (ou apareceu antes no ficheiro).
            $importacao->juntarRepetida($numero, $e->getMessage());
        }
    }

    /** Junta os erros de uma linha numa frase. */
    private function motivo(array $erros): string
    {
        // No formulário estes dois campos são listas; no ficheiro é preciso dizer que valores existem.
        if (isset($erros['via_toma'])) {
            $erros['via_toma'] = 'A via de toma tem de ser oral, injetavel, topica, inalatoria ou outra.';
        }
        if (isset($erros['forma'])) {
            $erros['forma'] = 'A forma tem de ser comprimido, capsula, ampola, ml, gota, saqueta, adesivo ou outra.';
        }
        return implode(' ', $erros);
    }

    /** Escreve o valor como na base de dados: "Injetável" fica "INJETAVEL". */
    private function semAcentos(string $valor): string
    {
        return strtr(mb_strtoupper($valor), ['Á' => 'A', 'Ó' => 'O']);
    }
}
