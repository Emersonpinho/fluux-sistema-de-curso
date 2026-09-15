<?php
/**
 * Auto-seeding para a tabela comentario_aula
 * Garante que a tabela de comentários exista no banco.
 */

if (!isset($conexao)) {
    require_once "conexao.php";
}

/** @var mysqli $conexao */

if (!isset($conexao)) {
    return;
}

// 1. Garante que a coluna foto exista na tabela aluno (necessária para exibir o autor do comentário)
$check_foto = mysqli_query($conexao, "SHOW COLUMNS FROM aluno LIKE 'foto'");
if ($check_foto && mysqli_num_rows($check_foto) === 0) {
    mysqli_query($conexao, "ALTER TABLE aluno ADD COLUMN foto VARCHAR(255) NULL DEFAULT NULL");
}

// 2. Garante que a tabela de comentários exista
mysqli_query($conexao, "
    CREATE TABLE IF NOT EXISTS comentario_aula (
        id int not null auto_increment primary key,
        aula_id int not null,
        aluno_matricula int not null,
        comentario varchar(500) not null,
        data_criacao datetime not null default current_timestamp,
        foreign key (aula_id) references aula(id),
        foreign key (aluno_matricula) references aluno(matricula)
    )
");