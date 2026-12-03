<?php

require "conexao.php";

/** @var mysqli $conexao */

$nome = isset($_POST["nome"]) ? trim($_POST["nome"]) : "";
$cpf = isset($_POST["cpf"]) ? preg_replace('/[^0-9]/', '', $_POST["cpf"]) : "";
$email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$confirmar_email = isset($_POST["confirmar_email"]) ? trim($_POST["confirmar_email"]) : "";
$senha = isset($_POST["senha"]) ? $_POST["senha"] : "";
$confirmar_senha = isset($_POST["confirmar_senha"]) ? $_POST["confirmar_senha"] : "";
$nivel_id = isset($_POST["nivel_id"]) ? (int)$_POST["nivel_id"] : 1;

if (empty($nome) || empty($cpf) || empty($email) || empty($confirmar_email) || empty($senha) || empty($confirmar_senha)) {
    mysqli_close($conexao);
    header("Location: ../pages/cadastro.php?erro=campos");
    exit;
}

if (strcasecmp($email, $confirmar_email) !== 0) {
    mysqli_close($conexao);
    header("Location: ../pages/cadastro.php?erro=email");
    exit;
}

if ($senha !== $confirmar_senha) {
    mysqli_close($conexao);
    header("Location: ../pages/cadastro.php?erro=senha");
    exit;
}

/* =====================================================
   PROCESSAMENTO DA FOTO DE PERFIL (OPCIONAL)
===================================================== */
$foto_caminho_bd = null;

if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
        mysqli_close($conexao);
        header("Location: ../pages/cadastro.php?erro=upload_foto");
        exit;
    }

    $tamanho_maximo = 3 * 1024 * 1024; // 3MB
    if ($_FILES["foto"]["size"] > $tamanho_maximo) {
        mysqli_close($conexao);
        header("Location: ../pages/cadastro.php?erro=tamanho_imagem");
        exit;
    }

    $nome_original = $_FILES["foto"]["name"];
    $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));
    $extensoes_permitidas = array("jpg", "jpeg", "png", "webp", "gif");

    if (!in_array($extensao, $extensoes_permitidas)) {
        mysqli_close($conexao);
        header("Location: ../pages/cadastro.php?erro=extensao_imagem");
        exit;
    }

    $tmp_name = $_FILES["foto"]["tmp_name"];
    $dados_imagem = @getimagesize($tmp_name);
    if ($dados_imagem === false) {
        mysqli_close($conexao);
        header("Location: ../pages/cadastro.php?erro=imagem_invalida");
        exit;
    }

    $pasta_usuarios = __DIR__ . "/../uploads/usuarios/";
    if (!is_dir($pasta_usuarios)) {
        mkdir($pasta_usuarios, 0777, true);
    }

    $nome_arquivo = "aluno_" . time() . "_" . uniqid() . "." . $extensao;
    $caminho_destino = $pasta_usuarios . $nome_arquivo;

    if (move_uploaded_file($tmp_name, $caminho_destino)) {
        $foto_caminho_bd = "uploads/usuarios/" . $nome_arquivo;
    }
}

/* =====================================================
   GARANTE QUE OS NÍVEIS EXISTAM AUTOMATICAMENTE
===================================================== */
mysqli_query($conexao, "INSERT IGNORE INTO nivel (id, nome) VALUES (1, 'Iniciante'), (2, 'Intermediário'), (3, 'Avançado')");

/* =====================================================
   CADASTRA O ALUNO PELO PROCEDIMENTO DO MYSQL
===================================================== */
$stmt = mysqli_prepare($conexao, "CALL sp_cadastrar_aluno(?, ?, ?, ?, ?, ?)");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssssis", $nome, $cpf, $email, $senha, $nivel_id, $foto_caminho_bd);
    $resultado = mysqli_stmt_execute($stmt);
    $erro_cod = mysqli_stmt_errno($stmt);
    mysqli_stmt_close($stmt);
} else {
    $resultado = false;
    $erro_cod = mysqli_errno($conexao);
}

if ($resultado) {
    mysqli_close($conexao);
    header("Location: ../pages/login.php?cadastro=sucesso");
    exit;
} else {
    // Se falhou a inserção e tinha feito upload da foto, limpa o arquivo enviado
    if ($foto_caminho_bd !== null && file_exists(__DIR__ . "/../" . $foto_caminho_bd)) {
        @unlink(__DIR__ . "/../" . $foto_caminho_bd);
    }
    mysqli_close($conexao);
    if ($erro_cod == 1062) {
        header("Location: ../pages/cadastro.php?erro=duplicado");
    } else {
        header("Location: ../pages/cadastro.php?erro=1");
    }
    exit;
}

?>
