<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\Interfaces\ILarDAL;
use App\DAL\LarDAL;
use App\Exception\CamposInvalidosException;
use App\Exception\DataAccessException;
use App\Model\Lar;

/**
 * Regras dos lares (UC1.09 a UC1.12). Só o administrador geral abre estas páginas (ver Permissoes).
 */
final class LarBLL
{
    private const MYSQL_VALOR_REPETIDO = 1062;

    private ILarDAL $dal;

    public function __construct()
    {
        $this->dal = new LarDAL();
    }

    /**
     * Lares que passam nos filtros do ecrã: pesquisa e estado. Se o estado não vier, são todos.
     *
     * @return Lar[]
     */
    public function pesquisar(array $filtros): array
    {
        $ativo = match ($this->texto($filtros, 'estado')) {
            'ativos' => true,
            'desativados' => false,
            default => null,
        };

        return $this->dal->pesquisar($this->texto($filtros, 'pesquisa'), $ativo);
    }

    public function obter(int $idLar): ?Lar
    {
        return $this->dal->procurarPorId($idLar);
    }

    /** Cria um lar com os dados do formulário. Fica ativo e sem administrador. */
    public function criar(array $dados): void
    {
        $lar = new Lar();
        $this->preencherEValidar($lar, $dados);
        $this->gravar($lar);
    }

    public function editar(Lar $lar, array $dados): void
    {
        $this->preencherEValidar($lar, $dados);
        $this->gravar($lar);
    }

    /** Nada se apaga: as contas de um lar desativado deixam de entrar, mas os dados ficam. */
    public function mudarEstado(Lar $lar, bool $ativo): void
    {
        $this->dal->mudarEstado($lar->idLar, $ativo);
    }

    /** Passa os dados do formulário para o lar. Se algum campo estiver errado, lança CamposInvalidosException. */
    private function preencherEValidar(Lar $lar, array $dados): void
    {
        $lar->nome = $this->texto($dados, 'nome');
        $lar->morada = $this->texto($dados, 'morada');
        $lar->codigoPostal = $this->texto($dados, 'codigo_postal');
        $lar->localidade = $this->texto($dados, 'localidade');
        $telefone = str_replace(' ', '', $this->texto($dados, 'telefone'));
        $email = $this->texto($dados, 'email');
        // O telefone e o email são opcionais: vazios ficam a null.
        $lar->telefone = $telefone === '' ? null : $telefone;
        $lar->email = $email === '' ? null : $email;

        $erros = [
            'nome'       => $this->validarNome($lar),
            'morada'     => $this->validarTexto($lar->morada, 'Indique a morada.', 200),
            'localidade' => $this->validarTexto($lar->localidade, 'Indique a localidade.', 60),
        ];
        if (!preg_match('/^[0-9]{4}-[0-9]{3}$/', $lar->codigoPostal)) {
            $erros['codigo_postal'] = 'Use o formato 0000-000.';
        }
        if ($lar->telefone !== null && !preg_match('/^[29][0-9]{8}$/', $lar->telefone)) {
            $erros['telefone'] = 'O telefone tem 9 dígitos e começa por 2 ou 9.';
        }
        if ($lar->email !== null && (!filter_var($lar->email, FILTER_VALIDATE_EMAIL) || strlen($lar->email) > 100)) {
            $erros['email'] = 'O email não é válido.';
        }

        // Os campos certos ficaram com '' e o array_filter tira-os.
        $erros = array_filter($erros);
        if ($erros !== []) {
            throw new CamposInvalidosException($erros);
        }
    }

    // Os métodos validar... devolvem a mensagem de erro, ou '' se o valor estiver certo.

    private function validarNome(Lar $lar): string
    {
        $erro = $this->validarTexto($lar->nome, 'Indique o nome.', 100);
        if ($erro !== '') {
            return $erro;
        }

        $outro = $this->dal->procurarPorNome($lar->nome);
        if ($outro === null || $outro->idLar === $lar->idLar) {
            return '';
        }
        return 'Já existe um lar com este nome' . ($outro->ativo ? '.' : ', que está desativado.');
    }

    private function validarTexto(string $texto, string $mensagemSeVazio, int $maximo): string
    {
        if ($texto === '') {
            return $mensagemSeVazio;
        }
        return mb_strlen($texto) > $maximo ? "Use no máximo $maximo caracteres." : '';
    }

    /**
     * Se dois lares com o mesmo nome forem gravados ao mesmo tempo, passam os dois na validação
     * e é a base de dados que recusa o segundo.
     */
    private function gravar(Lar $lar): void
    {
        try {
            if ($lar->idLar === null) {
                $lar->idLar = $this->dal->inserir($lar);
            } else {
                $this->dal->atualizar($lar);
            }
        } catch (DataAccessException $e) {
            if ($e->getCode() === self::MYSQL_VALOR_REPETIDO) {
                throw new CamposInvalidosException(['nome' => 'Já existe um lar com este nome.']);
            }
            throw $e;
        }
    }

    /** Valor de um campo do formulário, sem espaços a mais; '' se não vier ou não for texto. */
    private function texto(array $dados, string $campo): string
    {
        $valor = $dados[$campo] ?? '';
        if (!is_string($valor) || !mb_check_encoding($valor, 'UTF-8')) {
            return '';
        }
        return trim(preg_replace('/\s+/u', ' ', $valor));
    }
}
