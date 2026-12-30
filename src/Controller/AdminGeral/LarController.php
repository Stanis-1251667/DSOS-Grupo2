<?php

declare(strict_types=1);

namespace App\Controller\AdminGeral;

use App\BLL\LarBLL;
use App\Exception\CamposInvalidosException;
use App\Model\Lar;
use App\Util\Vista;

/**
 * Gestão dos lares: listar, criar, editar, desativar e reativar.
 */
final class LarController
{
    private LarBLL $bll;

    public function __construct()
    {
        $this->bll = new LarBLL();
    }

    public function listar(): void
    {
        Vista::mostrar('admingeral/listar-lares-view', [
            'titulo'  => 'Lares',
            'lares'   => $this->bll->pesquisar($_GET),
            'filtros' => array_filter($_GET, 'is_string'),
        ]);
    }

    /** Em GET mostra o formulário; em POST valida e grava. */
    public function novo(): void
    {
        $this->formulario('Novo lar', 'index.php?p=lares/novo', [], function (): void {
            $this->bll->criar($_POST);
            header('Location: index.php?p=lares&feito=criado');
        });
    }

    /** Em GET mostra o formulário com os dados do lar; em POST valida e grava. */
    public function editar(): void
    {
        $lar = $this->obterLar();
        if ($lar === null) {
            return;
        }

        $valores = [
            'nome'          => $lar->nome,
            'morada'        => $lar->morada,
            'codigo_postal' => $lar->codigoPostal,
            'localidade'    => $lar->localidade,
            'telefone'      => $lar->telefone,
            'email'         => $lar->email,
        ];
        $this->formulario('Editar lar', "index.php?p=lares/editar&id=$lar->idLar", $valores, function () use ($lar): void {
            $this->bll->editar($lar, $_POST);
            header('Location: index.php?p=lares&feito=editado');
        });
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
        $lar = $this->obterLar();
        if ($lar === null) {
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->bll->mudarEstado($lar, $ativo);
            header('Location: index.php?p=lares&feito=' . ($ativo ? 'reativado' : 'desativado'));
            return;
        }

        Vista::mostrar('admingeral/mudar-estado-lar-view', [
            'titulo'   => $ativo ? 'Reativar lar' : 'Desativar lar',
            'destino'  => 'index.php?p=lares/' . ($ativo ? 'reativar' : 'desativar') . '&id=' . $lar->idLar,
            'lar'      => $lar,
            'reativar' => $ativo,
        ]);
    }

    /** Formulário de criar e de editar. Se houver erros, volta a mostrar o que foi escrito. */
    private function formulario(string $titulo, string $destino, array $valores, callable $gravar): void
    {
        $aviso = '';
        $erros = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $gravar();
                return;
            } catch (CamposInvalidosException $e) {
                $valores = array_filter($_POST, 'is_string');
                $aviso = $e->getMessage();
                $erros = $e->getErros();
            }
        }

        Vista::mostrar('admingeral/registar-lar-view', [
            'titulo'  => $titulo,
            'destino' => $destino,
            'valores' => $valores,
            'aviso'   => $aviso,
            'erros'   => $erros,
        ]);
    }

    /** Lar do endereço (id=...). Se não existir, responde com 404 e devolve null. */
    private function obterLar(): ?Lar
    {
        $id = $_GET['id'] ?? '';
        $lar = is_string($id) ? $this->bll->obter((int) $id) : null;
        if ($lar === null) {
            http_response_code(404);
            echo 'Lar não encontrado.';
        }
        return $lar;
    }
}
