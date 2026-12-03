<?php

session_start();

require "../php/conexao.php";

/** @var mysqli $conexao */


/* =====================================================
   VERIFICA SE O USUÁRIO ESTÁ LOGADO
===================================================== */

if (!isset($_SESSION["usuario_id"])) {

    header("Location: ../pages/login.html");
    exit;

}

// Se for administrador, redireciona para o painel admin
if (isset($_SESSION["tipo_usuario"]) && $_SESSION["tipo_usuario"] === "adm") {
    header("Location: ../admin/index.php");
    exit;
}


/* =====================================================
   PEGA A MATRÍCULA DA SESSÃO
===================================================== */

$matricula = (int)$_SESSION["usuario_id"];


/* =====================================================
   BUSCA OS DADOS DO USUÁRIO
===================================================== */

$sql = "SELECT matricula, nome, cpf, email, nivel_id, foto,
               fn_total_matriculas_aluno($matricula) AS total_matriculas,
               fn_total_cursos_salvos_aluno($matricula) AS total_salvos
        FROM vw_alunos
        WHERE matricula = '$matricula'";

$resultado = mysqli_query($conexao, $sql);

if (!$resultado) {
    die("Erro ao buscar usuário: " . mysqli_error($conexao));
}

$aluno = mysqli_fetch_assoc($resultado);

if (!$aluno) {
    die("Usuário não encontrado.");
}


/* =====================================================
   DADOS PARA EXIBIÇÃO
===================================================== */

$nome = $aluno["nome"];
$email = $aluno["email"];
$cpf = $aluno["cpf"];
$matricula = $aluno["matricula"];
$nivel_id = $aluno["nivel_id"];
$foto = !empty($aluno["foto"]) ? $aluno["foto"] : "";
$total_matriculas = (int)$aluno["total_matriculas"];
$total_salvos = (int)$aluno["total_salvos"];
$_SESSION["usuario_foto"] = $foto;

$msg = isset($_GET["msg"]) ? $_GET["msg"] : null;
$erro_foto = isset($_GET["erro_foto"]) ? $_GET["erro_foto"] : null;

$inicial = strtoupper(substr($nome, 0, 1));


/* =====================================================
   BUSCA AS MATRÍCULAS DO ALUNO PELA VIEW DO MYSQL
===================================================== */

$sql_matriculas = "
    SELECT codigo, nome, ementa, duracao, url_imagem, nivel_nome
    FROM vw_cursos_matriculados
    WHERE aluno_matricula = '$matricula'
    ORDER BY codigo ASC
";

$resultado_matriculas = mysqli_query($conexao, $sql_matriculas);
$cursos_matriculados = [];

if ($resultado_matriculas) {
    while ($row_m = mysqli_fetch_assoc($resultado_matriculas)) {
        $cursos_matriculados[] = $row_m;
    }
}


/* =====================================================
   BUSCA OS CURSOS SALVOS DO ALUNO PELA VIEW DO MYSQL
===================================================== */

$sql_salvos = "
    SELECT codigo, nome, ementa, duracao, url_imagem, nivel_nome
    FROM vw_cursos_salvos
    WHERE aluno_matricula = '$matricula'
    ORDER BY codigo ASC
";

$resultado_salvos = mysqli_query($conexao, $sql_salvos);
$cursos_salvos = [];

if ($resultado_salvos) {
    while ($row = mysqli_fetch_assoc($resultado_salvos)) {
        $cursos_salvos[] = $row;
    }
}

// Mapa de imagens e links padrão dos cursos
$info_cursos = [
    1 => ["imagem" => "../assets/images/cursos/web.webp", "link" => "../pages/curso.php?id=1"],
    2 => ["imagem" => "../assets/images/cursos/backend.webp", "link" => "../pages/curso.php?id=2"],
    3 => ["imagem" => "../assets/images/cursos/mobile.jpg", "link" => "../pages/curso.php?id=3"],
    4 => ["imagem" => "../assets/images/cursos/algoritmo.jpg", "link" => "../pages/curso.php?id=4"],
    5 => ["imagem" => "../assets/images/cursos/ciberseguranca.webp", "link" => "../pages/curso.php?id=5"],
];

mysqli_close($conexao);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Meu Perfil - Fluux</title>

    <link rel="stylesheet" href="../css/perfil.css">
    <link rel="stylesheet" href="../css/navbar.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap"
        rel="stylesheet"
    >

</head>


<body>


    <!-- NAVBAR -->
    <?php 
    $navbar_root = "../"; 
    require_once __DIR__ . "/../php/navbar.php"; 
    ?>



    <!-- =================================================
         CONTEÚDO
    ================================================== -->

    <main class="perfil-container">

        <?php if ($msg === "foto_atualizada"): ?>
            <div class="alerta-foto alerta-foto-sucesso">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <span>Sua foto de perfil foi atualizada com sucesso!</span>
            </div>
        <?php elseif ($msg === "foto_removida"): ?>
            <div class="alerta-foto alerta-foto-sucesso">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span>Foto de perfil removida com sucesso.</span>
            </div>
        <?php elseif (!empty($erro_foto)): ?>
            <div class="alerta-foto alerta-foto-erro">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                <span>
                    <?php 
                    if ($erro_foto === 'tamanho') echo 'A imagem selecionada é muito grande. O tamanho máximo permitido é 3MB.';
                    elseif ($erro_foto === 'extensao') echo 'Formato de imagem inválido. Use JPG, PNG ou WEBP.';
                    else echo 'Não foi possível atualizar a foto. Tente novamente.';
                    ?>
                </span>
            </div>
        <?php endif; ?>


        <section class="perfil-card">


            <!-- CABEÇALHO DO PERFIL -->

            <div class="perfil-header">


                <div class="perfil-avatar-container">
                    <div class="perfil-avatar grande">
                        <?php if (!empty($foto)): ?>
                            <img src="../<?= htmlspecialchars(ltrim($foto, '/')) ?>" alt="<?= htmlspecialchars($nome); ?>">
                        <?php else: ?>
                            <span><?= htmlspecialchars($inicial); ?></span>
                        <?php endif; ?>
                    </div>

                    <form id="form-foto-perfil" action="../php/atualizar_foto_perfil.php" method="post" enctype="multipart/form-data" style="display: flex; flex-direction: column; align-items: center; gap: 6px;">
                        <input type="file" id="nova_foto" name="nova_foto" accept="image/jpeg,image/png,image/webp,image/jpg" style="display: none;" onchange="if(this.files[0]) document.getElementById('form-foto-perfil').submit();">
                        <button type="button" class="btn-alterar-foto-perfil" onclick="document.getElementById('nova_foto').click();">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                <circle cx="12" cy="13" r="4"></circle>
                            </svg>
                            <?= !empty($foto) ? 'Alterar foto' : 'Adicionar foto' ?>
                        </button>
                        <?php if (!empty($foto)): ?>
                            <a href="../php/atualizar_foto_perfil.php?remover=1" class="link-remover-foto" onclick="return confirm('Deseja realmente remover sua foto de perfil?');">
                                Remover foto
                            </a>
                        <?php endif; ?>
                    </form>
                </div>


                <div>

                    <span class="perfil-label">
                        Meu perfil
                    </span>

                    <h1>
                        <?php echo htmlspecialchars($nome); ?>
                    </h1>

                    <p>
                        <?php echo htmlspecialchars($email); ?>
                    </p>

                </div>


            </div>



            <!-- INFORMAÇÕES -->

            <div class="perfil-info">


                <h2>
                    Informações da conta
                </h2>


                <div class="info-grid">


                    <div class="info-item">

                        <span>
                            Nome
                        </span>

                        <strong>
                            <?php echo htmlspecialchars($nome); ?>
                        </strong>

                    </div>


                    <div class="info-item">

                        <span>
                            E-mail
                        </span>

                        <strong>
                            <?php echo htmlspecialchars($email); ?>
                        </strong>

                    </div>


                    <div class="info-item">

                        <span>
                            Matrícula
                        </span>

                        <strong>
                            <?php echo htmlspecialchars($matricula); ?>
                        </strong>

                    </div>


                    <div class="info-item">

                        <span>
                            CPF
                        </span>

                        <strong>
                            <?php echo htmlspecialchars($cpf); ?>
                        </strong>

                    </div>


                    <div class="info-item">

                        <span>
                            Nível da conta
                        </span>

                        <strong>
                            <?php echo htmlspecialchars($nivel_id); ?>
                        </strong>

                    </div>


                </div>


            </div>



            <!-- AÇÕES -->

            <div class="perfil-acoes">

                <a href="../index.php" class="btn-voltar">
                    Voltar para cursos
                </a>

                <a href="../php/logout.php" class="btn-sair-perfil">
                    Sair da conta
                </a>

            </div>


        </section>


        <!-- =================================================
             MEUS CURSOS EM ANDAMENTO (Tabela matricula_curso)
        ================================================== -->

        <section class="perfil-card perfil-card-salvos" style="margin-top: 30px;">

            <div class="perfil-secao-header">
                <div>
                    <h2>Meus Cursos em Andamento</h2>
                    <p class="perfil-secao-desc">Cursos em que você está matriculado atualmente.</p>
                </div>
                <span class="badge-contagem badge-contagem-matriculas" style="background: rgba(198, 255, 92, 0.2); color: #101c3d; border: 1px solid #8fd12a;"><?php echo $total_matriculas; ?> matriculado(s)</span>
            </div>

            <?php if (count($cursos_matriculados) > 0): ?>

                <div class="salvos-grid-perfil matriculas-grid-perfil">

                    <?php foreach ($cursos_matriculados as $c_mat): 
                        $cod_num = (int)$c_mat["codigo"];
                        $cod_pad = str_pad($cod_num, 3, "0", STR_PAD_LEFT);
                        $img = !empty($c_mat["url_imagem"]) ? "../" . ltrim($c_mat["url_imagem"], "/") : (isset($info_cursos[$cod_num]["imagem"]) ? $info_cursos[$cod_num]["imagem"] : "../assets/images/cursos/desenvolvimento_web.jpg");
                        $lnk = isset($info_cursos[$cod_num]["link"]) ? $info_cursos[$cod_num]["link"] : "../pages/curso.php?id=" . $cod_num;
                    ?>

                        <article class="curso-card-perfil" data-card-matricula="<?php echo $cod_pad; ?>">

                            <div class="curso-thumb-perfil">
                                <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($c_mat["nome"]); ?>">
                                <span class="curso-tag-perfil" style="background: #101c3d; color: #c6ff5c; border: 1px solid #c6ff5c;">Matriculado ✓</span>
                            </div>

                            <div class="curso-info-perfil">
                                <span class="curso-cod-perfil">Código <?php echo $cod_pad; ?> • <?= htmlspecialchars($c_mat["nivel_nome"]) ?></span>
                                <h3><?php echo htmlspecialchars($c_mat["nome"]); ?></h3>
                                <p class="curso-desc-perfil"><?php echo htmlspecialchars($c_mat["ementa"]); ?></p>

                                <div class="curso-meta-perfil">
                                    <span>⏱️ <?php echo htmlspecialchars($c_mat["duracao"]); ?>h de carga horária</span>
                                </div>

                                <div class="curso-acoes-perfil">
                                    <a href="../aulas/aula.php?curso_id=<?php echo $cod_num; ?>" class="btn-acessar-curso">Estudar agora →</a>
                                    <button class="btn-remover-salvo btn-cancelar-matricula" data-codigo="<?php echo $cod_pad; ?>" aria-label="Cancelar matrícula" title="Cancelar matrícula">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-salvos-perfil empty-matriculas-perfil">
                    <div class="empty-icone">🎓</div>
                    <h3>Você ainda não está matriculado em nenhum curso</h3>
                    <p>Escolha um dos nossos cursos gratuitos e dê o próximo passo na sua carreira!</p>
                    <a href="../index.php#cursos" class="btn-explorar">Ver cursos disponíveis</a>
                </div>

            <?php endif; ?>

        </section>


        <!-- =================================================
             MEUS CURSOS SALVOS (Tabela curso_salvo)
        ================================================== -->

        <section class="perfil-card perfil-card-salvos">

            <div class="perfil-secao-header">
                <div>
                    <h2>Meus Cursos Salvos</h2>
                    <p class="perfil-secao-desc">Cursos que você guardou para assistir ou consultar mais tarde.</p>
                </div>
                <span class="badge-contagem"><?php echo $total_salvos; ?> salvo(s)</span>
            </div>

            <?php if (count($cursos_salvos) > 0): ?>

                <div class="salvos-grid-perfil">

                    <?php foreach ($cursos_salvos as $curso): 
                        $cod_num = (int)$curso["codigo"];
                        $cod_pad = str_pad($cod_num, 3, "0", STR_PAD_LEFT);
                        $img = !empty($curso["url_imagem"]) ? "../" . ltrim($curso["url_imagem"], "/") : (isset($info_cursos[$cod_num]["imagem"]) ? $info_cursos[$cod_num]["imagem"] : "../assets/images/cursos/desenvolvimento_web.jpg");
                        $lnk = isset($info_cursos[$cod_num]["link"]) ? $info_cursos[$cod_num]["link"] : "../pages/curso.php?id=" . $cod_num;
                    ?>

                        <article class="curso-card-perfil" data-card-codigo="<?php echo $cod_pad; ?>">

                            <div class="curso-thumb-perfil">
                                <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($curso["nome"]); ?>">
                                <span class="curso-tag-perfil"><?php echo htmlspecialchars($curso["nivel_nome"]); ?></span>
                            </div>

                            <div class="curso-info-perfil">
                                <span class="curso-cod-perfil">Código <?php echo $cod_pad; ?></span>
                                <h3><?php echo htmlspecialchars($curso["nome"]); ?></h3>
                                <p class="curso-desc-perfil"><?php echo htmlspecialchars($curso["ementa"]); ?></p>

                                <div class="curso-meta-perfil">
                                    <span>⏱️ <?php echo htmlspecialchars($curso["duracao"]); ?>h de carga horária</span>
                                </div>

                                <div class="curso-acoes-perfil">
                                    <a href="<?php echo $lnk; ?>" class="btn-acessar-curso">Acessar curso</a>
                                    <button class="btn-remover-salvo btn-favorito salvo favoritado" data-codigo="<?php echo $cod_pad; ?>" aria-label="Remover dos salvos" title="Remover dos salvos">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2">
                                            <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-salvos-perfil">
                    <div class="empty-icone">🔖</div>
                    <h3>Você ainda não possui cursos salvos</h3>
                    <p>Explore os cursos disponíveis na nossa plataforma e salve os seus preferidos para encontrá-los aqui a qualquer momento.</p>
                    <a href="../index.php#cursos" class="btn-explorar">Explorar cursos</a>
                </div>

            <?php endif; ?>

        </section>


    </main>



    <footer class="site-footer">

        &copy; 2026 Fluux. Todos os direitos reservados.

    </footer>


    <script src="../js/favoritos.js?v=20260913"></script>
    <script src="../js/matricula.js"></script>

</body>

</html>
