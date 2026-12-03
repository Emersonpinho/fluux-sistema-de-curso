<?php
require_once "verifica_adm.php";
require_once "conexao.php";

/** @var mysqli $conexao */

$aula_id  = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$curso_id = isset($_GET["curso_id"]) ? (int)$_GET["curso_id"] : 0;

if ($aula_id <= 0) {
    header("Location: ../admin/cursos.php");
    exit;
}

$stmt = mysqli_prepare($conexao, "CALL sp_excluir_aula(?)");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $aula_id);
    $resultado = mysqli_stmt_execute($stmt);
    $erro = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
} else {
    $resultado = false;
    $erro = mysqli_error($conexao);
}

if ($resultado) {
    header("Location: ../admin/gerenciar_aulas.php?curso_id=$curso_id&sucesso=excluida");
} else {
    header("Location: ../admin/gerenciar_aulas.php?curso_id=$curso_id&erro=" . urlencode($erro));
}
exit;
