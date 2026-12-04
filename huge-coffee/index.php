<?php
session_start();
require_once __DIR__ . '/config/conexao.php';

// Busca os produtos do banco para exibir dinamicamente no site
$produtosSite = [];
try {
    $stmt = $pdo->query("SELECT p.*, c.nome AS categoria_nome FROM produtos p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.disponibilidade = 'disponivel' ORDER BY p.id DESC");
    $produtosSite = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $produtosSite = [];
}

// Pega apenas o primeiro nome do usuário para ficar elegante no cabeçalho
$primeiroNome = '';
if (isset($_SESSION['usuario_nome'])) {
    $partesNome = explode(' ', trim($_SESSION['usuario_nome']));
    $primeiroNome = $partesNome[0];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">

    <title>✷ Huge Coffee.</title>
    <!-- Caminho absoluto corrigido para a pasta comp -->
    <link rel="shortcut icon" href="/huge-coffee/comp/img/icon.png" type="image/x-icon">

    <!-- Bootstrap 5.3.8 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- CSS do Site Público -->
    <link rel="stylesheet" href="/huge-coffee/style.css">
</head>
<body>

    <!-- Aviso Flutuante de Sucesso no Cadastro -->
    <?php if (isset($_GET['status']) && $_GET['status'] === 'cadastrado'): ?>
        <div id="toast-sucesso" class="toast-sucesso-flutuante">
            ✨ <strong>Sucesso!</strong> Conta criada com sucesso. Bem-vindo(a) à Huge Coffee!
        </div>

        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast-sucesso');
                if(toast) toast.style.display = 'none';
                window.history.replaceState({}, document.title, "index.php");
            }, 3500);
        </script>
    <?php endif; ?>

    <!-- Aviso Flutuante de Erro / Alerta -->
    <?php if (isset($_GET['erro'])): ?>
        <?php
            $mensagensErro = [
                'senha'   => 'Ops! A senha digitada está incorreta. Tente novamente.',
                'usuario' => 'Não encontramos nenhuma conta com esse usuário ou e-mail.',
                'vazio'   => 'Por favor, preencha seu usuário e senha para entrar.',
                'banco'   => 'Erro de conexão com o banco de dados.'
            ];
            $textoErro = $mensagensErro[$_GET['erro']] ?? 'Ocorreu um erro ao tentar acessar.';
        ?>
        <div id="toast-erro" class="toast-erro-flutuante">
            ⚠️ <strong>Atenção:</strong> <?php echo $textoErro; ?>
        </div>

        <script>
            setTimeout(() => {
                const toastErro = document.getElementById('toast-erro');
                if(toastErro) toastErro.style.display = 'none';
                window.history.replaceState({}, document.title, "index.php");
            }, 4000);
        </script>
    <?php endif; ?>

    <!-- Barra Superior de Destaque -->
    <div class="top-announcement">
        TORRA ARTESANAL TODA SEGUNDA-FEIRA &nbsp;•&nbsp; GRÃOS ESPECIAIS & EXPERIÊNCIA SENSORIAL
    </div>

    <!-- Cabeçalho Estilo Pílula -->
    <header class="site-header" id="inicio">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between gap-3">

                <a href="#inicio" class="d-inline-flex align-items-center">
                    <img src="/huge-coffee/comp/img/logo.png" onerror="this.src='/huge-coffee/comp/img/logouge.png'" alt="Huge Coffee" class="header-logo">
                </a>

                <!-- Menu Central em Cápsula Branca -->
                <nav class="nav-pill-container d-none d-lg-flex" aria-label="Navegação principal">
                    <a class="nav-pill-link active" href="#inicio">início</a>
                    <a class="nav-pill-link" href="#rituais">rituais</a>
                    <a class="nav-pill-link" href="#cardapio">cardápio</a>
                    <a class="nav-pill-link" href="#sobre">sobre</a>
                    <a class="nav-pill-link" href="#espaco">nosso espaço</a>
                </nav>

                <!-- Busca Rápida + Acesso / Usuário Logado -->
                <div class="d-flex align-items-center gap-2">
                    <div class="header-search d-none d-md-flex">
                        <i class="bi bi-search"></i>
                        <input type="text" id="busca-cardapio-topo" placeholder="buscar no cardápio..." aria-label="Buscar no cardápio">
                    </div>

                    <div id="nav-area-usuario" class="d-flex align-items-center gap-2">
                        <?php if (isset($_SESSION['usuario_id'])): ?>
                            <span class="btn-header-acesso" style="cursor: default;">
                                <i class="bi bi-person-check-fill"></i>
                                <span>Olá, <?php echo htmlspecialchars($primeiroNome); ?></span>
                            </span>
                            <a href="logout.php" class="btn-header-acesso" style="background-color: #c93b2b; color: #fff; border-color: #c93b2b;" title="Sair da conta">
                                <i class="bi bi-box-arrow-right"></i>
                                <span class="d-none d-sm-inline">sair</span>
                            </a>
                        <?php else: ?>
                            <a href="login.php" class="btn-header-acesso" title="Entrar ou criar conta">
                                <i class="bi bi-person"></i>
                                <span class="d-none d-sm-inline">entrar</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <main>
        <!-- BENTO HERO SECTION -->
        <section class="bento-hero container pt-4 pb-5">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-7">
                    <div class="bento-main-card">
                        <div class="row align-items-center g-4 h-100">
                            <div class="col-md-7 d-flex flex-column justify-content-between h-100">
                                <div>
                                    <span class="bento-eyebrow">NOVO &nbsp;•&nbsp; TORRA ESPECIAL 2026</span>
                                    <h1 class="bento-title">
                                        Café que vale a pena acordar <span class="destaque-vermelho">cedo</span> para tomar.
                                    </h1>
                                    <p class="bento-subtitle">
                                        Grãos selecionados de origem controlada, torrados artesanalmente para entregar uma pausa tranquila em meio ao caos urbano.
                                    </p>

                                    <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                                        <a href="#cardapio" class="btn-bento-primary">
                                            <span>ver cardápio</span>
                                            <span class="btn-circle-icon"><i class="bi bi-arrow-right"></i></span>
                                        </a>
                                        <a href="#sobre" class="link-bento-secundario">conhecer nossa história</a>
                                    </div>
                                </div>

                                <div class="bento-metrics mt-4 pt-3">
                                    <div>
                                        <strong>500g</strong>
                                        <span>PACOTES ESPECIAIS</span>
                                    </div>
                                    <div>
                                        <strong>100%</strong>
                                        <span>GRÃOS ARÁBICA</span>
                                    </div>
                                    <div>
                                        <strong>8h–18h</strong>
                                        <span>SEGUNDA A SÁBADO</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-5 text-center">
                                <div class="mockup-showcase-box">
                                    <span class="floating-rating-badge">
                                        <i class="bi bi-star-fill text-warning me-1"></i> 4.9 • FAVORITO DA CASA
                                    </span>
                                    <img
                                        src="/huge-coffee/comp/img/cafe.png"
                                        onerror="this.src='/huge-coffee/comp/img/cafe.png'"
                                        alt="Embalagem Coado Hario V60 500g Huge Coffee"
                                        class="mockup-hero-img"
                                    >
                                    <div class="mockup-caption-chip">Coado Hario V60 • 500g</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 d-flex flex-column gap-4">
                    <div class="bento-featured-card">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="featured-tag">LINHA DE GRÃOS • 500G</span>
                            <span class="featured-heart"><i class="bi bi-heart-fill"></i></span>
                        </div>

                        <div class="text-center my-2">
                            <img
                                src="/huge-coffee/comp/img/cafeh.jpg"
                                onerror="this.src='/huge-coffee/comp/img/cafeh.jpg'"
                                alt="Embalagens Coado Hario V60 e Espresso Duplo 500g"
                                class="featured-product-img"
                            >
                        </div>

                        <div class="d-flex align-items-end justify-content-between mt-2">
                            <div>
                                <h5 class="mb-0 fw-bold">Hario V60 & Espresso Duplo</h5>
                                <small class="text-muted">Notas de caramelo • Extração intensa</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="featured-price">500g</span>
                                <a href="#cardapio" class="btn-plus-circle" title="Ver no cardápio" aria-label="Ver opções no cardápio">
                                    <i class="bi bi-plus"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 flex-grow-1">
                        <div class="col-6">
                            <div class="bento-mini-card mini-card-dark">
                                <div>
                                    <span class="mini-card-kicker">ORIGEM</span>
                                    <div class="mini-card-big">100%</div>
                                    <p class="mini-card-desc">grãos especiais com torra controlada</p>
                                </div>
                                <a href="#rituais" class="mini-circle-btn" aria-label="Explorar categorias">
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="bento-mini-card mini-card-red">
                                <div>
                                    <div class="mini-avatars mb-2">
                                        <span>HC</span>
                                        <span><i class="bi bi-cup-hot-fill"></i></span>
                                        <span>★</span>
                                    </div>
                                    <div class="mini-card-big">4.9</div>
                                    <p class="mini-card-desc">ambiente calmo inspirado no Japão</p>
                                </div>
                                <div class="mini-stars">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAIXA TIPOGRÁFICA -->
        <section class="editorial-marquee" aria-label="Destaques da marca">
            <div class="marquee-track">
                <span>Origem única</span>
                <span class="marquee-dot">•</span>
                <span class="destaque-vermelho">Torra artesanal</span>
                <span class="marquee-dot">•</span>
                <span>Pausa tranquila</span>
                <span class="marquee-dot">•</span>
                <span class="destaque-vermelho">Design minimalista</span>
                <span class="marquee-dot">•</span>
                <span>Origem única</span>
                <span class="marquee-dot">•</span>
                <span class="destaque-vermelho">Torra artesanal</span>
                <span class="marquee-dot">•</span>
                <span>Pausa tranquila</span>
                <span class="marquee-dot">•</span>
                <span class="destaque-vermelho">Design minimalista</span>
            </div>
        </section>

        <!-- ENCONTRE SEU RITUAL -->
        <section class="rituals-section container" id="rituais">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
                <div>
                    <span class="bento-eyebrow">EXPLORE POR CATEGORIA</span>
                    <h2 class="section-display-title mb-0">
                        Encontre seu <span class="destaque-vermelho">ritual</span>
                    </h2>
                </div>

                <div class="rituals-right-note">
                    <p class="text-muted small mb-1">
                        De cafés filtrados intensos a doces artesanais. Escolha o momento ideal para a sua pausa.
                    </p>
                    <a href="#cardapio" class="link-todas-categorias" data-filtrar-ritual="todos">
                        ver todas as categorias →
                    </a>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-6 col-lg-3">
                    <a href="#cardapio" class="ritual-card ritual-tone-1" data-filtrar-ritual="Cafés">
                        <span class="ritual-number">01 / CAFÉS</span>
                        <div class="ritual-img-wrap">
                            <img src="/huge-coffee/comp/img/caferes.jpeg" onerror="this.src='/huge-coffee/comp/img/caferes.jpeg'" alt="Cafés especiais">
                        </div>
                        <div class="ritual-footer">
                            <strong>Cafés Especiais</strong>
                            <i class="bi bi-arrow-up-right"></i>
                        </div>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="#cardapio" class="ritual-card ritual-tone-2" data-filtrar-ritual="Bebidas">
                        <span class="ritual-number">02 / BEBIDAS</span>
                        <div class="ritual-img-wrap">
                            <img src="/huge-coffee/comp/img/matcha.jpeg" onerror="this.src='/huge-coffee/comp/img/matcha.jpeg'" alt="Bebidas geladas e matcha">
                        </div>
                        <div class="ritual-footer">
                            <strong>Bebidas & Matcha</strong>
                            <i class="bi bi-arrow-up-right"></i>
                        </div>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="#cardapio" class="ritual-card ritual-tone-3" data-filtrar-ritual="Doces">
                        <span class="ritual-number">03 / DOCES</span>
                        <div class="ritual-img-wrap">
                            <img src="/huge-coffee/comp/img/doces.jpeg" onerror="this.src='/huge-coffee/comp/img/doces.jpeg'" alt="Doces artesanais">
                        </div>
                        <div class="ritual-footer">
                            <strong>Confeitaria</strong>
                            <i class="bi bi-arrow-up-right"></i>
                        </div>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="#cardapio" class="ritual-card ritual-tone-4" data-filtrar-ritual="Salgados">
                        <span class="ritual-number">04 / SALGADOS</span>
                        <div class="ritual-img-wrap">
                            <img src="/huge-coffee/comp/img/salgados.jpeg" onerror="this.src='/huge-coffee/comp/img/salgados.jpeg'" alt="Salgados e folhados">
                        </div>
                        <div class="ritual-footer">
                            <strong>Padaria Artesanal</strong>
                            <i class="bi bi-arrow-up-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- NOSSO CARDÁPIO -->
        <section class="cardapio-section container" id="cardapio">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
                <div>
                    <span class="bento-eyebrow">CARDÁPIO DA CASA</span>
                    <h2 class="section-display-title mb-0">
                        Nossas <span class="destaque-vermelho">escolhas</span> do dia
                    </h2>
                </div>

                <div class="filtros-cardapio" role="group" aria-label="Filtrar cardápio por categoria">
                    <button type="button" class="btn-filtro-cardapio ativo" data-categoria="todos">todos</button>
                    <button type="button" class="btn-filtro-cardapio" data-categoria="Cafés">cafés</button>
                    <button type="button" class="btn-filtro-cardapio" data-categoria="Bebidas">bebidas</button>
                    <button type="button" class="btn-filtro-cardapio" data-categoria="Doces">doces</button>
                    <button type="button" class="btn-filtro-cardapio" data-categoria="Salgados">salgados</button>
                </div>
            </div>

            <!-- Listagem dinâmica puxada diretamente do PHP -->
            <div class="row g-4" id="lista-cardapio-publico">
                <?php if (empty($produtosSite)): ?>
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">Ainda não há produtos disponíveis no cardápio.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($produtosSite as $prod): ?>
                        <?php 
                            $categoriaNome = htmlspecialchars($prod['categoria_nome'] ?? 'Cafés');
                            $precoBruto = str_replace(',', '.', $prod['preco']);
                            $precoFormatado = number_format((float)$precoBruto, 2, ',', '.');
                            $descricao = htmlspecialchars($prod['descricao'] ?? 'Sem descrição informada.');
                        ?>
                        <div class="col-md-6 col-lg-4 item-cardapio" data-categoria="<?php echo $categoriaNome; ?>">
                            <div class="produto-vitrine-card">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="produto-vitrine-categoria"><?php echo $categoriaNome; ?></span>
                                        <span class="produto-vitrine-status">● disponível</span>
                                    </div>
                                    <h5><?php echo htmlspecialchars($prod['nome']); ?></h5>
                                    <p><?php echo $descricao; ?></p>
                                </div>
                                <div class="produto-vitrine-preco">
                                    <span>R$ <?php echo $precoFormatado; ?></span>
                                    <span class="small fw-normal text-muted">unidade / pacote</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <!-- SOBRE NÓS & NOSSO ESPAÇO -->
        <section class="container py-5" id="sobre">
            <div class="sobre-bento-card">
                <div class="row align-items-center g-5">
                    <div class="col-lg-7">
                        <span class="bento-eyebrow">NOSSA HISTÓRIA • DESDE 2023</span>
                        <h2 class="section-display-title mb-3">
                            Mais do que café, uma <span class="destaque-vermelho">experiência</span> sensorial.
                        </h2>
                        <p class="text-muted mb-4" style="line-height: 1.8;">
                            Na Huge Coffee, acreditamos que o café desperta os sentidos e conecta as pessoas. Fundada em 2023 e inspirada nas cafeterias minimalistas do Japão, nossa casa une grãos especiais de origem controlada, iluminação acolhedora e um espaço calmo para trabalhar, estudar ou simplesmente desacelerar.
                        </p>
                        <div class="d-flex align-items-center gap-3">
                            <img src="/huge-coffee/comp/img/maocafe.png" alt="Ilustração Huge Coffee" style="width: 76px;">
                            <div class="small text-muted">
                                <strong class="d-block" style="color: var(--marrom-cafe);">Torra fresca semanal</strong>
                                Seleção direta de pequenos produtores brasileiros.
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5 text-center">
                        <img src="/huge-coffee/comp/img/sensorial.jpeg" alt="Fachada Huge Coffee" class="sobre-fachada-img">
                    </div>
                </div>
            </div>
        </section>

        <!-- Galeria Visual da Loja -->
        <section class="espaco-section" id="espaco">
            <div class="container">
                <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-5">
                    <div>
                        <span class="espaco-kicker">ARQUITETURA & ATMOSFERA</span>
                        <h2 class="section-display-title text-white mb-1">
                            Conheça nosso espaço
                        </h2>
                        <p class="mb-0 opacity-75">Cada cantinho pensado para o seu conforto.</p>
                    </div>
                    <span class="espaco-badge">
                        <i class="bi bi-geo-alt me-1"></i> Rua Alegre, 123 · Seg a Sáb, 8h às 18h
                    </span>
                </div>

                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-6">
                        <div class="mockup-frame mockup-frame-grande">
                            <img src="/huge-coffee/comp/img/fachada.jpeg" alt="Fachada da Huge Coffee">
                            <div class="mockup-legenda">
                                <span class="mockup-tag">01 · FACHADA</span>
                                <h5>Design limpo e acolhedor</h5>
                                <p>Entrada integrada à rua com mesas externas para aproveitar a manhã.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 d-flex flex-column gap-4">
                        <div class="mockup-frame mockup-frame-medio">
                            <img src="/huge-coffee/comp/img/mockup-principal.jpg" onerror="this.src='/huge-coffee/comp/img/hero.jpg'" alt="Embalagens e grãos Huge Coffee">
                            <div class="mockup-legenda">
                                <span class="mockup-tag">02 · GRÃOS EM CASA</span>
                                <h5>Leve a Huge Coffee com você</h5>
                                <p>Pacotes de 500g com torra fresca para preparar no seu método favorito.</p>
                            </div>
                        </div>

                        <div class="mockup-card-editorial">
                            <div class="d-flex align-items-center justify-content-between gap-3">
                                <div>
                                    <span class="mockup-tag">03 · CLUBE HUGE COFFEE</span>
                                    <h5>Faça parte da nossa comunidade</h5>
                                    <p class="mb-3">Crie sua conta gratuita para acompanhar novos lotes e novidades do cardápio.</p>
                                    <a href="login.php" class="btn-mockup-cliente">
                                        entrar →
                                    </a>
                                </div>
                                <img src="/huge-coffee/comp/img/maocafe.png" alt="Ilustração café" class="mockup-ilustracao d-none d-sm-block">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <img src="/huge-coffee/comp/img/logo-creme.png" onerror="this.src='/huge-coffee/comp/img/logo.png'" alt="logo" class="footer-logo">

        <div class="info">
            <h4><b>Entre em contato</b></h4>
            <p>Rua Alegre, 123</p>
            <p>(12) 3456-7890</p>
            <a href="mailto:contato@hugecoffee.com.br">contato@hugecoffee.com.br</a>
        </div>

        <div>
            <h4><b>Horários</b></h4>
            <p>Segunda a sábado</p>
            <p>8h às 18h</p>
        </div>

        <div class="links">
            <h4><b>Redes sociais</b></h4>
            <a href="https://instagram.com" target="_blank">Instagram</a><br>
            <a href="https://x.com/home" target="_blank">X</a><br>
            <a href="https://www.whatsapp.com/?lang=pt" target="_blank">whatsapp</a>
        </div>

        <div>
            <p>&copy; 2026 Huge Coffee. Todos os direitos reservados.</p>
            <a href="login.php" class="small text-muted text-decoration-none">Acesso administrativo →</a>
        </div>
    </footer>

    <!-- =====================================================
         CHATBOT INTEGRADO (BARISTA VIRTUAL)
         ===================================================== -->
    <div class="chatbot-wrapper" id="chatbot-wrapper">
        <!-- Botão Flutuante -->
        <button type="button" class="chatbot-fab" id="btn-abrir-chatbot" aria-label="Abrir assistente virtual">
            <i class="bi bi-chat-dots-fill"></i>
            <span>dúvidas?</span>
        </button>

        <!-- Janela do Chat -->
        <section class="chatbot-janela d-none" id="janela-chatbot" aria-label="Assistente Virtual Huge Coffee">
            <!-- Cabeçalho -->
            <div class="chatbot-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="chatbot-avatar">
                        <i class="bi bi-cup-hot-fill"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 chatbot-titulo">Barista Virtual</h6>
                        <span class="chatbot-nivel-badge" id="badge-nivel-chat">Nível 1 de 3 • Menu Principal</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-1">
                    <button type="button" class="btn-chat-top" id="btn-reiniciar-chat" title="Voltar ao início">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </button>
                    <button type="button" class="btn-chat-top" id="btn-fechar-chatbot" title="Fechar chat">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>

            <!-- Área de Mensagens -->
            <div class="chatbot-mensagens" id="chat-mensagens"></div>

            <!-- Botões de Opções Rápidas -->
            <div class="chatbot-opcoes" id="chat-opcoes"></div>

            <!-- Campo de Digitação -->
            <form class="chatbot-form" id="form-chatbot" autocomplete="off">
                <input
                    type="text"
                    id="input-chatbot"
                    placeholder="Digite o número ou sua dúvida..."
                    aria-label="Digite sua mensagem"
                >
                <button type="submit" id="btn-enviar-chat" aria-label="Enviar">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
        </section>
    </div>

    <!-- Scripts da Página -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="/huge-coffee/js/script.js"></script>
</body>
</html>