# PROMPT COMPLETO — AGENTE IA: SISTEMA PARA ESCOLINHAS DE FUTEBOL

> **Destinatário:** Agente de IA desenvolvedor (ex.: Claude Code, Cursor, Copilot Workspace)
> **Stack:** PHP 8.2+, PostgreSQL 16+, Tailwind CSS v3, Alpine.js
> **Arquitetura:** MVC sem framework pesado (ou Laravel 11, se preferir robustez)

---

## 1. CONTEXTO E OBJETIVO

Você é um engenheiro de software sênior especializado em sistemas web PHP. Sua tarefa é desenvolver **do zero** um sistema de gestão completo para **Escolinhas de Futebol**, cobrindo:

- Cadastro e gerenciamento de **alunos**
- Organização de **turmas e horários**
- Controle de **mensalidades e cobranças**
- **Módulo financeiro** (receitas, despesas, fluxo de caixa)
- **Dashboard** com indicadores gerenciais
- **Autenticação e controle de acesso** por perfis

O sistema deve ser **robusto, seguro, responsivo e pronto para produção**.

---

## 2. STACK TECNOLÓGICA OBRIGATÓRIA

| Camada | Tecnologia |
|---|---|
| Backend | PHP 8.2+ (tipagem forte, atributos, enums) |
| Banco de dados | **PostgreSQL 16+** |
| Frontend | **Tailwind CSS v3** (via CDN Play ou build) + **Alpine.js v3** |
| Autenticação | Sessions PHP com CSRF token |
| Relatórios PDF | TCPDF |
| Gráficos | Chart.js (CDN) |
| Upload de arquivos | PHP nativo com validação MIME |
| Ambiente | Apache/Nginx + PHP-FPM + extensão `pdo_pgsql` habilitada |

> Se optar por framework: use **Laravel 11** com Blade, Eloquent ORM, driver `pgsql` e Sanctum.

---

## 3. ESTRUTURA DE PASTAS (MVC sem framework)

```
/escolinha/
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── AlunoController.php
│   │   ├── TurmaController.php
│   │   ├── MensalidadeController.php
│   │   ├── FinanceiroController.php
│   │   ├── RelatorioController.php
│   │   └── DashboardController.php
│   ├── Models/
│   │   ├── Usuario.php
│   │   ├── Aluno.php
│   │   ├── Turma.php
│   │   ├── Matricula.php
│   │   ├── Mensalidade.php
│   │   ├── Pagamento.php
│   │   ├── LancamentoFinanceiro.php
│   │   └── Configuracao.php
│   ├── Views/
│   │   ├── layouts/
│   │   │   ├── main.php
│   │   │   └── auth.php
│   │   ├── auth/
│   │   ├── alunos/
│   │   ├── turmas/
│   │   ├── mensalidades/
│   │   ├── financeiro/
│   │   ├── relatorios/
│   │   └── dashboard/
│   └── Core/
│       ├── Database.php       ← PDO singleton (pgsql DSN)
│       ├── Router.php
│       ├── Request.php
│       ├── Response.php
│       ├── Session.php
│       ├── Auth.php
│       └── Validator.php
├── config/
│   ├── database.php
│   └── app.php
├── public/
│   ├── index.php              ← Front Controller
│   ├── assets/
│   │   ├── js/
│   │   └── img/
│   └── uploads/
│       └── fotos_alunos/
├── database/
│   ├── schema.sql
│   └── seeds/
├── vendor/                    ← Composer
├── .htaccess
├── composer.json
└── .env
```

---

## 4. BANCO DE DADOS — SCHEMA COMPLETO (PostgreSQL)

Crie o arquivo `database/schema.sql` com todas as tabelas abaixo.

**Convenções PostgreSQL obrigatórias:**
- `SERIAL` ou `GENERATED ALWAYS AS IDENTITY` para PKs auto-incrementais
- `BOOLEAN` no lugar de `TINYINT(1)`
- `VARCHAR` sem tamanho explícito ou com tamanho onde necessário
- `TIMESTAMPTZ` para timestamps (com fuso horário)
- `TEXT` para campos longos (sem limite)
- ENUMs definidos como `TYPE` do PostgreSQL antes das tabelas
- `JSONB` (não JSON) para dados semi-estruturados — mais eficiente
- Chaves estrangeiras com `ON DELETE RESTRICT` por padrão
- Índices explícitos para campos de busca frequente
- `DEFAULT NOW()` para timestamps

```sql
-- ============================================================
-- SCHEMA: escolinha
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
```

### 4.1 Tabela: `usuarios`
```sql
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
```

### 4.2 Tabela: `categorias`
```sql
CREATE TABLE categorias (
    id         SERIAL PRIMARY KEY,
    nome       VARCHAR(50) NOT NULL,
    idade_min  SMALLINT,
    idade_max  SMALLINT,
    descricao  TEXT,
    ativo      BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
```

### 4.3 Tabela: `turmas`
```sql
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
```

### 4.4 Tabela: `alunos`
```sql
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
```

### 4.5 Tabela: `matriculas`
```sql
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
```

### 4.6 Tabela: `mensalidades`
```sql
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
```

### 4.7 Tabela: `pagamentos`
```sql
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
```

### 4.8 Tabela: `lancamentos_financeiros`
```sql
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
```

### 4.9 Tabela: `audit_log`
```sql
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
```

### 4.10 Tabela: `configuracoes`
```sql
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
```

### 4.11 Trigger: `updated_at` automático (PostgreSQL)
```sql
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
```

### 4.12 Conexão PDO (PostgreSQL)
```php
// app/Core/Database.php
$dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";
$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]);
// PostgreSQL usa $1, $2 como placeholders em prepared statements
// Exemplo: SELECT * FROM alunos WHERE id = $1
```

> **ATENÇÃO:** PostgreSQL usa `$1, $2, $3...` como placeholders em vez de `?`.
> Ao usar PDO com PostgreSQL, utilize `:nome` (named placeholders) que funciona em ambos os drivers.

---

## 5. MÓDULOS A IMPLEMENTAR

### 5.1 AUTENTICAÇÃO (`AuthController`)

- Login com e-mail + senha (`password_verify` / `password_hash`)
- CSRF token em todos os formulários POST
- "Lembrar de mim" com cookie seguro (7 dias)
- Logout com destruição da sessão
- Bloqueio após 5 tentativas falhas (cooldown de 15 minutos — armazenar tentativas na sessão ou tabela `login_attempts`)
- Middleware de autenticação em todas as rotas protegidas
- Controle de permissão por perfil em cada rota

### 5.2 MÓDULO DE ALUNOS (`AlunoController`)

**Listagem:**
- Tabela paginada (20 por página)
- Busca por nome, CPF, telefone, responsável
- Filtros: turma, categoria, status (ativo/inativo)
- Exportação para CSV e PDF
- Foto do aluno com preview

**Cadastro/Edição:**
- Formulário em abas (Alpine.js `x-show`): Dados Pessoais | Endereço | Responsável | Esportivo | Saúde
- Validação em tempo real (Alpine.js) e validação server-side (PHP)
- Upload de foto (JPEG/PNG, máx 2MB, redimensionar para 300×300 com `imagecopyresampled`)
- CPF com validação de dígitos verificadores
- CEP com auto-preenchimento via API ViaCEP (`https://viacep.com.br/ws/{cep}/json/`)
- Histórico de turmas do aluno

**Ficha do Aluno:**
- Página de perfil com todas as informações
- Histórico de pagamentos
- Status de mensalidades (badges Tailwind: verde=pago, amarelo=pendente, vermelho=vencido)
- Botão para gerar PDF da ficha completa

### 5.3 MÓDULO DE TURMAS (`TurmaController`)

- CRUD completo de turmas
- Configuração de horários múltiplos (dias/semana com hora início/fim) salvos como JSONB
- Associação de professor responsável
- Barra de progresso Tailwind mostrando vagas ocupadas vs. disponíveis
- Lista de alunos matriculados na turma
- Grade de horários semanal visual (componente Alpine.js)

### 5.4 MÓDULO DE MATRÍCULAS

- Matricular aluno em uma ou mais turmas (máx. 2 simultâneas — RN-04)
- Verificar limite de vagas via query `COUNT` antes de matricular
- Definir desconto individual (percentual)
- Ao matricular: **gerar automaticamente as mensalidades dos próximos 12 meses** respeitando dia de vencimento configurado
- Trancamento e cancelamento de matrícula
- Histórico completo de matrículas do aluno

### 5.5 MÓDULO DE MENSALIDADES (`MensalidadeController`)

**Geração:**
- Automática ao matricular (12 meses à frente)
- Geração mensal em lote acionada manualmente pelo admin
- Respeitar `dia_vencimento` da tabela `configuracoes`

**Listagem e Filtros:**
- Por competência, turma, status, aluno
- Alertas visuais (badge Tailwind vermelho pulsante) para mensalidades vencidas

**Cobrança:**
- Cálculo automático de multa e juros ao abrir mensalidade vencida
- Desconto manual com justificativa obrigatória
- Registro de pagamento (forma de pagamento + comprovante)
- Geração de **recibo PDF numerado** com logo, dados escola, dados responsável, valor, forma de pagamento

**Dashboard de inadimplência:**
- Lista de alunos com mensalidades vencidas
- Total inadimplente por período
- Ranking de maiores devedores

### 5.6 MÓDULO FINANCEIRO (`FinanceiroController`)

**Lançamentos Manuais:**
- Cadastro de receita e despesa avulsas
- Categorias configuráveis
- Comprovante em anexo (PDF/imagem)
- Vinculação opcional a aluno

**Fluxo de Caixa:**
- Tabela cronológica com saldo acumulado dia a dia
- Filtros por período, tipo, categoria
- Exportação CSV e PDF

**DRE Simplificado (por mês/ano ou intervalo):**
- Receita Bruta → Descontos → Receita Líquida → Despesas → Resultado

**Contas a Receber:**
- Mensalidades pendentes/vencidas com projeção de recebimento

### 5.7 DASHBOARD (`DashboardController`)

KPIs via AJAX (atualização a cada 5 min — `setInterval` + `fetch`):

| KPI | Detalhe |
|---|---|
| Total de Alunos Ativos | vs. mês anterior |
| Alunos por Turma | mini barras Tailwind |
| Mensalidades do Mês | Pagas / Pendentes / Vencidas |
| Receita do Mês | vs. meta configurável |
| Taxa de Inadimplência | % em badge colorido |
| Novos Alunos (30 dias) | tendência |

Gráficos (Chart.js CDN):
- Linha: Receita vs. Despesa (últimos 6 meses)
- Pizza: Distribuição de alunos por turma/categoria
- Barras: Mensalidades pagas vs. pendentes por mês

### 5.8 RELATÓRIOS (`RelatorioController`)

PDF (TCPDF) e CSV:
1. Lista de Alunos (filtrada)
2. Mensalidades por Período
3. Inadimplência
4. Extrato Financeiro
5. DRE Mensal
6. Aniversariantes do Mês
7. Ficha Individual do Aluno

---

## 6. REGRAS DE NEGÓCIO CRÍTICAS

```
RN-01: Ao registrar um pagamento, atualizar o status da mensalidade para "pago"
       e criar um lançamento financeiro de receita automaticamente.

RN-02: Cálculo de multa e juros:
       - Multa: valor_mensalidade * (multa_percentual / 100)   [cobrada uma vez]
       - Juros: valor_mensalidade * (juros_dia / 100) * dias_atraso
       - dias_atraso = CURRENT_DATE - vencimento (PostgreSQL: DATE subtraction)

RN-03: Ao cancelar matrícula, mensalidades futuras com status != 'pago' devem
       ser canceladas. Mensalidades pagas NÃO devem ser alteradas.

RN-04: Um aluno pode estar em no máximo 2 turmas com status 'ativa' simultaneamente.

RN-05: Somente perfil 'admin' e 'financeiro' podem alterar valores de mensalidades,
       conceder descontos e excluir lançamentos financeiros.

RN-06: Somente perfil 'admin' pode excluir alunos, gerenciar usuários e alterar
       configurações globais.

RN-07: Nenhum registro deve ser excluído permanentemente — usar soft delete
       (campo deleted_at TIMESTAMPTZ) em alunos, turmas e lançamentos.
       Todas as queries devem filtrar WHERE deleted_at IS NULL.

RN-08: Todo acesso às rotas deve ser registrado na tabela audit_log
       (usuario_id, acao, tabela, registro_id, ip, timestamp).

RN-09: Mensalidades só podem ser geradas para matrículas com status = 'ativa'.

RN-10: Não há envio de e-mail no sistema. Notificações são feitas exclusivamente
       via interface (badges, alertas visuais e relatórios de inadimplência).
```

---

## 7. SEGURANÇA — REQUISITOS OBRIGATÓRIOS

- **SQL Injection:** PDO exclusivamente com named placeholders (`:nome`). Zero concatenação de variáveis em SQL.
- **XSS:** `htmlspecialchars($val, ENT_QUOTES, 'UTF-8')` em todas as saídas. CSP header configurado.
- **CSRF:** Token em todos os formulários POST/PUT/DELETE. Validar no controller antes de processar.
- **Autenticação:** `password_hash(PASSWORD_BCRYPT, ['cost' => 12])`. Nunca texto puro.
- **Upload:** Validar MIME type real (finfo_file). Renomear com `bin2hex(random_bytes(16))`. Armazenar fora de `public/`.
- **Sessão:** `session_regenerate_id(true)` após login. Cookie com `HttpOnly`, `Secure`, `SameSite=Strict`.
- **Rate Limiting:** Throttle na rota de login (tabela `login_attempts` no PostgreSQL).
- **Headers HTTP:** `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin`.
- **Credenciais:** Nunca no código — sempre via `.env` (vlucas/phpdotenv).
- **.htaccess:** Bloquear acesso direto a qualquer pasta fora de `public/`.

---

## 8. INTERFACE (UI/UX com Tailwind CSS v3 + Alpine.js v3)

### Setup Tailwind (via CDN Play para desenvolvimento)
```html
<!-- No <head> de layouts/main.php -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          campo:   { DEFAULT: '#1a7a4a', dark: '#145e38', light: '#22a060' },
          destaque:{ DEFAULT: '#f5a623', dark: '#d4891a' },
        },
        fontFamily: {
          sans:    ['Inter', 'sans-serif'],
          display: ['"Barlow Condensed"', 'sans-serif'],
        }
      }
    }
  }
</script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
```

> Para **produção**, usar Tailwind CLI com purge/minificação: `npx tailwindcss -i ./src/input.css -o ./public/assets/css/app.css --minify`

### Layout Base
```
┌─────────────────────────────────────────────────────────┐
│  TOPBAR  (logo | título página | usuário + logout)      │
├──────────┬──────────────────────────────────────────────┤
│          │                                              │
│ SIDEBAR  │   ÁREA DE CONTEÚDO PRINCIPAL                 │
│ (w-64)   │   (flex-1, p-6, overflow-y-auto)             │
│          │                                              │
│ nav links│                                              │
│          │                                              │
└──────────┴──────────────────────────────────────────────┘
```

### Classes Tailwind para Componentes Padrão

**Cards de KPI:**
```html
<div class="bg-white rounded-2xl shadow-sm p-6 flex items-center gap-4">
  <div class="w-12 h-12 rounded-xl bg-campo/10 flex items-center justify-center">
    <!-- ícone SVG -->
  </div>
  <div>
    <p class="text-sm text-gray-500">Alunos Ativos</p>
    <p class="text-3xl font-display font-bold text-gray-800">142</p>
  </div>
</div>
```

**Badges de status:**
```html
<!-- pago -->    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Pago</span>
<!-- pendente --> <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Pendente</span>
<!-- vencido -->  <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Vencido</span>
<!-- cancelado --> <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">Cancelado</span>
```

**Tabelas:**
```html
<table class="w-full text-sm text-left">
  <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider">
    <tr><th class="px-4 py-3">Nome</th>...</tr>
  </thead>
  <tbody class="divide-y divide-gray-100">
    <tr class="hover:bg-gray-50 transition-colors">
      <td class="px-4 py-3 font-medium text-gray-800">...</td>
    </tr>
  </tbody>
</table>
```

**Botão primário:**
```html
<button class="bg-campo hover:bg-campo-dark text-white px-4 py-2 rounded-lg font-medium text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-campo/50">
  Salvar
</button>
```

**Modal (Alpine.js):**
```html
<div x-data="{ open: false }">
  <button @click="open = true" class="...">Pagar</button>
  <div x-show="open" x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
    <div @click.outside="open = false" class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md">
      <!-- conteúdo do modal -->
    </div>
  </div>
</div>
```

**Formulário em abas (Alpine.js):**
```html
<div x-data="{ aba: 'pessoal' }">
  <nav class="flex gap-2 border-b mb-6">
    <button @click="aba='pessoal'" :class="aba==='pessoal' ? 'border-b-2 border-campo text-campo' : 'text-gray-500'" class="px-4 py-2 text-sm font-medium">Dados Pessoais</button>
    <button @click="aba='endereco'" :class="aba==='endereco' ? 'border-b-2 border-campo text-campo' : 'text-gray-500'" class="px-4 py-2 text-sm font-medium">Endereço</button>
    <!-- ... mais abas -->
  </nav>
  <div x-show="aba === 'pessoal'"><!-- campos --></div>
  <div x-show="aba === 'endereco'"><!-- campos --></div>
</div>
```

**Toast/Notificação (Alpine.js):**
```html
<div x-data="{ show: false, msg: '', type: 'success' }"
     x-on:notify.window="show=true; msg=$event.detail.msg; type=$event.detail.type; setTimeout(()=>show=false,3500)"
     x-show="show" x-transition
     class="fixed bottom-4 right-4 z-50 px-5 py-3 rounded-xl shadow-lg text-white text-sm font-medium"
     :class="type==='success' ? 'bg-campo' : 'bg-red-500'">
  <span x-text="msg"></span>
</div>
<!-- Disparar: $dispatch('notify', {msg:'Salvo!', type:'success'}) -->
```

**Input padrão:**
```html
<label class="block text-sm font-medium text-gray-700 mb-1">Nome completo</label>
<input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-campo/40 focus:border-campo transition">
```

---

## 9. API INTERNA (AJAX)

Endpoints JSON para operações assíncronas (retornar `Content-Type: application/json`):

```
GET  /api/dashboard/kpis              → KPIs do dashboard
GET  /api/alunos/buscar?q={termo}     → Busca rápida (autocomplete)
GET  /api/cep/{cep}                   → Proxy para ViaCEP
POST /api/mensalidades/{id}/pagar     → Registrar pagamento rápido
GET  /api/turmas/{id}/vagas           → Vagas disponíveis na turma
POST /api/mensalidades/gerar-lote     → Gerar mensalidades do mês atual
GET  /api/financeiro/saldo            → Saldo atual do caixa
```

Padrão de resposta:
```json
{ "success": true, "data": {}, "message": "Operação realizada com sucesso." }
{ "success": false, "errors": ["Campo X obrigatório"], "message": "Erro de validação." }
```

Usar Alpine.js `fetch` no frontend:
```js
fetch('/api/mensalidades/42/pagar', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
  body: JSON.stringify({ forma_pagamento: 'pix', valor_pago: 150.00 })
})
.then(r => r.json())
.then(data => {
  if (data.success) $dispatch('notify', { msg: data.message, type: 'success' });
  else $dispatch('notify', { msg: data.message, type: 'error' });
});
```

---

## 10. CONFIGURAÇÃO E DEPLOY

**`.env` (exemplo):**
```env
APP_NAME="Escolinha de Futebol"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://suaescola.com.br

DB_CONNECTION=pgsql
DB_HOST=localhost
DB_PORT=5432
DB_DATABASE=escolinha_db
DB_USERNAME=escolinha_user
DB_PASSWORD=SenhaSegura123!
DB_SCHEMA=public

SESSION_LIFETIME=120
BCRYPT_ROUNDS=12
```

**`composer.json` (dependências mínimas):**
```json
{
  "require": {
    "php": "^8.2",
    "ext-pdo_pgsql": "*",
    "vlucas/phpdotenv": "^5.6",
    "tecnickcom/tcpdf": "^6.7"
  },
  "autoload": {
    "psr-4": { "App\\": "app/" }
  }
}
```

**`.htaccess` (raiz `public/`):**
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]

Options -Indexes
Header set X-Frame-Options "DENY"
Header set X-Content-Type-Options "nosniff"
Header set Referrer-Policy "strict-origin"
```

**Verificar extensão PHP habilitada:**
```bash
php -m | grep pgsql    # deve retornar: pdo_pgsql e pgsql
```

**Criar banco e usuário no PostgreSQL:**
```sql
CREATE USER escolinha_user WITH PASSWORD 'SenhaSegura123!';
CREATE DATABASE escolinha_db OWNER escolinha_user ENCODING 'UTF8';
GRANT ALL PRIVILEGES ON DATABASE escolinha_db TO escolinha_user;
\c escolinha_db
GRANT ALL ON SCHEMA public TO escolinha_user;
```

---

## 11. ENTREGÁVEIS E ORDEM DE DESENVOLVIMENTO

```
[FASE 1] Fundação
  ├── Estrutura de pastas e autoload (Composer PSR-4)
  ├── Configuração .env + Database.php (PDO pgsql singleton)
  ├── Router simples (GET/POST)
  ├── Schema SQL PostgreSQL completo + triggers updated_at
  └── Seeds: admin padrão + categorias básicas

[FASE 2] Autenticação + Layout Tailwind
  ├── Login / Logout com CSRF
  ├── Middleware de autenticação por perfil
  ├── Layout base (sidebar Tailwind + topbar)
  └── Página de erro 403/404/500 estilizada

[FASE 3] Alunos e Turmas
  ├── CRUD Categorias
  ├── CRUD Turmas (horários JSONB + Alpine.js)
  ├── CRUD Alunos (abas Alpine.js + upload foto + ViaCEP)
  └── Matrícula (validação vagas + geração mensalidades)

[FASE 4] Mensalidades
  ├── Listagem com filtros e badges Tailwind
  ├── Cálculo multa/juros (PostgreSQL DATE arithmetic)
  ├── Modal de pagamento (Alpine.js)
  └── Recibo PDF (TCPDF)

[FASE 5] Financeiro
  ├── Lançamentos manuais
  ├── Fluxo de caixa com saldo acumulado
  └── DRE simplificado

[FASE 6] Dashboard e Relatórios
  ├── KPIs via AJAX + Alpine.js
  ├── Gráficos Chart.js
  └── Relatórios PDF/CSV

[FASE 7] Qualidade e Segurança
  ├── Validações completas (PHP + Alpine.js)
  ├── Audit log em todas as rotas sensíveis
  ├── Soft delete com deleted_at IS NULL em todas queries
  └── Checklist de segurança
```

---

## 12. INSTRUÇÕES PARA O AGENTE

1. **Gere código completo e funcional** — sem pseudocódigo ou `// TODO`.
2. **PostgreSQL nativo** — use `SERIAL`, `BOOLEAN`, `NUMERIC`, `TIMESTAMPTZ`, `JSONB` e named placeholders PDO (`:nome`).
3. **Tailwind via classes utilitárias** — não escrever CSS customizado exceto em casos absolutamente necessários; usar `tailwind.config` para cores e fontes do projeto.
4. **Alpine.js para interatividade** — modais, abas, toasts, toggles, fetch assíncrono. Não usar jQuery.
5. **Comente o código em português** onde a lógica não for óbvia.
6. **Valide tudo duas vezes** — server-side PHP (obrigatório) + Alpine.js client-side (UX).
7. **Soft delete em todas as queries** — sempre filtrar `WHERE deleted_at IS NULL`.
8. **Para PDF** use TCPDF — recibos com logo, dados escola, dados responsável, número sequencial.
9. **Ao concluir cada fase**, liste arquivos criados e rotas disponíveis.
10. **Tratamento de erros** — try/catch em todas as queries PDO, log em arquivo, nunca expor detalhes em produção.
11. **Usuário admin padrão** do seed: `admin@escola.com` / `Admin@123` — instruir usuário a trocar no primeiro acesso.
12. **Sem envio de e-mail** — remover qualquer dependência de PHPMailer/SMTP. Notificações são apenas visuais.

---

## 13. CHECKLIST FINAL (antes de entregar)

- [ ] Conexão PDO PostgreSQL funcionando com named placeholders
- [ ] Todos os ENUMs criados como TYPE no PostgreSQL
- [ ] Trigger `fn_set_updated_at` aplicado nas tabelas corretas
- [ ] Login funciona e sessão expira corretamente
- [ ] CRUD de alunos com upload de foto e ViaCEP funcionando
- [ ] Formulário de aluno com abas Alpine.js
- [ ] Matrícula gera mensalidades automaticamente (12 meses)
- [ ] Registro de pagamento via modal Alpine.js atualiza status
- [ ] Cálculo de multa e juros correto (DATE arithmetic PostgreSQL)
- [ ] PDF de recibo gerado com TCPDF
- [ ] Dashboard com KPIs carregando via fetch/AJAX
- [ ] Gráficos Chart.js renderizando
- [ ] Fluxo de caixa e DRE com valores corretos
- [ ] Exportação CSV funcionando
- [ ] Soft delete ativo em alunos, turmas e lançamentos
- [ ] Audit log registrando ações nas rotas sensíveis
- [ ] Nenhum SQL com concatenação de variável
- [ ] CSRF em todos os forms POST
- [ ] Sistema responsivo em mobile (375px) com Tailwind
- [ ] `.env` com parâmetros PostgreSQL documentados
- [ ] Sem nenhuma dependência de PHPMailer ou envio de e-mail
- [ ] README.md com instruções de instalação incluindo `psql < database/schema.sql`

---

*Prompt gerado para desenvolvimento com agente de IA — Sistema de Escolinha de Futebol v2.0*
*Stack: PHP 8.2 + PostgreSQL 16 + Tailwind CSS v3 + Alpine.js v3*
