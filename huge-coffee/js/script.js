/* =========================================================
   HUGE COFFEE. - BARISTA VIRTUAL (IA SIMBÓLICA ORGANIZADA)
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {
    // 1. FILTROS E BUSCA DO CARDÁPIO (MANTIDO)
    const botoesFiltro = document.querySelectorAll('.btn-filtro-cardapio');
    const itensCardapio = document.querySelectorAll('.item-cardapio');
    const buscaTopo = document.getElementById('busca-cardapio-topo');
    const linksRituais = document.querySelectorAll('[data-filtrar-ritual]');

    function filtrarCardapio(categoria, termoBusca = '') {
        const termo = termoBusca.toLowerCase().trim();

        botoesFiltro.forEach(btn => {
            if (btn.getAttribute('data-categoria') === categoria) {
                btn.classList.add('ativo');
            } else {
                btn.classList.remove('ativo');
            }
        });

        itensCardapio.forEach(item => {
            const catItem = item.getAttribute('data-categoria');
            const textoItem = item.textContent.toLowerCase();
            const bateCategoria = (categoria === 'todos' || catItem === categoria);
            const bateBusca = (termo === '' || textoItem.includes(termo));

            item.style.display = (bateCategoria && bateBusca) ? '' : 'none';
        });
    }

    botoesFiltro.forEach(botao => {
        botao.addEventListener('click', () => {
            const categoriaSelecionada = botao.getAttribute('data-categoria');
            if (buscaTopo) buscaTopo.value = '';
            filtrarCardapio(categoriaSelecionada);
        });
    });

    linksRituais.forEach(card => {
        card.addEventListener('click', () => {
            const categoriaRitual = card.getAttribute('data-filtrar-ritual');
            if (buscaTopo) buscaTopo.value = '';
            filtrarCardapio(categoriaRitual);
        });
    });

    if (buscaTopo) {
        buscaTopo.addEventListener('input', () => {
            filtrarCardapio('todos', buscaTopo.value);
        });

        buscaTopo.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('cardapio').scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    // 2. SAUDAÇÃO DO USUÁRIO LOGADO
    const navAreaUsuario = document.getElementById('nav-area-usuario');
    const nomeClienteSalvo = localStorage.getItem('hugecoffee_cliente');

    if (navAreaUsuario && nomeClienteSalvo) {
        navAreaUsuario.innerHTML = `
            <div class="cliente-logado-pill">
                <span><i class="bi bi-cup-hot me-1"></i> olá, ${nomeClienteSalvo}</span>
                <a href="#" id="btn-sair-cliente">sair</a>
            </div>
        `;

        const btnSair = document.getElementById('btn-sair-cliente');
        if (btnSair) {
            btnSair.addEventListener('click', function (e) {
                e.preventDefault();
                localStorage.removeItem('hugecoffee_cliente');
                window.location.reload();
            });
        }
    }

    // 3. LÓGICA DO CHATBOT (BARISTA VIRTUAL - ESTRUTURA PROFISSIONAL)
    const btnAbrirChat = document.getElementById('btn-abrir-chatbot');
    const btnFecharChat = document.getElementById('btn-fechar-chatbot');
    const btnReiniciarChat = document.getElementById('btn-reiniciar-chat');
    const janelaChat = document.getElementById('janela-chatbot');
    const badgeNivelChat = document.getElementById('badge-nivel-chat');
    const areaMensagensChat = document.getElementById('chat-mensagens');
    const areaOpcoesChat = document.getElementById('chat-opcoes');
    const formChatbot = document.getElementById('form-chatbot');
    const inputChatbot = document.getElementById('input-chatbot');

    const arvoreChat = {
        inicio: {
            nivel: 'Nível 1 de 3 • Menu Principal',
            mensagem: '☕ Olá! Sou o Barista Virtual da Huge Coffee. Como posso guiar a sua experiência hoje?',
            opcoes: [
                { texto: '1 • Cardápio, Grãos Especiais & Preços', destino: 'n2_cardapio', keywords: ['cardapio', 'cardápio', 'cafe', 'café', 'graos', 'grãos', 'preco', 'preço'] },
                { texto: '2 • Horários, Localização & Espaço', destino: 'n2_loja', keywords: ['horario', 'horário', 'local', 'endereco', 'endereço', 'wifi'] },
                { texto: '3 • Clube Huge Coffee & Conta', destino: 'n2_clube', keywords: ['clube', 'conta', 'login', 'cadastro', 'desconto'] }
            ]
        },
        
        // --- NÍVEL 2: CATEGORIA 1 (CARDÁPIO) ---
        n2_cardapio: {
            nivel: 'Nível 2 de 3 • Cardápio & Grãos',
            mensagem: 'Perfeito. Qual destas categorias do nosso cardápio artesanal gostaria de explorar?',
            opcoes: [
                { texto: '1.1 • Cafés Coados (Hario V60) & Espressos', destino: 'n3_cafes_detalhes', keywords: ['coado', 'espresso', 'hario', 'v60', 'cafe'] },
                { texto: '1.2 • Bebidas Geladas & Matcha Japonês', destino: 'n3_bebidas_detalhes', keywords: ['matcha', 'gelado', 'bebida', 'latte'] },
                { texto: '1.3 • Confeitaria & Padaria (Doces e Salgados)', destino: 'n3_comidas_detalhes', keywords: ['doce', 'salgado', 'croissant', 'choux'] },
                { texto: '🏠 Voltar ao início', destino: 'inicio', keywords: ['voltar', 'inicio', 'menu'] }
            ]
        },
        
        // --- NÍVEL 3: SUBTÓPICOS DA OPÇÃO 1 ---
        n3_cafes_detalhes: {
            nivel: 'Nível 3 de 3 • Cafés Especiais',
            mensagem: '☕ Nossos cafés são 100% Arábica de torra artesanal semanal. Valores: Espresso Simples (R$ 7,50), Espresso Duplo (R$ 10,50) e Coado Hario V60 (R$ 14,00).',
            opcoes: [
                { texto: '← Voltar para categorias do cardápio', destino: 'n2_cardapio', keywords: ['voltar', 'cardapio', 'categorias'] },
                { texto: '🏠 Voltar ao início', destino: 'inicio', keywords: ['inicio', 'menu'] }
            ]
        },
        n3_bebidas_detalhes: {
            nivel: 'Nível 3 de 3 • Bebidas & Matcha',
            mensagem: '🍵 Destaque para o nosso Iced Matcha Latte (R$ 18,50 - 300ml), preparado com chá verde matcha importado do Japão.',
            opcoes: [
                { texto: '← Voltar para categorias do cardápio', destino: 'n2_cardapio', keywords: ['voltar', 'cardapio', 'categorias'] },
                { texto: '🏠 Voltar ao início', destino: 'inicio', keywords: ['inicio', 'menu'] }
            ]
        },
        n3_comidas_detalhes: {
            nivel: 'Nível 3 de 3 • Confeitaria & Padaria',
            mensagem: '🥐 Para acompanhar: Choux Cream de Baunilha (R$ 16,00) e Croissant de Fermentação Natural (R$ 15,00) recém-assados.',
            opcoes: [
                { texto: '← Voltar para categorias do cardápio', destino: 'n2_cardapio', keywords: ['voltar', 'cardapio', 'categorias'] },
                { texto: '🏠 Voltar ao início', destino: 'inicio', keywords: ['inicio', 'menu'] }
            ]
        },

        // --- NÍVEL 2: CATEGORIA 2 (LOJA) ---
        n2_loja: {
            nivel: 'Nível 2 de 3 • Nossa Loja',
            mensagem: 'O que gostaria de verificar sobre o nosso espaço físico?',
            opcoes: [
                { texto: '2.1 • Endereço exato & Como Chegar', destino: 'n3_endereco', keywords: ['endereco', 'endereço', 'rua', 'chegar'] },
                { texto: '2.2 • Horário de Funcionamento', destino: 'n3_horarios', keywords: ['horario', 'horário', 'abre', 'fecha'] },
                { texto: '2.3 • Wi-Fi Livre & Tomadas para Trabalho', destino: 'n3_wifi', keywords: ['wifi', 'wi-fi', 'internet', 'tomada'] },
                { texto: '🏠 Voltar ao início', destino: 'inicio', keywords: ['voltar', 'inicio', 'menu'] }
            ]
        },
        n3_endereco: {
            nivel: 'Nível 3 de 3 • Localização',
            mensagem: '📍 Estamos na Rua Alegre, 123 (próximo à praça central), com salão climatizado e mesas externas.',
            opcoes: [
                { texto: '← Voltar para opções da loja', destino: 'n2_loja', keywords: ['voltar', 'loja'] },
                { texto: '🏠 Voltar ao início', destino: 'inicio', keywords: ['inicio', 'menu'] }
            ]
        },
        n3_horarios: {
            nivel: 'Nível 3 de 3 • Horários',
            mensagem: '⏰ Funcionamos de Segunda a Sábado, das 08:00 às 18:00. Domingos fechados para manutenção.',
            opcoes: [
                { texto: '← Voltar para opções da loja', destino: 'n2_loja', keywords: ['voltar', 'loja'] },
                { texto: '🏠 Voltar ao início', destino: 'inicio', keywords: ['inicio', 'menu'] }
            ]
        },
        n3_wifi: {
            nivel: 'Nível 3 de 3 • Espaço de Trabalho',
            mensagem: '💻 Sim! Oferecemos Wi-Fi de alta velocidade gratuito e estações com tomadas para estudo e trabalho remoto.',
            opcoes: [
                { texto: '← Voltar para opções da loja', destino: 'n2_loja', keywords: ['voltar', 'loja'] },
                { texto: '🏠 Voltar ao início', destino: 'inicio', keywords: ['inicio', 'menu'] }
            ]
        },

        // --- NÍVEL 2: CATEGORIA 3 (CLUBE) ---
        n2_clube: {
            nivel: 'Nível 2 de 3 • Clube & Acesso',
            mensagem: 'Como podemos ajudar com a sua conta no site?',
            opcoes: [
                { texto: '3.1 • Como criar conta gratuita', destino: 'n3_cadastro', keywords: ['criar', 'cadastro', 'conta'] },
                { texto: '3.2 • Vantagens do Clube de Fidelidade', destino: 'n3_fidelidade', keywords: ['clube', 'fidelidade', 'desconto'] },
                { texto: '🏠 Voltar ao início', destino: 'inicio', keywords: ['voltar', 'inicio', 'menu'] }
            ]
        },
        n3_cadastro: {
            nivel: 'Nível 3 de 3 • Criar Conta',
            mensagem: '📝 Clique no botão "entrar" no canto superior direito do site e selecione a opção de registo gratuito.',
            opcoes: [
                { texto: '← Voltar para Clube & Conta', destino: 'n2_clube', keywords: ['voltar', 'clube'] },
                { texto: '🏠 Voltar ao início', destino: 'inicio', keywords: ['inicio', 'menu'] }
            ]
        },
        n3_fidelidade: {
            nivel: 'Nível 3 de 3 • Fidelidade',
            mensagem: '⭐ A cada 5 consumos registados no site ou na loja, ganha 1 café coado especial cortesia!',
            opcoes: [
                { texto: '← Voltar para Clube & Conta', destino: 'n2_clube', keywords: ['voltar', 'clube'] },
                { texto: '🏠 Voltar ao início', destino: 'inicio', keywords: ['inicio', 'menu'] }
            ]
        }
    };

    let estadoAtualChat = 'inicio';

    function adicionarMensagemChat(texto, autor) {
        if (!areaMensagensChat) return;
        const div = document.createElement('div');
        div.className = `chat-msg ${autor === 'bot' ? 'bot-msg' : 'user-msg'} mb-2 p-2 rounded`;
        div.innerHTML = `<strong>${autor === 'bot' ? 'Barista:' : 'Você:'}</strong> ${texto}`;
        areaMensagensChat.appendChild(div);
        areaMensagensChat.scrollTop = areaMensagensChat.scrollHeight;
    }

    function renderizarEstadoChat(chaveEstado) {
        const no = arvoreChat[chaveEstado];
        if (!no || !areaOpcoesChat) return;

        estadoAtualChat = chaveEstado;
        if (badgeNivelChat) badgeNivelChat.textContent = no.nivel;
        adicionarMensagemChat(no.mensagem, 'bot');

        areaOpcoesChat.innerHTML = '';
        no.opcoes.forEach(opcao => {
            const btn = document.createElement('button');
            btn.type = 'button';
            if (opcao.texto.includes('Voltar') || opcao.texto.includes('←') || opcao.texto.includes('🏠')) {
                btn.className = 'btn btn-sm m-1 btn-outline-secondary';
            } else {
                btn.className = 'btn btn-sm m-1 btn-outline-dark';
            }
            btn.textContent = opcao.texto;
            btn.addEventListener('click', () => selecionarOpcaoChat(opcao));
            areaOpcoesChat.appendChild(btn);
        });
    }

    function selecionarOpcaoChat(opcao) {
        adicionarMensagemChat(opcao.texto, 'usuario');
        setTimeout(() => renderizarEstadoChat(opcao.destino), 250);
    }

    function processarTextoChat(textoOriginal) {
        const textoLimpo = textoOriginal.trim();
        if (!textoLimpo) return;

        adicionarMensagemChat(textoLimpo, 'usuario');
        const entrada = textoLimpo.toLowerCase();
        const opcoesAtuais = arvoreChat[estadoAtualChat].opcoes;

        let opcaoEncontrada = opcoesAtuais.find(
            op => op.texto.toLowerCase().includes(entrada) || op.texto.startsWith(entrada)
        );

        if (!opcaoEncontrada) {
            opcaoEncontrada = opcoesAtuais.find(op =>
                op.keywords.some(kw => entrada.includes(kw))
            );
        }

        setTimeout(() => {
            if (opcaoEncontrada) {
                renderizarEstadoChat(opcaoEncontrada.destino);
            } else {
                adicionarMensagemChat('Não compreendi. Clique numa das opções abaixo para continuar.', 'bot');
            }
        }, 250);
    }

    function iniciarChat() {
        if (!areaMensagensChat || !areaOpcoesChat) return;
        areaMensagensChat.innerHTML = '';
        estadoAtualChat = 'inicio';
        renderizarEstadoChat('inicio');
    }

    if (btnAbrirChat && janelaChat) {
        btnAbrirChat.addEventListener('click', () => {
            const estavaFechado = janelaChat.classList.contains('d-none');
            janelaChat.classList.toggle('d-none');

            if (estavaFechado) {
                iniciarChat();
            }
            if (estavaFechado && inputChatbot) {
                inputChatbot.focus();
            }
        });
    }

    if (btnFecharChat && janelaChat) {
        btnFecharChat.addEventListener('click', () => {
            janelaChat.classList.add('d-none');
        });
    }

    if (btnReiniciarChat) {
        btnReiniciarChat.addEventListener('click', () => {
            iniciarChat();
        });
    }

    if (formChatbot) {
        formChatbot.addEventListener('submit', (e) => {
            e.preventDefault();
            processarTextoChat(inputChatbot.value);
            inputChatbot.value = '';
        });
    }
});