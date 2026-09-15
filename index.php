<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "php/conexao.php";
require_once "php/seed_cursos.php";

/** @var mysqli $conexao */

// Busca apenas cursos ativos no banco de dados para os alunos na tela inicial
$sql_cursos = "
    SELECT c.codigo, c.nome, c.status, c.duracao, c.ementa, c.url_imagem,
           COALESCE(n.nome, 'Iniciante') AS nivel_nome
    FROM curso c
    LEFT JOIN nivel n ON c.nivel_id = n.id
    WHERE c.status = 'ativo'
    ORDER BY c.codigo ASC
";
$res_cursos = mysqli_query($conexao, $sql_cursos);
$lista_cursos = array();
if ($res_cursos) {
    while ($row = mysqli_fetch_assoc($res_cursos)) {
        $lista_cursos[] = $row;
    }
}
$total_cursos = count($lista_cursos);

// Função auxiliar para definir imagem adequada do curso
function obterImagemCurso($codigo, $nome = '') {
    $imagens_padrao = array(
        1 => 'assets/images/cursos/web.webp',
        2 => 'assets/images/cursos/backend.webp',
        3 => 'assets/images/cursos/mobile.jpg',
        4 => 'assets/images/cursos/algoritmo.jpg',
        5 => 'assets/images/cursos/ciberseguranca.webp',
    );

    if (isset($imagens_padrao[$codigo])) {
        return $imagens_padrao[$codigo];
    }

    $nome_lower = strtolower($nome);
    if (strpos($nome_lower, 'web') !== false || strpos($nome_lower, 'front') !== false || strpos($nome_lower, 'html') !== false) {
        return 'assets/images/cursos/web.webp';
    }
    if (strpos($nome_lower, 'back') !== false || strpos($nome_lower, 'php') !== false || strpos($nome_lower, 'sql') !== false || strpos($nome_lower, 'banco') !== false) {
        return 'assets/images/cursos/backend.webp';
    }
    if (strpos($nome_lower, 'mobil') !== false || strpos($nome_lower, 'app') !== false || strpos($nome_lower, 'flutter') !== false || strpos($nome_lower, 'android') !== false) {
        return 'assets/images/cursos/mobile.jpg';
    }
    if (strpos($nome_lower, 'dado') !== false || strpos($nome_lower, 'algorit') !== false || strpos($nome_lower, 'lógica') !== false || strpos($nome_lower, 'logica') !== false) {
        return 'assets/images/cursos/algoritmo.jpg';
    }
    if (strpos($nome_lower, 'seguran') !== false || strpos($nome_lower, 'ciber') !== false || strpos($nome_lower, 'cyber') !== false || strpos($nome_lower, 'hack') !== false) {
        return 'assets/images/cursos/ciberseguranca.webp';
    }

    return 'assets/images/cursos/desenvolvimento_web.jpg';
}

// Função auxiliar para definir o link de detalhes / realização do curso
function obterLinkCurso($codigo) {
    return 'pages/curso.php?id=' . $codigo;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Fluux - Seu Sistema de Cursos</title>

    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/navbar.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap"
        rel="stylesheet"
    >
</head>

<body>

    <!-- NAVBAR -->
    <?php 
    $navbar_root = ""; 
    require_once __DIR__ . "/php/navbar.php"; 
    ?>


    <!-- =====================================================
         HERO
    ====================================================== -->

    <header class="hero">

        <div class="hero-grid">

            <div class="hero-content">

                <span class="hero-eyebrow">
                    Cursos práticos de programação
                </span>


                <h1>
                    Aprenda tecnologia direto ao
                    <span class="destaque">
                        ponto
                    </span>.
                </h1>


                <p>
                    Aulas em vídeo, materiais de apoio e projetos práticos criados por estudantes para quem quer dar os primeiros passos na área.
                </p>


                <div class="hero-cta-row">

                    <a
                        class="btn-primario"
                        href="pages/cadastro.php"
                    >
                        Criar conta grátis
                    </a>

                    <a
                        class="link-secundario"
                        href="#cursos"
                    >
                        Ver cursos
                    </a>

                </div>


                <div class="hero-stats">

                    <div class="stat">

                        <strong>
                            <?= $total_cursos ?>
                        </strong>

                        <span>
                            Cursos disponíveis
                        </span>

                    </div>


                    <div class="stat">

                        <strong>
                            100%
                        </strong>

                        <span>
                            Online e gratuito
                        </span>

                    </div>


                    <div class="stat">

                        <strong>
                            0 a 1
                        </strong>

                        <span>
                            Do zero ao avançado
                        </span>

                    </div>

                </div>

            </div>


            <!-- =================================================
                 ILUSTRAÇÃO
            ================================================== -->

            <div class="hero-visual">

                <svg
                    class="personagem"
                    viewBox="0 0 420 480"
                    xmlns="http://www.w3.org/2000/svg"
                    role="img"
                    aria-label="Ilustração de um estudante com mochila usando notebook"
                >

                    <ellipse
                        cx="210"
                        cy="452"
                        rx="120"
                        ry="16"
                        fill="#0d1530"
                        opacity=".18"
                    ></ellipse>


                    <!-- mochila -->

                    <path
                        d="M112 210 q-26 0 -26 30 v120 q0 26 26 26 h20 v-176 z"
                        fill="#8fd12a"
                    ></path>

                    <rect
                        x="118"
                        y="228"
                        width="26"
                        height="130"
                        rx="10"
                        fill="#c6ff5c"
                    ></rect>

                    <rect
                        x="124"
                        y="250"
                        width="14"
                        height="34"
                        rx="6"
                        fill="#8fd12a"
                    ></rect>


                    <!-- perna -->

                    <path
                        d="M168 330 q-6 60 -2 108 h34 q4 -54 10 -104 z"
                        fill="#101c3d"
                    ></path>

                    <path
                        d="M236 330 q10 56 14 108 h34 q0 -56 -8 -108 z"
                        fill="#0d1530"
                    ></path>

                    <rect
                        x="164"
                        y="430"
                        width="42"
                        height="20"
                        rx="8"
                        fill="#0a1226"
                    ></rect>

                    <rect
                        x="248"
                        y="430"
                        width="42"
                        height="20"
                        rx="8"
                        fill="#0a1226"
                    ></rect>


                    <!-- corpo / jaqueta -->

                    <path
                        d="M150 220 q60 -30 122 0 q14 8 16 46 v70 q0 20 -18 20 h-118 q-18 0 -18 -20 v-70 q2 -38 16 -46 z"
                        fill="#2857c6"
                    ></path>

                    <path
                        d="M182 224 q28 -14 58 0 l-8 106 h-42 z"
                        fill="#4aa9ef"
                    ></path>

                    <rect
                        x="196"
                        y="236"
                        width="30"
                        height="76"
                        rx="8"
                        fill="#c6ff5c"
                        opacity=".9"
                    ></rect>


                    <!-- braço -->

                    <path
                        d="M150 244 q-30 6 -34 40 q-2 22 16 30 l18 -14 q-8 -14 -2 -34 z"
                        fill="#2857c6"
                    ></path>

                    <path
                        d="M270 244 q30 6 34 40 q2 22 -16 30 l-18 -14 q8 -14 2 -34 z"
                        fill="#2857c6"
                    ></path>

                    <circle
                        cx="132"
                        cy="312"
                        r="13"
                        fill="#f2c199"
                    ></circle>

                    <circle
                        cx="288"
                        cy="312"
                        r="13"
                        fill="#f2c199"
                    ></circle>


                    <!-- pescoço e cabeça -->

                    <rect
                        x="192"
                        y="176"
                        width="36"
                        height="30"
                        rx="10"
                        fill="#f2c199"
                    ></rect>

                    <circle
                        cx="210"
                        cy="150"
                        r="46"
                        fill="#f2c199"
                    ></circle>


                    <!-- cabelo -->

                    <circle
                        cx="170"
                        cy="132"
                        r="17"
                        fill="#101c3d"
                    ></circle>

                    <circle
                        cx="184"
                        cy="112"
                        r="18"
                        fill="#101c3d"
                    ></circle>

                    <circle
                        cx="208"
                        cy="102"
                        r="19"
                        fill="#101c3d"
                    ></circle>

                    <circle
                        cx="234"
                        cy="108"
                        r="18"
                        fill="#101c3d"
                    ></circle>

                    <circle
                        cx="250"
                        cy="128"
                        r="16"
                        fill="#101c3d"
                    ></circle>

                    <circle
                        cx="192"
                        cy="120"
                        r="14"
                        fill="#101c3d"
                    ></circle>

                    <circle
                        cx="228"
                        cy="122"
                        r="13"
                        fill="#101c3d"
                    ></circle>


                    <!-- rosto -->

                    <circle
                        cx="194"
                        cy="152"
                        r="4"
                        fill="#1f2a44"
                    ></circle>

                    <circle
                        cx="226"
                        cy="152"
                        r="4"
                        fill="#1f2a44"
                    ></circle>

                    <path
                        d="M198 168 q12 10 24 0"
                        stroke="#1f2a44"
                        stroke-width="3"
                        fill="none"
                        stroke-linecap="round"
                    ></path>


                    <!-- notebook -->

                    <g transform="translate(148 292) rotate(-4)">

                        <rect
                            x="0"
                            y="0"
                            width="126"
                            height="80"
                            rx="8"
                            fill="#101c3d"
                        ></rect>

                        <rect
                            x="8"
                            y="8"
                            width="110"
                            height="64"
                            rx="4"
                            fill="#0a1226"
                        ></rect>

                        <rect
                            x="18"
                            y="20"
                            width="60"
                            height="7"
                            rx="3"
                            fill="#4aa9ef"
                        ></rect>

                        <rect
                            x="18"
                            y="34"
                            width="80"
                            height="7"
                            rx="3"
                            fill="#8892a8"
                        ></rect>

                        <rect
                            x="18"
                            y="48"
                            width="46"
                            height="7"
                            rx="3"
                            fill="#c6ff5c"
                        ></rect>

                        <rect
                            x="-6"
                            y="78"
                            width="138"
                            height="10"
                            rx="4"
                            fill="#1a2650"
                        ></rect>

                    </g>

                </svg>


                <div class="badge-flutuante badge-nota">

                    <span class="badge-icone">
                        🎓
                    </span>

                    <span>
                        100% gratuito
                        <small>
                            sem mensalidade
                        </small>
                    </span>

                </div>


                <div class="badge-flutuante badge-alunos">

                    <span class="badge-icone">
                        💻
                    </span>

                    <span>
                        <?= $total_cursos ?> <?= $total_cursos === 1 ? 'curso' : 'cursos' ?>
                        <small>
                            prontos pra começar
                        </small>
                    </span>

                </div>

            </div>

        </div>

    </header>


    <!-- =====================================================
         CURSOS
    ====================================================== -->

    <main class="container" id="cursos">

        <div class="section-titulo">

            <div>

                <span class="section-eyebrow">
                    Nossos cursos
                </span>

                <h2>
                    Escolha por onde começar
                </h2>

            </div>

            <p class="subtitle">
                Selecione um curso para visualizar mais informações.
            </p>

        </div>


        <section class="cursos-grid">

            <?php if (!empty($lista_cursos)): ?>

                <?php foreach ($lista_cursos as $curso): 
                    $cod_num = (int)$curso["codigo"];
                    $cod_pad = str_pad($cod_num, 3, "0", STR_PAD_LEFT);
                    $img_curso = !empty($curso["url_imagem"]) ? $curso["url_imagem"] : obterImagemCurso($cod_num, $curso["nome"]);
                    $link_curso = obterLinkCurso($cod_num);
                ?>

                    <article class="curso-card" data-codigo="<?= $cod_pad ?>">

                        <div class="curso-thumb">

                            <img
                                src="<?= htmlspecialchars($img_curso) ?>"
                                alt="Curso <?= htmlspecialchars($curso["nome"]) ?>"
                                onerror="this.src='assets/images/cursos/desenvolvimento_web.jpg'"
                            >

                            <span class="curso-tag">
                                <?= htmlspecialchars($curso["nivel_nome"]) ?>
                            </span>

                        </div>

                        <div class="curso-info">

                            <span class="curso-codigo">
                                Código <?= $cod_pad ?>
                            </span>

                            <h3>
                                <?= htmlspecialchars($curso["nome"]) ?>
                            </h3>

                            <span class="curso-carga">
                                <?= (int)$curso["duracao"] > 0 ? (int)$curso["duracao"] . " horas" : "Em andamento" ?>
                            </span>

                            <div class="curso-acoes">

                                <a
                                    class="btn-detalhes"
                                    href="<?= htmlspecialchars($link_curso) ?>"
                                >
                                    Realizar curso
                                </a>

                                <button
                                    class="btn-salvar btn-favorito"
                                    data-codigo="<?= $cod_pad ?>"
                                    aria-label="Salvar curso"
                                    title="Salvar curso"
                                >

                                    <svg
                                        width="18"
                                        height="18"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >

                                        <path
                                            d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"
                                        ></path>

                                    </svg>

                                </button>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; color: #8892a8;">
                    <p style="font-size: 1.15rem; font-weight: 600; color: #101c3d; margin-bottom: 8px;">
                        Nenhum curso disponível no momento
                    </p>
                    <p style="font-size: 0.92rem;">
                        Novos cursos estão sendo preparados e serão exibidos aqui em breve!
                    </p>
                </div>

            <?php endif; ?>

        </section>


        <!-- FOOTER -->

        <footer class="site-footer">

            &copy; 2026 Fluux. Todos os direitos reservados.

        </footer>

    </main>


    <!-- SCRIPTS -->

    <script src="js/busca-curso.js"></script>

    <script src="js/favoritos.js?v=20260913"></script>

</body>

</html>