<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

require_once __DIR__ . '/app/Patterns/FiltroStrategy.php';

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\TarefaController;

$route = $_GET['route'] ?? 'login';

switch ($route) {

    case 'login':
        (new AuthController())->exibirTelaAuth();
        break;
    case 'auth/registrar':
        (new AuthController())->registrar();
        break;
    case 'auth/login':
        (new AuthController())->login();
        break;
    case 'logout':
        (new AuthController())->logout();
        break;
    case 'dashboard':
        (new DashboardController())->index();
        break;
    case 'tarefas':
        (new TarefaController())->index();
        break;
    case 'tarefas/criar':
        (new TarefaController())->criar();
        break;
    case 'tarefas/salvar':
        (new TarefaController())->salvar();
        break;
    case 'tarefas/editar':
        (new TarefaController())->editar();
        break;
    case 'tarefas/atualizar':
        (new TarefaController())->atualizar();
        break;
    case 'tarefas/concluir':
        (new TarefaController())->concluir();
        break;
    case 'tarefas/excluir':
        (new TarefaController())->excluir();
        break;

    default:
        header('Location: index.php?route=login');
        exit;
}