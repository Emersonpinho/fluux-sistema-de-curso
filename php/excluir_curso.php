<?php
require_once "verifica_adm.php";
require_once "conexao.php";

/** @var mysqli $conexao */

function fluuxTokensIguais($esperado, $recebido) {
    if (function_exists("hash_equals")) {
        return hash_equals($esperado, $recebido);
    }

    if (strlen($esperado) !== strlen($recebido)) {
        return false;
    }

    $diferenca = 0;
    for ($i = 0; $i < strlen($esperado); $i++) {
        $diferenca |= ord($esperado[$i]) ^ ord($recebido[$i]);
    }

    return $diferenca === 0;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../admin/cursos.php");
    exit;
}

$codigo = isset($_POST["codigo"]) ? (int)$_POST["codigo"] : 0;
$token_sessao = isset($_SESSION["csrf_token"]) ? $_SESSION["csrf_token"] : "";
$token_post = isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "";

if ($codigo <= 0 || !is_string($token_sessao) || !is_string($token_post) ||
    $token_sessao === "" || !fluuxTokensIguais($token_sessao, $token_post)) {
    mysqli_close($conexao);
    header("Location: ../admin/cursos.php?erro=exclusao&msg=" . urlencode("solicitacao invalida"));
    exit;
}

$stmt = mysqli_prepare($conexao, "SELECT url_imagem FROM curso WHERE codigo = ?");
if (!$stmt) {
    $erro_msg = mysqli_error($conexao);
    mysqli_close($conexao);
    header("Location: ../admin/cursos.php?erro=exclusao&msg=" . urlencode($erro_msg));
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $codigo);
$resultado = mysqli_stmt_execute($stmt);
$erro_msg = mysqli_stmt_error($stmt);
if ($resultado) {
    mysqli_stmt_bind_result($stmt, $url_imagem);
    $curso_encontrado = mysqli_stmt_fetch($stmt);
} else {
    $curso_encontrado = false;
}
mysqli_stmt_close($stmt);

if (!$resultado) {
    mysqli_close($conexao);
    header("Location: ../admin/cursos.php?erro=exclusao&msg=" . urlencode($erro_msg));
    exit;
}

if (!$curso_encontrado) {
    mysqli_close($conexao);
    header("Location: ../admin/cursos.php?erro=curso_nao_encontrado");
    exit;
}

$arquivo_capa = null;
if (is_string($url_imagem) && strpos($url_imagem, "uploads/cursos/") === 0) {
    $diretorio_uploads = realpath(__DIR__ . "/../uploads/cursos");
    $caminho_capa = realpath(__DIR__ . "/../" . $url_imagem);
    if ($diretorio_uploads && $caminho_capa && is_file($caminho_capa)) {
        $prefixo_uploads = strtolower($diretorio_uploads . DIRECTORY_SEPARATOR);
        if (strpos(strtolower($caminho_capa), $prefixo_uploads) === 0) {
            $arquivo_capa = $caminho_capa;
        }
    }
}

$stmt = mysqli_prepare($conexao, "CALL sp_excluir_curso(?)");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $codigo);
    $resultado = mysqli_stmt_execute($stmt);
    $erro_msg = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
} else {
    $resultado = false;
    $erro_msg = mysqli_error($conexao);
}

if (!$resultado) {
    mysqli_close($conexao);
    header("Location: ../admin/cursos.php?erro=exclusao&msg=" . urlencode($erro_msg));
    exit;
}

$aviso = "";
if ($arquivo_capa && !unlink($arquivo_capa)) {
    $aviso = "&aviso=imagem";
}

mysqli_close($conexao);
header("Location: ../admin/cursos.php?sucesso=excluido" . $aviso);
exit;
?>
