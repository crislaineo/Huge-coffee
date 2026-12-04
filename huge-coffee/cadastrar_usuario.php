<?php
session_start();
require_once __DIR__ . '/config/conexao.php';

$dados = json_decode(file_get_contents('php://input'), true);

// Se não vier em JSON (envio direto pelo formulário HTML), pega do $_POST
if (!$dados && !empty($_POST)) {
    $dados = $_POST;
}

if (!$dados) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(400);
        echo json_encode(['erro' => 'Dados inválidos.']);
        exit;
    }
    die("Erro: Dados inválidos.");
}

$campos = ['nome', 'usuario', 'email', 'senha', 'tipo_acesso'];

foreach ($campos as $campo) {
    if (!isset($dados[$campo]) || trim($dados[$campo]) === '') {
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(400);
            echo json_encode(['erro' => "O campo $campo é obrigatório."]);
            exit;
        }
        die("Erro: O campo $campo é obrigatório.");
    }
}

try {
    $senha_hash = password_hash(
        $dados['senha'],
        PASSWORD_DEFAULT
    );

    $sql = "INSERT INTO usuarios
            (nome, usuario, email, senha, tipo_acesso)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $dados['nome'],
        $dados['usuario'],
        $dados['email'],
        $senha_hash,
        $dados['tipo_acesso']
    ]);

    // Se for requisição AJAX, retorna JSON. Se for formulário comum, redireciona com sucesso!
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'sucesso' => true,
            'mensagem' => 'Usuário cadastrado com sucesso!'
        ]);
    } else {
        // Redireciona para o index com o aviso de sucesso
        header("Location: index.php?status=cadastrado");
        exit;
    }

} catch (PDOException $e) {
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code(500);
        echo json_encode(['sucesso' => false, 'erro' => $e->getMessage()]);
        exit;
    }
    die("Erro no banco de dados: " . $e->getMessage());
}