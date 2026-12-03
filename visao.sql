-- Views de leitura usadas pelas telas do sistema Fluux.
USE fluux;

CREATE OR REPLACE VIEW vw_cursos AS
SELECT
    c.codigo,
    c.nome,
    c.status,
    c.ementa,
    c.nivel_id,
    n.nome AS nivel_nome,
    c.duracao,
    c.url_imagem
FROM curso c
LEFT JOIN nivel n ON n.id = c.nivel_id;

CREATE OR REPLACE VIEW vw_cursos_ativos AS
SELECT
    codigo,
    nome,
    status,
    ementa,
    nivel_id,
    nivel_nome,
    duracao,
    url_imagem
FROM vw_cursos
WHERE status = 'ativo';

-- Requer que funcoes.sql seja executado antes deste arquivo.
CREATE OR REPLACE VIEW vw_relatorio_cursos AS
SELECT
    c.codigo,
    c.nome,
    c.status,
    c.duracao,
    c.url_imagem,
    c.ementa,
    c.adm_id,
    COALESCE(adm.nome, 'Administrador') AS adm_nome,
    COALESCE(n.nome, 'Geral') AS nivel_nome,
    fn_total_matriculas_curso(c.codigo) AS total_matriculados,
    fn_total_cursos_salvos_curso(c.codigo) AS total_salvos,
    fn_total_aulas_curso(c.codigo) AS total_aulas
FROM curso c
LEFT JOIN nivel n ON n.id = c.nivel_id
LEFT JOIN adm ON adm.id = c.adm_id;

CREATE OR REPLACE VIEW vw_alunos AS
SELECT
    a.matricula,
    a.nome,
    a.cpf,
    a.email,
    a.nivel_id,
    COALESCE(n.nome, 'Iniciante') AS nivel_nome,
    a.foto,
    (
        SELECT COUNT(*)
        FROM matricula_curso mc
        WHERE mc.aluno_matricula = a.matricula
    ) AS total_matriculas,
    (
        SELECT COUNT(*)
        FROM curso_salvo cs
        WHERE cs.aluno_matricula = a.matricula
    ) AS total_salvos
FROM aluno a
LEFT JOIN nivel n ON n.id = a.nivel_id;

CREATE OR REPLACE VIEW vw_cursos_matriculados AS
SELECT
    mc.aluno_matricula,
    c.codigo,
    c.nome,
    c.status,
    c.ementa,
    c.duracao,
    c.url_imagem,
    c.nivel_id,
    COALESCE(n.nome, 'Geral') AS nivel_nome
FROM matricula_curso mc
INNER JOIN curso c ON c.codigo = mc.curso_codigo
LEFT JOIN nivel n ON n.id = c.nivel_id;

CREATE OR REPLACE VIEW vw_cursos_salvos AS
SELECT
    cs.aluno_matricula,
    c.codigo,
    c.nome,
    c.status,
    c.ementa,
    c.duracao,
    c.url_imagem,
    c.nivel_id,
    COALESCE(n.nome, 'Geral') AS nivel_nome
FROM curso_salvo cs
INNER JOIN curso c ON c.codigo = cs.curso_codigo
LEFT JOIN nivel n ON n.id = c.nivel_id;

CREATE OR REPLACE VIEW vw_matriculas_detalhadas AS
SELECT
    mc.aluno_matricula,
    a.nome AS aluno_nome,
    a.email AS aluno_email,
    mc.curso_codigo AS codigo,
    c.nome AS curso_nome,
    c.status,
    c.duracao,
    COALESCE(n.nome, 'Geral') AS nivel_nome
FROM matricula_curso mc
INNER JOIN aluno a ON a.matricula = mc.aluno_matricula
INNER JOIN curso c ON c.codigo = mc.curso_codigo
LEFT JOIN nivel n ON n.id = c.nivel_id;

CREATE OR REPLACE VIEW vw_aulas AS
SELECT
    au.id,
    au.curso_id,
    c.nome AS curso_nome,
    au.titulo,
    au.descricao,
    au.url,
    (
        SELECT COUNT(*)
        FROM imagem_aula ia
        WHERE ia.aula_id = au.id
    ) AS total_imagens
FROM aula au
INNER JOIN curso c ON c.codigo = au.curso_id;

CREATE OR REPLACE VIEW vw_imagens_aula AS
SELECT
    ia.id,
    ia.aula_id,
    au.curso_id,
    au.titulo AS aula_titulo,
    c.nome AS curso_nome,
    ia.url_imagem
FROM imagem_aula ia
INNER JOIN aula au ON au.id = ia.aula_id
INNER JOIN curso c ON c.codigo = au.curso_id;

CREATE OR REPLACE VIEW vw_comentarios_aula AS
SELECT
    cm.id,
    cm.aula_id,
    au.titulo AS aula_titulo,
    au.curso_id,
    c.nome AS curso_nome,
    cm.aluno_matricula,
    a.nome AS aluno_nome,
    a.foto AS aluno_foto,
    cm.comentario,
    cm.data_criacao
FROM comentario_aula cm
INNER JOIN aula au ON au.id = cm.aula_id
INNER JOIN curso c ON c.codigo = au.curso_id
INNER JOIN aluno a ON a.matricula = cm.aluno_matricula;

CREATE OR REPLACE VIEW vw_dashboard AS
SELECT
    (SELECT COUNT(*) FROM aluno) AS total_alunos,
    (SELECT COUNT(*) FROM curso) AS total_cursos,
    (SELECT COUNT(*) FROM aula) AS total_aulas,
    (SELECT COUNT(*) FROM matricula_curso) AS total_matriculas;
