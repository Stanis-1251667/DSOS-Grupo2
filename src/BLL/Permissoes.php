<?php

declare(strict_types=1);

namespace App\BLL;

use App\Model\Enums\Perfil;

/**
 * Que perfis abrem cada página (RF1.06). O index.php verifica-o antes de abrir qualquer página.
 * Os dados do próprio lar (RF1.07) são filtrados na BLL de cada área.
 */
final class Permissoes
{
    private const TODOS = [Perfil::ADMIN_GERAL, Perfil::ADMIN_LAR, Perfil::TECNICO];
    private const ADMINISTRADORES = [Perfil::ADMIN_GERAL, Perfil::ADMIN_LAR];

    // Uma página que não esteja aqui segue a regra da página acima: 'stock/lar' segue a de 'stock'.
    private const PAGINAS = [
        'inicio' => self::TODOS,
        'sair'   => self::TODOS,
        'conta'  => self::TODOS,

        'lares'        => [Perfil::ADMIN_GERAL],
        'estatisticas' => [Perfil::ADMIN_GERAL],
        'contas'       => self::ADMINISTRADORES,

        // O técnico só consulta os utentes e os medicamentos.
        'utentes'                  => self::TODOS,
        'utentes/novo'             => self::ADMINISTRADORES,
        'utentes/editar'           => self::ADMINISTRADORES,
        'utentes/desativar'        => self::ADMINISTRADORES,
        'utentes/reativar'         => self::ADMINISTRADORES,
        'utentes/mudar-lar'        => [Perfil::ADMIN_GERAL],
        'medicamentos'             => self::TODOS,
        'medicamentos/novo'        => self::ADMINISTRADORES,
        'medicamentos/editar'      => self::ADMINISTRADORES,
        'medicamentos/desativar'   => self::ADMINISTRADORES,
        'medicamentos/reativar'    => self::ADMINISTRADORES,
        'medicamentos/importar'    => self::ADMINISTRADORES,
        'medicamentos/importacoes' => self::ADMINISTRADORES,

        'plano'        => [Perfil::TECNICO],
        'terapeuticas' => [Perfil::TECNICO],
        'tomas'        => [Perfil::TECNICO],
        'stock'        => [Perfil::TECNICO],
    ];

    /** Uma página sem regra não abre para ninguém. */
    public static function podeAbrir(Perfil $perfil, string $rota): bool
    {
        while (!isset(self::PAGINAS[$rota]) && str_contains($rota, '/')) {
            $rota = substr($rota, 0, strrpos($rota, '/'));
        }

        return in_array($perfil, self::PAGINAS[$rota] ?? [], true);
    }
}
