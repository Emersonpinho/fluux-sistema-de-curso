<?php
require_once "../php/verifica_adm.php";
require_once "../php/conexao.php";

/** @var mysqli $conexao */

$codigo = isset($_GET["codigo"]) ? (int)$_GET["codigo"] : 0;

if ($codigo <= 0) {
    header("Location: cursos.php?erro=codigo_invalido");
    exit;
}

// Busca o curso a ser editado pela view criada no MySQL.
$sql = "SELECT codigo, nome, status, ementa, nivel_id, nivel_nome, duracao, url_imagem FROM vw_cursos WHERE codigo = $codigo";
$res = mysqli_query($conexao, $sql);

if (!$res || mysqli_num_rows($res) === 0) {
    header("Location: cursos.php?erro=curso_nao_encontrado");
    exit;
}

$curso = mysqli_fetch_assoc($res);

// Busca os níveis disponíveis no banco
$res_niveis = mysqli_query($conexao, "SELECT * FROM nivel ORDER BY id ASC");

$nome_adm = isset($_SESSION["usuario_nome"]) ? $_SESSION["usuario_nome"] : "Administrador";
$id_adm = isset($_SESSION["usuario_id"]) ? $_SESSION["usuario_id"] : "ADM";
$primeira_letra = !empty($nome_adm) ? strtoupper(substr($nome_adm, 0, 1)) : "A";

$erro = isset($_GET["erro"]) ? $_GET["erro"] : null;
$msg_custom = isset($_GET["msg"]) ? trim($_GET["msg"]) : null;

// Mensagens amigáveis para cada tipo de erro
$mensagem_erro = "";
if ($erro) {
    if (!empty($msg_custom)) {
        $mensagem_erro = $msg_custom;
    } else {
        switch ($erro) {
            case "extensao":
                $mensagem_erro = "Extensão de imagem não permitida. Envie arquivos nos formatos JPG, JPEG, PNG, WEBP ou GIF.";
                break;
            case "tamanho":
                $mensagem_erro = "A imagem selecionada é muito pesada. O tamanho máximo permitido é de 3MB.";
                break;
            case "imagem_invalida":
                $mensagem_erro = "O arquivo enviado não é uma imagem válida ou está danificado.";
                break;
            case "upload":
                $mensagem_erro = "Ocorreu uma falha no upload da imagem. Por favor, tente novamente.";
                break;
            case "campos_invalidos":
                $mensagem_erro = "Preencha todos os campos obrigatórios corretamente antes de salvar.";
                break;
            case "sql":
                $mensagem_erro = "Ocorreu um erro ao atualizar o curso no banco de dados.";
                break;
            default:
                $mensagem_erro = "Não foi possível concluir a atualização. Verifique as informações fornecidas.";
                break;
        }
    }
}

// Imagem atual do curso para exibição
$img_atual = !empty($curso["url_imagem"]) ? "../" . ltrim($curso["url_imagem"], "/") : "../assets/images/cursos/desenvolvimento_web.jpg";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Curso - <?= htmlspecialchars($curso["nome"]) ?> - Painel Fluux</title>
    
    <link rel="stylesheet" href="../css/admin.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        .form-container {
            max-width: 820px;
            margin: 0 auto;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--cinza-titulo);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-label .obrigatorio {
            color: #ef4444;
            font-weight: bold;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--borda);
            border-radius: var(--radius-md);
            font-size: 0.95rem;
            color: #334155;
            background: #ffffff;
            transition: all 0.2s var(--ease);
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--azul-medio);
            box-shadow: 0 0 0 3px rgba(47, 137, 232, 0.15);
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        /* CARD DA IMAGEM ATUAL */
        .current-image-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 14px 18px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .current-image-thumb {
            width: 80px;
            height: 56px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #cbd5e1;
            background: #e2e8f0;
        }

        .current-image-meta {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .current-image-title {
            font-size: 0.88rem;
            font-weight: 600;
            color: #1e293b;
        }

        .current-image-path {
            font-size: 0.78rem;
            color: #64748b;
            word-break: break-all;
        }

        /* CARD DE UPLOAD MODERNO */
        .upload-dropzone {
            position: relative;
            border: 2px dashed #cbd5e1;
            border-radius: 14px;
            background: #ffffff;
            padding: 22px;
            text-align: center;
            transition: all 0.25s ease;
            cursor: pointer;
            overflow: hidden;
        }

        .upload-dropzone:hover,
        .upload-dropzone.dragover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .upload-input-file {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }

        .upload-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            pointer-events: none;
        }

        .upload-icon-circle {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: #e0e7ff;
            color: #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease;
        }

        .upload-dropzone:hover .upload-icon-circle {
            transform: scale(1.08);
        }

        .upload-title {
            font-size: 0.92rem;
            font-weight: 600;
            color: #1e293b;
        }

        .upload-title span {
            color: #2563eb;
            text-decoration: underline;
        }

        .upload-subtitle {
            font-size: 0.8rem;
            color: #64748b;
        }

        .upload-badges {
            display: flex;
            gap: 8px;
            margin-top: 4px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .upload-badge {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 600;
            color: #475569;
        }

        /* PREVIEW DA NOVA IMAGEM */
        .upload-preview-card {
            display: none;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            padding: 14px;
            margin-top: 12px;
            align-items: center;
            gap: 16px;
        }

        .upload-preview-thumb {
            width: 80px;
            height: 56px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #86efac;
            background: #f1f5f9;
        }

        .upload-preview-meta {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 4px;
            text-align: left;
        }

        .upload-preview-name {
            font-size: 0.88rem;
            font-weight: 600;
            color: #065f46;
            word-break: break-all;
        }

        .upload-preview-size {
            font-size: 0.78rem;
            color: #047857;
        }

        .btn-trocar-img {
            padding: 6px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            background: #ffffff;
            color: #065f46;
            border: 1px solid #86efac;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-trocar-img:hover {
            background: #d1fae5;
        }

        /* ALERTA DE ERRO AMIGÁVEL */
        .alerta-erro-fluux {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 16px 20px;
            border-radius: 14px;
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.08);
            animation: fadeIn 0.3s ease;
        }

        .alerta-erro-icon {
            color: #dc2626;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .alerta-erro-titulo {
            font-size: 0.92rem;
            font-weight: 700;
            color: #991b1b;
            margin-bottom: 2px;
        }

        .alerta-erro-desc {
            font-size: 0.88rem;
            color: #b91c1c;
            line-height: 1.4;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 14px;
            margin-top: 10px;
            padding-top: 20px;
            border-top: 1px solid var(--borda);
        }

        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            .form-actions {
                flex-direction: column;
            }
            .form-actions button,
            .form-actions a {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR ADMINISTRATIVA -->
    <nav class="admin-navbar">
        <div class="admin-nav-container">
            <div class="admin-brand">
                <a href="index.php">
                    <img src="../assets/images/logos/logo fluux BRANCA.png" alt="Fluux Logo">
                </a>
                <span class="admin-tag">Administrador</span>
            </div>

            <div class="admin-nav-links">
                <a href="index.php">Dashboard</a>
                <a href="cursos.php" class="active">Cursos</a>
                <a href="alunos.php">Alunos</a>
                <a href="../index.php" target="_blank">Visualizar Portal ↗</a>
            </div>

            <div class="admin-nav-user">
                <div class="admin-avatar"><?= $primeira_letra ?></div>
                <div class="admin-user-info">
                    <span class="admin-user-name"><?= htmlspecialchars($nome_adm) ?></span>
                    <span class="admin-user-role"><?= htmlspecialchars($id_adm) ?></span>
                </div>
                <a href="../php/logout.php" class="btn-nav-sair">Sair</a>
            </div>
        </div>
    </nav>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="admin-main">

        <div class="form-container">

            <header class="dashboard-header" style="margin-bottom: 25px;">
                <div>
                    <h1>Editar Curso #<?= str_pad($curso["codigo"], 3, '0', STR_PAD_LEFT) ?></h1>
                    <p>Atualize os detalhes, carga horária, status de visibilidade, ementa ou imagem do curso.</p>
                </div>
                <div class="dashboard-actions">
                    <a href="cursos.php" class="btn-admin-secondary">
                        &larr; Voltar para Cursos
                    </a>
                </div>
            </header>

            <?php if (!empty($mensagem_erro)): ?>
                <div class="alerta-erro-fluux" role="alert">
                    <div class="alerta-erro-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                    </div>
                    <div>
                        <div class="alerta-erro-titulo">Atenção ao editar o curso:</div>
                        <div class="alerta-erro-desc"><?= htmlspecialchars($mensagem_erro) ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <section class="panel-card">
                <div class="panel-card-header">
                    <h2 class="panel-card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                        Editar Informações do Curso
                    </h2>
                </div>

                <div class="panel-card-body">
                    <form action="../php/editar_curso.php" method="post" enctype="multipart/form-data">
                        
                        <!-- Código do Curso (Hidden) -->
                        <input type="hidden" name="codigo" value="<?= (int)$curso["codigo"] ?>">

                        <div class="form-grid">

                            <!-- Nome do Curso -->
                            <div class="form-group full-width">
                                <label for="nome" class="form-label">
                                    Nome do Curso <span class="obrigatorio">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    id="nome" 
                                    name="nome" 
                                    class="form-input" 
                                    placeholder="Ex: Inteligência Artificial na Prática" 
                                    value="<?= htmlspecialchars($curso["nome"]) ?>"
                                    required 
                                    autofocus
                                >
                            </div>

                            <!-- Imagem de Capa do Curso -->
                            <div class="form-group full-width">
                                <label class="form-label">
                                    Imagem de Capa do Curso
                                </label>
                                
                                <!-- Exibição da Imagem Atual -->
                                <div class="current-image-card">
                                    <img 
                                        src="<?= htmlspecialchars($img_atual) ?>" 
                                        alt="Capa atual do curso" 
                                        class="current-image-thumb"
                                        onerror="this.src='../assets/images/cursos/desenvolvimento_web.jpg'"
                                    >
                                    <div class="current-image-meta">
                                        <div class="current-image-title">Capa Atual Cadastrada</div>
                                        <div class="current-image-path"><?= !empty($curso["url_imagem"]) ? htmlspecialchars($curso["url_imagem"]) : "Nenhuma imagem customizada (utilizando padrão do portal)" ?></div>
                                    </div>
                                </div>

                                <!-- Seleção de Nova Imagem (Opcional) -->
                                <div class="upload-dropzone" id="upload-dropzone">
                                    <input 
                                        type="file" 
                                        id="imagem" 
                                        name="imagem" 
                                        accept="image/jpeg, image/png, image/webp, image/gif"
                                        class="upload-input-file"
                                    >
                                    
                                    <div class="upload-content" id="upload-placeholder">
                                        <div class="upload-icon-circle">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                <polyline points="17 8 12 3 7 8"></polyline>
                                                <line x1="12" y1="3" x2="12" y2="15"></line>
                                            </svg>
                                        </div>
                                        <div class="upload-title">
                                            <span>Clique para alterar a imagem</span> ou arraste o novo arquivo
                                        </div>
                                        <div class="upload-subtitle">
                                            (Deixe em branco para manter a imagem atual)
                                        </div>
                                        <div class="upload-badges">
                                            <span class="upload-badge">Extensões: JPG, PNG, WEBP</span>
                                            <span class="upload-badge">Tamanho Máx: 3 MB</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card de Preview da Nova Imagem -->
                                <div class="upload-preview-card" id="upload-preview-card">
                                    <img id="preview-img" class="upload-preview-thumb" src="#" alt="Nova imagem selecionada">
                                    <div class="upload-preview-meta">
                                        <span class="upload-preview-name" id="preview-filename">nova_imagem.jpg</span>
                                        <span class="upload-preview-size" id="preview-filesize">0 KB</span>
                                    </div>
                                    <button type="button" class="btn-trocar-img" id="btn-trocar-imagem">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M23 4v6h-6"></path>
                                            <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                                        </svg>
                                        Trocar Arquivo
                                    </button>
                                </div>
                            </div>

                            <!-- Nível -->
                            <div class="form-group">
                                <label for="nivel_id" class="form-label">
                                    Nível de Dificuldade <span class="obrigatorio">*</span>
                                </label>
                                <select id="nivel_id" name="nivel_id" class="form-select" required>
                                    <?php if ($res_niveis && mysqli_num_rows($res_niveis) > 0): ?>
                                        <?php while ($n = mysqli_fetch_assoc($res_niveis)): ?>
                                            <option value="<?= $n["id"] ?>" <?= ((int)$n["id"] === (int)$curso["nivel_id"]) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($n["nome"]) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <option value="1" <?= ($curso["nivel_id"] == 1) ? 'selected' : '' ?>>Iniciante</option>
                                        <option value="2" <?= ($curso["nivel_id"] == 2) ? 'selected' : '' ?>>Intermediário</option>
                                        <option value="3" <?= ($curso["nivel_id"] == 3) ? 'selected' : '' ?>>Avançado</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <!-- Duração em Horas -->
                            <div class="form-group">
                                <label for="duracao" class="form-label">
                                    Carga Horária (horas) <span class="obrigatorio">*</span>
                                </label>
                                <input 
                                    type="number" 
                                    id="duracao" 
                                    name="duracao" 
                                    class="form-input" 
                                    placeholder="Ex: 40" 
                                    min="1" 
                                    value="<?= (int)$curso["duracao"] ?>"
                                    required
                                >
                            </div>

                            <!-- Status (Ativo / Inativo) -->
                            <div class="form-group full-width">
                                <label for="status" class="form-label">
                                    Status de Visibilidade do Curso <span class="obrigatorio">*</span>
                                </label>
                                <select id="status" name="status" class="form-select">
                                    <option value="ativo" <?= (strtolower($curso["status"]) === 'ativo') ? 'selected' : '' ?>>
                                        Ativo (Visível no portal e disponível para alunos)
                                    </option>
                                    <option value="inativo" <?= (strtolower($curso["status"]) === 'inativo') ? 'selected' : '' ?>>
                                        Inativo (Oculto da página inicial e do catálogo de alunos)
                                    </option>
                                </select>
                            </div>

                            <!-- Ementa / Descrição -->
                            <div class="form-group full-width">
                                <label for="ementa" class="form-label">Descrição / Ementa do Conteúdo</label>
                                <textarea 
                                    id="ementa" 
                                    name="ementa" 
                                    class="form-textarea" 
                                    placeholder="Escreva um resumo do que o aluno irá aprender neste curso..."
                                ><?= htmlspecialchars($curso["ementa"]) ?></textarea>
                            </div>

                        </div>

                        <div class="form-actions">
                            <a href="cursos.php" class="btn-admin-secondary">Cancelar</a>
                            <button type="submit" class="btn-admin-primary">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                    <polyline points="7 3 7 8 15 8"></polyline>
                                </svg>
                                Salvar Alterações
                            </button>
                        </div>

                    </form>
                </div>
            </section>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="admin-footer">
        &copy; <?= date('Y') ?> Fluux - Painel de Administração. Todos os direitos reservados.
    </footer>

    <script>
        // Script para pré-visualização da nova imagem caso selecionada
        (function() {
            var inputImagem = document.getElementById('imagem');
            var dropzone = document.getElementById('upload-dropzone');
            var previewCard = document.getElementById('upload-preview-card');
            var previewImg = document.getElementById('preview-img');
            var previewFilename = document.getElementById('preview-filename');
            var previewFilesize = document.getElementById('preview-filesize');
            var btnTrocar = document.getElementById('btn-trocar-imagem');

            if (!inputImagem) return;

            function formatBytes(bytes) {
                if (bytes === 0) return '0 Bytes';
                var k = 1024;
                var sizes = ['Bytes', 'KB', 'MB', 'GB'];
                var i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            function processarArquivo(file) {
                if (!file) return;

                var extensoesValidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                var ext = file.name.split('.').pop().toLowerCase();
                var limiteTamanho = 3 * 1024 * 1024; // 3MB

                if (extensoesValidas.indexOf(ext) === -1) {
                    alert('Formato de arquivo não suportado. Envie uma imagem JPG, PNG ou WEBP.');
                    inputImagem.value = '';
                    previewCard.style.display = 'none';
                    return;
                }

                if (file.size > limiteTamanho) {
                    alert('A imagem é muito pesada (' + formatBytes(file.size) + '). O tamanho máximo permitido é de 3MB.');
                    inputImagem.value = '';
                    previewCard.style.display = 'none';
                    return;
                }

                var reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewFilename.textContent = file.name;
                    previewFilesize.textContent = formatBytes(file.size);
                    previewCard.style.display = 'flex';
                };
                reader.readAsDataURL(file);
            }

            inputImagem.addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    processarArquivo(this.files[0]);
                }
            });

            if (btnTrocar) {
                btnTrocar.addEventListener('click', function(e) {
                    e.preventDefault();
                    inputImagem.click();
                });
            }

            ['dragenter', 'dragover'].forEach(function(eventName) {
                dropzone.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add('dragover');
                }, false);
            });

            ['dragleave', 'drop'].forEach(function(eventName) {
                dropzone.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.remove('dragover');
                }, false);
            });
        })();
    </script>

</body>
</html>
<?php
mysqli_close($conexao);
?>
