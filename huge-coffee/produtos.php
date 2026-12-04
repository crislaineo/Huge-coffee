<?php

require_once 'config/conexao.php';

header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT
            p.id,
            p.nome,
            p.descricao,
            p.disponibilidade,
            c.nome AS categoria,
            v.variacao,
            v.preco
        FROM produtos p
        LEFT JOIN categorias c
            ON p.categoria_id = c.id
        LEFT JOIN variacoes_produto v
            ON p.id = v.produto_id
        WHERE p.disponibilidade = 'disponivel'";

$stmt = $pdo->query($sql);

$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($produtos, JSON_UNESCAPED_UNICODE);