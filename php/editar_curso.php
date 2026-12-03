<?php

require_once "verifica_adm.php";
require_once "conexao.php";

/** @var mysqli $conexao */

/* =====================================================
   RECEBE OS DADOS DO FORMULÁRIO DE EDIÇÃO DE CURSO
===================================================== */

$codigo   = isset($_POST["codigo"]) ? (int)$_POST["codigo"] : 0;
$nome     = isset($_POST["nome"]) ? trim($_POST["nome"]) : "";
$nivel_id = isset($_POST["nivel_id"]) ? (int)$_POST["nivel_id"] : 1;
$duracao  = isset($_POST["duracao"]) ? (int)$_POST["duracao"] : 0;
$status   = isset($_POST["status"]) ? trim($_POST["status"]) : "ativo";
$ementa   = isset($_POST["ementa"]) ? trim($_POST["ementa"]) : "";

// Garante valores válidos para o status
if ($status !== "inativo") {
    $status = "ativo";
}

// Função auxiliar para redirecionamento com mensagens em caso de erro
function redirecionarErroEdicao($codigo, $tipo_erro, $mensagem_amigavel) {
    $params = array(
        "codigo" => $codigo,
        "erro"   => $tipo_erro,
        "msg"    => $mensagem_amigavel
    );
    header("Location: ../admin/editar_curso.php?" . http_build_query($params));
    exit;
}

// 1. Validação dos campos obrigatórios
if ($codigo <= 0) {
    header("Location: ../admin/cursos.php?erro=codigo_invalido");
    exit;
}

if (empty($nome)) {
    redirecionarErroEdicao($codigo, "campos_invalidos", "O nome do curso é obrigatório.");
}

if ($duracao <= 0) {
    redirecionarErroEdicao($codigo, "campos_invalidos", "A carga horária deve ser maior que zero.");
}

// 2. Busca o curso existente no banco de dados
$sql_check = "SELECT codigo, url_imagem FROM curso WHERE codigo = $codigo";
$res_check = mysqli_query($conexao, $sql_check);

if (!$res_check || mysqli_num_rows($res_check) === 0) {
    header("Location: ../admin/cursos.php?erro=curso_nao_encontrado");
    exit;
}

$curso_atual = mysqli_fetch_assoc($res_check);
$url_imagem_final = $curso_atual["url_imagem"];
$nova_imagem_salva = null;

// 3. Verifica se uma nova imagem foi enviada pelo formulário
if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] !== UPLOAD_ERR_NO_FILE) {

    // Verifica erros de upload do servidor
    if ($_FILES["imagem"]["error"] !== UPLOAD_ERR_OK) {
        $msg_upload = "Ocorreu uma falha no upload da nova imagem. Por favor, tente novamente.";
        if ($_FILES["imagem"]["error"] === UPLOAD_ERR_INI_SIZE || $_FILES["imagem"]["error"] === UPLOAD_ERR_FORM_SIZE) {
            $msg_upload = "A nova imagem excede o tamanho máximo configurado no servidor.";
        }
        redirecionarErroEdicao($codigo, "upload", $msg_upload);
    }

    // Validação do tamanho do arquivo (limite de 3MB)
    $tamanho_maximo = 3 * 1024 * 1024; // 3MB em bytes
    if ($_FILES["imagem"]["size"] > $tamanho_maximo) {
        redirecionarErroEdicao($codigo, "tamanho", "A imagem selecionada é muito grande. O tamanho máximo permitido é de 3MB.");
    }

    // Validação da extensão usando a função pronta pathinfo()
    $nome_original = $_FILES["imagem"]["name"];
    $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));
    $extensoes_permitidas = array("jpg", "jpeg", "png", "webp", "gif");

    if (!in_array($extensao, $extensoes_permitidas)) {
        redirecionarErroEdicao($codigo, "extensao", "Extensão de imagem não permitida. Envie arquivos JPG, JPEG, PNG, WEBP ou GIF.");
    }

    // Validação com getimagesize() para certificar que é uma imagem real
    $caminho_temporario = $_FILES["imagem"]["tmp_name"];
    $dados_imagem = @getimagesize($caminho_temporario);

    if ($dados_imagem === false) {
        redirecionarErroEdicao($codigo, "imagem_invalida", "O arquivo enviado não é uma imagem válida ou está danificado.");
    }

    $mimes_permitidos = array("image/jpeg", "image/pjpeg", "image/png", "image/x-png", "image/webp", "image/gif");
    if (!isset($dados_imagem["mime"]) || !in_array($dados_imagem["mime"], $mimes_permitidos)) {
        redirecionarErroEdicao($codigo, "extensao", "O tipo de imagem enviado não é compatível. Utilize JPG, PNG ou WEBP.");
    }

    // Salva a nova imagem na pasta de uploads
    $pasta_uploads = __DIR__ . "/../uploads/cursos/";
    if (!is_dir($pasta_uploads)) {
        mkdir($pasta_uploads, 0777, true);
    }

    $nome_novo_arquivo = "curso_" . uniqid() . "_" . time() . "." . $extensao;
    $caminho_final = $pasta_uploads . $nome_novo_arquivo;

    if (!move_uploaded_file($caminho_temporario, $caminho_final)) {
        redirecionarErroEdicao($codigo, "upload", "Não foi possível salvar o novo arquivo no servidor.");
    }

    $url_imagem_final = "uploads/cursos/" . $nome_novo_arquivo;
    $nova_imagem_salva = $caminho_final;
}

/* =====================================================
   ATUALIZA OS DADOS E O STATUS DO CURSO EM UMA TRANSACAO
===================================================== */
$resultado = mysqli_query($conexao, "START TRANSACTION");
$erro_msg = $resultado ? "" : mysqli_error($conexao);

if ($resultado) {
    $stmt = mysqli_prepare($conexao, "CALL sp_editar_curso(?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "issiis", $codigo, $nome, $ementa, $nivel_id, $duracao, $url_imagem_final);
        $resultado = mysqli_stmt_execute($stmt);
        $erro_msg = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    } else {
        $resultado = false;
        $erro_msg = mysqli_error($conexao);
    }
}

if ($resultado) {
    $stmt = mysqli_prepare($conexao, "CALL sp_alterar_status_curso(?, ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "is", $codigo, $status);
        $resultado = mysqli_stmt_execute($stmt);
        $erro_msg = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    } else {
        $resultado = false;
        $erro_msg = mysqli_error($conexao);
    }
}

if ($resultado) {
    $resultado = mysqli_commit($conexao);
    if (!$resultado) {
        $erro_msg = mysqli_error($conexao);
        mysqli_rollback($conexao);
    }
} else {
    mysqli_rollback($conexao);
}

if ($resultado) {
    // Se substituiu a imagem e a anterior ficava na pasta uploads/cursos, remove o arquivo antigo
    if ($nova_imagem_salva && !empty($curso_atual["url_imagem"])) {
        $arquivo_antigo = __DIR__ . "/../" . ltrim($curso_atual["url_imagem"], "/");
        if (strpos($curso_atual["url_imagem"], "uploads/cursos/") === 0 && file_exists($arquivo_antigo)) {
            @unlink($arquivo_antigo);
        }
    }

    mysqli_close($conexao);
    header("Location: ../admin/cursos.php?sucesso=editado");
    exit;
} else {
    // Se o banco falhar, desfaz a gravação da nova imagem
    if ($nova_imagem_salva && file_exists($nova_imagem_salva)) {
        @unlink($nova_imagem_salva);
    }
    mysqli_close($conexao);
    redirecionarErroEdicao($codigo, "sql", "Erro ao gravar as alterações no banco de dados: " . $erro_msg);
}
?>
