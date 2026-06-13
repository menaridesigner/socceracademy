<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use PDO;

class AlunoController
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
        $q = $this->request->input('q');
        $status_financeiro = $this->request->input('status_financeiro');

        // Query que traz o aluno e o status da última mensalidade
        $sql = "SELECT DISTINCT ON (a.id) 
                a.*, 
                m.vencimento as ultimo_vencimento,
                m.status as status_pagamento
                FROM alunos a
                LEFT JOIN mensalidades m ON a.id = m.aluno_id
                WHERE a.deleted_at IS NULL";
        
        $params = [];

        if ($q) {
            $sql .= " AND (a.nome ILIKE :q OR a.cpf LIKE :q OR a.responsavel_nome ILIKE :q)";
            $params['q'] = "%$q%";
        }

        $sql .= " ORDER BY a.id, m.vencimento DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $alunos = $stmt->fetchAll();

        // Ordenar por nome no PHP para manter o DISTINCT ON do Postgres
        usort($alunos, fn($a, $b) => strcmp($a['nome'], $b['nome']));

        $view = 'alunos/index';
        $title = 'Gestão de Alunos';
        require_once __DIR__ . '/../Views/layouts/main.php';
    }

    public function perfil($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM alunos WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute(['id' => $id]);
        $aluno = $stmt->fetch();

        if (!$aluno) {
            $this->response->redirect('/alunos');
        }

        // Histórico de pagamentos (Mensalidades e Lançamentos vinculados)
        $stmt = $this->db->prepare("SELECT * FROM lancamentos_financeiros 
                                    WHERE aluno_id = :id AND deleted_at IS NULL 
                                    ORDER BY data DESC, id DESC");
        $stmt->execute(['id' => $id]);
        $historico = $stmt->fetchAll();

        // Dados da mensalidade atual
        $stmt = $this->db->prepare("SELECT * FROM mensalidades WHERE aluno_id = :id ORDER BY vencimento DESC LIMIT 1");
        $stmt->execute(['id' => $id]);
        $ultima_mensalidade = $stmt->fetch();

        $view = 'alunos/perfil';
        $title = 'Perfil: ' . $aluno['nome'];
        require_once __DIR__ . '/../Views/layouts/main.php';
    }

    public function create()
    {
        $view = 'alunos/form';
        $title = 'Novo Aluno';
        require_once __DIR__ . '/../Views/layouts/main.php';
    }

    public function store()
    {
        $data = $_POST;
        
        // Validação básica (deveria usar a classe Validator)
        if (empty($data['nome']) || empty($data['data_nascimento'])) {
            Session::flash('error', 'Nome e data de nascimento são obrigatórios.');
            $this->response->redirect('/alunos/novo');
        }

        $sql = "INSERT INTO alunos (
            nome, data_nascimento, cpf, rg, endereco, bairro, cidade, estado, cep, telefone, email,
            responsavel_nome, responsavel_cpf, responsavel_telefone, responsavel_email, responsavel_parentesco,
            posicao, pe_dominante, tipo_sanguineo, plano_saude, alergias, observacoes_medicas, ativo
        ) VALUES (
            :nome, :data_nascimento, :cpf, :rg, :endereco, :bairro, :cidade, :estado, :cep, :telefone, :email,
            :responsavel_nome, :responsavel_cpf, :responsavel_telefone, :responsavel_email, :responsavel_parentesco,
            :posicao, :pe_dominante, :tipo_sanguineo, :plano_saude, :alergias, :observacoes_medicas, :ativo
        )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'nome' => $data['nome'],
            'data_nascimento' => $data['data_nascimento'],
            'cpf' => !empty($data['cpf']) ? $data['cpf'] : null,
            'rg' => !empty($data['rg']) ? $data['rg'] : null,
            'endereco' => $data['endereco'] ?? null,
            'bairro' => $data['bairro'] ?? null,
            'cidade' => $data['cidade'] ?? null,
            'estado' => $data['estado'] ?? null,
            'cep' => $data['cep'] ?? null,
            'telefone' => $data['telefone'] ?? null,
            'email' => !empty($data['email']) ? $data['email'] : null,
            'responsavel_nome' => $data['responsavel_nome'] ?? null,
            'responsavel_cpf' => !empty($data['responsavel_cpf']) ? $data['responsavel_cpf'] : null,
            'responsavel_telefone' => $data['responsavel_telefone'] ?? null,
            'responsavel_email' => !empty($data['responsavel_email']) ? $data['responsavel_email'] : null,
            'responsavel_parentesco' => !empty($data['responsavel_parentesco']) ? $data['responsavel_parentesco'] : null,
            'posicao' => !empty($data['posicao']) ? $data['posicao'] : null,
            'pe_dominante' => !empty($data['pe_dominante']) ? $data['pe_dominante'] : null,
            'tipo_sanguineo' => !empty($data['tipo_sanguineo']) ? $data['tipo_sanguineo'] : null,
            'plano_saude' => $data['plano_saude'] ?? null,
            'alergias' => $data['alergias'] ?? null,
            'observacoes_medicas' => $data['observacoes_medicas'] ?? null,
            'ativo' => isset($data['ativo']) ? 'true' : 'false'
        ]);

        \App\Core\Logger::log('Criou aluno: ' . $data['nome'], 'alunos');

        Session::flash('success', 'Aluno cadastrado com sucesso!');
        $this->response->redirect('/alunos');
    }

    public function edit($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM alunos WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute(['id' => $id]);
        $aluno = $stmt->fetch();

        if (!$aluno) {
            $this->response->redirect('/alunos');
        }

        $view = 'alunos/form';
        $title = 'Editar Aluno';
        require_once __DIR__ . '/../Views/layouts/main.php';
    }

    public function update($id)
    {
        $data = $_POST;

        $sql = "UPDATE alunos SET 
            nome = :nome, data_nascimento = :data_nascimento, cpf = :cpf, rg = :rg, 
            endereco = :endereco, bairro = :bairro, cidade = :cidade, estado = :estado, cep = :cep, 
            telefone = :telefone, email = :email, responsavel_nome = :responsavel_nome, 
            responsavel_cpf = :responsavel_cpf, responsavel_telefone = :responsavel_telefone, 
            responsavel_email = :responsavel_email, responsavel_parentesco = :responsavel_parentesco,
            posicao = :posicao, pe_dominante = :pe_dominante, tipo_sanguineo = :tipo_sanguineo, 
            plano_saude = :plano_saude, alergias = :alergias, observacoes_medicas = :observacoes_medicas, 
            ativo = :ativo, updated_at = NOW()
            WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'nome' => $data['nome'],
            'data_nascimento' => $data['data_nascimento'],
            'cpf' => !empty($data['cpf']) ? $data['cpf'] : null,
            'rg' => !empty($data['rg']) ? $data['rg'] : null,
            'endereco' => $data['endereco'] ?? null,
            'bairro' => $data['bairro'] ?? null,
            'cidade' => $data['cidade'] ?? null,
            'estado' => $data['estado'] ?? null,
            'cep' => $data['cep'] ?? null,
            'telefone' => $data['telefone'] ?? null,
            'email' => !empty($data['email']) ? $data['email'] : null,
            'responsavel_nome' => $data['responsavel_nome'] ?? null,
            'responsavel_cpf' => !empty($data['responsavel_cpf']) ? $data['responsavel_cpf'] : null,
            'responsavel_telefone' => $data['responsavel_telefone'] ?? null,
            'responsavel_email' => !empty($data['responsavel_email']) ? $data['responsavel_email'] : null,
            'responsavel_parentesco' => !empty($data['responsavel_parentesco']) ? $data['responsavel_parentesco'] : null,
            'posicao' => !empty($data['posicao']) ? $data['posicao'] : null,
            'pe_dominante' => !empty($data['pe_dominante']) ? $data['pe_dominante'] : null,
            'tipo_sanguineo' => !empty($data['tipo_sanguineo']) ? $data['tipo_sanguineo'] : null,
            'plano_saude' => $data['plano_saude'] ?? null,
            'alergias' => $data['alergias'] ?? null,
            'observacoes_medicas' => $data['observacoes_medicas'] ?? null,
            'ativo' => isset($data['ativo']) ? 'true' : 'false'
        ]);

        Session::flash('success', 'Aluno atualizado com sucesso!');
        $this->response->redirect('/alunos');
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("UPDATE alunos SET deleted_at = NOW() WHERE id = :id");
        $stmt->execute(['id' => $id]);

        Session::flash('success', 'Aluno removido com sucesso!');
        $this->response->redirect('/alunos');
    }

    public function toggleStatus($id)
    {
        $novoStatus = $this->request->input('ativo');
        
        $stmt = $this->db->prepare("UPDATE alunos SET ativo = :ativo WHERE id = :id");
        $stmt->execute(['id' => $id, 'ativo' => $novoStatus === 'true' ? 'true' : 'false']);

        return $this->response->json(['success' => true]);
    }

    public function matriculaView($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM alunos WHERE id = :id AND deleted_at IS NULL");
        $stmt->execute(['id' => $id]);
        $aluno = $stmt->fetch();

        if (!$aluno) {
            $this->response->redirect('/alunos');
        }

        // Turmas disponíveis (que o aluno ainda não está matriculado e que têm vagas)
        $sql = "SELECT t.*, c.nome as categoria_nome,
                (SELECT COUNT(*) FROM matriculas m WHERE m.turma_id = t.id AND m.status = 'ativa') as matriculados
                FROM turmas t
                JOIN categorias c ON t.categoria_id = c.id
                WHERE t.deleted_at IS NULL AND t.ativa = TRUE
                AND t.id NOT IN (SELECT turma_id FROM matriculas WHERE aluno_id = :aluno_id AND status = 'ativa')";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['aluno_id' => $id]);
        $turmas = $stmt->fetchAll();

        // Matrículas atuais
        $sql = "SELECT m.*, t.nome as turma_nome FROM matriculas m 
                JOIN turmas t ON m.turma_id = t.id 
                WHERE m.aluno_id = :aluno_id AND m.status = 'ativa'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['aluno_id' => $id]);
        $matriculas = $stmt->fetchAll();

        $view = 'alunos/matricula';
        $title = 'Matrícula - ' . $aluno['nome'];
        require_once __DIR__ . '/../Views/layouts/main.php';
    }

    public function matricular($id)
    {
        $turma_id = $this->request->input('turma_id');
        $data_inicio = $this->request->input('data_inicio') ?: date('Y-m-d');
        
        // RN-04: Máximo 2 turmas ativas
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM matriculas WHERE aluno_id = :aluno_id AND status = 'ativa'");
        $stmt->execute(['aluno_id' => $id]);
        if ($stmt->fetchColumn() >= 2) {
            Session::flash('error', 'O aluno já atingiu o limite de 2 turmas ativas.');
            $this->response->redirect("/alunos/matricula/$id");
        }

        // Verificar vagas
        $stmt = $this->db->prepare("SELECT vagas_total, mensalidade, 
                (SELECT COUNT(*) FROM matriculas WHERE turma_id = :turma_id AND status = 'ativa') as ocupadas 
                FROM turmas WHERE id = :turma_id");
        $stmt->execute(['turma_id' => $turma_id]);
        $turma = $stmt->fetch();

        if ($turma['ocupadas'] >= $turma['vagas_total']) {
            Session::flash('error', 'Esta turma não possui vagas disponíveis.');
            $this->response->redirect("/alunos/matricula/$id");
        }

        try {
            $this->db->beginTransaction();

            // Criar matrícula
            $stmt = $this->db->prepare("INSERT INTO matriculas (aluno_id, turma_id, data_inicio, status) VALUES (:aluno_id, :turma_id, :data_inicio, 'ativa') RETURNING id");
            $stmt->execute([
                'aluno_id' => $id,
                'turma_id' => $turma_id,
                'data_inicio' => $data_inicio
            ]);
            $matricula_id = $stmt->fetchColumn();

            // Gerar 12 mensalidades
            $dia_vencimento = 10; // Idealmente buscar das configuracoes
            $stmt_config = $this->db->query("SELECT valor FROM configuracoes WHERE chave = 'dia_vencimento'");
            $res_config = $stmt_config->fetch();
            if ($res_config) $dia_vencimento = (int)$res_config['valor'];

            $data_venc = new \DateTime($data_inicio);
            $data_venc->setDate($data_venc->format('Y'), $data_venc->format('m'), $dia_vencimento);
            
            // Se hoje já passou do dia de vencimento, começa no próximo mês
            if ($data_venc < new \DateTime($data_inicio)) {
                $data_venc->modify('+1 month');
            }

            $stmt_mensalidade = $this->db->prepare("INSERT INTO mensalidades (matricula_id, competencia, vencimento, valor, status) VALUES (:matricula_id, :competencia, :vencimento, :valor, 'pendente')");

            for ($i = 0; $i < 12; $i++) {
                $stmt_mensalidade->execute([
                    'matricula_id' => $matricula_id,
                    'competencia' => $data_venc->format('Y-m'),
                    'vencimento' => $data_venc->format('Y-m-d'),
                    'valor' => $turma['mensalidade']
                ]);
                $data_venc->modify('+1 month');
            }

            $this->db->commit();
            Session::flash('success', 'Matrícula realizada e mensalidades geradas!');
        } catch (\Exception $e) {
            $this->db->rollBack();
            Session::flash('error', 'Erro ao matricular: ' . $e->getMessage());
        }

        $this->response->redirect("/alunos/matricula/$id");
    }
}
