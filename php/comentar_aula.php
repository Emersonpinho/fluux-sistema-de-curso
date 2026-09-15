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

$comentario_esc = mysqli_real_escape_string($conexao, $comentario);

$sql = "INSERT INTO comentario_aula (aula_id, aluno_matricula, comentario)
        VALUES ($aula_id, $matricula, '$comentario_esc')";

$ok = mysqli_query($conexao, $sql);

if ($ok) {
    header("Location: ../aulas/aula.php?curso_id=$curso_id&aula_id=$aula_id&msg=comentario_enviado#comentarios");
} else {
    header("Location: ../aulas/aula.php?curso_id=$curso_id&aula_id=$aula_id&msg=erro_comentario#comentarios");
}
exit;