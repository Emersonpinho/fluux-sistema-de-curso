<?php
require_once "verifica_adm.php";
require_once "conexao.php";

/** @var mysqli $conexao */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../admin/cursos.php");
    exit;
}

$curso_id  = isset($_POST["curso_id"]) ? (int)$_POST["curso_id"] : 0;
$titulo    = isset($_POST["titulo"]) ? trim($_POST["titulo"]) : "";
$descricao = isset($_POST["descricao"]) ? trim($_POST["descricao"]) : "";
$url       = isset($_POST["url"]) ? trim($_POST["url"]) : "";
$url_imagem= isset($_POST["url_imagem"]) ? trim($_POST["url_imagem"]) : "";

if ($curso_id <= 0 || empty($titulo)) {
    header("Location: ../admin/gerenciar_aulas.php?curso_id=$curso_id&erro=campos_obrigatorios");
    exit;
}

$stmt = mysqli_prepare($conexao, "CALL sp_cadastrar_aula(?, ?, ?, ?, ?)");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "issss", $curso_id, $titulo, $descricao, $url, $url_imagem);
    $resultado = mysqli_stmt_execute($stmt);
    $erro = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
} else {
    $resultado = false;
    $erro = mysqli_error($conexao);
}

if ($resultado) {
    header("Location: ../admin/gerenciar_aulas.php?curso_id=$curso_id&sucesso=cadastrada");
    exit;
} else {
    header("Location: ../admin/gerenciar_aulas.php?curso_id=$curso_id&erro=" . urlencode($erro));
    exit;
}
