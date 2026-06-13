<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use PDO;

class AuthController
{
    private $db;
    private $request;
    private $response;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->request = new Request();
        $this->response = new Response();
    }

    public function loginView()
    {
        if (Auth::check()) {
            $this->response->redirect('/dashboard');
        }
        
        // Gerar CSRF token se não existir
        if (!Session::get('csrf_token')) {
            Session::set('csrf_token', bin2hex(random_bytes(32)));
        }

        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function login()
    {
        $email = $this->request->input('email');
        $senha = $_POST['senha'] ?? ''; // password_input filters special chars, but senha shouldn't be filtered like that
        $csrfToken = $this->request->input('csrf_token');

        if ($csrfToken !== Session::get('csrf_token')) {
            Session::flash('error', 'Token CSRF inválido.');
            $this->response->redirect('/login');
        }

        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email AND deleted_at IS NULL");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($senha, $user['senha'])) {
            if (!$user['ativo']) {
                Session::flash('error', 'Usuário inativo.');
                $this->response->redirect('/login');
            }

            Auth::login($user);
            
            // Atualizar último acesso
            $stmt = $this->db->prepare("UPDATE usuarios SET ultimo_acesso = NOW() WHERE id = :id");
            $stmt->execute(['id' => $user['id']]);

            $this->response->redirect('/dashboard');
        } else {
            Session::flash('error', 'E-mail ou senha inválidos.');
            $this->response->redirect('/login');
        }
    }

    public function logout()
    {
        Auth::logout();
        $this->response->redirect('/login');
    }
}
