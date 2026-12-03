<?php
session_start();

require_once "../php/conexao.php";

/** @var mysqli $conexao */

$curso_id = isset($_GET["curso_id"]) ? (int)$_GET["curso_id"] : 1;
$aula_id  = isset($_GET["aula_id"]) ? (int)$_GET["aula_id"] : 0;

// Busca informações do curso pela view criada no MySQL.
$sql_curso = "
    SELECT codigo, nome, ementa, duracao, nivel_nome
    FROM vw_cursos
    WHERE codigo = $curso_id
";
$res_curso = mysqli_query($conexao, $sql_curso);
$curso = ($res_curso && mysqli_num_rows($res_curso) > 0) ? mysqli_fetch_assoc($res_curso) : null;

if (!$curso) {
    die("Curso não encontrado.");
}

$esta_logado = isset($_SESSION["usuario_id"]);
$tipo_usuario = isset($_SESSION["tipo_usuario"]) ? $_SESSION["tipo_usuario"] : "visitante";
$matricula_aluno = $esta_logado ? (int)$_SESSION["usuario_id"] : null;
$nome_usuario = isset($_SESSION["usuario_nome"]) ? $_SESSION["usuario_nome"] : "";

// Verifica se o aluno está matriculado no curso (administradores têm acesso livre)
// Se o aluno já estiver logado e ainda não matriculado, o sistema realiza a matrícula automática ao entrar na aula!
$matriculado = false;
$recem_matriculado = false;

if ($tipo_usuario === "adm") {
    $matriculado = true;
} else if ($esta_logado && $matricula_aluno) {
    $chk_mat = mysqli_query($conexao, "SELECT 1 FROM matricula_curso WHERE aluno_matricula = $matricula_aluno AND curso_codigo = $curso_id");
    if ($chk_mat && mysqli_num_rows($chk_mat) > 0) {
        $matriculado = true;
    } else if ($tipo_usuario === "aluno") {
        // Matrícula automática imediata ao acessar a aula do curso
        $stmt_matricula = mysqli_prepare($conexao, "CALL sp_matricular_aluno(?, ?)");
        if (!$stmt_matricula) {
            die("Erro ao preparar a matrícula: " . mysqli_error($conexao));
        }
        mysqli_stmt_bind_param($stmt_matricula, "ii", $matricula_aluno, $curso_id);
        $ins = mysqli_stmt_execute($stmt_matricula);
        $erro_matricula = mysqli_stmt_error($stmt_matricula);
        mysqli_stmt_close($stmt_matricula);
        if ($ins) {
            $matriculado = true;
            $recem_matriculado = true;
        } else {
            die("Erro ao matricular no curso: " . $erro_matricula);
        }
    }
}

// Busca as aulas diretamente na tabela para nao depender da view vw_aulas.
$sql_aulas = "SELECT id, curso_id, titulo, descricao, url FROM aula WHERE curso_id = $curso_id ORDER BY id ASC";
$res_aulas = mysqli_query($conexao, $sql_aulas);
if (!$res_aulas) {
    die("Erro ao buscar as aulas do curso: " . mysqli_error($conexao));
}

$lista_aulas = [];
while ($row = mysqli_fetch_assoc($res_aulas)) {
    $lista_aulas[] = $row;
}

// Identifica a aula atual
$aula_atual = null;
$indice_atual = 0;

if (!empty($lista_aulas)) {
    if ($aula_id > 0) {
        foreach ($lista_aulas as $idx => $a) {
            if ((int)$a["id"] === $aula_id) {
                $aula_atual = $a;
                $indice_atual = $idx;
                break;
            }
        }
    }
    // Se não encontrou ou não passou aula_id, seleciona a primeira aula
    if (!$aula_atual) {
        $aula_atual = $lista_aulas[0];
        $indice_atual = 0;
    }
}

// Busca imagens de apoio diretamente na tabela.
$imagens_aula = [];
if ($aula_atual) {
    $cur_aula_id = (int)$aula_atual["id"];
    $sql_imgs = "SELECT id, url_imagem FROM imagem_aula WHERE aula_id = $cur_aula_id";
    $res_imgs = mysqli_query($conexao, $sql_imgs);
    if (!$res_imgs) {
        die("Erro ao buscar as imagens da aula: " . mysqli_error($conexao));
    }
    while ($img_row = mysqli_fetch_assoc($res_imgs)) {
        $imagens_aula[] = $img_row;
    }
}

// URLs de navegação anterior/próxima
$aula_anterior_id = ($indice_atual > 0) ? $lista_aulas[$indice_atual - 1]["id"] : null;
$aula_proxima_id  = ($indice_atual < count($lista_aulas) - 1) ? $lista_aulas[$indice_atual + 1]["id"] : null;

// Função para formatar URL do YouTube em formato Embed
function formatarUrlEmbed($url) {
    if (empty($url)) return "";
    if (strpos($url, "embed/") !== false) return $url;
    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches)) {
        return "https://www.youtube.com/embed/" . $matches[1];
    }
    return $url;
}

$url_video_embed = $aula_atual ? formatarUrlEmbed($aula_atual["url"]) : "";
$codigo_pad = str_pad($curso["codigo"], 3, "0", STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $aula_atual ? htmlspecialchars($aula_atual["titulo"]) : "Aula" ?> - Fluux</title>

    <link rel="stylesheet" href="../css/aula-comum.css">
    <link rel="stylesheet" href="../css/navbar.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <!-- NAVBAR -->
    <?php 
    $navbar_root = "../"; 
    require_once __DIR__ . "/../php/navbar.php"; 
    ?>

    <?php if (!empty($recem_matriculado)): ?>
        <!-- POP-UP MODAL: VOCÊ SE MATRICULOU NO CURSO -->
        <div id="popupMatricula" class="popup-matricula-overlay" role="dialog" aria-modal="true" aria-labelledby="popupTitulo">
            <div class="popup-matricula-card">
                <button class="popup-matricula-fechar" onclick="fecharPopupMatricula()" aria-label="Fechar">&times;</button>
                <div class="popup-matricula-icone-wrapper">
                    <div class="popup-matricula-icone">🎓</div>
                    <div class="popup-matricula-confetes">✨</div>
                </div>
                <span class="popup-matricula-badge">Matrícula Automática</span>
                <h2 id="popupTitulo" class="popup-matricula-titulo">Você se matriculou no curso!</h2>
                <p class="popup-matricula-texto">
                    Sua matrícula no curso <strong><?= htmlspecialchars($curso["nome"]) ?></strong> foi realizada automaticamente com sucesso. Aproveite suas aulas!
                </p>
                <div class="popup-matricula-acoes">
                    <button class="popup-matricula-btn" onclick="fecharPopupMatricula()">
                        Começar a Estudar Agora 🚀
                    </button>
                </div>
            </div>
        </div>
        <script>
            function fecharPopupMatricula() {
                var popup = document.getElementById('popupMatricula');
                if (popup) {
                    popup.classList.add('oculto');
                    setTimeout(function() {
                        popup.remove();
                    }, 300);
                }
            }
            // Fecha automaticamente após 6 segundos caso o aluno já comece a assistir
            setTimeout(function() {
                fecharPopupMatricula();
            }, 6000);
        </script>
    <?php endif; ?>

    <?php if (!$matriculado): ?>
        <!-- BLOQUEIO DE ACESSO: VISITANTE NÃO LOGADO -->
        <header class="aula-hero">
            <div class="hero-content">
                <a class="voltar-curso" href="../index.php">← Voltar para todos os cursos</a>
                <span class="aula-badge">Acesso Exclusivo</span>
                <h1><?= htmlspecialchars($curso["nome"]) ?></h1>
            </div>
        </header>

        <main class="container">
            <div class="player-card" style="padding: 60px 30px; text-align: center; max-width: 680px; margin: 40px auto;">
                <div style="font-size: 3.5rem; margin-bottom: 16px;">🔒</div>
                <h2 style="font-family: 'Sora', sans-serif; font-size: 1.5rem; color: #101c3d; margin-bottom: 12px;">
                    Faça login para assistir às aulas
                </h2>
                <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; margin-bottom: 25px;">
                    Para acessar o conteúdo em vídeo e os materiais do curso <strong><?= htmlspecialchars($curso["nome"]) ?></strong>, entre com a sua conta. A matrícula é 100% gratuita e realizada automaticamente ao acessar!
                </p>
                <div style="display: flex; justify-content: center; gap: 14px; flex-wrap: wrap;">
                    <a href="../pages/login.php" class="btn-primario" style="padding: 12px 28px; background: #c6ff5c; color: #101c3d; border-radius: 999px; font-weight: 700;">
                        Fazer Login para Entrar
                    </a>
                    <a href="../pages/cadastro.php" style="display: inline-flex; align-items: center; padding: 12px 22px; background: #101c3d; color: #c6ff5c; border-radius: 999px; font-weight: 600;">
                        Cadastre-se Grátis
                    </a>
                    <a href="../index.php" style="display: inline-flex; align-items: center; padding: 12px 22px; background: #f1f5f9; color: #334155; border-radius: 999px; font-weight: 600;">
                        Ver outros cursos
                    </a>
                </div>
            </div>
        </main>

    <?php else: ?>

        <!-- SALA DE AULA LIBERADA (MATRICULADO) -->
        <header class="aula-hero">
            <div class="hero-content">
                <a class="voltar-curso" href="../perfil/perfil.php">← Voltar para Meu Perfil</a>
                <span class="aula-badge">
                    Curso #<?= $codigo_pad ?> • <?= htmlspecialchars($curso["nivel_nome"]) ?>
                </span>
                <h1><?= $aula_atual ? htmlspecialchars($aula_atual["titulo"]) : "Aula" ?></h1>
            </div>
        </header>

        <main class="container">
            <div class="aula-layout">

                <!-- COLUNA PRINCIPAL: PLAYER E CONTEÚDO -->
                <section class="aula-principal">

                    <!-- CARD DO PLAYER DE VÍDEO -->
                    <div class="player-card">
                        <div class="video-wrapper">
                            <?php if (!empty($url_video_embed)): ?>
                                <iframe
                                    src="<?= htmlspecialchars($url_video_embed) ?>"
                                    title="<?= htmlspecialchars($aula_atual["titulo"]) ?>"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen
                                ></iframe>
                            <?php else: ?>
                                <div class="placeholder-conteudo">
                                    <div class="placeholder-play">▶</div>
                                    <strong>Vídeo em preparação</strong>
                                    <span>O vídeo desta aula será disponibilizado em breve pelo professor.</span>
                                    <span class="placeholder-badge">Aguarde</span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="player-info">
                            <div class="player-info-texto">
                                <strong><?= htmlspecialchars($aula_atual["titulo"]) ?></strong>
                                <span>Aula <?= ($indice_atual + 1) ?> de <?= count($lista_aulas) ?> do curso <?= htmlspecialchars($curso["nome"]) ?></span>
                            </div>

                            <?php if (!empty($aula_atual["url"])): ?>
                                <a class="btn-youtube" href="<?= htmlspecialchars($aula_atual["url"]) ?>" target="_blank" rel="noopener">
                                    Assistir no YouTube ↗
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- DESCRIÇÃO DA AULA -->
                    <section class="secao">
                        <h2>Sobre esta aula</h2>
                        <p>
                            <?= !empty($aula_atual["descricao"]) ? nl2br(htmlspecialchars($aula_atual["descricao"])) : "Nenhuma descrição fornecida para esta aula." ?>
                        </p>
                    </section>

                    <!-- MATERIAIS DE APOIO (Tabela imagem_aula) -->
                    <?php if (!empty($imagens_aula)): ?>
                        <section class="secao materiais-secao">
                            <h2>🖼️ Materiais de Apoio & Diagramas</h2>
                            <p>Clique em uma imagem para visualizá-la ou utilizá-la em seus estudos:</p>

                            <div class="materiais-grid">
                                <?php foreach ($imagens_aula as $img): 
                                    $caminho_imagem = (strpos($img["url_imagem"], "http") === 0) ? $img["url_imagem"] : "../" . ltrim($img["url_imagem"], "/");
                                ?>
                                    <a class="material-card" href="<?= htmlspecialchars($caminho_imagem) ?>" target="_blank" title="Clique para ampliar">
                                        <div class="material-thumb">
                                            <img src="<?= htmlspecialchars($caminho_imagem) ?>" alt="Material de Apoio">
                                        </div>
                                        <div class="material-legenda">
                                            <span>🔍 Ver em tamanho real</span>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <!-- SEÇÃO DE COMENTÁRIOS DA AULA -->
                    <section class="secao comentarios-secao" id="comentarios">
                        <h2>Comentários da aula</h2>

                        <?php if (isset($_GET["msg"])): ?>
                            <?php if ($_GET["msg"] === "comentario_enviado"): ?>
                                <div class="comentario-alerta comentario-alerta-sucesso">Comentário publicado com sucesso!</div>
                            <?php elseif ($_GET["msg"] === "comentario_vazio"): ?>
                                <div class="comentario-alerta comentario-alerta-erro">Escreva um comentário antes de enviar.</div>
                            <?php elseif ($_GET["msg"] === "erro_comentario"): ?>
                                <div class="comentario-alerta comentario-alerta-erro">Não foi possível publicar o comentário. Tente novamente.</div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if ($esta_logado && $tipo_usuario === "aluno"): ?>
                            <form class="comentario-form" action="../php/comentar_aula.php" method="post">
                                <input type="hidden" name="aula_id" value="<?= (int)$aula_atual["id"] ?>">
                                <input type="hidden" name="curso_id" value="<?= (int)$curso_id ?>">
                                <textarea name="comentario" placeholder="Compartilhe sua opinião sobre esta aula..." maxlength="500" required></textarea>
                                <button type="submit">Enviar comentário</button>
                            </form>
                        <?php else: ?>
                            <p class="comentario-login">
                                Faça <a href="../pages/login.php">login</a> para deixar um comentário nesta aula.
                            </p>
                        <?php endif; ?>

                        <?php
                        $cur_aula_id = (int)$aula_atual["id"];
                        $sql_comentarios = "
                            SELECT id, comentario, data_criacao,
                                   aluno_nome AS nome, aluno_foto AS foto
                            FROM vw_comentarios_aula
                            WHERE aula_id = $cur_aula_id
                            ORDER BY data_criacao DESC, id DESC
                        ";
                        $res_comentarios = mysqli_query($conexao, $sql_comentarios);
                        $sql_total_comentarios = "SELECT fn_total_comentarios_aula($cur_aula_id) AS total";
                        $res_total_comentarios = mysqli_query($conexao, $sql_total_comentarios);
                        if (!$res_total_comentarios) {
                            die("Erro ao consultar fn_total_comentarios_aula: " . mysqli_error($conexao));
                        }
                        $row_total_comentarios = mysqli_fetch_assoc($res_total_comentarios);
                        $total_comentarios = (int)$row_total_comentarios["total"];
                        ?>

                        <span class="comentario-contador"><?= $total_comentarios ?> <?= $total_comentarios === 1 ? "comentário" : "comentários" ?></span>

                        <div class="comentario-lista">
                            <?php if ($res_comentarios && $total_comentarios > 0): ?>
                                <?php while ($com = mysqli_fetch_assoc($res_comentarios)): ?>
                                    <article class="comentario-item">
                                        <div class="comentario-avatar">
                                            <?php if (!empty($com["foto"])): ?>
                                                <img src="../<?= htmlspecialchars(ltrim($com["foto"], "/")) ?>" alt="<?= htmlspecialchars($com["nome"]) ?>">
                                            <?php else: ?>
                                                <?= htmlspecialchars(strtoupper(substr($com["nome"], 0, 1))) ?>
                                            <?php endif; ?>
                                        </div>
                                        <div class="comentario-corpo">
                                            <div class="comentario-cabecalho">
                                                <strong><?= htmlspecialchars($com["nome"]) ?></strong>
                                                <span><?= date("d/m/Y H:i", strtotime($com["data_criacao"])) ?></span>
                                            </div>
                                            <p><?= nl2br(htmlspecialchars($com["comentario"])) ?></p>
                                        </div>
                                    </article>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p class="comentario-vazio">Nenhum comentário ainda. Seja o primeiro a comentar!</p>
                            <?php endif; ?>
                        </div>
                    </section>

                    <!-- BOTÕES DE NAVEGAÇÃO ENTRE AULAS -->
                    <div class="navegacao-aula">
                        <?php if ($aula_anterior_id): ?>
                            <a class="nav-btn" href="aula.php?curso_id=<?= $curso_id ?>&aula_id=<?= $aula_anterior_id ?>">
                                ← Aula Anterior
                            </a>
                        <?php else: ?>
                            <span class="nav-btn desabilitado">← Aula Anterior</span>
                        <?php endif; ?>

                        <?php if ($aula_proxima_id): ?>
                            <a class="nav-btn" href="aula.php?curso_id=<?= $curso_id ?>&aula_id=<?= $aula_proxima_id ?>">
                                Próxima Aula →
                            </a>
                        <?php else: ?>
                            <span class="nav-btn desabilitado" style="background: rgba(198, 255, 92, 0.2); color: #101c3d; border: 1px solid #8fd12a;">
                                Curso Concluído 🎉
                            </span>
                        <?php endif; ?>
                    </div>

                </section>

                <!-- SIDEBAR: PLAYLIST DE TODAS AS AULAS -->
                <aside class="aula-sidebar">
                    <h2>Conteúdo do Curso</h2>

                    <div class="aulas-lista">
                        <?php if (!empty($lista_aulas)): ?>
                            <?php foreach ($lista_aulas as $pos => $a_item): 
                                $is_ativa = ((int)$a_item["id"] === (int)$aula_atual["id"]);
                            ?>
                                <a
                                    class="aula-item <?= $is_ativa ? 'ativa' : '' ?>"
                                    href="aula.php?curso_id=<?= $curso_id ?>&aula_id=<?= $a_item["id"] ?>"
                                >
                                    <span class="num"><?= str_pad($pos + 1, 2, '0', STR_PAD_LEFT) ?></span>
                                    <div class="texto">
                                        <strong><?= htmlspecialchars($a_item["titulo"]) ?></strong>
                                        <span><?= $is_ativa ? 'Assistindo agora' : 'Disponível' ?></span>
                                    </div>
                                    <span class="status">
                                        <?= $is_ativa ? '▶ Tocando' : 'Assistir' ?>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="color: #64748b; font-size: 0.85rem;">Nenhuma aula cadastrada ainda.</p>
                        <?php endif; ?>
                    </div>
                </aside>

            </div>
        </main>

    <?php endif; ?>

    <footer class="site-footer">
        &copy; 2026 Fluux. Todos os direitos reservados.
    </footer>

    <script src="../js/matricula.js"></script>

</body>
</html>
