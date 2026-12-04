<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/conexao.php';

try {
    $sql = "SELECT p.id, p.nome, p.preco, p.descricao, p.disponibilidade, p.categoria_id, c.nome AS categoria_nome 
            FROM produtos p 
            LEFT JOIN categorias c ON p.categoria_id = c.id 
            WHERE p.disponibilidade = 'disponivel' 
            ORDER BY p.id DESC";
    
    $stmt = $pdo->query($sql);
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'sucesso' => true,
        'produtos' => $produtos
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => $e->getMessage()
    ]);
}