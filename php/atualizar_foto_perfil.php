<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../pages/login.php");
    exit;
}

require_once "conexao.php";
/** @var mysqli $conexao */
$matricula = (int)$_SESSION["usuario_id"];

// 1. AÇÃO DE REMOVER FOTO
if (isset($_GET["remover"]) && $_GET["remover"] == "1") {
    // Guarda a foto atual para apagar o arquivo somente depois de atualizar o banco.
    $arquivo_antigo = null;
    $res = mysqli_query($conexao, "SELECT foto FROM vw_alunos WHERE matricula = $matricula");
    if ($res && $row = mysqli_fetch_assoc($res)) {
        if (!empty($row["foto"])) {
            $arquivo_antigo = __DIR__ . "/../" . ltrim($row["foto"], "/");
        }
    }

    $foto_nula = null;
    $stmt = mysqli_prepare($conexao, "CALL sp_atualizar_foto_aluno(?, ?)");
    if (!$stmt) {
        die("Erro ao preparar a remoção da foto: " . mysqli_error($conexao));
    }
    mysqli_stmt_bind_param($stmt, "is", $matricula, $foto_nula);
    if (!mysqli_stmt_execute($stmt)) {
        $erro = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
        die("Erro ao remover a foto do banco: " . $erro);
    }
    mysqli_stmt_close($stmt);
    if ($arquivo_antigo && file_exists($arquivo_antigo) && is_file($arquivo_antigo)) {
        @unlink($arquivo_antigo);
    }
    $_SESSION["usuario_foto"] = "";
    mysqli_close($conexao);
    header("Location: ../perfil/perfil.php?msg=foto_removida");
    exit;
}

// 2. AÇÃO DE ATUALIZAR / ENVIAR FOTO
if (isset($_FILES["nova_foto"]) && $_FILES["nova_foto"]["error"] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES["nova_foto"]["error"] !== UPLOAD_ERR_OK) {
        header("Location: ../perfil/perfil.php?erro_foto=falha_upload");
        exit;
    }

    // Limite de 3MB
    $tamanho_maximo = 3 * 1024 * 1024;
    if ($_FILES["nova_foto"]["size"] > $tamanho_maximo) {
        header("Location: ../perfil/perfil.php?erro_foto=tamanho");
        exit;
    }

    // Extensões permitidas
    $nome_original = $_FILES["nova_foto"]["name"];
    $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));
    $extensoes_permitidas = array("jpg", "jpeg", "png", "webp", "gif");

    if (!in_array($extensao, $extensoes_permitidas)) {
        header("Location: ../perfil/perfil.php?erro_foto=extensao");
        exit;
    }

    // Validação com getimagesize
    $tmp_name = $_FILES["nova_foto"]["tmp_name"];
    $dados_imagem = @getimagesize($tmp_name);
    if ($dados_imagem === false) {
        header("Location: ../perfil/perfil.php?erro_foto=invalida");
        exit;
    }

    // Pasta de uploads
    $pasta_usuarios = __DIR__ . "/../uploads/usuarios/";
    if (!is_dir($pasta_usuarios)) {
        mkdir($pasta_usuarios, 0777, true);
    }

    // Guarda a foto anterior para removê-la depois que o banco for atualizado.
    $arquivo_antigo = null;
    $res = mysqli_query($conexao, "SELECT foto FROM vw_alunos WHERE matricula = $matricula");
    if ($res && $row = mysqli_fetch_assoc($res)) {
        if (!empty($row["foto"])) {
            $arquivo_antigo = __DIR__ . "/../" . ltrim($row["foto"], "/");
        }
    }

    // Salva o novo arquivo
    $nome_arquivo = "aluno_" . $matricula . "_" . time() . "_" . uniqid() . "." . $extensao;
    $caminho_destino = $pasta_usuarios . $nome_arquivo;
    $caminho_bd = "uploads/usuarios/" . $nome_arquivo;

    if (move_uploaded_file($tmp_name, $caminho_destino)) {
        $stmt = mysqli_prepare($conexao, "CALL sp_atualizar_foto_aluno(?, ?)");
        if (!$stmt) {
            @unlink($caminho_destino);
            die("Erro ao preparar a atualização da foto: " . mysqli_error($conexao));
        }
        mysqli_stmt_bind_param($stmt, "is", $matricula, $caminho_bd);
        if (!mysqli_stmt_execute($stmt)) {
            $erro = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            @unlink($caminho_destino);
            die("Erro ao atualizar a foto no banco: " . $erro);
        }
        mysqli_stmt_close($stmt);
        if ($arquivo_antigo && file_exists($arquivo_antigo) && is_file($arquivo_antigo)) {
            @unlink($arquivo_antigo);
        }
        $_SESSION["usuario_foto"] = $caminho_bd;
        mysqli_close($conexao);
        header("Location: ../perfil/perfil.php?msg=foto_atualizada");
        exit;
    } else {
        mysqli_close($conexao);
        header("Location: ../perfil/perfil.php?erro_foto=erro_salvar");
        exit;
    }
}

// Se não enviou nada
header("Location: ../perfil/perfil.php");
exit;
