<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Core\Router;

// Carregar variáveis de ambiente (opcional)
if (file_exists(__DIR__ . '/../.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->load();
}

// Iniciar sessão
session_start();

// Configuração básica do Router
$router = new Router();

// Rotas de Autenticação
$router->add('GET', '/login', [App\Controllers\AuthController::class, 'loginView']);
$router->add('POST', '/login', [App\Controllers\AuthController::class, 'login']);
$router->add('GET', '/logout', [App\Controllers\AuthController::class, 'logout']);

// Dashboard
$router->add('GET', '/dashboard', [App\Controllers\DashboardController::class, 'index']);

// Alunos
$router->add('GET', '/alunos', [App\Controllers\AlunoController::class, 'index']);
$router->add('GET', '/alunos/novo', [App\Controllers\AlunoController::class, 'create']);
$router->add('POST', '/alunos/novo', [App\Controllers\AlunoController::class, 'store']);
$router->add('GET', '/alunos/editar/{id}', [App\Controllers\AlunoController::class, 'edit']);
$router->add('POST', '/alunos/editar/{id}', [App\Controllers\AlunoController::class, 'update']);
$router->add('POST', '/alunos/excluir/{id}', [App\Controllers\AlunoController::class, 'delete']);
$router->add('GET', '/alunos/perfil/{id}', [App\Controllers\AlunoController::class, 'perfil']);

// Financeiro
$router->add('GET', '/financeiro', [App\Controllers\FinanceiroController::class, 'index']);
$router->add('POST', '/financeiro/novo', [App\Controllers\FinanceiroController::class, 'store']);
$router->add('POST', '/financeiro/excluir/{id}', [App\Controllers\FinanceiroController::class, 'delete']);

// Usuários
$router->add('GET', '/usuarios', [App\Controllers\UserController::class, 'index']);
$router->add('POST', '/usuarios/novo', [App\Controllers\UserController::class, 'store']);
$router->add('POST', '/usuarios/editar/{id}', [App\Controllers\UserController::class, 'update']);
$router->add('POST', '/usuarios/excluir/{id}', [App\Controllers\UserController::class, 'delete']);

// API
$router->add('GET', '/api/dashboard/kpis', [App\Controllers\DashboardController::class, 'getKpis']);
$router->add('POST', '/api/mensalidades/{id}/pagar', [App\Controllers\MensalidadeController::class, 'pagar']);
$router->add('POST', '/api/alunos/{id}/toggle', [App\Controllers\AlunoController::class, 'toggleStatus']);
$router->add('POST', '/api/usuarios/{id}/toggle', [App\Controllers\UserController::class, 'toggleStatus']);

// Exemplo de rota inicial
$router->add('GET', '/', function() {
    (new App\Core\Response())->redirect('/login');
});

// Despachar a rota
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

$router->dispatch($method, $uri);
