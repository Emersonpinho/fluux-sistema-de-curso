-- Contagens usadas pelo sistema Fluux.
USE fluux;

DROP FUNCTION IF EXISTS fn_total_matriculas_aluno;
CREATE FUNCTION fn_total_matriculas_aluno(p_aluno_matricula INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM matricula_curso
    WHERE aluno_matricula = p_aluno_matricula
);

DROP FUNCTION IF EXISTS fn_total_cursos_salvos_aluno;
CREATE FUNCTION fn_total_cursos_salvos_aluno(p_aluno_matricula INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM curso_salvo
    WHERE aluno_matricula = p_aluno_matricula
);

DROP FUNCTION IF EXISTS fn_total_matriculas_curso;
CREATE FUNCTION fn_total_matriculas_curso(p_curso_codigo INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM matricula_curso
    WHERE curso_codigo = p_curso_codigo
);

DROP FUNCTION IF EXISTS fn_total_cursos_salvos_curso;
CREATE FUNCTION fn_total_cursos_salvos_curso(p_curso_codigo INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM curso_salvo
    WHERE curso_codigo = p_curso_codigo
);

DROP FUNCTION IF EXISTS fn_total_aulas_curso;
CREATE FUNCTION fn_total_aulas_curso(p_curso_codigo INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM aula
    WHERE curso_id = p_curso_codigo
);

DROP FUNCTION IF EXISTS fn_total_imagens_aula;
CREATE FUNCTION fn_total_imagens_aula(p_aula_id INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM imagem_aula
    WHERE aula_id = p_aula_id
);

DROP FUNCTION IF EXISTS fn_total_comentarios_aula;
CREATE FUNCTION fn_total_comentarios_aula(p_aula_id INT)
RETURNS BIGINT UNSIGNED
READS SQL DATA
RETURN (
    SELECT COUNT(*)
    FROM comentario_aula
    WHERE aula_id = p_aula_id
);
