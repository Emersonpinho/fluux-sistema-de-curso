<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../php/conexao.php";

/** @var mysqli $conexao */

$id = isset($_GET["id"]) ? (int)$_GET["id"] : (isset($_GET["codigo"]) ? (int)$_GET["codigo"] : 1);

// Busca os dados do curso pela view criada no MySQL.
$sql_curso = "
    SELECT codigo, nome, status, duracao, ementa, url_imagem, nivel_nome
    FROM vw_cursos
    WHERE codigo = $id
";
$res_curso = mysqli_query($conexao, $sql_curso);
$curso = ($res_curso && mysqli_num_rows($res_curso) > 0) ? mysqli_fetch_assoc($res_curso) : null;

if (!$curso) {
    header("Location: ../index.php");
    exit;
}

$codigo_pad = str_pad($curso["codigo"], 3, "0", STR_PAD_LEFT);

// Busca as aulas diretamente na tabela para nao depender da view vw_aulas.
$sql_aulas = "SELECT id, titulo, descricao FROM aula WHERE curso_id = $id ORDER BY id ASC";
$res_aulas = mysqli_query($conexao, $sql_aulas);
if (!$res_aulas) {
    die("Erro ao buscar as aulas do curso: " . mysqli_error($conexao));
}
$lista_aulas = [];
while ($row = mysqli_fetch_assoc($res_aulas)) {
    $lista_aulas[] = $row;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($curso["nome"]) ?> - Fluux</title>
    <link rel="stylesheet" href="../css/cursos.css">
    <link rel="stylesheet" href="../css/navbar.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <?php 
    $navbar_root = "../"; 
    require_once __DIR__ . "/../php/navbar.php"; 
    ?>

    <header class="curso-hero">

        <div class="hero-content">

            <a class="voltar-cursos" href="../index.php">← Voltar para os cursos</a>

            <span class="curso-codigo-badge">Código <?= $codigo_pad ?></span>

            <h1><?= htmlspecialchars($curso["nome"]) ?></h1>

            <p>
                <?= !empty($curso["ementa"]) ? htmlspecialchars($curso["ementa"]) : "Aprenda na prática os principais conceitos e habilidades com a plataforma Fluux." ?>
            </p>

            <div class="hero-meta">
                <div class="item">
                    <strong><?= (int)$curso["duracao"] ?> horas</strong>
                    <span>Duração</span>
                </div>
                <div class="item">
                    <strong><?= htmlspecialchars($curso["nivel_nome"]) ?></strong>
                    <span>Nível</span>
                </div>
                <div class="item">
                    <strong>Online</strong>
                    <span>Formato</span>
                </div>
            </div>

            <div class="hero-actions">
                <a class="btn-primario" href="../aulas/aula.php?curso_id=<?= $curso["codigo"] ?>" style="display: inline-flex; align-items: center; gap: 8px;">
                    Assistir aulas →
                </a>
                <button class="btn-favorito-hero btn-salvar btn-favorito" data-codigo="<?= $codigo_pad ?>" aria-label="Salvar curso">Salvar curso</button>
            </div>

        </div>

    </header>

    <main class="container">

        <section class="secao">
            <h2>Sobre o curso</h2>
            <p>
                <?= !empty($curso["ementa"]) ? nl2br(htmlspecialchars($curso["ementa"])) : "Curso prático com aulas em vídeo e materiais de apoio para você acompanhar no seu próprio ritmo." ?>
            </p>
        </section>

        <section class="secao">
            <h2>Conteúdo do curso</h2>
            <?php if (!empty($lista_aulas)): ?>
                <div class="modulos-lista">
                    <?php foreach ($lista_aulas as $pos => $aula): ?>
                        <div class="modulo">
                            <div class="num"><?= ($pos + 1) ?></div>
                            <div class="texto">
                                <strong><?= htmlspecialchars($aula["titulo"]) ?></strong>
                                <span><?= !empty($aula["descricao"]) ? htmlspecialchars($aula["descricao"]) : "Tópicos e conceitos abordados nesta aula." ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="background: #f8fafc; border: 1px dashed #cbd5e1; padding: 25px; border-radius: 12px; color: #64748b;">
                    <p style="margin: 0; font-size: 0.95rem;">
                        🎬 As aulas deste curso estão sendo finalizadas e serão publicadas em breve.
                    </p>
                </div>
            <?php endif; ?>
        </section>

        <section class="secao">
            <h2>Pré-requisitos</h2>
            <div class="prerequisitos">
                Nenhum conhecimento prévio é obrigatório. Você só precisa de um computador ou celular com acesso à internet.
            </div>
        </section>

        <section class="cta-final">
            <a class="btn-detalhes" href="../aulas/aula.php?curso_id=<?= $curso["codigo"] ?>">Começar curso</a>
        </section>

    </main>

    <footer class="site-footer">
        &copy; 2026 Fluux. Todos os direitos reservados.
    </footer>

    <script src="../js/favoritos.js?v=20260913"></script>
    <script src="../js/matricula.js"></script>
</body>
</html>
