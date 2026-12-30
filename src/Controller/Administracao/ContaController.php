<?php

declare(strict_types=1);

namespace App\Controller\Administracao;

use App\BLL\ContaBLL;
use App\Exception\CamposInvalidosException;
use App\Exception\ValidacaoException;
use App\Model\Utilizador;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Gestão das contas: listar, criar, editar, desativar, reativar e repor a palavra-passe.
 */
final class ContaController
{
    private ContaBLL $bll;

    public function __construct()
    {
        $this->bll = new ContaBLL(Sessao::utilizador());
    }

    public function listar(): void
    {
        Vista::mostrar('administracao/listar-contas-view', [
            'titulo'     => 'Contas',
            'contas'     => $this->bll->pesquisar($_GET),
            'lares'      => $this->bll->lares(),
            'adminGeral' => $this->bll->adminGeral(),
            'idPropria'  => Sessao::utilizador()['id_utilizador'],
            'filtros'    => array_filter($_GET, 'is_string'),
        ]);
    }

    /** Em GET mostra o formulário; em POST cria a conta e mostra a palavra-passe temporária. */
    public function nova(): void
    {
        // A lista de lares abre este formulário já com o lar e o perfil escolhidos.
        $valores = array_filter(['id_lar' => $_GET['lar'] ?? '', 'perfil' => $_GET['perfil'] ?? 'TECNICO'], 'is_string');
        $aviso = '';
        $erros = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $conta = new Utilizador();
                $password = $this->bll->criar($conta, $_POST);
                // Mostra-se aqui, sem redirecionar nem guardar, para só se ver uma vez.
                Vista::mostrar('administracao/password-temporaria-view', [
                    'titulo'   => 'Conta criada',
                    'conta'    => $conta,
                    'password' => $password,
                ]);
                return;
            } catch (CamposInvalidosException $e) {
                $valores = array_filter($_POST, 'is_string');
                $aviso = $e->getMessage();
                $erros = $e->getErros();
            }
        }

        Vista::mostrar('administracao/nova-conta-view', [
            'titulo'     => $this->bll->adminGeral() ? 'Nova conta' : 'Novo técnico',
            'adminGeral' => $this->bll->adminGeral(),
            'lares'      => $this->bll->laresParaEscolher(),
            'valores'    => $valores,
            'aviso'      => $aviso,
            'erros'      => $erros,
        ]);
    }

    /** Em GET mostra o formulário com o nome e o email; em POST valida e grava. */
    public function editar(): void
    {
        $conta = $this->obterConta();
        if ($conta === null) {
            return;
        }

        $valores = ['nome' => $conta->nome, 'email' => $conta->email];
        $aviso = '';
        $erros = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->bll->editar($conta, $_POST);
                if ($this->bll->ePropria($conta)) {
                    // Atualiza o nome que aparece no cabeçalho.
                    Sessao::entrar(['nome' => $conta->nome] + Sessao::utilizador());
                }
                header('Location: index.php?p=contas&feito=editada');
                return;
            } catch (CamposInvalidosException $e) {
                $valores = array_filter($_POST, 'is_string');
                $aviso = $e->getMessage();
                $erros = $e->getErros();
            }
        }

        Vista::mostrar('administracao/editar-conta-view', [
            'titulo'  => 'Editar conta',
            'conta'   => $conta,
            'valores' => $valores,
            'aviso'   => $aviso,
            'erros'   => $erros,
        ]);
    }

    /** Em GET pede a confirmação; em POST gera a palavra-passe temporária e mostra-a. */
    public function reporPassword(): void
    {
        $conta = $this->obterConta();
        if ($conta === null) {
            return;
        }

        $aviso = '';
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $password = $this->bll->reporPassword($conta);
                // Tal como na conta nova: sem redirecionar nem guardar, para só se ver uma vez.
                Vista::mostrar('administracao/password-temporaria-view', [
                    'titulo'   => 'Palavra-passe reposta',
                    'conta'    => $conta,
                    'password' => $password,
                ]);
                return;
            }
            // Avisa logo que não é possível, em vez de só depois da confirmação.
            $this->bll->verificarReporPassword($conta);
        } catch (ValidacaoException $e) {
            $aviso = $e->getMessage();
        }

        Vista::mostrar('administracao/repor-password-view', [
            'titulo' => 'Repor palavra-passe',
            'conta'  => $conta,
            'aviso'  => $aviso,
        ]);
    }

    public function desativar(): void
    {
        $this->mudarEstado(false);
    }

    public function reativar(): void
    {
        $this->mudarEstado(true);
    }

    /** Em GET pede a confirmação; em POST muda o estado. */
    private function mudarEstado(bool $ativo): void
    {
        $conta = $this->obterConta();
        if ($conta === null) {
            return;
        }

        $aviso = '';
        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $this->bll->mudarEstado($conta, $ativo);
                header('Location: index.php?p=contas&feito=' . ($ativo ? 'reativada' : 'desativada'));
                return;
            }
            // Avisa logo que não é possível, em vez de só depois da confirmação.
            $this->bll->verificarMudarEstado($conta, $ativo);
        } catch (ValidacaoException $e) {
            $aviso = $e->getMessage();
        }

        Vista::mostrar('administracao/mudar-estado-conta-view', [
            'titulo'   => $ativo ? 'Reativar conta' : 'Desativar conta',
            'destino'  => 'index.php?p=contas/' . ($ativo ? 'reativar' : 'desativar') . '&id=' . $conta->idUtilizador,
            'conta'    => $conta,
            'reativar' => $ativo,
            'aviso'    => $aviso,
        ]);
    }

    /** Conta do endereço (id=...). Se não existir ou for de outro lar, responde com 404 e devolve null. */
    private function obterConta(): ?Utilizador
    {
        $id = $_GET['id'] ?? '';
        $conta = is_string($id) ? $this->bll->obter((int) $id) : null;
        if ($conta === null) {
            http_response_code(404);
            echo 'Conta não encontrada.';
        }
        return $conta;
    }
}
