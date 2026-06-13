<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Response;

class DashboardController
{
    private $db;
    private $response;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->response = new Response();
        
        if (!Auth::check()) {
            $this->response->redirect('/login');
        }
    }

    public function index()
    {
        $view = 'dashboard/index';
        $title = 'Dashboard';
        require_once __DIR__ . '/../Views/layouts/main.php';
    }

    public function getKpis()
    {
        $data = [];
        $currentMonth = date('Y-m');

        // Valor Total (Soma de todas as receitas)
        $stmt = $this->db->query("SELECT SUM(valor) FROM lancamentos_financeiros WHERE tipo = 'receita' AND deleted_at IS NULL");
        $data['valor_total'] = (float)$stmt->fetchColumn();

        // Valor Mês (Receitas do mês atual)
        $stmt = $this->db->prepare("SELECT SUM(valor) FROM lancamentos_financeiros WHERE tipo = 'receita' AND TO_CHAR(data, 'YYYY-MM') = :comp AND deleted_at IS NULL");
        $stmt->execute(['comp' => $currentMonth]);
        $data['valor_mes'] = (float)$stmt->fetchColumn();

        // Total Despesas
        $stmt = $this->db->query("SELECT SUM(valor) FROM lancamentos_financeiros WHERE tipo = 'despesa' AND deleted_at IS NULL");
        $data['total_despesas'] = (float)$stmt->fetchColumn();

        // Despesas Mês
        $stmt = $this->db->prepare("SELECT SUM(valor) FROM lancamentos_financeiros WHERE tipo = 'despesa' AND TO_CHAR(data, 'YYYY-MM') = :comp AND deleted_at IS NULL");
        $stmt->execute(['comp' => $currentMonth]);
        $data['despesas_mes'] = (float)$stmt->fetchColumn();

        // Saldo Total (Entradas - Saídas)
        $stmt = $this->db->query("SELECT SUM(CASE WHEN tipo = 'receita' THEN valor ELSE -valor END) FROM lancamentos_financeiros WHERE deleted_at IS NULL");
        $data['saldo_total'] = (float)$stmt->fetchColumn();

        // Saldo do Mês (Entradas - Saídas do mês)
        $stmt = $this->db->prepare("SELECT SUM(CASE WHEN tipo = 'receita' THEN valor ELSE -valor END) FROM lancamentos_financeiros WHERE TO_CHAR(data, 'YYYY-MM') = :comp AND deleted_at IS NULL");
        $stmt->execute(['comp' => $currentMonth]);
        $data['saldo_mes'] = (float)$stmt->fetchColumn();

        // Total de Alunos
        $stmt = $this->db->query("SELECT COUNT(*) FROM alunos WHERE deleted_at IS NULL");
        $data['total_alunos'] = $stmt->fetchColumn();

        // Alunos Ativos (Status cadastral)
        $stmt = $this->db->query("SELECT COUNT(*) FROM alunos WHERE ativo = TRUE AND deleted_at IS NULL");
        $data['alunos_ativos'] = $stmt->fetchColumn();

        // Alunos Inativos
        $stmt = $this->db->query("SELECT COUNT(*) FROM alunos WHERE ativo = FALSE AND deleted_at IS NULL");
        $data['alunos_inativos'] = $stmt->fetchColumn();

        // Alunos Atrasados
        $stmt = $this->db->query("SELECT COUNT(*) FROM alunos a
            LEFT JOIN (
                SELECT DISTINCT ON (aluno_id) aluno_id, vencimento, status
                FROM mensalidades 
                ORDER BY aluno_id, vencimento DESC
            ) as ultimas ON a.id = ultimas.aluno_id
            WHERE a.deleted_at IS NULL
              AND (ultimas.status IS NULL OR (ultimas.status != 'pago' AND ultimas.vencimento < CURRENT_DATE))");
        $data['alunos_atrasados'] = $stmt->fetchColumn();

        // Últimos Alunos Cadastrados
        $stmt = $this->db->query("SELECT id, nome, created_at FROM alunos WHERE deleted_at IS NULL ORDER BY created_at DESC LIMIT 5");
        $data['ultimos_alunos'] = $stmt->fetchAll();

        // Últimas Atualizações (Financeiro)
        $stmt = $this->db->query("SELECT l.*, a.nome as aluno_nome FROM lancamentos_financeiros l 
                                  LEFT JOIN alunos a ON l.aluno_id = a.id 
                                  WHERE l.deleted_at IS NULL 
                                  ORDER BY l.data DESC, l.id DESC LIMIT 10");
        $data['recent_transactions'] = $stmt->fetchAll();

        return $this->response->json(['success' => true, 'data' => $data]);
    }
}
