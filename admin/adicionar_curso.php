<?php
require_once "../php/verifica_adm.php";
require_once "../php/conexao.php";

/** @var mysqli $conexao */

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
            case "sem_imagem":
                $mensagem_erro = "Por favor, selecione uma imagem de capa para o curso.";
                break;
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
                $mensagem_erro = "Ocorreu um erro ao salvar o curso no banco de dados.";
                break;
            default:
                $mensagem_erro = "Não foi possível concluir o cadastro. Verifique as informações fornecidas.";
                break;
        }
    }
}

// Recupera valores digitados previamente para não perder os dados caso ocorra erro
$val_nome     = isset($_GET["nome"]) ? $_GET["nome"] : "";
$val_nivel_id = isset($_GET["nivel_id"]) ? (int)$_GET["nivel_id"] : 1;
$val_duracao  = isset($_GET["duracao"]) && (int)$_GET["duracao"] > 0 ? (int)$_GET["duracao"] : "";
$val_status   = isset($_GET["status"]) ? $_GET["status"] : "ativo";
$val_ementa   = isset($_GET["ementa"]) ? $_GET["ementa"] : "";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Novo Curso - Painel Fluux</title>
    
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

        /* CARD DE UPLOAD MODERNO */
        .upload-dropzone {
            position: relative;
            border: 2px dashed #cbd5e1;
            border-radius: 14px;
            background: #f8fafc;
            padding: 24px;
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
            gap: 10px;
            pointer-events: none;
        }

        .upload-icon-circle {
            width: 52px;
            height: 52px;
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
            font-size: 0.95rem;
            font-weight: 600;
            color: #1e293b;
        }

        .upload-title span {
            color: #2563eb;
            text-decoration: underline;
        }

        .upload-subtitle {
            font-size: 0.82rem;
            color: #64748b;
        }

        .upload-badges {
            display: flex;
            gap: 8px;
            margin-top: 6px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .upload-badge {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #475569;
        }

        /* PREVIEW DA IMAGEM SELECIONADA */
        .upload-preview-card {
            display: none;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
            margin-top: 14px;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        .upload-preview-thumb {
            width: 80px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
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
            font-size: 0.9rem;
            font-weight: 600;
            color: #0f172a;
            word-break: break-all;
        }

        .upload-preview-size {
            font-size: 0.8rem;
            color: #64748b;
        }

        .btn-trocar-img {
            padding: 6px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-trocar-img:hover {
            background: #e2e8f0;
            color: #1e293b;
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
                    <h1>Novo Curso</h1>
                    <p>Cadastre um novo curso com imagem de capa para disponibilizar aos alunos na plataforma.</p>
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
                        <div class="alerta-erro-titulo">Atenção ao cadastrar o curso:</div>
                        <div class="alerta-erro-desc"><?= htmlspecialchars($mensagem_erro) ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <section class="panel-card">
                <div class="panel-card-header">
                    <h2 class="panel-card-title">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                        </svg>
                        Informações do Curso
                    </h2>
                </div>

                <div class="panel-card-body">
                    <form action="../php/cadastrar_curso.php" method="post" enctype="multipart/form-data">
                        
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
                                    value="<?= htmlspecialchars($val_nome) ?>"
                                    required 
                                    autofocus
                                >
                            </div>

                            <!-- Imagem de Capa do Curso (NOVO CAMPO) -->
                            <div class="form-group full-width">
                                <label class="form-label">
                                    Imagem de Capa do Curso <span class="obrigatorio">*</span>
                                </label>
                                
                                <div class="upload-dropzone" id="upload-dropzone">
                                    <input 
                                        type="file" 
                                        id="imagem" 
                                        name="imagem" 
                                        accept="image/jpeg, image/png, image/webp, image/gif"
                                        class="upload-input-file"
                                        required
                                    >
                                    
                                    <div class="upload-content" id="upload-placeholder">
                                        <div class="upload-icon-circle">
                                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                                <polyline points="21 15 16 10 5 21"></polyline>
                                            </svg>
                                        </div>
                                        <div class="upload-title">
                                            <span>Clique para selecionar a imagem</span> ou arraste o arquivo até aqui
                                        </div>
                                        <div class="upload-subtitle">
                                            A imagem será exibida nos cards do portal e na listagem de cursos.
                                        </div>
                                        <div class="upload-badges">
                                            <span class="upload-badge">Extensões: JPG, PNG, WEBP</span>
                                            <span class="upload-badge">Tamanho Máx: 3 MB</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card de Preview da Imagem -->
                                <div class="upload-preview-card" id="upload-preview-card">
                                    <img id="preview-img" class="upload-preview-thumb" src="#" alt="Prévia da imagem">
                                    <div class="upload-preview-meta">
                                        <span class="upload-preview-name" id="preview-filename">imagem.jpg</span>
                                        <span class="upload-preview-size" id="preview-filesize">0 KB</span>
                                    </div>
                                    <button type="button" class="btn-trocar-img" id="btn-trocar-imagem">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M23 4v6h-6"></path>
                                            <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                                        </svg>
                                        Trocar Imagem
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
                                            <option value="<?= $n["id"] ?>" <?= ((int)$n["id"] === (int)$val_nivel_id) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($n["nome"]) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <option value="1" <?= ($val_nivel_id == 1) ? 'selected' : '' ?>>Iniciante</option>
                                        <option value="2" <?= ($val_nivel_id == 2) ? 'selected' : '' ?>>Intermediário</option>
                                        <option value="3" <?= ($val_nivel_id == 3) ? 'selected' : '' ?>>Avançado</option>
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
                                    value="<?= htmlspecialchars($val_duracao) ?>"
                                    required
                                >
                            </div>

                            <!-- Status -->
                            <div class="form-group">
                                <label for="status" class="form-label">
                                    Status do Curso <span class="obrigatorio">*</span>
                                </label>
                                <select id="status" name="status" class="form-select">
                                    <option value="ativo" <?= ($val_status === 'ativo') ? 'selected' : '' ?>>Ativo (Disponível aos alunos)</option>
                                    <option value="inativo" <?= ($val_status === 'inativo') ? 'selected' : '' ?>>Inativo (Rascunho)</option>
                                </select>
                            </div>

                            <!-- Ementa / Descrição -->
                            <div class="form-group full-width">
                                <label for="ementa" class="form-label">Ementa / Descrição do Conteúdo</label>
                                <textarea 
                                    id="ementa" 
                                    name="ementa" 
                                    class="form-textarea" 
                                    placeholder="Escreva um resumo do que o aluno irá aprender neste curso..."
                                ><?= htmlspecialchars($val_ementa) ?></textarea>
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
                                Salvar Curso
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
        // Script para pré-visualização e validação interativa da imagem no navegador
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

                // Validação no cliente para feedback instantâneo
                var extensoesValidas = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                var ext = file.name.split('.').pop().toLowerCase();
                var limiteTamanho = 3 * 1024 * 1024; // 3MB

                if (extensoesValidas.indexOf(ext) === -1) {
                    alert('Formato de arquivo não suportado. Por favor, envie uma imagem JPG, PNG ou WEBP.');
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

            // Efeitos de Drag & Drop visuais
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
