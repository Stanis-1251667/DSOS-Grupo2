<?php

declare(strict_types=1);

namespace App\Controller\Administracao;

use App\BLL\UtenteBLL;
use App\Exception\AcessoRecusadoException;
use App\Exception\CamposInvalidosException;
use App\Util\Sessao;
use App\Util\Vista;

/**
 * Formulário para registar um utente novo ou editar um que já existe.
 * Em GET mostra o formulário; em POST valida e grava.
 */
final class RegistarUtenteController
{
    public function novo(): void
    {
        $bll = $this->criarBLL();
        if ($bll === null) {
            return;
        }

        $valores = ['data_entrada' => date('Y-m-d')];
        $aviso = '';
        $erros = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $idUtente = $bll->registar($_POST);
                header('Location: index.php?p=utentes/ficha&id=' . $idUtente . '&feito=registado');
                return;
            } catch (CamposInvalidosException $e) {
                $valores = array_filter($_POST, 'is_string');
                $aviso = $e->getMessage();
                $erros = $e->getErros();
            }
        }

        Vista::mostrar('administracao/registar-utente-view', [
            'titulo'  => 'Novo utente',
            'destino' => 'index.php?p=utentes/novo',
            'valores' => $valores,
            'aviso'   => $aviso,
            'erros'   => $erros,
            'lares'   => $bll->laresParaEscolher(),
        ]);
    }

    public function editar(): void
    {
        $bll = $this->criarBLL();
        if ($bll === null) {
            return;
        }

        $utente = $bll->obter((int) ($_GET['id'] ?? 0));
        if ($utente === null) {
            http_response_code(404);
            echo 'Utente não encontrado.';
            return;
        }

        $valores = [
            'nome'              => $utente->nome,
            'data_nascimento'   => $utente->dataNascimento,
            'numero_utente'     => $utente->numeroUtente,
            'quarto'            => $utente->quarto,
            'data_entrada'      => $utente->dataEntrada,
            'contacto_nome'     => $utente->contactoNome,
            'contacto_telefone' => $utente->contactoTelefone,
            'observacoes'       => $utente->observacoes,
        ];
        $aviso = '';
        $erros = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $bll->editar($utente, $_POST);
                header('Location: index.php?p=utentes/ficha&id=' . $utente->idUtente . '&feito=editado');
                return;
            } catch (CamposInvalidosException $e) {
                $valores = array_filter($_POST, 'is_string');
                $aviso = $e->getMessage();
                $erros = $e->getErros();
            }
        }

        Vista::mostrar('administracao/registar-utente-view', [
            'titulo'  => 'Editar utente',
            'destino' => 'index.php?p=utentes/editar&id=' . $utente->idUtente,
            'valores' => $valores,
            'aviso'   => $aviso,
            'erros'   => $erros,
            'lares'   => [],
        ]);
    }

    /** Devolve null, e responde com acesso recusado, se o perfil não puder gerir utentes. */
    private function criarBLL(): ?UtenteBLL
    {
        try {
            $bll = new UtenteBLL(Sessao::utilizador());
            $bll->exigirGestao();
            return $bll;
        } catch (AcessoRecusadoException $e) {
            http_response_code(403);
            echo Vista::e($e->getMessage());
            return null;
        }
    }
}
