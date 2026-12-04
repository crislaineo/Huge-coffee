document.addEventListener('DOMContentLoaded', function () {
    // Filtros do cardápio
    const botoesFiltro = document.querySelectorAll('.btn-filtro-cardapio');
    const itensCardapio = document.querySelectorAll('.item-cardapio');
    const buscaTopo = document.getElementById('busca-cardapio-topo');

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
            if (buscaTopo) buscaTopo.value = '';
            filtrarCardapio(botao.getAttribute('data-categoria'));
        });
    });

    // Lógica do Chatbot
    const btnAbrir = document.getElementById('btn-abrir-chatbot');
    const btnFechar = document.getElementById('btn-fechar-chatbot');
    const janelaChat = document.getElementById('janela-chatbot');
    const chatMensagens = document.getElementById('chat-mensagens');
    const chatOpcoes = document.getElementById('chat-opcoes');
    const formChat = document.getElementById('form-chatbot');
    const inputChat = document.getElementById('input-chatbot');
    const btnReiniciar = document.getElementById('btn-reiniciar-chat');

    if (btnAbrir && janelaChat) {
        btnAbrir.addEventListener('click', () => {
            janelaChat.classList.toggle('d-none');
            if (!janelaChat.classList.contains('d-none') && chatMensagens.children.length === 0) {
                iniciarChat();
            }
        });

        if (btnFechar) btnFechar.addEventListener('click', () => janelaChat.classList.add('d-none'));
        if (btnReiniciar) btnReiniciar.addEventListener('click', () => iniciarChat());
    }

    function iniciarChat() {
        chatMensagens.innerHTML = '';
        adicionarBot("Olá! Bem-vindo(a) à Huge Coffee. Como posso ajudar na sua pausa hoje?");
        mostrarOpcoes([
            { texto: "1. Horários e localização", acao: "horarios" },
            { texto: "2. Conhecer cardápio", acao: "cardapio" },
            { texto: "3. Falar com atendente", acao: "atendente" }
        ]);
    }

    function adicionarBot(texto) {
        const div = document.createElement('div');
        div.className = 'chat-msg bot-msg';
        div.innerHTML = `<strong>Barista:</strong> ${texto}`;
        chatMensagens.appendChild(div);
        chatMensagens.scrollTop = chatMensagens.scrollHeight;
    }

    function adicionarUsuario(texto) {
        const div = document.createElement('div');
        div.className = 'chat-msg user-msg';
        div.innerHTML = `<strong>Você:</strong> ${texto}`;
        chatMensagens.appendChild(div);
        chatMensagens.scrollTop = chatMensagens.scrollHeight;
    }

    function mostrarOpcoes(opcoes) {
        chatOpcoes.innerHTML = '';
        opcoes.forEach(op => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-sm m-1';
            btn.textContent = op.texto;
            btn.addEventListener('click', () => processarEscolha(op.acao, op.texto));
            chatOpcoes.appendChild(btn);
        });
    }

    function processarEscolha(acao, textoExibido) {
        adicionarUsuario(textoExibido);
        chatOpcoes.innerHTML = '';
        setTimeout(() => {
            if (acao === "horarios") {
                adicionarBot("Funcionamos de segunda a sábado, das 8h às 18h na Rua Alegre, 123.");
            } else if (acao === "cardapio") {
                adicionarBot("Nosso cardápio completo está listado logo acima na página inicial!");
            } else {
                adicionarBot("Ligue para (12) 3456-7890 ou fale connosco pelo WhatsApp.");
            }
            mostrarOpcoes([{ texto: "Voltar ao início", acao: "inicio" }]);
        }, 400);
    }
});