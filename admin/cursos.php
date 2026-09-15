<?php
require_once "../php/verifica_adm.php";
require_once "../php/conexao.php";
require_once "../php/seed_cursos.php";

/** @var mysqli $conexao */

$sucesso = isset($_GET["sucesso"]) ? $_GET["sucesso"] : null;

// Busca todos os cursos com os dados de nível, administrador, total de alunos matriculados e imagem de capa
$query_cursos = "
    SELECT c.codigo, c.nome, c.status, c.duracao, c.ementa, c.adm_id, c.url_imagem,
           COALESCE(n.nome, 'Geral') AS nivel_nome,
           COALESCE(a.nome, 'Administrador') AS adm_nome,
           (SELECT COUNT(*) FROM matricula_curso mc WHERE mc.curso_codigo = c.codigo) AS total_matriculados
    FROM curso c
    LEFT JOIN nivel n ON c.nivel_id = n.id
    LEFT JOIN adm a ON c.adm_id = a.id
    ORDER BY c.codigo ASC
";
$resultado_cursos = mysqli_query($conexao, $query_cursos);
$total_cursos = ($resultado_cursos) ? mysqli_num_rows($resultado_cursos) : 0;

$nome_adm = isset($_SESSION["usuario_nome"]) ? $_SESSION["usuario_nome"] : "Administrador";
$id_adm = isset($_SESSION["usuario_id"]) ? $_SESSION["usuario_id"] : "ADM";
$primeira_letra = !empty($nome_adm) ? strtoupper(substr($nome_adm, 0, 1)) : "A";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Cursos - Painel Fluux</title>
    
    <link rel="stylesheet" href="../css/admin.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        .msg-sucesso-topo {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ementa-resumo {
            max-width: 280px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #64748b;
            font-size: 0.82rem;
        }
        /* Linha de curso inativo: levemente opaca com fundo diferenciado */
        tr.linha-inativa td {
            opacity: 0.65;
            background: #f8fafc;
        }
        tr.linha-inativa:hover td {
            opacity: 0.85;
        }
        /* Botões de ação compactos na tabela */
        .btn-acao-tabela {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 11px;
            border-radius: 6px;
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            transition: opacity 0.18s;
            white-space: nowrap;
        }
        .btn-acao-tabela:hover { opacity: 0.85; }
        .btn-acao-editar  { background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; }
        .btn-acao-aulas   { background: #2857c6; color: #ffffff; }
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

        <!-- CABEÇALHO DA PÁGINA -->
        <header class="dashboard-header">
            <div>
                <h1>Gestão de Cursos</h1>
                <p>Gerencie todos os cursos disponíveis na plataforma Fluux (Total: <strong><?= $total_cursos ?></strong> cursos).</p>
            </div>
            <div class="dashboard-actions">
                <a href="adicionar_curso.php" class="btn-admin-primary">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Adicionar Novo Curso
                </a>
            </div>
        </header>

        <?php if ($sucesso === "cadastrado"): ?>
            <div class="msg-sucesso-topo">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                Curso cadastrado com sucesso e já disponível na base de dados!
            </div>
        <?php elseif ($sucesso === "editado"): ?>
            <div class="msg-sucesso-topo">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
                Curso atualizado com sucesso!
            </div>
        <?php endif; ?>

        <!-- TABELA DE CURSOS -->
        <section class="panel-card">
            <div class="panel-card-header">
                <h2 class="panel-card-title">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Lista Completa de Cursos
                </h2>
            </div>

            <div class="panel-card-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Cód.</th>
                                <th>Capa</th>
                                <th>Nome do Curso</th>
                                <th>Nível</th>
                                <th>Carga Horária</th>
                                <th>Ementa / Conteúdo</th>
                                <th>Matrículas</th>
                                <th>Cadastrado por</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($resultado_cursos && mysqli_num_rows($resultado_cursos) > 0): ?>
                                <?php while ($curso = mysqli_fetch_assoc($resultado_cursos)): ?>
                                    <?php $inativo = strtolower($curso["status"]) !== 'ativo'; ?>
                                    <tr class="<?= $inativo ? 'linha-inativa' : '' ?>">
                                        <td><strong>#<?= str_pad($curso["codigo"], 3, '0', STR_PAD_LEFT) ?></strong></td>
                                        <td>
                                            <?php
                                            $img_url_admin = !empty($curso["url_imagem"]) ? "../" . ltrim($curso["url_imagem"], "/") : "../assets/images/cursos/desenvolvimento_web.jpg";
                                            ?>
                                            <img 
                                                src="<?= htmlspecialchars($img_url_admin) ?>" 
                                                alt="Capa <?= htmlspecialchars($curso["nome"]) ?>" 
                                                style="width: 52px; height: 38px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0; display: block;<?= $inativo ? ' filter: grayscale(60%);' : '' ?>"
                                                onerror="this.src='../assets/images/cursos/desenvolvimento_web.jpg'"
                                            >
                                        </td>
                                        <td>
                                            <strong style="color: var(--cinza-titulo);"><?= htmlspecialchars($curso["nome"]) ?></strong>
                                            <?php if ($inativo): ?>
                                                <br><span style="font-size: 0.72rem; color: #94a3b8; font-weight: 500;">Oculto no portal</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge-nivel"><?= htmlspecialchars($curso["nivel_nome"]) ?></span>
                                        </td>
                                        <td><strong><?= htmlspecialchars($curso["duracao"]) ?></strong> horas</td>
                                        <td>
                                            <div class="ementa-resumo" title="<?= htmlspecialchars($curso["ementa"]) ?>">
                                                <?= !empty($curso["ementa"]) ? htmlspecialchars($curso["ementa"]) : "<em>Sem ementa definida</em>" ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge-alunos" style="display: inline-flex; align-items: center; gap: 4px; font-weight: 600; color: #1e40af; background: #dbeafe; padding: 4px 10px; border-radius: 999px; font-size: 0.8rem;">
                                                👥 <?= (int)$curso["total_matriculados"] ?> aluno(s)
                                            </span>
                                        </td>
                                        <td>
                                            <span style="font-size: 0.82rem; color: #475569;"><?= htmlspecialchars($curso["adm_nome"]) ?></span>
                                        </td>
                                        <td>
                                            <span class="badge-status <?= $inativo ? 'badge-inativo' : 'badge-ativo' ?>">
                                                <?= $inativo ? 'Inativo' : 'Ativo' ?>
                                            </span>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                                <a href="editar_curso.php?codigo=<?= $curso["codigo"] ?>" class="btn-acao-tabela btn-acao-editar" title="Editar dados do curso">
                                                    ✏️ Editar
                                                </a>
                                                <a href="gerenciar_aulas.php?curso_id=<?= $curso["codigo"] ?>" class="btn-acao-tabela btn-acao-aulas" title="Gerenciar aulas">
                                                    🎬 Aulas
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" style="text-align: center; padding: 40px; color: #8992a5;">
                                        Nenhum curso cadastrado no momento.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="admin-footer">
        &copy; <?= date('Y') ?> Fluux - Painel de Administração. Todos os direitos reservados.
    </footer>

</body>
</html>
<?php
mysqli_close($conexao);
?>
