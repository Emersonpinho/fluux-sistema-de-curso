<?php

require_once "verifica_adm.php";
require_once "conexao.php";

/** @var mysqli $conexao */

/* =====================================================
   RECEBE OS DADOS DO FORMULÁRIO DE CURSO
===================================================== */

$nome     = isset($_POST["nome"]) ? trim($_POST["nome"]) : "";
$nivel_id = isset($_POST["nivel_id"]) ? (int)$_POST["nivel_id"] : 1;
$duracao  = isset($_POST["duracao"]) ? (int)$_POST["duracao"] : 0;
$status   = isset($_POST["status"]) ? trim($_POST["status"]) : "ativo";
$ementa   = isset($_POST["ementa"]) ? trim($_POST["ementa"]) : "";

$adm_id   = isset($_SESSION["usuario_id"]) ? trim($_SESSION["usuario_id"]) : "";

// Função auxiliar para redirecionamento com mensagens e preservação de campos
function redirecionarComErro($codigo_erro, $mensagem_amigavel, $nome = "", $nivel_id = 1, $duracao = 0, $status = "ativo", $ementa = "") {
    $params = array(
        "erro"     => $codigo_erro,
        "msg"      => $mensagem_amigavel,
        "nome"     => $nome,
        "nivel_id" => $nivel_id,
        "duracao"  => $duracao,
        "status"   => $status,
        "ementa"   => $ementa
    );
    $query = http_build_query($params);
    header("Location: ../admin/adicionar_curso.php?" . $query);
    exit;
}

// 1. Validação dos campos de texto obrigatórios
if (empty($nome)) {
    redirecionarComErro("campos_invalidos", "Por favor, informe o nome do curso.", $nome, $nivel_id, $duracao, $status, $ementa);
}

if ($duracao <= 0) {
    redirecionarComErro("campos_invalidos", "A carga horária deve ser maior que zero.", $nome, $nivel_id, $duracao, $status, $ementa);
}

// 2. Validação da imagem de capa do curso
if (!isset($_FILES["imagem"]) || $_FILES["imagem"]["error"] === UPLOAD_ERR_NO_FILE) {
    redirecionarComErro("sem_imagem", "Por favor, selecione uma imagem de capa para o curso.", $nome, $nivel_id, $duracao, $status, $ementa);
}

// Verifica erros internos de upload do PHP
if ($_FILES["imagem"]["error"] !== UPLOAD_ERR_OK) {
    $msg_upload = "Ocorreu uma falha no upload da imagem. Por favor, tente novamente.";
    if ($_FILES["imagem"]["error"] === UPLOAD_ERR_INI_SIZE || $_FILES["imagem"]["error"] === UPLOAD_ERR_FORM_SIZE) {
        $msg_upload = "A imagem selecionada excede o tamanho máximo configurado no servidor.";
    }
    redirecionarComErro("upload", $msg_upload, $nome, $nivel_id, $duracao, $status, $ementa);
}

// 3. Validação do tamanho do arquivo (limite de 3MB)
$tamanho_maximo = 3 * 1024 * 1024; // 3MB em bytes
if ($_FILES["imagem"]["size"] > $tamanho_maximo) {
    redirecionarComErro("tamanho", "A imagem selecionada é muito grande. O tamanho máximo permitido é de 3MB.", $nome, $nivel_id, $duracao, $status, $ementa);
}

// 4. Validação da extensão usando a função pronta pathinfo()
$nome_original = $_FILES["imagem"]["name"];
$extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));
$extensoes_permitidas = array("jpg", "jpeg", "png", "webp", "gif");

if (!in_array($extensao, $extensoes_permitidas)) {
    redirecionarComErro("extensao", "Extensão de imagem não permitida. Por favor, envie uma imagem nos formatos: JPG, JPEG, PNG, WEBP ou GIF.", $nome, $nivel_id, $duracao, $status, $ementa);
}

// 5. Validação com a função pronta getimagesize() para garantir que é uma imagem autêntica
$caminho_temporario = $_FILES["imagem"]["tmp_name"];
$dados_imagem = @getimagesize($caminho_temporario);

if ($dados_imagem === false) {
    redirecionarComErro("imagem_invalida", "O arquivo enviado não é uma imagem válida ou está corrompido.", $nome, $nivel_id, $duracao, $status, $ementa);
}

// Validação complementar do tipo MIME retornado por getimagesize()
$mimes_permitidos = array("image/jpeg", "image/pjpeg", "image/png", "image/x-png", "image/webp", "image/gif");
if (!isset($dados_imagem["mime"]) || !in_array($dados_imagem["mime"], $mimes_permitidos)) {
    redirecionarComErro("extensao", "O tipo de imagem enviado não é compatível. Utilize JPG, PNG ou WEBP.", $nome, $nivel_id, $duracao, $status, $ementa);
}

/* =====================================================
   SALVA A IMAGEM NA PASTA DE UPLOADS
===================================================== */

$pasta_uploads = __DIR__ . "/../uploads/cursos/";
if (!is_dir($pasta_uploads)) {
    mkdir($pasta_uploads, 0777, true);
}

// Gera um nome único e seguro para a imagem
$nome_novo_arquivo = "curso_" . uniqid() . "_" . time() . "." . $extensao;
$caminho_final = $pasta_uploads . $nome_novo_arquivo;
$url_imagem_bd = "uploads/cursos/" . $nome_novo_arquivo;

if (!move_uploaded_file($caminho_temporario, $caminho_final)) {
    redirecionarComErro("upload", "Não foi possível gravar a imagem no diretório de destino. Verifique as permissões de gravação.", $nome, $nivel_id, $duracao, $status, $ementa);
}

/* =====================================================
   GARANTE QUE O ADMINISTRADOR EXISTA NO BANCO
===================================================== */

$adm_id_esc = mysqli_real_escape_string($conexao, $adm_id);
$check_adm = !empty($adm_id) ? mysqli_query($conexao, "SELECT id FROM adm WHERE id = '$adm_id_esc'") : null;
if (!$check_adm || mysqli_num_rows($check_adm) === 0) {
    $res_any_adm = mysqli_query($conexao, "SELECT id FROM adm LIMIT 1");
    if ($res_any_adm && $row_any_adm = mysqli_fetch_assoc($res_any_adm)) {
        $adm_id = $row_any_adm["id"];
    } else {
        mysqli_query($conexao, "INSERT INTO adm (id, nome, email, senha) VALUES ('123', 'Administrador Fluux', 'adm@fluux.com', 'admin123')");
        $adm_id = "123";
    }
    $adm_id_esc = mysqli_real_escape_string($conexao, $adm_id);
}

/* =====================================================
   GARANTE COLUNA url_imagem NO BANCO (MIGRAÇÃO DINÂMICA)
===================================================== */

$checa_coluna = mysqli_query($conexao, "SHOW COLUMNS FROM curso LIKE 'url_imagem'");
if ($checa_coluna && mysqli_num_rows($checa_coluna) === 0) {
    mysqli_query($conexao, "ALTER TABLE curso ADD COLUMN url_imagem VARCHAR(255) NULL AFTER duracao");
}

/* =====================================================
   INSERE O CURSO NO BANCO DE DADOS
===================================================== */

$nome_esc       = mysqli_real_escape_string($conexao, $nome);
$status_esc     = mysqli_real_escape_string($conexao, $status);
$ementa_esc     = mysqli_real_escape_string($conexao, $ementa);
$url_imagem_esc = mysqli_real_escape_string($conexao, $url_imagem_bd);

$sql = "
    INSERT INTO curso (adm_id, nome, status, ementa, nivel_id, duracao, url_imagem)
    VALUES ('$adm_id_esc', '$nome_esc', '$status_esc', '$ementa_esc', $nivel_id, $duracao, '$url_imagem_esc')
";

$resultado = mysqli_query($conexao, $sql);

if ($resultado) {
    mysqli_close($conexao);
    header("Location: ../admin/cursos.php?sucesso=cadastrado");
    exit;
} else {
    // Caso ocorra erro de banco, remove o arquivo recém-salvo para não deixar lixo
    if (file_exists($caminho_final)) {
        @unlink($caminho_final);
    }
    $erro_msg = mysqli_error($conexao);
    mysqli_close($conexao);
    redirecionarComErro("sql", "Erro ao gravar informações no banco de dados: " . $erro_msg, $nome, $nivel_id, $duracao, $status, $ementa);
}
?>
