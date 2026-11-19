create database fluux;
use fluux;

create table adm (
    id varchar(10) not null primary key,
    nome varchar(150) not null,
    email varchar(150) not null unique,
    senha varchar(255) not null
);

create table nivel (
    id int not null auto_increment primary key,
    nome varchar(50) not null unique
);

create table aluno (
    matricula int not null auto_increment primary key,
    nome varchar(150) not null,
    cpf varchar(11) not null unique,
    email varchar(150) not null unique,
    senha varchar(255) not null,
    nivel_id int not null,
    foto varchar(255) default null,
    foreign key (nivel_id) references nivel(id)
);

create table curso (
    codigo int not null auto_increment primary key,
    adm_id varchar(10) not null,
    nome varchar(150) not null,
    status varchar(50) not null default 'ativo',
    ementa text,
    nivel_id int not null,
    duracao int not null,
    url_imagem varchar(255),
    foreign key (adm_id) references adm(id),
    foreign key (nivel_id) references nivel(id)
);

create table aula (
    id int not null auto_increment primary key,
    curso_id int not null,
    titulo varchar(150) not null,
    descricao varchar(450),
    url varchar(150),
    foreign key (curso_id) references curso(codigo)
);

create table imagem_aula (
    id int not null auto_increment primary key,
    aula_id int not null,
    url_imagem varchar(255) not null,
    foreign key (aula_id) references aula(id)
);

create table matricula_curso (
    aluno_matricula int not null,
    curso_codigo int not null,
    primary key (aluno_matricula, curso_codigo),
    foreign key (aluno_matricula) references aluno(matricula),
    foreign key (curso_codigo) references curso(codigo)
);

create table curso_salvo (
    aluno_matricula int not null,
    curso_codigo int not null,
    primary key (aluno_matricula, curso_codigo),
    foreign key (aluno_matricula) references aluno(matricula),
    foreign key (curso_codigo) references curso(codigo)
);

create table comentario_aula (
    id int not null auto_increment primary key,
    aula_id int not null,
    aluno_matricula int not null,
    comentario varchar(500) not null,
    data_criacao datetime not null default current_timestamp,
    foreign key (aula_id) references aula(id),
    foreign key (aluno_matricula) references aluno(matricula)
);

-- =====================================================
-- DADOS INICIAIS (INSERTS MANUAIS / SEED)
-- =====================================================

-- 1. Níveis
INSERT INTO nivel (id, nome) VALUES 
(1, 'Iniciante'),
(2, 'Intermediário'),
(3, 'Avançado');

-- 2. Administrador Padrão
INSERT INTO adm (id, nome, email, senha) VALUES 
('ADM01', 'Administrador Fluux', 'adm@fluux.com', 'admin123');

-- 3. Cursos Iniciais
INSERT INTO curso (codigo, adm_id, nome, status, ementa, nivel_id, duracao, url_imagem) VALUES 
(1, 'ADM01', 'Desenvolvimento Web', 'ativo', 'Aprenda os fundamentos de HTML5, CSS3 e JavaScript para criar sites modernos, interativos e responsivos.', 1, 40, 'assets/images/cursos/web.webp'),
(2, 'ADM01', 'Desenvolvimento Backend', 'ativo', 'Domine a lógica de programação no servidor, construção de APIs REST, PHP e manipulação de banco de dados MySQL.', 2, 60, 'assets/images/cursos/backend.webp'),
(3, 'ADM01', 'Desenvolvimento Mobile', 'ativo', 'Crie aplicativos modernos para Android e iOS com foco em boas práticas de design, arquitetura e usabilidade mobile.', 1, 50, 'assets/images/cursos/mobile.jpg'),
(4, 'ADM01', 'Estrutura de Dados e Algoritmos', 'ativo', 'Aprofunde seus conhecimentos em listas encadeadas, árvores, grafos e algoritmos de busca e ordenação para otimizar sistemas.', 3, 80, 'assets/images/cursos/algoritmo.jpg'),
(5, 'ADM01', 'Cibersegurança', 'ativo', 'Conceitos fundamentais de segurança da informação, redes de computadores, criptografia e proteção contra vulnerabilidades digitais.', 2, 45, 'assets/images/cursos/ciberseguranca.webp');

-- 4. Aulas Iniciais
INSERT INTO aula (id, curso_id, titulo, descricao, url) VALUES 
(1, 1, '01. Introdução ao HTML5 e Estrutura Semântica', 'Conheça as principais tags estruturais do HTML5, semântica web e como montar a base do seu primeiro site.', 'https://www.youtube.com/embed/Ejkb_YpuHWs'),
(2, 1, '02. Estilização Moderna com CSS3 e Flexbox', 'Aprenda a alinhar e distribuir elementos na tela de maneira responsiva utilizando CSS Flexbox e boas práticas de estilização.', 'https://www.youtube.com/embed/Ejkb_YpuHWs'),
(3, 1, '03. Interatividade com JavaScript e DOM', 'Adicione vida e interatividade à sua página capturando eventos de clique, manipulando elementos e validando formulários.', 'https://www.youtube.com/embed/Ejkb_YpuHWs'),
(4, 2, '01. Fundamentos de Servidor e PHP', 'Entenda como funciona o ciclo de requisição e resposta HTTP, instalação de ambiente local e sintaxe básica do PHP.', 'https://www.youtube.com/embed/Ejkb_YpuHWs'),
(5, 2, '02. Conexão com Banco de Dados MySQL e CRUD', 'Aprenda a realizar operações de inserção, consulta, atualização e remoção de dados conectando PHP com MySQL via mysqli.', 'https://www.youtube.com/embed/Ejkb_YpuHWs'),
(6, 3, '01. Arquitetura e Primeiros Passos no Mobile', 'Visão geral do ecossistema mobile, diferenças entre nativo e híbrido, e configuração inicial do ambiente de desenvolvimento.', 'https://www.youtube.com/embed/Ejkb_YpuHWs'),
(7, 4, '01. Complexidade de Algoritmos e Notação Big-O', 'Aprenda a analisar a eficiência de tempo e memória dos seus códigos utilizando a notação assintótica Big-O.', 'https://www.youtube.com/embed/Ejkb_YpuHWs'),
(8, 5, '01. Princípios de Segurança e Criptografia', 'Conceitos fundamentais da tríade CIA (Confidencialidade, Integridade e Disponibilidade) e técnicas de proteção digital.', 'https://www.youtube.com/embed/Ejkb_YpuHWs');

-- 5. Imagens de Apoio das Aulas
INSERT INTO imagem_aula (aula_id, url_imagem) VALUES 
(1, 'assets/images/cursos/web.webp'),
(4, 'assets/images/cursos/backend.webp'),
(6, 'assets/images/cursos/mobile.jpg'),
(7, 'assets/images/cursos/algoritmo.jpg'),
(8, 'assets/images/cursos/ciberseguranca.webp');



