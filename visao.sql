-- Views de leitura usadas pelas telas do sistema Fluux.
-- O arquivo cria 11 views diferentes, cada uma reunindo dados para uma finalidade.
-- Execute depois de criar/importar fluuxbd4.0.sql.
USE fluux;

-- Dados básicos dos cursos com o nome do nível.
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

-- Cursos ativos, prontos para serem exibidos no portal dos alunos.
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

-- Indicadores de cada curso para relatorios administrativos.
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

-- Dados cadastrais dos alunos com o nome do nível e totais de matrículas e cursos salvos.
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

-- Cursos associados às matrículas; filtre por aluno_matricula para ver os cursos de um aluno.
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

-- Cursos favoritados/salvos; filtre por aluno_matricula para ver os salvos de um aluno.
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

-- Matrículas com os dados básicos do aluno e do curso para consultas administrativas.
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

-- Aulas com o nome do curso e a quantidade de imagens de apoio de cada aula.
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

-- Imagens de apoio com os dados da aula e do curso a que pertencem.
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

-- Comentários das aulas com o nome e a foto do aluno, além dos dados do curso.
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

-- Totais gerais usados nos indicadores do painel administrativo.
CREATE OR REPLACE VIEW vw_dashboard AS
SELECT
    (SELECT COUNT(*) FROM aluno) AS total_alunos,
    (SELECT COUNT(*) FROM curso) AS total_cursos,
    (SELECT COUNT(*) FROM aula) AS total_aulas,
    (SELECT COUNT(*) FROM matricula_curso) AS total_matriculas;

-- Exemplos de consulta:
-- SELECT * FROM vw_cursos_ativos ORDER BY codigo ASC;
-- SELECT * FROM vw_cursos ORDER BY codigo ASC;
-- SELECT * FROM vw_relatorio_cursos ORDER BY codigo ASC;
-- SELECT * FROM vw_alunos ORDER BY matricula DESC;
-- SELECT * FROM vw_cursos_matriculados WHERE aluno_matricula = 1 ORDER BY codigo ASC;
-- SELECT * FROM vw_cursos_salvos WHERE aluno_matricula = 1 ORDER BY codigo ASC;
-- SELECT * FROM vw_matriculas_detalhadas WHERE aluno_matricula = 1 ORDER BY curso_nome ASC;
-- SELECT * FROM vw_aulas WHERE curso_id = 1 ORDER BY id ASC;
-- SELECT * FROM vw_imagens_aula WHERE aula_id = 1;
-- SELECT * FROM vw_comentarios_aula WHERE aula_id = 1 ORDER BY data_criacao DESC;
-- SELECT * FROM vw_dashboard;
