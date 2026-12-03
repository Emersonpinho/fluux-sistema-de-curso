-- Procedimentos armazenados para operacoes de escrita do sistema Fluux.
-- Execute depois de criar/importar fluuxbd4.0.sql.
-- Os procedimentos de curso sao chamados pelos fluxos administrativos em php/.
USE fluux;

DELIMITER $$

-- Cadastra um aluno. O PHP deve continuar validando e preparando a senha.
DROP PROCEDURE IF EXISTS sp_cadastrar_aluno$$
CREATE PROCEDURE sp_cadastrar_aluno(
    IN p_nome VARCHAR(150),
    IN p_cpf VARCHAR(11),
    IN p_email VARCHAR(150),
    IN p_senha VARCHAR(255),
    IN p_nivel_id INT,
    IN p_foto VARCHAR(255)
)
BEGIN
    INSERT INTO aluno (nome, cpf, email, senha, nivel_id, foto)
    VALUES (p_nome, p_cpf, p_email, p_senha, p_nivel_id, p_foto);
END$$

-- Atualiza os dados do aluno; senha NULL ou vazia mantem a senha atual.
DROP PROCEDURE IF EXISTS sp_editar_aluno$$
CREATE PROCEDURE sp_editar_aluno(
    IN p_matricula INT,
    IN p_nome VARCHAR(150),
    IN p_cpf VARCHAR(11),
    IN p_email VARCHAR(150),
    IN p_senha VARCHAR(255),
    IN p_nivel_id INT
)
BEGIN
    UPDATE aluno
    SET nome = p_nome,
        cpf = p_cpf,
        email = p_email,
        senha = IF(p_senha IS NULL OR p_senha = '', senha, p_senha),
        nivel_id = p_nivel_id
    WHERE matricula = p_matricula;
END$$

-- Exclui o aluno e seus relacionamentos de forma atomica.
DROP PROCEDURE IF EXISTS sp_excluir_aluno$$
CREATE PROCEDURE sp_excluir_aluno(IN p_matricula INT)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;
    DELETE FROM comentario_aula WHERE aluno_matricula = p_matricula;
    DELETE FROM matricula_curso WHERE aluno_matricula = p_matricula;
    DELETE FROM curso_salvo WHERE aluno_matricula = p_matricula;
    DELETE FROM aluno WHERE matricula = p_matricula;
    COMMIT;
END$$

-- Cadastra um curso.
DROP PROCEDURE IF EXISTS sp_cadastrar_curso$$
CREATE PROCEDURE sp_cadastrar_curso(
    IN p_adm_id VARCHAR(10),
    IN p_nome VARCHAR(150),
    IN p_status VARCHAR(50),
    IN p_ementa TEXT,
    IN p_nivel_id INT,
    IN p_duracao INT,
    IN p_url_imagem VARCHAR(255)
)
BEGIN
    INSERT INTO curso (adm_id, nome, status, ementa, nivel_id, duracao, url_imagem)
    VALUES (p_adm_id, p_nome, p_status, p_ementa, p_nivel_id, p_duracao, p_url_imagem);
END$$

-- Atualiza os dados de um curso.
DROP PROCEDURE IF EXISTS sp_editar_curso$$
CREATE PROCEDURE sp_editar_curso(
    IN p_codigo INT,
    IN p_nome VARCHAR(150),
    IN p_ementa TEXT,
    IN p_nivel_id INT,
    IN p_duracao INT,
    IN p_url_imagem VARCHAR(255)
)
BEGIN
    UPDATE curso
    SET nome = p_nome,
        ementa = p_ementa,
        nivel_id = p_nivel_id,
        duracao = p_duracao,
        url_imagem = p_url_imagem
    WHERE codigo = p_codigo;
END$$

-- Altera a visibilidade de um curso sem modificar os demais dados.
DROP PROCEDURE IF EXISTS sp_alterar_status_curso$$
CREATE PROCEDURE sp_alterar_status_curso(
    IN p_codigo INT,
    IN p_status VARCHAR(50)
)
BEGIN
    IF p_status IS NULL OR p_status NOT IN ('ativo', 'inativo') THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Status de curso invalido.';
    END IF;

    UPDATE curso
    SET status = p_status
    WHERE codigo = p_codigo;
END$$

-- Exclui um curso e seus dados dependentes de forma atomica.
DROP PROCEDURE IF EXISTS sp_excluir_curso$$
CREATE PROCEDURE sp_excluir_curso(IN p_codigo INT)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;
    DELETE FROM comentario_aula
    WHERE aula_id IN (SELECT id FROM aula WHERE curso_id = p_codigo);
    DELETE FROM imagem_aula
    WHERE aula_id IN (SELECT id FROM aula WHERE curso_id = p_codigo);
    DELETE FROM aula WHERE curso_id = p_codigo;
    DELETE FROM matricula_curso WHERE curso_codigo = p_codigo;
    DELETE FROM curso_salvo WHERE curso_codigo = p_codigo;
    DELETE FROM curso WHERE codigo = p_codigo;
    COMMIT;
END$$

-- Cadastra uma aula e, se informada, sua imagem de apoio.
DROP PROCEDURE IF EXISTS sp_cadastrar_aula$$
CREATE PROCEDURE sp_cadastrar_aula(
    IN p_curso_id INT,
    IN p_titulo VARCHAR(150),
    IN p_descricao VARCHAR(450),
    IN p_url VARCHAR(150),
    IN p_url_imagem VARCHAR(255)
)
BEGIN
    DECLARE v_aula_id INT;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;
    INSERT INTO aula (curso_id, titulo, descricao, url)
    VALUES (p_curso_id, p_titulo, p_descricao, p_url);

    SET v_aula_id = LAST_INSERT_ID();

    IF p_url_imagem IS NOT NULL AND p_url_imagem <> '' THEN
        INSERT INTO imagem_aula (aula_id, url_imagem)
        VALUES (v_aula_id, p_url_imagem);
    END IF;

    COMMIT;
END$$

-- Exclui uma aula e suas imagens de apoio de forma atomica.
DROP PROCEDURE IF EXISTS sp_excluir_aula$$
CREATE PROCEDURE sp_excluir_aula(IN p_aula_id INT)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;
    DELETE FROM comentario_aula WHERE aula_id = p_aula_id;
    DELETE FROM imagem_aula WHERE aula_id = p_aula_id;
    DELETE FROM aula WHERE id = p_aula_id;
    COMMIT;
END$$

-- Adiciona um comentario a uma aula.
DROP PROCEDURE IF EXISTS sp_comentar_aula$$
CREATE PROCEDURE sp_comentar_aula(
    IN p_aula_id INT,
    IN p_aluno_matricula INT,
    IN p_comentario VARCHAR(500)
)
BEGIN
    INSERT INTO comentario_aula (aula_id, aluno_matricula, comentario)
    VALUES (p_aula_id, p_aluno_matricula, p_comentario);
END$$

-- Matricula um aluno; se ja existir a mesma matricula, nao duplica.
DROP PROCEDURE IF EXISTS sp_matricular_aluno$$
CREATE PROCEDURE sp_matricular_aluno(
    IN p_aluno_matricula INT,
    IN p_curso_codigo INT
)
BEGIN
    INSERT IGNORE INTO matricula_curso (aluno_matricula, curso_codigo)
    VALUES (p_aluno_matricula, p_curso_codigo);
END$$

-- Cancela a matricula de um aluno em um curso.
DROP PROCEDURE IF EXISTS sp_cancelar_matricula$$
CREATE PROCEDURE sp_cancelar_matricula(
    IN p_aluno_matricula INT,
    IN p_curso_codigo INT
)
BEGIN
    DELETE FROM matricula_curso
    WHERE aluno_matricula = p_aluno_matricula
      AND curso_codigo = p_curso_codigo;
END$$

-- Alterna um curso salvo e devolve o estado final em p_salvo (1 ou 0).
DROP PROCEDURE IF EXISTS sp_alternar_curso_salvo$$
CREATE PROCEDURE sp_alternar_curso_salvo(
    IN p_aluno_matricula INT,
    IN p_curso_codigo INT,
    OUT p_salvo TINYINT
)
BEGIN
    IF EXISTS (
        SELECT 1
        FROM curso_salvo
        WHERE aluno_matricula = p_aluno_matricula
          AND curso_codigo = p_curso_codigo
    ) THEN
        DELETE FROM curso_salvo
        WHERE aluno_matricula = p_aluno_matricula
          AND curso_codigo = p_curso_codigo;
        SET p_salvo = 0;
    ELSE
        INSERT IGNORE INTO curso_salvo (aluno_matricula, curso_codigo)
        VALUES (p_aluno_matricula, p_curso_codigo);
        SET p_salvo = 1;
    END IF;
END$$

-- Atualiza ou remove a foto do aluno; passe NULL para remover.
DROP PROCEDURE IF EXISTS sp_atualizar_foto_aluno$$
CREATE PROCEDURE sp_atualizar_foto_aluno(
    IN p_matricula INT,
    IN p_foto VARCHAR(255)
)
BEGIN
    UPDATE aluno
    SET foto = p_foto
    WHERE matricula = p_matricula;
END$$

DELIMITER ;

-- Exemplos de uso no MySQL:
-- CALL sp_matricular_aluno(1, 1);
-- CALL sp_cancelar_matricula(1, 1);
-- CALL sp_alterar_status_curso(1, 'inativo');
-- CALL sp_excluir_curso(1);
-- CALL sp_comentar_aula(1, 1, 'Comentario de exemplo');
-- CALL sp_cadastrar_aula(1, 'Aula nova', 'Descricao', 'https://exemplo.com/video', NULL);
-- CALL sp_atualizar_foto_aluno(1, NULL);
-- CALL sp_alternar_curso_salvo(1, 1, @salvo);
-- SELECT @salvo AS curso_salvo;
