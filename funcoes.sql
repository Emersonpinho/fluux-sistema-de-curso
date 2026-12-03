-- Funcoes armazenadas para consultas de contagem do sistema Fluux.
-- Execute depois de criar/importar fluuxbd4.0.sql.
-- Estas funcoes nao alteram dados; vw_relatorio_cursos usa os totais por curso.
USE fluux;

-- Retorna quantos cursos um aluno tem matriculados.
DROP FUNCTION IF EXISTS fn_total_matriculas_aluno;
CREATE FUNCTION fn_total_matriculas_aluno(p_aluno_matricula INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM matricula_curso
    WHERE aluno_matricula = p_aluno_matricula
);

-- Retorna quantos cursos um aluno salvou como favorito.
DROP FUNCTION IF EXISTS fn_total_cursos_salvos_aluno;
CREATE FUNCTION fn_total_cursos_salvos_aluno(p_aluno_matricula INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM curso_salvo
    WHERE aluno_matricula = p_aluno_matricula
);

-- Retorna quantos alunos estao matriculados em um curso.
DROP FUNCTION IF EXISTS fn_total_matriculas_curso;
CREATE FUNCTION fn_total_matriculas_curso(p_curso_codigo INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM matricula_curso
    WHERE curso_codigo = p_curso_codigo
);

-- Retorna quantos alunos salvaram um curso como favorito.
DROP FUNCTION IF EXISTS fn_total_cursos_salvos_curso;
CREATE FUNCTION fn_total_cursos_salvos_curso(p_curso_codigo INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM curso_salvo
    WHERE curso_codigo = p_curso_codigo
);

-- Retorna quantas aulas existem em um curso.
DROP FUNCTION IF EXISTS fn_total_aulas_curso;
CREATE FUNCTION fn_total_aulas_curso(p_curso_codigo INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM aula
    WHERE curso_id = p_curso_codigo
);

-- Retorna quantas imagens de apoio existem em uma aula.
DROP FUNCTION IF EXISTS fn_total_imagens_aula;
CREATE FUNCTION fn_total_imagens_aula(p_aula_id INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM imagem_aula
    WHERE aula_id = p_aula_id
);

-- Retorna quantos comentarios existem em uma aula.
DROP FUNCTION IF EXISTS fn_total_comentarios_aula;
CREATE FUNCTION fn_total_comentarios_aula(p_aula_id INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM comentario_aula
    WHERE aula_id = p_aula_id
);

-- Exemplos de uso no MySQL:
-- SELECT fn_total_matriculas_aluno(1);
-- SELECT fn_total_cursos_salvos_aluno(1);
-- SELECT fn_total_matriculas_curso(1);
-- SELECT fn_total_cursos_salvos_curso(1);
-- SELECT fn_total_aulas_curso(1);
-- SELECT fn_total_imagens_aula(1);
-- SELECT fn_total_comentarios_aula(1);
