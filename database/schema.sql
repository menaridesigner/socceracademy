-- ============================================================
-- SCHEMA: socceracademy
-- PostgreSQL 16+
-- ============================================================

-- ENUMs
CREATE TYPE perfil_usuario    AS ENUM ('admin','secretaria','professor','financeiro');
CREATE TYPE status_matricula  AS ENUM ('ativa','inativa','trancada','cancelada');
CREATE TYPE status_mensalidade AS ENUM ('pendente','pago','vencido','cancelado');
CREATE TYPE tipo_lancamento   AS ENUM ('receita','despesa');
CREATE TYPE forma_pagamento   AS ENUM ('dinheiro','pix','cartao_credito','cartao_debito','boleto','transferencia','outros');
CREATE TYPE parentesco        AS ENUM ('pai','mae','avo','avo_paterno','tio','outro');
CREATE TYPE posicao_campo     AS ENUM ('goleiro','zagueiro','lateral','volante','meia','atacante');
CREATE TYPE pe_dominante      AS ENUM ('direito','esquerdo','ambidestro');
CREATE TYPE tipo_sanguineo    AS ENUM ('A+','A-','B+','B-','AB+','AB-','O+','O-');

-- Tabela: usuarios
CREATE TABLE usuarios (
    id            SERIAL PRIMARY KEY,
    nome          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    senha         VARCHAR(255) NOT NULL,                   -- bcrypt
    perfil        perfil_usuario NOT NULL DEFAULT 'secretaria',
    ativo         BOOLEAN NOT NULL DEFAULT TRUE,
    foto          VARCHAR(255),
    ultimo_acesso TIMESTAMPTZ,
    deleted_at    TIMESTAMPTZ,
    created_at    TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at    TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
CREATE INDEX idx_usuarios_email ON usuarios(email);

-- Tabela: categorias
CREATE TABLE categorias (
    id         SERIAL PRIMARY KEY,
    nome       VARCHAR(50) NOT NULL,
    idade_min  SMALLINT,
    idade_max  SMALLINT,
    descricao  TEXT,
    ativo      BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

-- Tabela: turmas
CREATE TABLE turmas (
    id           SERIAL PRIMARY KEY,
    nome         VARCHAR(80) NOT NULL,
    categoria_id INTEGER NOT NULL REFERENCES categorias(id),
    professor_id INTEGER REFERENCES usuarios(id) ON DELETE SET NULL,
    vagas_total  SMALLINT NOT NULL DEFAULT 20,
    local        VARCHAR(100),
    -- JSONB: [{"dia":"Segunda","inicio":"08:00","fim":"09:30"}]
    horarios     JSONB,
    mensalidade  NUMERIC(10,2) NOT NULL DEFAULT 0.00,
    ativa        BOOLEAN DEFAULT TRUE,
    deleted_at   TIMESTAMPTZ,
    created_at   TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at   TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
CREATE INDEX idx_turmas_categoria ON turmas(categoria_id);
CREATE INDEX idx_turmas_horarios  ON turmas USING GIN(horarios);

-- Tabela: alunos
CREATE TABLE alunos (
    id                      SERIAL PRIMARY KEY,
    nome                    VARCHAR(100) NOT NULL,
    data_nascimento         DATE NOT NULL,
    cpf                     VARCHAR(14) UNIQUE,
    rg                      VARCHAR(20),
    foto                    VARCHAR(255),
    endereco                VARCHAR(200),
    bairro                  VARCHAR(80),
    cidade                  VARCHAR(80),
    estado                  CHAR(2),
    cep                     VARCHAR(9),
    telefone                VARCHAR(20),
    email                   VARCHAR(150),
    -- Responsável
    responsavel_nome        VARCHAR(100),
    responsavel_cpf         VARCHAR(14),
    responsavel_telefone    VARCHAR(20),
    responsavel_email       VARCHAR(150),
    responsavel_parentesco  parentesco,
    -- Informações esportivas
    posicao                 posicao_campo,
    pe_dominante            pe_dominante,
    -- Saúde
    tipo_sanguineo          tipo_sanguineo,
    plano_saude             VARCHAR(80),
    alergias                TEXT,
    observacoes_medicas     TEXT,
    -- Controle
    ativo                   BOOLEAN DEFAULT TRUE,
    data_cadastro           DATE NOT NULL DEFAULT CURRENT_DATE,
    deleted_at              TIMESTAMPTZ,
    created_at              TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at              TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
CREATE INDEX idx_alunos_nome ON alunos(nome);
CREATE INDEX idx_alunos_cpf  ON alunos(cpf);

-- Tabela: matriculas
CREATE TABLE matriculas (
    id          SERIAL PRIMARY KEY,
    aluno_id    INTEGER NOT NULL REFERENCES alunos(id) ON DELETE CASCADE,
    turma_id    INTEGER NOT NULL REFERENCES turmas(id),
    data_inicio DATE NOT NULL,
    data_fim    DATE,
    status      status_matricula DEFAULT 'ativa',
    desconto    NUMERIC(5,2) DEFAULT 0.00,               -- percentual
    observacoes TEXT,
    created_at  TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at  TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    -- Garante no máximo uma matrícula ativa por aluno/turma
    CONSTRAINT uq_aluno_turma_ativa UNIQUE (aluno_id, turma_id, status)
);
CREATE INDEX idx_matriculas_aluno ON matriculas(aluno_id);
CREATE INDEX idx_matriculas_turma ON matriculas(turma_id);

-- Tabela: mensalidades
CREATE TABLE mensalidades (
    id           SERIAL PRIMARY KEY,
    matricula_id INTEGER NOT NULL REFERENCES matriculas(id),
    competencia  CHAR(7) NOT NULL,                        -- "2025-06"
    vencimento   DATE NOT NULL,
    valor        NUMERIC(10,2) NOT NULL,
    desconto     NUMERIC(10,2) DEFAULT 0.00,
    multa        NUMERIC(10,2) DEFAULT 0.00,
    juros        NUMERIC(10,2) DEFAULT 0.00,
    valor_pago   NUMERIC(10,2),
    status       status_mensalidade DEFAULT 'pendente',
    created_at   TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at   TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT uq_matricula_competencia UNIQUE (matricula_id, competencia)
);
CREATE INDEX idx_mensalidades_status     ON mensalidades(status);
CREATE INDEX idx_mensalidades_vencimento ON mensalidades(vencimento);
CREATE INDEX idx_mensalidades_matricula  ON mensalidades(matricula_id);

-- Tabela: pagamentos
CREATE TABLE pagamentos (
    id              SERIAL PRIMARY KEY,
    mensalidade_id  INTEGER NOT NULL REFERENCES mensalidades(id),
    usuario_id      INTEGER NOT NULL REFERENCES usuarios(id),
    data_pagamento  DATE NOT NULL,
    valor_pago      NUMERIC(10,2) NOT NULL,
    forma_pagamento forma_pagamento NOT NULL,
    comprovante     VARCHAR(255),
    observacao      TEXT,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
CREATE INDEX idx_pagamentos_mensalidade ON pagamentos(mensalidade_id);

-- Tabela: lancamentos_financeiros
CREATE TABLE lancamentos_financeiros (
    id              SERIAL PRIMARY KEY,
    tipo            tipo_lancamento NOT NULL,
    categoria       VARCHAR(80) NOT NULL,
    descricao       VARCHAR(200) NOT NULL,
    valor           NUMERIC(10,2) NOT NULL,
    data            DATE NOT NULL,
    forma_pagamento forma_pagamento,
    comprovante     VARCHAR(255),
    aluno_id        INTEGER REFERENCES alunos(id) ON DELETE SET NULL,
    usuario_id      INTEGER NOT NULL REFERENCES usuarios(id),
    observacao      TEXT,
    deleted_at      TIMESTAMPTZ,
    created_at      TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
CREATE INDEX idx_lancamentos_data ON lancamentos_financeiros(data);
CREATE INDEX idx_lancamentos_tipo ON lancamentos_financeiros(tipo);

-- Tabela: audit_log
CREATE TABLE audit_log (
    id         BIGSERIAL PRIMARY KEY,
    usuario_id INTEGER REFERENCES usuarios(id) ON DELETE SET NULL,
    acao       VARCHAR(100) NOT NULL,
    tabela     VARCHAR(60),
    registro_id INTEGER,
    ip         INET NOT NULL,
    user_agent TEXT,
    payload    JSONB,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
CREATE INDEX idx_audit_usuario ON audit_log(usuario_id);
CREATE INDEX idx_audit_created ON audit_log(created_at);

-- Tabela: configuracoes
CREATE TABLE configuracoes (
    chave  VARCHAR(80) PRIMARY KEY,
    valor  TEXT,
    grupo  VARCHAR(40) DEFAULT 'geral'
);

INSERT INTO configuracoes VALUES
('escola_nome',      'Escolinha de Futebol', 'geral'),
('escola_cnpj',      '',                     'geral'),
('escola_telefone',  '',                     'geral'),
('escola_email',     '',                     'geral'),
('escola_logo',      '',                     'geral'),
('dia_vencimento',   '10',                   'financeiro'),
('multa_percentual', '2.00',                 'financeiro'),
('juros_dia',        '0.033',                'financeiro');

-- Função reutilizável para atualizar updated_at
CREATE OR REPLACE FUNCTION fn_set_updated_at()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = NOW();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- Aplicar nas tabelas com updated_at
CREATE TRIGGER trg_usuarios_updated_at
    BEFORE UPDATE ON usuarios
    FOR EACH ROW EXECUTE FUNCTION fn_set_updated_at();

CREATE TRIGGER trg_turmas_updated_at
    BEFORE UPDATE ON turmas
    FOR EACH ROW EXECUTE FUNCTION fn_set_updated_at();

CREATE TRIGGER trg_alunos_updated_at
    BEFORE UPDATE ON alunos
    FOR EACH ROW EXECUTE FUNCTION fn_set_updated_at();

CREATE TRIGGER trg_matriculas_updated_at
    BEFORE UPDATE ON matriculas
    FOR EACH ROW EXECUTE FUNCTION fn_set_updated_at();

CREATE TRIGGER trg_mensalidades_updated_at
    BEFORE UPDATE ON mensalidades
    FOR EACH ROW EXECUTE FUNCTION fn_set_updated_at();
