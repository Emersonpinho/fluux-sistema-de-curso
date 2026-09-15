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
    <title>Contato - Fluux</title>
    <link rel="stylesheet" href="../css/contato.css">
    <link rel="stylesheet" href="../css/navbar.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    <?php 
    $navbar_root = "../";
    require_once __DIR__ . "/../php/navbar.php"; 
    ?>

    <header class="contato-hero">

        <div class="hero-content">

            <a class="voltar-cursos" href="../index.php">← Voltar para os cursos</a>

            <span class="hero-eyebrow">Fale com a gente</span>

            <h1>Entre em <span class="destaque">Contato</span></h1>

            <p>A sua opinião faz parte da nossa plataforma.</p>

            <nav class="contato-canais-hero">
                <a href="https://instagram.com/pedro.wagner__" target="_blank" rel="noopener noreferrer">📷 @pedro.wagner__</a>
                <a href="https://wa.me/5583981802300" target="_blank" rel="noopener noreferrer">💬 (83) 98180-2300</a>
            </nav>

        </div>

    </header>

    <main class="container">

        <section class="secao">
            <p>Se você encontrou algum problema nas aulas, tem sugestões de novos temas ou quer enviar um feedback sobre a plataforma, use o formulário abaixo para falar diretamente com a nossa equipe.</p>
        </section>

        <section class="secao">
            <h2>Como podemos ajudar</h2>
            <div class="motivos-grid">
                <div class="motivo-item"><span class="check">✓</span><span>Sugestões de novos cursos e aulas</span></div>
                <div class="motivo-item"><span class="check">✓</span><span>Dúvidas ou problemas técnicos na plataforma</span></div>
                <div class="motivo-item"><span class="check">✓</span><span>Feedback e melhorias nos conteúdos</span></div>
                <div class="motivo-item"><span class="check">✓</span><span>Contato direto com os desenvolvedores</span></div>
            </div>
        </section>

        <section class="secao">
            <h2>Envie sua mensagem</h2>

            <form class="form-contato" id="form-contato">

                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com" required>

                <label for="assunto">Assunto</label>
                <select id="assunto" name="assunto">
                    <option>Sugestão de curso ou conteúdo</option>
                    <option>Problema na plataforma</option>
                    <option>Dificuldade em uma aula</option>
                    <option>Crítica ou sugestão</option>
                    <option>Elogio ou comentário</option>
                    <option>Outro assunto</option>
                </select>

                <label for="mensagem">Mensagem</label>
                <textarea id="mensagem" name="mensagem" placeholder="Escreva aqui sua mensagem..." required></textarea>

                <button type="submit" class="btn-primario-form" id="btn-enviar-contato">Enviar mensagem</button>

            </form>

            <div class="form-ok" id="form-ok" style="display:none" role="alert">
                <div class="form-ok__icone">✅</div>
                <h3>Mensagem enviada com sucesso!</h3>
                <p>Obrigado pelo contato. Vamos responder assim que possível.</p>
                <button class="btn-outline-form" id="btn-nova-msg">Enviar outra mensagem</button>
            </div>
        </section>

        <section class="secao">
            <h2>Ou fale direto com a gente</h2>
            <div class="canais-grid">

                <a class="canal-card" href="https://instagram.com/pedro.wagner__" target="_blank" rel="noopener noreferrer">
                    <div class="canal-icone">📷</div>
                    <div class="canal-texto">
                        <span>Instagram</span>
                        <strong>@pedro.wagner__</strong>
                    </div>
                </a>

                <a class="canal-card" href="https://wa.me/5583981802300" target="_blank" rel="noopener noreferrer">
                    <div class="canal-icone">📷</div>
                    <div class="canal-texto">
                        <span>WhatsApp</span>
                        <strong>(83) 98180-2300</strong>
                    </div>
                </a>

            </div>
        </section>

    </main>

    <footer class="site-footer">
        &copy; 2026 Fluux. Todos os direitos reservados.
    </footer>

    <script src="../js/contato.js"></script>

</body>
</html>
