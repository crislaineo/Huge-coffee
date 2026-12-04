<?php
session_start();
require_once __DIR__ . '/config/conexao.php';

// 1. Proteção de Acesso (Apenas Admin / Administrador)
if (!isset($_SESSION['usuario_id']) || !in_array($_SESSION['tipo_acesso'], ['admin', 'administrador'])) {
    header("Location: login.html?erro=acesso_negado");
    exit;
}

$mensagem = '';
$tipo_alerta = '';

// 2. Processar Ações (Cadastrar, Editar, Excluir, Alterar Disponibilidade)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {
    
    // CADASTRAR NOVO PRODUTO
    if ($_POST['acao'] === 'cadastrar') {
        $nome = trim($_POST['nome'] ?? '');
        $categoria_id = (int) ($_POST['categoria_id'] ?? 1);
        $preco = str_replace(',', '.', trim($_POST['preco'] ?? '0'));
        $descricao = trim($_POST['descricao'] ?? '');
        $disponibilidade = $_POST['disponibilidade'] ?? 'disponivel';

        if ($nome !== '' && is_numeric($preco)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO produtos (nome, categoria_id, preco, descricao, disponibilidade) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$nome, $categoria_id, (float)$preco, $descricao, $disponibilidade]);
                $mensagem = "Produto <strong>" . htmlspecialchars($nome) . "</strong> cadastrado com sucesso!";
                $tipo_alerta = "success";
            } catch (PDOException $e) {
                $mensagem = "Erro ao cadastrar: " . $e->getMessage();
                $tipo_alerta = "danger";
            }
        } else {
            $mensagem = "Preencha o nome e um preço válido.";
            $tipo_alerta = "warning";
        }
    }

    // EDITAR PRODUTO EXISTENTE
    if ($_POST['acao'] === 'editar' && isset($_POST['id'])) {
        $id = (int) $_POST['id'];
        $nome = trim($_POST['nome'] ?? '');
        $categoria_id = (int) ($_POST['categoria_id'] ?? 1);
        $preco = str_replace(',', '.', trim($_POST['preco'] ?? '0'));
        $descricao = trim($_POST['descricao'] ?? '');
        $disponibilidade = $_POST['disponibilidade'] ?? 'disponivel';

        if ($nome !== '' && is_numeric($preco)) {
            try {
                $stmt = $pdo->prepare("UPDATE produtos SET nome = ?, categoria_id = ?, preco = ?, descricao = ?, disponibilidade = ? WHERE id = ?");
                $stmt->execute([$nome, $categoria_id, (float)$preco, $descricao, $disponibilidade, $id]);
                $mensagem = "Produto <strong>" . htmlspecialchars($nome) . "</strong> atualizado com sucesso!";
                $tipo_alerta = "success";
            } catch (PDOException $e) {
                $mensagem = "Erro ao atualizar: " . $e->getMessage();
                $tipo_alerta = "danger";
            }
        } else {
            $mensagem = "Preencha o nome e um preço válido para editar.";
            $tipo_alerta = "warning";
        }
    }

    // EXCLUIR PRODUTO (Remove primeiro as variações vinculadas para não dar erro de Foreign Key)
    if ($_POST['acao'] === 'excluir' && isset($_POST['id'])) {
        $id = (int) $_POST['id'];
        try {
            $pdo->beginTransaction();

            // 1. Apaga variações vinculadas a este produto na tabela variacoes_produto
            $stmtVar = $pdo->prepare("DELETE FROM variacoes_produto WHERE produto_id = ?");
            $stmtVar->execute([$id]);

            // 2. Agora apaga o produto principal
            $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
            $stmt->execute([$id]);

            $pdo->commit();
            $mensagem = "Produto removido do cardápio com sucesso!";
            $tipo_alerta = "success";
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $mensagem = "Erro ao remover: " . $e->getMessage();
            $tipo_alerta = "danger";
        }
    }

    // ALTERAR DISPONIBILIDADE
    if ($_POST['acao'] === 'alternar_status' && isset($_POST['id'], $_POST['status_atual'])) {
        $id = (int) $_POST['id'];
        $novo_status = ($_POST['status_atual'] === 'disponivel') ? 'indisponivel' : 'disponivel';
        try {
            $stmt = $pdo->prepare("UPDATE produtos SET disponibilidade = ? WHERE id = ?");
            $stmt->execute([$novo_status, $id]);
            $mensagem = "Disponibilidade atualizada!";
            $tipo_alerta = "success";
        } catch (PDOException $e) {
            $mensagem = "Erro ao atualizar status: " . $e->getMessage();
            $tipo_alerta = "danger";
        }
    }
}

// 3. Buscar Categorias para os Selects
$categorias = [];
try {
    $stmtCat = $pdo->query("SELECT id, nome FROM categorias ORDER BY nome ASC");
    $categorias = $stmtCat->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $categorias = [];
}

// 4. Buscar Produtos Cadastrados
$produtos = [];
try {
    $sqlProdutos = "SELECT p.id, p.nome, p.preco, p.descricao, p.disponibilidade, p.categoria_id, c.nome AS categoria_nome 
                    FROM produtos p 
                    LEFT JOIN categorias c ON p.categoria_id = c.id 
                    ORDER BY p.id DESC";
    $stmtProd = $pdo->query($sqlProdutos);
    $produtos = $stmtProd->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $stmtProd = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
    $produtos = $stmtProd->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>✷ Huge Coffee. — Painel Administrativo</title>
    <link rel="shortcut icon" href="comp/img/icon.png" type="image/x-icon">

    <!-- Bootstrap 5.3.8 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- CSS Administrativo da Huge Coffee -->
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="bg-light">

    <!-- Navbar Superior -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="dashboard.php">
                <img src="comp/img/logo.png" alt="Logo Huge Coffee" style="height: 36px;">
                <span class="badge bg-dark text-uppercase" style="font-size: 0.7rem;">Admin</span>
            </a>

            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small d-none d-sm-inline">
                    Olá, <strong><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></strong>
                </span>
                <!-- CORRIGIDO: Aponta para index.php e abre numa nova aba -->
                <a href="index.php" class="btn btn-outline-secondary btn-sm" target="_blank">
                    <i class="bi bi-shop"></i> Ver Site
                </a>
                <a href="logout.php" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Sair
                </a>
            </div>
        </div>
    </nav>

    <main class="container py-5">

        <!-- Mensagem de Feedback -->
        <?php if ($mensagem !== ''): ?>
            <div class="alert alert-<?php echo $tipo_alerta; ?> alert-dismissible fade show" role="alert">
                <?php echo $mensagem; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Coluna Esquerda: Formulário de Novo Produto -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h2 class="h5 fw-bold mb-1">Novo Produto</h2>
                    <p class="text-muted small mb-4">Adicione um item ao cardápio da cafeteria.</p>

                    <form method="POST" action="dashboard.php">
                        <input type="hidden" name="acao" value="cadastrar">

                        <div class="mb-3">
                            <label for="nome" class="form-label small fw-semibold">Nome do Produto *</label>
                            <input type="text" class="form-control" id="nome" name="nome" placeholder="Ex: Mocha Gelado" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="categoria_id" class="form-label small fw-semibold">Categoria *</label>
                                <select class="form-select" id="categoria_id" name="categoria_id" required>
                                    <?php if (!empty($categorias)): ?>
                                        <?php foreach ($categorias as $cat): ?>
                                            <option value="<?php echo $cat['id']; ?>">
                                                <?php echo htmlspecialchars($cat['nome']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="1">Categoria 1</option>
                                        <option value="2">Categoria 2</option>
                                        <option value="3">Categoria 3</option>
                                        <option value="4">Categoria 4</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="col-6">
                                <label for="preco" class="form-label small fw-semibold">Preço (R$) *</label>
                                <input type="text" class="form-control" id="preco" name="preco" placeholder="14,50" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="disponibilidade" class="form-label small fw-semibold">Disponibilidade</label>
                            <select class="form-select" id="disponibilidade" name="disponibilidade">
                                <option value="disponivel" selected>Disponível</option>
                                <option value="indisponivel">Indisponível / Esgotado</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="descricao" class="form-label small fw-semibold">Descrição</label>
                            <textarea class="form-control" id="descricao" name="descricao" rows="3" placeholder="Ingredientes, notas sensoriais..."></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark py-2 fw-semibold">
                                <i class="bi bi-plus-circle me-1"></i> Cadastrar Produto
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Coluna Direita: Tabela de Produtos Cadastrados -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="h5 fw-bold mb-1">Cardápio Cadastrado</h2>
                            <p class="text-muted small mb-0">Total de <strong><?php echo count($produtos); ?></strong> produtos no banco de dados.</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Produto</th>
                                    <th>Categoria</th>
                                    <th>Preço</th>
                                    <th>Status</th>
                                    <th class="text-end">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($produtos)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Nenhum produto cadastrado ainda.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($produtos as $prod): ?>
                                        <tr>
                                            <td class="text-muted small"><?php echo $prod['id']; ?></td>
                                            <td>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($prod['nome']); ?></div>
                                                <?php if (!empty($prod['descricao'])): ?>
                                                    <div class="text-muted small text-truncate" style="max-width: 220px;">
                                                        <?php echo htmlspecialchars($prod['descricao']); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary-subtle text-dark">
                                                    <?php echo htmlspecialchars($prod['categoria_nome'] ?? 'Cat. #' . $prod['categoria_id']); ?>
                                                </span>
                                            </td>
                                            <td class="fw-semibold">
                                                R$ <?php echo number_format((float)$prod['preco'], 2, ',', '.'); ?>
                                            </td>
                                            <td>
                                                <form method="POST" action="dashboard.php" class="d-inline">
                                                    <input type="hidden" name="acao" value="alternar_status">
                                                    <input type="hidden" name="id" value="<?php echo $prod['id']; ?>">
                                                    <input type="hidden" name="status_atual" value="<?php echo htmlspecialchars($prod['disponibilidade']); ?>">
                                                    
                                                    <?php if ($prod['disponibilidade'] === 'disponivel'): ?>
                                                        <button type="submit" class="btn btn-sm badge bg-success border-0" title="Clique para marcar como indisponível">
                                                            Disponível
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="submit" class="btn btn-sm badge bg-warning text-dark border-0" title="Clique para marcar como disponível">
                                                            Indisponível
                                                        </button>
                                                    <?php endif; ?>
                                                </form>
                                            </td>
                                            <td class="text-end text-nowrap">
                                                <!-- Botão Editar -->
                                                <button type="button"
                                                    class="btn btn-outline-primary btn-sm me-1"
                                                    title="Editar produto"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEditarProduto"
                                                    onclick="preencherModalEditar(
                                                        '<?php echo $prod['id']; ?>',
                                                        '<?php echo htmlspecialchars(addslashes($prod['nome']), ENT_QUOTES); ?>',
                                                        '<?php echo $prod['categoria_id']; ?>',
                                                        '<?php echo number_format((float)$prod['preco'], 2, ',', ''); ?>',
                                                        '<?php echo htmlspecialchars($prod['disponibilidade']); ?>',
                                                        '<?php echo htmlspecialchars(addslashes($prod['descricao'] ?? ''), ENT_QUOTES); ?>'
                                                    )">
                                                    <i class="bi bi-pencil"></i>
                                                </button>

                                                <!-- Botão Excluir -->
                                                <form method="POST" action="dashboard.php" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este produto?');">
                                                    <input type="hidden" name="acao" value="excluir">
                                                    <input type="hidden" name="id" value="<?php echo $prod['id']; ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Excluir produto">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal de Edição de Produto -->
    <div class="modal fade" id="modalEditarProduto" tabindex="-1" aria-labelledby="modalEditarProdutoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <form method="POST" action="dashboard.php">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold" id="modalEditarProdutoLabel">Editar Produto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="acao" value="editar">
                        <input type="hidden" name="id" id="edit-id">

                        <div class="mb-3">
                            <label for="edit-nome" class="form-label small fw-semibold">Nome do Produto *</label>
                            <input type="text" class="form-control" id="edit-nome" name="nome" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label for="edit-categoria" class="form-label small fw-semibold">Categoria *</label>
                                <select class="form-select" id="edit-categoria" name="categoria_id" required>
                                    <?php if (!empty($categorias)): ?>
                                        <?php foreach ($categorias as $cat): ?>
                                            <option value="<?php echo $cat['id']; ?>">
                                                <?php echo htmlspecialchars($cat['nome']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="1">Categoria 1</option>
                                        <option value="2">Categoria 2</option>
                                        <option value="3">Categoria 3</option>
                                        <option value="4">Categoria 4</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="col-6">
                                <label for="edit-preco" class="form-label small fw-semibold">Preço (R$) *</label>
                                <input type="text" class="form-control" id="edit-preco" name="preco" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit-disponibilidade" class="form-label small fw-semibold">Disponibilidade</label>
                            <select class="form-select" id="edit-disponibilidade" name="disponibilidade">
                                <option value="disponivel">Disponível</option>
                                <option value="indisponivel">Indisponível / Esgotado</option>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label for="edit-descricao" class="form-label small fw-semibold">Descrição</label>
                            <textarea class="form-control" id="edit-descricao" name="descricao" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-dark fw-semibold">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function preencherModalEditar(id, nome, categoriaId, preco, disponibilidade, descricao) {
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-nome').value = nome;
            document.getElementById('edit-categoria').value = categoriaId;
            document.getElementById('edit-preco').value = preco;
            document.getElementById('edit-disponibilidade').value = disponibilidade;
            document.getElementById('edit-descricao').value = descricao;
        }
    </script>
</body>
</html>