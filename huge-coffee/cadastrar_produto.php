<?php

require_once __DIR__ . '/config/conexao.php';

header('Content-Type: application/json; charset=utf-8');

$dados = json_decode(file_get_contents('php://input'), true);

if (!$dados) {
    http_response_code(400);
    echo json_encode(['erro' => 'Dados inválidos.']);
    exit;
}

$campos = ['nome', 'categoria_id', 'descricao', 'variacao', 'preco'];

foreach ($campos as $campo) {
    if (!isset($dados[$campo]) || $dados[$campo] === '') {
        http_response_code(400);
        echo json_encode(['erro' => "O campo $campo é obrigatório."]);
        exit;
    }
}

try {

    $pdo->beginTransaction();

    $sql = "INSERT INTO produtos
            (nome, categoria_id, descricao, disponibilidade)
            VALUES (?, ?, ?, 'disponivel')";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $dados['nome'],
        $dados['categoria_id'],
        $dados['descricao']
    ]);

    $produto_id = $pdo->lastInsertId();

    $sql_variacao = "INSERT INTO variacoes_produto
                     (produto_id, variacao, preco)
                     VALUES (?, ?, ?)";

    $stmt_variacao = $pdo->prepare($sql_variacao);

    $stmt_variacao->execute([
        $produto_id,
        $dados['variacao'],
        $dados['preco']
    ]);

    $pdo->commit();

    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Produto cadastrado com sucesso!'
    ]);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(500);

    echo json_encode([
        'sucesso' => false,
        'erro' => 'Erro ao cadastrar produto.',
        'detalhes' => $e->getMessage()
    ]);

}