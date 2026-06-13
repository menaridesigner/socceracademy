<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use PDO;

class UserController
{
    private $db;
    private $request;
    private $response;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->request = new Request();
        $this->response = new Response();

        if (!Auth::check() || !Auth::hasRole('admin')) {
            Session::flash('error', 'Acesso negado.');
            $this->response->redirect('/dashboard');
        }
    }

    public function index()
    {
        $stmt = $this->db->query("SELECT * FROM usuarios WHERE deleted_at IS NULL ORDER BY nome ASC");
        $usuarios = $stmt->fetchAll();

        $view = 'usuarios/index';
        $title = 'Gestão de Usuários';
        require_once __DIR__ . '/../Views/layouts/main.php';
    }

    public function store()
    {
        $data = $_POST;

        if (empty($data['nome']) || empty($data['email']) || empty($data['senha'])) {
            Session::flash('error', 'Todos os campos são obrigatórios.');
            $this->response->redirect('/usuarios');
        }

        $senha_hash = password_hash($data['senha'], PASSWORD_BCRYPT, ['cost' => 12]);

        $sql = "INSERT INTO usuarios (nome, email, senha, perfil, ativo) VALUES (:nome, :email, :senha, 'colaborador', TRUE)";
        $stmt = $this->db->prepare($sql);
        
        try {
            $stmt->execute([
                'nome'  => $data['nome'],
                'email' => $data['email'],
                'senha' => $senha_hash
            ]);
            Session::flash('success', 'Usuário cadastrado com sucesso!');
        } catch (\Exception $e) {
            Session::flash('error', 'Erro ao cadastrar: ' . $e->getMessage());
        }

        $this->response->redirect('/usuarios');
    }

    public function update($id)
    {
        $data = $_POST;
        
        // Bloquear edição do admin principal (id 1)
        if ($id == 1) {
            Session::flash('error', 'O administrador principal não pode ser editado.');
            $this->response->redirect('/usuarios');
        }

        $params = [
            'id'    => $id,
            'nome'  => $data['nome'],
            'email' => $data['email']
        ];

        $sql = "UPDATE usuarios SET nome = :nome, email = :email";
        
        if (!empty($data['senha'])) {
            $sql .= ", senha = :senha";
            $params['senha'] = password_hash($data['senha'], PASSWORD_BCRYPT, ['cost' => 12]);
        }

        $sql .= " WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        Session::flash('success', 'Usuário atualizado!');
        $this->response->redirect('/usuarios');
    }

    public function toggleStatus($id)
    {
        if ($id == 1) return $this->response->json(['success' => false, 'message' => 'Admin não pode ser desativado.']);

        $stmt = $this->db->prepare("UPDATE usuarios SET ativo = NOT ativo WHERE id = :id");
        $stmt->execute(['id' => $id]);

        return $this->response->json(['success' => true]);
    }

    public function delete($id)
    {
        if ($id == 1) {
            Session::flash('error', 'O administrador principal não pode ser removido.');
            $this->response->redirect('/usuarios');
        }

        $stmt = $this->db->prepare("UPDATE usuarios SET deleted_at = NOW() WHERE id = :id");
        $stmt->execute(['id' => $id]);

        Session::flash('success', 'Usuário removido.');
        $this->response->redirect('/usuarios');
    }
}
