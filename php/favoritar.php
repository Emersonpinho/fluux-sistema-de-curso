<?php
// Endpoint PHP para gerenciamento de favoritos / cursos salvos do aluno
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once "conexao.php";

/** @var mysqli $conexao */

// Inicializa a lista de favoritos na sessão se não existir
if (!isset($_SESSION['favoritos']) || !is_array($_SESSION['favoritos'])) {
    $_SESSION['favoritos'] = array();
}

$esta_logado = isset($_SESSION["usuario_id"]) && (!isset($_SESSION["tipo_usuario"]) || $_SESSION["tipo_usuario"] === "aluno");
$matricula = $esta_logado ? (int)$_SESSION["usuario_id"] : null;

$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'GET') {
    $lista = array();

    if ($esta_logado && $conexao) {
        // Busca do banco de dados na tabela curso_salvo
        $sql = "SELECT curso_codigo FROM curso_salvo WHERE aluno_matricula = $matricula";
        $resultado = mysqli_query($conexao, $sql);

        if ($resultado) {
            while ($row = mysqli_fetch_assoc($resultado)) {
                $cd = (int)$row["curso_codigo"];
                $lista[] = str_pad($cd, 3, "0", STR_PAD_LEFT);
                $lista[] = (string)$cd;
            }
            $lista = array_values(array_unique($lista));
            $_SESSION['favoritos'] = $lista;
        } else {
            $lista = array_values($_SESSION['favoritos']);
        }
    } else {
        // Fallback para sessão se não logado
        $lista = array_values($_SESSION['favoritos']);
    }

    // Carrega cursos ativos pela view criada no MySQL.
    $banco_cursos = array();
    if ($conexao) {
        $sql_todos = "SELECT codigo, nome, url_imagem, nivel_nome FROM vw_cursos_ativos ORDER BY codigo ASC";
        $res_todos = mysqli_query($conexao, $sql_todos);
        if ($res_todos) {
            $imagens_padrao = array(
                1 => "assets/images/cursos/web.webp",
                2 => "assets/images/cursos/backend.webp",
                3 => "assets/images/cursos/mobile.jpg",
                4 => "assets/images/cursos/algoritmo.jpg",
                5 => "assets/images/cursos/ciberseguranca.webp"
            );
            $links_padrao = array(
                1 => "pages/cursos/curso-web.html",
                2 => "pages/cursos/curso-backend.html",
                3 => "pages/cursos/curso-mobile.html",
                4 => "pages/cursos/curso-estrutura-dados.html",
                5 => "pages/cursos/curso-ciberseguranca.html"
            );

            while ($c = mysqli_fetch_assoc($res_todos)) {
                $cd_num = (int)$c["codigo"];
                $cd_pad = str_pad($cd_num, 3, "0", STR_PAD_LEFT);
                $img = !empty($c["url_imagem"]) ? $c["url_imagem"] : (isset($imagens_padrao[$cd_num]) ? $imagens_padrao[$cd_num] : "assets/images/cursos/desenvolvimento_web.jpg");
                $link = isset($links_padrao[$cd_num]) ? $links_padrao[$cd_num] : "pages/curso.php?id=" . $cd_num;

                $banco_cursos[$cd_pad] = array(
                    "codigo" => $cd_pad,
                    "titulo" => $c["nome"],
                    "tag"    => $c["nivel_nome"],
                    "imagem" => $img,
                    "link"   => $link
                );
            }
        }
    }

    echo json_encode(array(
        'success' => true,
        'logado' => $esta_logado,
        'favoritos' => $lista,
        'cursos' => $banco_cursos
    ));
    exit;
}

if ($metodo === 'POST') {
    // Recebe os dados em formato JSON ou via POST tradicional
    $inputRaw = file_get_contents('php://input');
    $data = json_decode($inputRaw, true);
    
    $codigo = null;
    if ($data && isset($data['codigo'])) {
        $codigo = trim($data['codigo']);
    } else if (isset($_POST['codigo'])) {
        $codigo = trim($_POST['codigo']);
    }

    if (!$codigo) {
        echo json_encode(array(
            'success' => false,
            'message' => 'Código do curso não informado.'
        ));
        exit;
    }

    $codigo_int = (int)$codigo;
    $codigo_str = str_pad($codigo_int, 3, "0", STR_PAD_LEFT);
    $favoritado = false;
    $mensagem = '';

    if ($esta_logado && $conexao) {
        // Alterna o favorito pelo procedimento do MySQL.
        $stmt = mysqli_prepare($conexao, "CALL sp_alternar_curso_salvo(?, ?, @curso_salvo)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ii", $matricula, $codigo_int);
            $resultado = mysqli_stmt_execute($stmt);
            $erro = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        } else {
            $resultado = false;
            $erro = mysqli_error($conexao);
        }

        if (!$resultado) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Erro ao atualizar curso salvo: ' . $erro
            ));
            exit;
        }

        $res_estado = mysqli_query($conexao, "SELECT @curso_salvo AS salvo");
        if (!$res_estado) {
            echo json_encode(array(
                'success' => false,
                'message' => 'Erro ao consultar o estado do curso salvo: ' . mysqli_error($conexao)
            ));
            exit;
        }
        $estado = mysqli_fetch_assoc($res_estado);
        $favoritado = isset($estado["salvo"]) && (int)$estado["salvo"] === 1;
        $mensagem = $favoritado ? 'Curso salvo com sucesso!' : 'Curso removido dos salvos!';

        // Atualiza a lista atual do banco
        $sql_todos = "SELECT curso_codigo FROM curso_salvo WHERE aluno_matricula = $matricula";
        $res_todos = mysqli_query($conexao, $sql_todos);
        $nova_lista = array();

        if ($res_todos) {
            while ($r = mysqli_fetch_assoc($res_todos)) {
                $cd = (int)$r["curso_codigo"];
                $nova_lista[] = str_pad($cd, 3, "0", STR_PAD_LEFT);
                $nova_lista[] = (string)$cd;
            }
            $nova_lista = array_values(array_unique($nova_lista));
        }
        $_SESSION['favoritos'] = $nova_lista;

    } else {
        // Se não logado, gerencia via sessão temporária
        $pos = array_search($codigo_str, $_SESSION['favoritos']);
        if ($pos === false) {
            $pos = array_search((string)$codigo_int, $_SESSION['favoritos']);
        }

        if ($pos !== false) {
            array_splice($_SESSION['favoritos'], $pos, 1);
            $favoritado = false;
            $mensagem = 'Curso removido dos salvos!';
        } else {
            $_SESSION['favoritos'][] = $codigo_str;
            $_SESSION['favoritos'][] = (string)$codigo_int;
            $_SESSION['favoritos'] = array_values(array_unique($_SESSION['favoritos']));
            $favoritado = true;
            $mensagem = 'Curso salvo! (Faça login para vincular à sua conta)';
        }
        $nova_lista = array_values($_SESSION['favoritos']);
    }

    echo json_encode(array(
        'success' => true,
        'logado' => $esta_logado,
        'codigo' => $codigo,
        'favoritado' => $favoritado,
        'mensagem' => $mensagem,
        'favoritos' => $nova_lista
    ));
    exit;
}

echo json_encode(array(
    'success' => false,
    'message' => 'Método de requisição não suportado.'
));
exit;

