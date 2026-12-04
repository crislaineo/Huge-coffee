/* =========================================================
   HUGE COFFEE. - SCRIPTS DO PAINEL ADMINISTRATIVO
   ========================================================= */

// 1. MENU MOBILE (Abrir e fechar no celular/tablet)
const btnAbrirMenu = document.getElementById('btn-abrir-menu');
const menuPrincipal = document.getElementById('menu-principal');
const backdrop = document.getElementById('sidebar-backdrop');

if (btnAbrirMenu && menuPrincipal && backdrop) {
    btnAbrirMenu.addEventListener('click', () => {
        menuPrincipal.classList.add('aberta');
        backdrop.classList.add('ativo');
    });

    backdrop.addEventListener('click', () => {
        menuPrincipal.classList.remove('aberta');
        backdrop.classList.remove('ativo');
    });
}

// 2. MOSTRAR / OCULTAR SENHA (Cadastro e Edição)
window.alternarSenha = function (idInput, botao) {
    const input = document.getElementById(idInput);
    const icone = botao.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icone.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icone.classList.replace('bi-eye-slash', 'bi-eye');
    }
};

// Mostrar / Ocultar senha na Tela de Login
const btnToggleSenhaLogin = document.getElementById('btn-toggle-senha');
const inputSenhaLogin = document.getElementById('login-senha');
const iconeOlhoLogin = document.getElementById('icone-olho');

if (btnToggleSenhaLogin && inputSenhaLogin && iconeOlhoLogin) {
    btnToggleSenhaLogin.addEventListener('click', function () {
        if (inputSenhaLogin.getAttribute('type') === 'password') {
            inputSenhaLogin.setAttribute('type', 'text');
            iconeOlhoLogin.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            inputSenhaLogin.setAttribute('type', 'password');
            iconeOlhoLogin.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });
}

// 3. VALIDAÇÃO DA TELA DE LOGIN + CADASTRO DE CLIENTE
const formLogin = document.getElementById('form-login');
const blocoLogin = document.getElementById('bloco-login');
const blocoCadastroCliente = document.getElementById('bloco-cadastro-cliente');
const btnIrCadastroCliente = document.getElementById('btn-ir-cadastro-cliente');
const btnVoltarLogin = document.getElementById('btn-voltar-login');

if (btnIrCadastroCliente && btnVoltarLogin && blocoLogin && blocoCadastroCliente) {
    btnIrCadastroCliente.addEventListener('click', () => {
        blocoLogin.classList.add('d-none');
        blocoCadastroCliente.classList.remove('d-none');
    });

    btnVoltarLogin.addEventListener('click', () => {
        blocoCadastroCliente.classList.add('d-none');
        blocoLogin.classList.remove('d-none');
    });
}

if (formLogin) {
    const inputUsuario = document.getElementById('login-usuario');
    const erroUsuario = document.getElementById('erro-usuario');
    const erroSenha = document.getElementById('erro-senha');
    const alertaCredenciais = document.getElementById('alerta-credenciais');

    formLogin.addEventListener('submit', function (event) {
        event.preventDefault();

        let valido = true;
        alertaCredenciais.classList.add('d-none');

        if (inputUsuario.value.trim() === '') {
            inputUsuario.classList.add('is-invalid');
            erroUsuario.classList.add('ativo');
            valido = false;
        } else {
            inputUsuario.classList.remove('is-invalid');
            erroUsuario.classList.remove('ativo');
        }

        if (inputSenhaLogin.value.trim() === '') {
            inputSenhaLogin.classList.add('is-invalid');
            erroSenha.classList.add('ativo');
            valido = false;
        } else {
            inputSenhaLogin.classList.remove('is-invalid');
            erroSenha.classList.remove('ativo');
        }

        if (!valido) return;

        const usuarioDigitado = inputUsuario.value.trim().toLowerCase();
        const senhaDigitada = inputSenhaLogin.value.trim();

        // Acesso equipe (Administrador / Funcionário) -> Painel
        if ((usuarioDigitado === 'admin' || usuarioDigitado === 'cris.admin' || usuarioDigitado === 'cris@hugecoffee.com') && senhaDigitada === '123456') {
            window.location.href = 'dashboard.html';
        }
        // Acesso cliente -> Volta para o site público logado
        else if ((usuarioDigitado === 'cliente' || usuarioDigitado === 'cliente@email.com') && senhaDigitada === '123456') {
            localStorage.setItem('hugecoffee_cliente', 'Cliente');
            window.location.href = 'index.html';
        } else {
            alertaCredenciais.classList.remove('d-none');
        }
    });

    inputUsuario.addEventListener('input', () => {
        inputUsuario.classList.remove('is-invalid');
        erroUsuario.classList.remove('ativo');
    });

    inputSenhaLogin.addEventListener('input', () => {
        inputSenhaLogin.classList.remove('is-invalid');
        erroSenha.classList.remove('ativo');
    });
}

// Cadastro rápido de cliente
const formCadastroCliente = document.getElementById('form-cadastro-cliente');
if (formCadastroCliente) {
    formCadastroCliente.addEventListener('submit', function (e) {
        e.preventDefault();

        const nome = document.getElementById('cliente-nome').value.trim();
        const usuario = document.getElementById('cliente-usuario').value.trim();
        const email = document.getElementById('cliente-email').value.trim();
        const senha = document.getElementById('cliente-senha').value;
        const emailValido = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        const okNome = definirErroCampo('cliente-nome', 'erro-cliente-nome', nome === '');
        const okUsuario = definirErroCampo('cliente-usuario', 'erro-cliente-usuario', usuario === '');
        const okEmail = definirErroCampo('cliente-email', 'erro-cliente-email', !emailValido);
        const okSenha = definirErroCampo('cliente-senha', 'erro-cliente-senha', senha.length < 6);

        if (okNome && okUsuario && okEmail && okSenha) {
            const primeiroNome = nome.split(' ')[0];
            localStorage.setItem('hugecoffee_cliente', primeiroNome);
            window.location.href = 'index.html';
        }
    });
}

// 4. ALERTAS DE SUCESSO NAS LISTAGENS (?sucesso=cadastrado ou ?sucesso=editado)
const alertaSucesso = document.getElementById('alerta-sucesso');
const textoAlerta = document.getElementById('texto-alerta-sucesso');

if (alertaSucesso && textoAlerta) {
    const params = new URLSearchParams(window.location.search);
    const ehPaginaProdutos = document.getElementById('tabela-produtos') !== null;

    if (params.get('sucesso') === 'cadastrado') {
        textoAlerta.textContent = ehPaginaProdutos
            ? 'Produto cadastrado no cardápio com sucesso!'
            : 'Usuário cadastrado com sucesso!';
        alertaSucesso.classList.remove('d-none');
    } else if (params.get('sucesso') === 'editado') {
        textoAlerta.textContent = ehPaginaProdutos
            ? 'Produto atualizado com sucesso!'
            : 'Dados do usuário atualizados com sucesso!';
        alertaSucesso.classList.remove('d-none');
    }
}

// 5. PESQUISA E LISTA VAZIA — USUÁRIOS
const inputBuscaUsuario = document.getElementById('busca-usuario');
const corpoTabelaUsuarios = document.getElementById('corpo-tabela-usuarios');

function atualizarVisibilidadeUsuarios() {
    if (!inputBuscaUsuario || !corpoTabelaUsuarios) return;
    const termo = inputBuscaUsuario.value.toLowerCase().trim();
    const linhas = corpoTabelaUsuarios.querySelectorAll('tr');
    const containerTabela = document.getElementById('container-tabela-usuarios');
    const estadoVazio = document.getElementById('estado-vazio-usuarios');
    const contadorUsuarios = document.getElementById('contador-usuarios');
    let visiveis = 0;

    linhas.forEach(linha => {
        if (linha.textContent.toLowerCase().includes(termo)) {
            linha.style.display = '';
            visiveis++;
        } else {
            linha.style.display = 'none';
        }
    });

    contadorUsuarios.textContent = `${visiveis} ${visiveis === 1 ? 'usuário encontrado' : 'usuários encontrados'}`;

    if (visiveis === 0) {
        containerTabela.classList.add('d-none');
        estadoVazio.classList.remove('d-none');
    } else {
        containerTabela.classList.remove('d-none');
        estadoVazio.classList.add('d-none');
    }
}

if (inputBuscaUsuario) {
    inputBuscaUsuario.addEventListener('input', atualizarVisibilidadeUsuarios);
}

// 6. PESQUISA E LISTA VAZIA — PRODUTOS
const inputBuscaProduto = document.getElementById('busca-produto');
const corpoTabelaProdutos = document.getElementById('corpo-tabela-produtos');

function atualizarVisibilidadeProdutos() {
    if (!inputBuscaProduto || !corpoTabelaProdutos) return;
    const termo = inputBuscaProduto.value.toLowerCase().trim();
    const linhas = corpoTabelaProdutos.querySelectorAll('tr');
    const containerTabela = document.getElementById('container-tabela-produtos');
    const estadoVazio = document.getElementById('estado-vazio-produtos');
    const contadorProdutos = document.getElementById('contador-produtos');
    let visiveis = 0;

    linhas.forEach(linha => {
        if (linha.textContent.toLowerCase().includes(termo)) {
            linha.style.display = '';
            visiveis++;
        } else {
            linha.style.display = 'none';
        }
    });

    contadorProdutos.textContent = `${visiveis} ${visiveis === 1 ? 'produto encontrado' : 'produtos encontrados'}`;

    if (visiveis === 0) {
        containerTabela.classList.add('d-none');
        estadoVazio.classList.remove('d-none');
    } else {
        containerTabela.classList.remove('d-none');
        estadoVazio.classList.add('d-none');
    }
}

if (inputBuscaProduto) {
    inputBuscaProduto.addEventListener('input', atualizarVisibilidadeProdutos);
}

// 7. MODAL DE EXCLUSÃO (USUÁRIOS E PRODUTOS)
let linhaParaExcluir = null;
const elModalUsuario = document.getElementById('modal-excluir-usuario');
const elModalProduto = document.getElementById('modal-excluir-produto');
const modalExcluirUsuario = elModalUsuario ? new bootstrap.Modal(elModalUsuario) : null;
const modalExcluirProduto = elModalProduto ? new bootstrap.Modal(elModalProduto) : null;

window.abrirModalExclusao = function (botao, nomeItem) {
    linhaParaExcluir = botao.closest('tr');
    if (modalExcluirUsuario) {
        document.getElementById('nome-usuario-excluir').textContent = nomeItem;
        modalExcluirUsuario.show();
    } else if (modalExcluirProduto) {
        document.getElementById('nome-produto-excluir').textContent = nomeItem;
        modalExcluirProduto.show();
    }
};

const btnConfirmarExclusaoUsuario = document.getElementById('btn-confirmar-exclusao');
if (btnConfirmarExclusaoUsuario) {
    btnConfirmarExclusaoUsuario.addEventListener('click', () => {
        if (linhaParaExcluir) {
            linhaParaExcluir.remove();
            linhaParaExcluir = null;
            atualizarVisibilidadeUsuarios();
            if (textoAlerta && alertaSucesso) {
                textoAlerta.textContent = 'Usuário excluído com sucesso!';
                alertaSucesso.classList.remove('d-none');
            }
        }
        if (modalExcluirUsuario) modalExcluirUsuario.hide();
    });
}

const btnConfirmarExclusaoProduto = document.getElementById('btn-confirmar-exclusao-produto');
if (btnConfirmarExclusaoProduto) {
    btnConfirmarExclusaoProduto.addEventListener('click', () => {
        if (linhaParaExcluir) {
            linhaParaExcluir.remove();
            linhaParaExcluir = null;
            atualizarVisibilidadeProdutos();
            if (textoAlerta && alertaSucesso) {
                textoAlerta.textContent = 'Produto removido do cardápio com sucesso!';
                alertaSucesso.classList.remove('d-none');
            }
        }
        if (modalExcluirProduto) modalExcluirProduto.hide();
    });
}

// 8. FUNÇÃO AUXILIAR DE VALIDAÇÃO DE FORMULÁRIOS
function definirErroCampo(idInput, idErro, temErro) {
    const input = document.getElementById(idInput);
    const erro = document.getElementById(idErro);
    if (!input || !erro) return true;

    if (temErro) {
        input.classList.add('is-invalid');
        erro.classList.add('ativo');
    } else {
        input.classList.remove('is-invalid');
        erro.classList.remove('ativo');
    }
    return !temErro;
}

// 9. VALIDAÇÃO — CADASTRO DE USUÁRIO
const formCadastroUsuario = document.getElementById('form-cadastro-usuario');
if (formCadastroUsuario) {
    formCadastroUsuario.addEventListener('submit', function (e) {
        e.preventDefault();

        const nome = document.getElementById('usuario-nome').value.trim();
        const login = document.getElementById('usuario-login').value.trim();
        const tipo = document.getElementById('usuario-tipo').value;
        const email = document.getElementById('usuario-email').value.trim();
        const senha = document.getElementById('usuario-senha').value;
        const confirmar = document.getElementById('usuario-confirmar-senha').value;
        const emailValido = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        const okNome = definirErroCampo('usuario-nome', 'erro-nome', nome === '');
        const okLogin = definirErroCampo('usuario-login', 'erro-login', login === '');
        const okTipo = definirErroCampo('usuario-tipo', 'erro-tipo', tipo === '');
        const okEmail = definirErroCampo('usuario-email', 'erro-email', !emailValido);
        const okSenha = definirErroCampo('usuario-senha', 'erro-senha', senha.length < 6);
        const okConfirmar = definirErroCampo('usuario-confirmar-senha', 'erro-confirmar-senha', confirmar === '' || confirmar !== senha);

        if (okNome && okLogin && okTipo && okEmail && okSenha && okConfirmar) {
            window.location.href = 'usuarios.html?sucesso=cadastrado';
        }
    });
}

// 10. VALIDAÇÃO — EDIÇÃO DE USUÁRIO
const formEditarUsuario = document.getElementById('form-editar-usuario');
if (formEditarUsuario) {
    formEditarUsuario.addEventListener('submit', function (e) {
        e.preventDefault();

        const nome = document.getElementById('editar-usuario-nome').value.trim();
        const login = document.getElementById('editar-usuario-login').value.trim();
        const email = document.getElementById('editar-usuario-email').value.trim();
        const senha = document.getElementById('editar-usuario-senha').value;
        const confirmar = document.getElementById('editar-usuario-confirmar').value;
        const emailValido = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        const okNome = definirErroCampo('editar-usuario-nome', 'erro-editar-nome', nome === '');
        const okLogin = definirErroCampo('editar-usuario-login', 'erro-editar-login', login === '');
        const okEmail = definirErroCampo('editar-usuario-email', 'erro-editar-email', !emailValido);

        let okSenha = true;
        let okConfirmar = true;
        if (senha !== '' || confirmar !== '') {
            okSenha = definirErroCampo('editar-usuario-senha', 'erro-editar-senha', senha.length < 6);
            okConfirmar = definirErroCampo('editar-usuario-confirmar', 'erro-editar-confirmar', confirmar !== senha);
        } else {
            definirErroCampo('editar-usuario-senha', 'erro-editar-senha', false);
            definirErroCampo('editar-usuario-confirmar', 'erro-editar-confirmar', false);
        }

        if (okNome && okLogin && okEmail && okSenha && okConfirmar) {
            window.location.href = 'usuarios.html?sucesso=editado';
        }
    });
}

// 11. VALIDAÇÃO — CADASTRO DE PRODUTO
const formCadastroProduto = document.getElementById('form-cadastro-produto');
if (formCadastroProduto) {
    formCadastroProduto.addEventListener('submit', function (e) {
        e.preventDefault();

        const nome = document.getElementById('produto-nome').value.trim();
        const categoria = document.getElementById('produto-categoria').value;
        const preco = parseFloat(document.getElementById('produto-preco').value);
        const descricao = document.getElementById('produto-descricao').value.trim();

        const okNome = definirErroCampo('produto-nome', 'erro-produto-nome', nome === '');
        const okCategoria = definirErroCampo('produto-categoria', 'erro-produto-categoria', categoria === '');
        const okPreco = definirErroCampo('produto-preco', 'erro-produto-preco', isNaN(preco) || preco <= 0);
        const okDescricao = definirErroCampo('produto-descricao', 'erro-produto-descricao', descricao === '');

        if (okNome && okCategoria && okPreco && okDescricao) {
            window.location.href = 'produtos.html?sucesso=cadastrado';
        }
    });
}

// 12. VALIDAÇÃO — EDIÇÃO DE PRODUTO
const formEditarProduto = document.getElementById('form-editar-produto');
if (formEditarProduto) {
    formEditarProduto.addEventListener('submit', function (e) {
        e.preventDefault();

        const nome = document.getElementById('editar-produto-nome').value.trim();
        const categoria = document.getElementById('editar-produto-categoria').value;
        const preco = parseFloat(document.getElementById('editar-produto-preco').value);
        const descricao = document.getElementById('editar-produto-descricao').value.trim();

        const okNome = definirErroCampo('editar-produto-nome', 'erro-editar-produto-nome', nome === '');
        const okCategoria = definirErroCampo('editar-produto-categoria', 'erro-editar-produto-categoria', categoria === '');
        const okPreco = definirErroCampo('editar-produto-preco', 'erro-editar-produto-preco', isNaN(preco) || preco <= 0);
        const okDescricao = definirErroCampo('editar-produto-descricao', 'erro-editar-produto-descricao', descricao === '');

        if (okNome && okCategoria && okPreco && okDescricao) {
            window.location.href = 'produtos.html?sucesso=editado';
        }
    });
}