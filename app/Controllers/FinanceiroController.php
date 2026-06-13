<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use PDO;

class FinanceiroController
{
    private $db;
    private $request;
    private $response;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->request = new Request();
        $this->response = new Response();

        if (!Auth::check()) {
            $this->response->redirect('/login');
        }
    }

    public function index()
    {
        $data_inicio = $this->request->input('data_inicio');
        $data_fim = $this->request->input('data_fim');
        $tipo = $this->request->input('tipo');

        $sql = "SELECT l.*, a.nome as aluno_nome FROM lancamentos_financeiros l
                LEFT JOIN alunos a ON l.aluno_id = a.id
                WHERE l.deleted_at IS NULL";
        
        $params = [];

        if ($data_inicio && $data_fim) {
            $sql .= " AND l.data BETWEEN :inicio AND :fim";
            $params['inicio'] = $data_inicio;
            $params['fim'] = $data_fim;
        }

        if ($tipo) {
            $sql .= " AND l.tipo = :tipo";
            $params['tipo'] = $tipo;
        }

        $sql .= " ORDER BY l.data DESC, l.id DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $lancamentos = $stmt->fetchAll();

        // Calcular saldo anterior (se houver filtro de data)
        $saldo_anterior = 0;
        if ($data_inicio) {
            $stmt = $this->db->prepare("SELECT 
                SUM(CASE WHEN tipo = 'receita' THEN valor ELSE -valor END) as saldo
                FROM lancamentos_financeiros WHERE data < :inicio AND deleted_at IS NULL");
            $stmt->execute(['inicio' => $data_inicio]);
            $saldo_anterior = $stmt->fetchColumn() ?: 0;
        }

        // Buscar alunos para o dropdown
        $stmt = $this->db->query("SELECT id, nome FROM alunos WHERE ativo = TRUE AND deleted_at IS NULL ORDER BY nome ASC");
        $alunos = $stmt->fetchAll();

        $view = 'financeiro/index';
        $title = 'Fluxo de Caixa';
        require_once __DIR__ . '/../Views/layouts/main.php';
    }

    public function store()
    {
        $data = $_POST;

        $sql = "INSERT INTO lancamentos_financeiros (tipo, categoria, descricao, valor, data, forma_pagamento, usuario_id, observacao, aluno_id)
                VALUES (:tipo, :categoria, :descricao, :valor, :data, :forma_pagamento, :usuario_id, :observacao, :aluno_id)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'tipo' => $data['tipo'],
            'categoria' => $data['categoria'],
            'descricao' => $data['descricao'],
            'valor' => str_replace(',', '.', $data['valor']),
            'data' => $data['data'], // Data já vem no formato Y-m-d do input type="date"
            'forma_pagamento' => $data['forma_pagamento'] ?: null,
            'usuario_id' => Auth::user()['id'],
            'observacao' => $data['observacao'] ?? null,
            'aluno_id' => ($data['categoria'] === 'Mensalidade' && !empty($data['aluno_id'])) ? $data['aluno_id'] : null
        ]);

        // Sincronização com a tabela de Mensalidades
        if ($data['categoria'] === 'Mensalidade' && !empty($data['aluno_id'])) {
            $aluno_id = $data['aluno_id'];
            // Usamos a data enviada pelo usuário
            $data_pagamento = new \DateTime($data['data']);
            $proximo_vencimento = clone $data_pagamento;
            $proximo_vencimento->modify('+30 days');

            // Atualiza ou insere o status da mensalidade do aluno
            // Usamos a lógica de que a última mensalidade paga define o próximo vencimento
            $stmt = $this->db->prepare("INSERT INTO mensalidades (aluno_id, competencia, vencimento, valor, valor_pago, status, updated_at)
                VALUES (:aluno_id, :competencia, :vencimento, :valor, :valor_pago, 'pago', NOW())
                ON CONFLICT (matricula_id, competencia) DO UPDATE 
                SET vencimento = EXCLUDED.vencimento, status = 'pago', valor_pago = EXCLUDED.valor_pago");
            
            // Como removemos matricula_id, precisamos de uma nova restrição ou mudar a lógica do INSERT
            // Vou simplificar e apenas inserir o registro do pagamento vinculado ao aluno.
            $stmt = $this->db->prepare("INSERT INTO mensalidades (aluno_id, competencia, vencimento, valor, valor_pago, status, updated_at)
                VALUES (:aluno_id, :competencia, :vencimento, :valor, :valor_pago, 'pago', NOW())");
            
            $stmt->execute([
                'aluno_id' => $aluno_id,
                'competencia' => $data_pagamento->format('Y-m'),
                'vencimento' => $proximo_vencimento->format('Y-m-d'),
                'valor' => str_replace(',', '.', $data['valor']),
                'valor_pago' => str_replace(',', '.', $data['valor'])
            ]);
        }

        Session::flash('success', 'Lançamento realizado com sucesso!');
        $this->response->redirect('/financeiro');
    }

    public function delete($id)
    {
        if (!Auth::hasRole('admin')) {
            Session::flash('error', 'Apenas administradores podem excluir lançamentos.');
            $this->response->redirect('/financeiro');
        }

        $stmt = $this->db->prepare("UPDATE lancamentos_financeiros SET deleted_at = NOW() WHERE id = :id");
        $stmt->execute(['id' => $id]);

        Session::flash('success', 'Lançamento removido.');
        $this->response->redirect('/financeiro');
    }
}
