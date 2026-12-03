<?php

require_once "verifica_adm.php";
require_once "conexao.php";

/** @var mysqli $conexao */

$matricula = isset($_GET["matricula"]) ? (int)$_GET["matricula"] : 0;

if ($matricula <= 0) {
    header("Location: ../admin/alunos.php?erro=matricula_invalida");
    exit;
}

// O procedimento tambem remove comentarios, matriculas e cursos salvos do aluno.
$stmt = mysqli_prepare($conexao, "CALL sp_excluir_aluno(?)");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $matricula);
    $resultado = mysqli_stmt_execute($stmt);
    $erro_msg = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
} else {
    $resultado = false;
    $erro_msg = mysqli_error($conexao);
}

if ($resultado) {
    mysqli_close($conexao);
    header("Location: ../admin/alunos.php?sucesso=excluido");
    exit;
} else {
    mysqli_close($conexao);
    header("Location: ../admin/alunos.php?erro=sql&msg=" . urlencode($erro_msg));
    exit;
}
?>
