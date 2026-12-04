<?php
session_start();
require_once __DIR__ . '/config/conexao.php';

// Detecta se a requisição veio via AJAX / JSON (testes automatizados)
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') ||
          (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false);

// Lê os dados de forma segura (suporta JSON e POST tradicional)
$dados = [];
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (strpos($contentType, 'application/json') !== false) {
    $input = file_get_contents('php://input');
    $decoded = json_decode($input, true);
    if (is_array($decoded)) {
        $dados = $decoded;
    }
}

if (empty($dados) && !empty($_POST)) {
    $dados = $_POST;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = strtolower(trim($dados['usuario'] ?? $dados['login'] ?? ''));
    $senha = trim($dados['senha'] ?? '');

    // Validação de campos vazios
    if ($login === '' || $senha === '') {
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(400);
            echo json_encode(['sucesso' => false, 'erro' => 'Preencha o usuário e a senha.']);
            exit;
        }
        header("Location: login.html?erro=vazio");
        exit;
    }

    try {
        // Busca ignorando maiúsculas/minúsculas e espaços
        $sql = "SELECT id, nome, usuario, email, senha, tipo_acesso 
                FROM usuarios 
                WHERE LOWER(TRIM(usuario)) = ? OR LOWER(TRIM(email)) = ? 
                LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Validação se o usuário existe
        if (!$user) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(404);
                echo json_encode(['sucesso' => false, 'erro' => 'Usuário ou e-mail não encontrado.']);
                exit;
            }
            header("Location: login.html?erro=usuario");
            exit;
        }

        // Verificação da senha
        $senhaBanco = trim($user['senha']);
        if ($senha === $senhaBanco || password_verify($senha, $senhaBanco)) {
            $tipo = strtolower(trim($user['tipo_acesso'] ?? ''));

            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nome'] = $user['nome'];
            $_SESSION['tipo_acesso'] = $tipo;

            $destino = ($tipo === 'admin' || $tipo === 'administrador') ? 'dashboard.php' : 'index.php';

            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['sucesso' => true, 'redirect' => $destino]);
                exit;
            }

            header("Location: $destino");
            exit;
        } else {
            // Senha incorreta
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code(401);
                echo json_encode(['sucesso' => false, 'erro' => 'Senha incorreta.']);
                exit;
            }
            header("Location: login.html?erro=senha");
            exit;
        }

    } catch (PDOException $e) {
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(500);
            echo json_encode(['sucesso' => false, 'erro' => 'Erro no banco de dados: ' . $e->getMessage()]);
            exit;
        }
        header("Location: login.html?erro=banco");
        exit;
    }
} else {
    header("Location: login.html");
    exit;
}