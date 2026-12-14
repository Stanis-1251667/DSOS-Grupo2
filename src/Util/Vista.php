<?php

declare(strict_types=1);

namespace App\Util;

/**
 * Mostra um ecrã de views/ dentro do layout comum.
 * Ex.: Vista::mostrar('stock/ver-stock-view', ['titulo' => 'Stock', 'linhas' => $linhas]);
 */
final class Vista
{
    public static function mostrar(string $vista, array $dados = []): void
    {
        $ficheiro = RAIZ . '/views/' . $vista . '.php';
        if (!is_file($ficheiro)) {
            throw new \RuntimeException("Ecrã não encontrado: $vista");
        }
        extract($dados, EXTR_SKIP);
        ob_start();
        require $ficheiro;
        $conteudo = ob_get_clean();
        require RAIZ . '/views/layout.php';
    }

    /** Escapa texto para HTML. Usar sempre que se mostra um valor: <?= Vista::e($nome) ?> */
    public static function e(mixed $valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
}
