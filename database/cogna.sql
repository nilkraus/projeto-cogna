CREATE DATABASE IF NOT EXISTS cogna_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE cogna_db;

CREATE TABLE IF NOT EXISTS cursos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  modalidade VARCHAR(40) NOT NULL,
  duracao VARCHAR(40) NOT NULL,
  area VARCHAR(80) NOT NULL,
  descricao TEXT NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO cursos (nome, modalidade, duracao, area, descricao) VALUES
('Engenharia de Software', 'EAD', '4 anos', 'Tecnologia', 'Curso focado em desenvolvimento de sistemas, engenharia de requisitos, testes e arquitetura de software.'),
('Administracao', 'Presencial', '4 anos', 'Negocios', 'Formacao voltada para gestao empresarial, planejamento estrategico, financas e lideranca.'),
('Pedagogia', 'EAD', '4 anos', 'Educacao', 'Curso para formacao de profissionais da educacao, com foco em ensino, aprendizagem e gestao escolar.'),
('Analise e Desenvolvimento de Sistemas', 'Semipresencial', '2 anos e meio', 'Tecnologia', 'Curso tecnologico voltado para programacao, banco de dados, desenvolvimento web e solucao de problemas digitais.');
