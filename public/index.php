<?php
// Único ponto de entrada: escolhe o controlador pela rota (?p=...).

use App\BLL\AutenticacaoBLL;
use App\BLL\Permissoes;
use App\Exception\AcessoRecusadoException;
use App\Exception\DataAccessException;
use App\Model\Enums\Perfil;
use App\Util\Sessao;
use App\Util\Vista;

require_once __DIR__ . '/../src/bootstrap.php';

$rotas = require RAIZ . '/src/rotas.php';
$rota = $_GET['p'] ?? 'inicio';

// Sem sessão iniciada só se abre o login.
if ($rota !== 'login' && !Sessao::autenticado()) {
    header('Location: index.php?p=login' . (Sessao::expirou() ? '&expirou=1' : ''));
    exit;
}

// Se a conta ou o lar foram desativados, ou a palavra-passe foi reposta, a sessão acaba logo.
$motivo = $rota === 'login' ? '' : (new AutenticacaoBLL())->motivoParaSair(Sessao::utilizador());
if ($motivo !== '') {
    Sessao::sair();
    header("Location: index.php?p=login&$motivo=1");
    exit;
}

// Quem tem uma palavra-passe temporária só pode mudá-la ou sair (RF1.03).
if (Sessao::temDeMudarPassword() && $rota !== 'conta/password' && $rota !== 'sair') {
    header('Location: index.php?p=conta/password');
    exit;
}

if (!is_string($rota) || !isset($rotas[$rota])) {
    http_response_code(404);
    echo 'Página não encontrada.';
    exit;
}

[$controlador, $metodo] = $rotas[$rota];

try {
    if ($rota !== 'login') {
        if (!Permissoes::podeAbrir(Perfil::from(Sessao::utilizador()['perfil']), $rota)) {
            throw new AcessoRecusadoException('O seu perfil não tem acesso a esta página.');
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !Sessao::tokenValido($_POST['token'] ?? '')) {
            throw new AcessoRecusadoException(
                'O formulário não foi aceite: a página esteve aberta demasiado tempo ou o ficheiro é demasiado grande.'
                . ' Volte atrás, atualize a página e tente de novo.'
            );
        }
    }
    (new $controlador())->$metodo();
} catch (AcessoRecusadoException $e) {
    http_response_code(403);
    Vista::mostrar('acesso-recusado-view', ['titulo' => 'Acesso recusado', 'mensagem' => $e->getMessage()]);
} catch (DataAccessException | PDOException $e) {
    // O detalhe fica só no registo de erros do PHP.
    error_log($e->getMessage() . ' ' . $e->getPrevious()?->getMessage());
    http_response_code(500);
    Vista::mostrar('erro-view', ['titulo' => 'Erro']);
}
