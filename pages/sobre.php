<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre - Fluux</title>
    <link rel="stylesheet" href="../css/sobre.css">
    <link rel="stylesheet" href="../css/navbar.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <?php 
    $navbar_root = "../";
    require_once __DIR__ . "/../php/navbar.php"; 
    ?>

    <header class="sobre-hero">

        <div class="hero-content">

            <a class="voltar-cursos" href="../index.php">← Voltar para os cursos</a>

            <span class="hero-eyebrow">Conheça o projeto</span>

            <h1>Sobre a <span class="destaque">Fluux</span></h1>

            <p>Conheça a história, a proposta e as pessoas por trás da nossa plataforma de cursos de tecnologia.</p>

            <nav class="sobre-nav">
                <a href="#apresentacao">Apresentação</a>
                <a href="#projeto">O projeto</a>
                <a href="#proposta">Nossa proposta</a>
                <a href="#instituicao">Instituição</a>
                <a href="#equipe">Equipe</a>
            </nav>

        </div>

    </header>

    <main class="container">

        <section class="secao" id="apresentacao">
            <h2>Apresentação da Plataforma</h2>
            <p>O <strong>Fluux</strong> nasceu no curso de Análise e Desenvolvimento de Sistemas do IFPB — Campus Patos. A ideia foi transformar o que aprendemos em sala em uma ferramenta prática que pudesse ser usada por qualquer pessoa interessada em começar na área de tecnologia.</p>
            <p>Os cursos abordam desenvolvimento web, backend, mobile, estruturas de dados e cibersegurança. Todas as aulas em vídeo foram planejadas e gravadas por nós, acompanhando a evolução dos nossos estudos.</p>
            <p>O projeto foi desenvolvido por Pedro Wagner Guilherme Diniz (17 anos) e Emerson de Araújo Pinho (18 anos), sob orientação do professor Geam.</p>
        </section>

        <section class="secao" id="projeto">
            <h2>Sobre o Projeto</h2>
            <p>Queríamos construir um produto funcional de ponta a ponta, indo além de um trabalho teórico. Desenvolvemos desde o banco de dados e o painel administrativo até a interface do aluno, o player de vídeo e a criação das próprias aulas.</p>
            <p>Gravar o conteúdo fez com que a gente revisasse cada assunto em detalhes antes de ensinar. O resultado é um material direto ao ponto, com foco em quem está dando os primeiros passos na programação.</p>
        </section>

        <section class="secao" id="proposta">
            <h2>Nossa Proposta</h2>
            <p>Aprender programação no início pode parecer confuso. Por isso, organizamos a plataforma de forma simples: você escolhe um curso, assiste às aulas em sequência e tem acesso a resumos e imagens de apoio.</p>
            <p>O acesso é gratuito e a linguagem é direta, pensada de estudante para estudante.</p>
        </section>

        <section class="secao" id="instituicao">
            <h2>A Instituição</h2>
            <div class="instituicao-card">
                <div class="instituicao-foto">
                    <img src="../assets/images/sobre/ifpb-patos.png" alt="IFPB - Campus Patos"
                        onerror="this.parentElement.innerHTML='<span class=&quot;foto-fallback&quot; style=&quot;position:static;font-size:2.4rem;&quot;>🏫</span>'">
                </div>
                <div class="instituicao-texto">
                    <strong>IFPB — Campus Patos</strong>
                    <span>Projeto acadêmico desenvolvido no curso de Análise e Desenvolvimento de Sistemas do Instituto Federal da Paraíba, Campus Patos, para apresentação ao professor Geam.</span>
                </div>
            </div>
        </section>

        <section class="secao" id="equipe">
            <h2>Quem Desenvolveu</h2>
            <div class="equipe-grid">

                <article class="dev-card">
                    <div class="foto-frame">
                        <div class="foto-interna">
                            <span class="foto-fallback">👤</span>
                            <img src="../assets/images/sobre/foto-pedro.jpg" alt="Pedro Wagner Guilherme Diniz"
                                onerror="this.style.display='none'">
                        </div>
                    </div>
                    <h3>Pedro Wagner Guilherme Diniz</h3>
                    <span class="dev-idade">17 anos</span>
                    <p>Aluno de Informática do IFPB — Campus Patos.</p>
                </article>

                <article class="dev-card">
                    <div class="foto-frame">
                        <div class="foto-interna">
                            <span class="foto-fallback">👤</span>
                            <img src="../assets/images/sobre/foto-emerson.jpg" alt="Emerson de Araújo Pinho"
                                onerror="this.style.display='none'">
                        </div>
                    </div>
                    <h3>Emerson de Araújo Pinho</h3>
                    <span class="dev-idade">17 anos</span>
                    <p>Aluno de Informática do IFPB — Campus Patos.</p>
                </article>

            </div>
            <p class="equipe-rodape">Projeto acadêmico apresentado ao professor Geam, no curso de Análise e Desenvolvimento de Sistemas do IFPB — Campus Patos.</p>
        </section>

        <section class="cta-final">
            <a class="btn-detalhes" href="../index.php">Explorar os cursos</a>
        </section>

    </main>

    <footer class="site-footer">
        &copy; 2026 Fluux. Todos os direitos reservados.
    </footer>

</body>
</html>
