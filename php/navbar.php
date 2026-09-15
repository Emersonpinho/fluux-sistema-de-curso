<?php
/**
 * navbar.php — Componente de Navegação Global Fluux
 *
 * Uso:
 *   $navbar_root = "../";   // caminho para a raiz (ajuste conforme a profundidade da página)
 *   require_once __DIR__ . "/../php/navbar.php";
 *
 * Se $navbar_root não estiver definida antes do require, usa "" (raiz).
 */

if (!isset($navbar_root)) {
    $navbar_root = "";
}

// Garante que a sessão está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_nb_logado     = isset($_SESSION["usuario_id"]);
$_nb_nome       = $_nb_logado ? $_SESSION["usuario_nome"] : "";
$_nb_tipo       = isset($_SESSION["tipo_usuario"]) ? $_SESSION["tipo_usuario"] : "visitante";
$_nb_inicial    = $_nb_logado ? strtoupper(substr($_nb_nome, 0, 1)) : "";
$_nb_foto       = ($_nb_logado && !empty($_SESSION["usuario_foto"])) ? $_SESSION["usuario_foto"] : "";
$_nb_is_adm     = ($_nb_tipo === "adm");
$_nb_perfil_url = $_nb_is_adm ? $navbar_root . "admin/index.php" : $navbar_root . "perfil/perfil.php";
$_nb_logout_url = $navbar_root . "php/logout.php";
$_nb_login_url  = $navbar_root . "pages/login.php";
$_nb_cadastro_url = $navbar_root . "pages/cadastro.html";

$_current_file = isset($_SERVER['PHP_SELF']) ? basename($_SERVER['PHP_SELF']) : '';
?>
<div class="navbar">
    <div class="topbar">

        <!-- LOGO -->
        <a class="logo" href="<?= $navbar_root ?>index.php">
            <img src="<?= $navbar_root ?>assets/images/logos/logo fluux BRANCA.png" alt="Fluux" class="logo-img">
        </a>

        <!-- MENU -->
        <nav class="nav-links">
            <a href="<?= $navbar_root ?>index.php" class="<?= ($_current_file === 'index.php') ? 'ativo' : '' ?>">Cursos</a>
            <a href="<?= $navbar_root ?>pages/salvos.php" class="<?= ($_current_file === 'salvos.php' || $_current_file === 'salvos.html') ? 'ativo' : '' ?>">Salvos</a>
            <a href="<?= $navbar_root ?>pages/sobre.php" class="<?= ($_current_file === 'sobre.php' || $_current_file === 'sobre.html') ? 'ativo' : '' ?>">Sobre</a>
            <a href="<?= $navbar_root ?>pages/contato.php" class="<?= ($_current_file === 'contato.php' || $_current_file === 'contato.html') ? 'ativo' : '' ?>">Contato</a>
        </nav>

        <?php if ($_current_file === 'index.php' || empty($_current_file)): ?>
        <!-- BUSCA -->
        <div class="nav-search">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                <circle cx="11" cy="11" r="7"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="text" id="busca-curso" placeholder="Buscar curso...">
        </div>
        <?php endif; ?>

        <!-- ÁREA DO USUÁRIO -->
        <nav class="topbar-actions">
            <?php if ($_nb_logado): ?>

                <div class="usuario-logado">
                    <a href="<?= htmlspecialchars($_nb_perfil_url) ?>"
                       class="usuario-link<?= $_nb_is_adm ? ' usuario-link--adm' : '' ?>"
                       title="<?= $_nb_is_adm ? 'Painel Administrativo' : 'Ver meu perfil' ?>">

                        <span class="usuario-avatar<?= $_nb_is_adm ? ' usuario-avatar--adm' : '' ?>">
                            <?php if (!empty($_nb_foto)): ?>
                                <img src="<?= htmlspecialchars($navbar_root . ltrim($_nb_foto, '/')) ?>" alt="<?= htmlspecialchars($_nb_nome) ?>" class="usuario-avatar-img">
                            <?php else: ?>
                                <?= htmlspecialchars($_nb_inicial) ?>
                            <?php endif; ?>
                        </span>

                        <span class="usuario-nome">
                            <?= htmlspecialchars($_nb_nome) ?>
                            <?php if ($_nb_is_adm): ?>
                                <em class="usuario-role-tag">ADM</em>
                            <?php endif; ?>
                        </span>

                    </a>

                    <a href="<?= htmlspecialchars($_nb_logout_url) ?>" class="btn-sair" title="Encerrar sessão">
                        Sair
                    </a>
                </div>

            <?php else: ?>

                <div class="auth-links">
                    <a href="<?= htmlspecialchars($_nb_login_url) ?>" class="link-entrar">Entrar</a>
                    <a href="<?= htmlspecialchars($_nb_cadastro_url) ?>" class="btn-cadastrar">Cadastrar</a>
                </div>

            <?php endif; ?>
        </nav>

    </div>
</div>
