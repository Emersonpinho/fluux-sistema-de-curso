<?php
session_start();

// Se o usuário já estiver logado, redireciona para a home
if (isset($_SESSION["usuario_id"])) {
    if (isset($_SESSION["tipo_usuario"]) && $_SESSION["tipo_usuario"] === "adm") {
        header("Location: ../admin/index.php");
    } else {
        header("Location: ../index.php");
    }
    exit;
}

$erro = isset($_GET["erro"]) ? $_GET["erro"] : null;
$msg_erro = "";
if ($erro === "senha") {
    $msg_erro = "As senhas não coincidem. Verifique e tente de novo.";
} elseif ($erro === "email") {
    $msg_erro = "Os emails não coincidem. Verifique e tente de novo.";
} elseif ($erro === "duplicado") {
    $msg_erro = "E-mail ou CPF já cadastrado no sistema.";
} elseif ($erro === "campos") {
    $msg_erro = "Preencha todos os campos obrigatórios.";
} elseif ($erro === "extensao_imagem") {
    $msg_erro = "Formato de foto inválido. Por favor, envie JPG, PNG ou WEBP.";
} elseif ($erro === "tamanho_imagem") {
    $msg_erro = "A foto selecionada é muito grande. O limite máximo é 3MB.";
} elseif ($erro === "imagem_invalida" || $erro === "upload_foto") {
    $msg_erro = "Arquivo de imagem inválido. Tente enviar outra foto.";
} elseif ($erro) {
    $msg_erro = "Ocorreu um erro ao realizar o cadastro. Tente novamente.";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno - Fluux</title>
    <link rel="stylesheet" href="../css/cadastro.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        .msg-erro-animada {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-top: 18px;
            animation: surgirErro 0.3s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes surgirErro {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .msg-erro-animada svg {
            flex-shrink: 0;
        }

        .campo-erro {
            border-color: #dc2626 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15) !important;
        }

        /* --- ESTILOS DO UPLOAD DE FOTO --- */
        .campo-foto-cadastro {
            margin-bottom: 20px;
            background: #f8fafc;
            border: 1.5px dashed #cbd5e1;
            border-radius: 16px;
            padding: 16px;
            transition: all 0.25s ease;
        }

        .campo-foto-cadastro:hover,
        .campo-foto-cadastro.arrastando {
            border-color: var(--azul-escuro, #2857c6);
            background: #f0f7ff;
        }

        .label-foto {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 10px;
        }

        .label-foto .opcional {
            font-size: 0.76rem;
            color: #64748b;
            font-weight: 400;
        }

        .foto-upload-wrapper {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .foto-preview-container {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #e2e8f0;
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        .foto-preview-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .foto-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 0.65rem;
            text-align: center;
            gap: 2px;
        }

        .foto-upload-info {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
        }

        .btn-escolher-foto {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #101c3d;
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 999px;
            cursor: pointer;
            width: fit-content;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(16, 28, 61, 0.15);
        }

        .btn-escolher-foto:hover {
            background: #2857c6;
            transform: translateY(-1px);
        }

        .foto-ajuda {
            font-size: 0.75rem;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 250px;
        }

        .btn-remover-foto-preview {
            background: transparent;
            border: none;
            color: #dc2626;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            padding: 0;
            width: fit-content;
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="auth-topo">
        <a class="logo" href="../index.php">
            <img src="../assets/images/logos/logo fluux BRANCA.png" alt="Fluux" class="logo-img">
        </a>
    </div>

    <div class="auth-wrapper">
        <div class="auth-card auth-card-larga">

            <span class="auth-eyebrow">Criar conta</span>
            <h1>Cadastro de aluno</h1>
            <span class="subtitulo">Crie sua conta gratuita para acessar os cursos e materiais.</span>

            <div 
                class="msg-erro-animada" 
                id="alerta-erro" 
                style="<?= !empty($msg_erro) ? 'display: flex;' : 'display: none;' ?>"
            >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span id="alerta-erro-texto"><?= htmlspecialchars($msg_erro) ?></span>
            </div>

            <form id="form-cadastro" action="../php/cadastrar_aluno.php" method="post" enctype="multipart/form-data">

                <!-- UPLOAD DA FOTO DE PERFIL / LOGIN -->
                <div class="campo-foto-cadastro">
                    <label class="label-foto">Foto de login / perfil <span class="opcional">(opcional)</span></label>
                    <div class="foto-upload-wrapper">
                        <div class="foto-preview-container" id="foto-preview-container">
                            <img id="foto-preview" src="" alt="Prévia da foto" style="display: none;">
                            <div id="foto-placeholder" class="foto-placeholder">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                <span>Sem foto</span>
                            </div>
                        </div>

                        <div class="foto-upload-info">
                            <label for="foto" class="btn-escolher-foto">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                    <circle cx="12" cy="13" r="4"></circle>
                                </svg>
                                <span>Escolher foto</span>
                            </label>
                            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp,image/jpg" style="display: none;">
                            <span class="foto-ajuda" id="foto-nome">JPG, PNG ou WEBP (máx. 3MB)</span>
                            <button type="button" id="btn-remover-foto" class="btn-remover-foto-preview" style="display: none;">Remover foto</button>
                        </div>
                    </div>
                </div>

                <label for="nome">Nome do aluno</label>
                <input 
                    type="text" 
                    id="nome" 
                    name="nome" 
                    placeholder="Digite seu nome" 
                    required
                    autofocus
                >

                <div class="linha-dupla">
                    <div>
                        <label for="cpf">CPF</label>
                        <input 
                            type="text" 
                            id="cpf" 
                            name="cpf" 
                            placeholder="000.000.000-00" 
                            inputmode="numeric"
                            autocomplete="off"
                            required
                        >
                    </div>

                    <div>
                        <label for="nivel">Nível</label>
                        <select id="nivel" name="nivel_id">
                            <option value="1">Iniciante</option>
                            <option value="2">Intermediário</option>
                            <option value="3">Avançado</option>
                        </select>
                    </div>
                </div>

                <div class="linha-dupla">
                    <div>
                        <label for="email">Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="seuemail@exemplo.com" 
                            required
                        >
                    </div>

                    <div>
                        <label for="confirmar_email">Confirmar email</label>
                        <input 
                            type="email" 
                            id="confirmar_email" 
                            name="confirmar_email" 
                            placeholder="Repita o seu email" 
                            required
                        >
                    </div>
                </div>

                <div class="linha-dupla">
                    <div>
                        <label for="senha">Senha</label>
                        <input 
                            type="password" 
                            id="senha" 
                            name="senha" 
                            placeholder="Mínimo 6 caracteres" 
                            minlength="6" 
                            required
                        >
                    </div>

                    <div>
                        <label for="confirmar_senha">Confirmar senha</label>
                        <input 
                            type="password" 
                            id="confirmar_senha" 
                            name="confirmar_senha" 
                            placeholder="Repita a senha" 
                            minlength="6" 
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="btn-entrar">
                    Matricular
                </button>

            </form>

            <p class="auth-rodape">
                Já tem uma conta?
                <a href="login.php">Entrar</a>
            </p>

            <p class="auth-voltar">
                <a href="../index.php">&larr; Voltar para os cursos</a>
            </p>

        </div>
    </div>


    <script>
        // Preview da Foto Selecionada
        const fotoInput = document.getElementById('foto');
        const fotoPreview = document.getElementById('foto-preview');
        const fotoPlaceholder = document.getElementById('foto-placeholder');
        const fotoNome = document.getElementById('foto-nome');
        const btnRemoverFoto = document.getElementById('btn-remover-foto');

        fotoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                // Valida tamanho de 3MB
                if (file.size > 3 * 1024 * 1024) {
                    alert('A imagem selecionada excede o limite máximo de 3MB.');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    fotoPreview.src = e.target.result;
                    fotoPreview.style.display = 'block';
                    fotoPlaceholder.style.display = 'none';
                    fotoNome.textContent = file.name;
                    btnRemoverFoto.style.display = 'inline-block';
                };
                reader.readAsDataURL(file);
            }
        });

        btnRemoverFoto.addEventListener('click', function () {
            fotoInput.value = '';
            fotoPreview.src = '';
            fotoPreview.style.display = 'none';
            fotoPlaceholder.style.display = 'flex';
            fotoNome.textContent = 'JPG, PNG ou WEBP (máx. 3MB)';
            btnRemoverFoto.style.display = 'none';
        });

        // Máscara e validação do CPF
        const cpfInput = document.getElementById('cpf');

        cpfInput.addEventListener('input', function () {
            let valor = this.value.replace(/\D/g, '');
            valor = valor.substring(0, 11);

            if (valor.length > 9) {
                valor = valor.replace(
                    /^(\d{3})(\d{3})(\d{3})(\d{1,2})$/,
                    '$1.$2.$3-$4'
                );
            } else if (valor.length > 6) {
                valor = valor.replace(
                    /^(\d{3})(\d{3})(\d{1,3})$/,
                    '$1.$2.$3'
                );
            } else if (valor.length > 3) {
                valor = valor.replace(
                    /^(\d{3})(\d{1,3})$/,
                    '$1.$2'
                );
            }

            this.value = valor;
        });

        cpfInput.addEventListener('beforeinput', function (event) {
            if (event.data && /\D/.test(event.data)) {
                event.preventDefault();
                return;
            }

            const numeros = this.value.replace(/\D/g, '');
            if (
                event.inputType === 'insertText' &&
                numeros.length >= 11
            ) {
                event.preventDefault();
            }
        });

        // Validação instantânea de e-mail e senha no frontend
        const formCadastro = document.getElementById('form-cadastro');
        const emailInput = document.getElementById('email');
        const confirmarEmailInput = document.getElementById('confirmar_email');
        const senhaInput = document.getElementById('senha');
        const confirmarSenhaInput = document.getElementById('confirmar_senha');
        const alertaErro = document.getElementById('alerta-erro');
        const alertaErroTexto = document.getElementById('alerta-erro-texto');

        formCadastro.addEventListener('submit', function (event) {
            // Limpa erros visuais anteriores
            confirmarEmailInput.classList.remove('campo-erro');
            confirmarSenhaInput.classList.remove('campo-erro');

            // 1. Validação do e-mail / gmail
            if (emailInput.value.trim().toLowerCase() !== confirmarEmailInput.value.trim().toLowerCase()) {
                event.preventDefault();
                alertaErroTexto.textContent = "Os emails não coincidem. Verifique e tente de novo.";
                alertaErro.style.display = "flex";
                confirmarEmailInput.classList.add('campo-erro');
                confirmarEmailInput.focus();
                return false;
            }

            // 2. Validação da senha
            if (senhaInput.value !== confirmarSenhaInput.value) {
                event.preventDefault();
                alertaErroTexto.textContent = "As senhas não coincidem. Verifique e tente de novo.";
                alertaErro.style.display = "flex";
                confirmarSenhaInput.classList.add('campo-erro');
                confirmarSenhaInput.focus();
                return false;
            }
        });

        // Verificação dinâmica ao digitar no e-mail
        function checarEmailsAoDigitar() {
            if (confirmarEmailInput.value.trim().toLowerCase() === emailInput.value.trim().toLowerCase()) {
                confirmarEmailInput.classList.remove('campo-erro');
                if (alertaErroTexto.textContent.toLowerCase().includes("email")) {
                    alertaErro.style.display = "none";
                }
            }
        }

        confirmarEmailInput.addEventListener('input', checarEmailsAoDigitar);
        emailInput.addEventListener('input', function () {
            if (confirmarEmailInput.value.length > 0) {
                checarEmailsAoDigitar();
            }
        });

        // Verificação dinâmica ao digitar na senha
        function checarSenhasAoDigitar() {
            if (confirmarSenhaInput.value === senhaInput.value) {
                confirmarSenhaInput.classList.remove('campo-erro');
                if (alertaErroTexto.textContent.includes("senha")) {
                    alertaErro.style.display = "none";
                }
            }
        }

        confirmarSenhaInput.addEventListener('input', checarSenhasAoDigitar);
        senhaInput.addEventListener('input', function () {
            if (confirmarSenhaInput.value.length > 0) {
                checarSenhasAoDigitar();
            }
        });
    </script>

</body>
</html>
