-- Ajuste: Perfil renomeado para 'colaborador' se necessário (o seed abaixo ainda usa 'admin' para o principal)
-- Senha: Admin@123 (Gerada com password_hash no PHP)
-- $2y$12$R.Sj.7.6R.Sj.7.6R.Sj.Ou2XzQzXzQzXzQzXzQzXzQzXzQzXzQzXz

INSERT INTO usuarios (nome, email, senha, perfil, ativo)
VALUES ('Administrador', 'admin@escola.com', '$2y$12$Bn8fVK4pgaJ8k3RXf9Ob7O1QhdYlxUGRaBdA1MWhedybNoEA66EKO', 'admin', TRUE);

-- Categorias básicas
INSERT INTO categorias (nome, idade_min, idade_max, descricao) VALUES
('Sub-07', 5, 7, 'Iniciação esportiva'),
('Sub-09', 8, 9, 'Fundamentos básicos'),
('Sub-11', 10, 11, 'Desenvolvimento técnico'),
('Sub-13', 12, 13, 'Aperfeiçoamento'),
('Sub-15', 14, 15, 'Pré-competição');
