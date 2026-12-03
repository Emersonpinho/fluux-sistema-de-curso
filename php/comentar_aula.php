<?php
// Endpoint para envio de comentários nas aulas (tabela comentario_aula)
session_start();

if (!isset($_SESSION["usuario_id"]) || $_SESSION["tipo_usuario"] !== "aluno") {
    header("Location: ../pages/login.php");
    exit;
}

require_once "conexao.php";

/** @var mysqli $conexao */

$matricula = (int)$_SESSION["usuario_id"];
$aula_id   = isset($_POST["aula_id"]) ? (int)$_POST["aula_id"] : 0;
$curso_id  = isset($_POST["curso_id"]) ? (int)$_POST["curso_id"] : 1;
$comentario = isset($_POST["comentario"]) ? trim($_POST["comentario"]) : "";

if ($aula_id <= 0) {
    header("Location: ../aulas/aula.php?curso_id=$curso_id");
    exit;
}

// Comentário vazio ou acima do limite
if ($comentario === "" || mb_strlen($comentario) > 500) {
    header("Location: ../aulas/aula.php?curso_id=$curso_id&aula_id=$aula_id&msg=comentario_vazio#comentarios");
    exit;
}

$stmt = mysqli_prepare($conexao, "CALL sp_comentar_aula(?, ?, ?)");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "iis", $aula_id, $matricula, $comentario);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} else {
    $ok = false;
}

if ($ok) {
    header("Location: ../aulas/aula.php?curso_id=$curso_id&aula_id=$aula_id&msg=comentario_enviado#comentarios");
} else {
    header("Location: ../aulas/aula.php?curso_id=$curso_id&aula_id=$aula_id&msg=erro_comentario#comentarios");
}
exit;