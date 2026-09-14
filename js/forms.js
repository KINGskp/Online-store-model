function toggleSenha(event) {
    const button = event.currentTarget;
    const inputId = button.getAttribute('data-target');
    const input = document.getElementById(inputId);
    if (!input) return;

    if (input.type === 'password') {
        input.type = 'text';
        button.textContent = 'Ocultar';
    } else {
        input.type = 'password';
        button.textContent = 'Mostrar';
    }
}

async function buscarCEP() {
    const cepField = document.getElementById('cep');
    const enderecoField = document.getElementById('endereco');
    const bairroField = document.getElementById('bairro');
    const cidadeField = document.getElementById('cidade');
    const estadoField = document.getElementById('estado');

    const cep = cepField?.value.replace(/\D/g, '');
    if (!cep || cep.length !== 8) {
        alert('Digite um CEP válido com 8 números.');
        return;
    }

    try {
        const response = await fetch(`https://viacep.com.br/ws/${cep}/json/`);
        const data = await response.json();
        if (data.erro) {
            alert('CEP não encontrado.');
            return;
        }

        enderecoField.value = data.logradouro || '';
        bairroField.value = data.bairro || '';
        cidadeField.value = data.localidade || '';
        estadoField.value = data.uf || '';
    } catch (error) {
        alert('Erro ao buscar CEP. Tente novamente.');
    }
}

function carregarMensagemStatus() {
    const params = new URLSearchParams(window.location.search);
    const mensagem = document.getElementById('mensagem-status');
    if (!mensagem) return;

    if (params.get('cadastro') === '1') {
        mensagem.textContent = 'Cadastro concluído! Faça login para continuar.';
        mensagem.classList.add('mensagem-sucesso');
        return;
    }

    if (params.get('erro') === '1') {
        mensagem.textContent = 'E-mail ou senha incorretos. Tente novamente.';
        mensagem.classList.add('mensagem-erro');
        return;
    }

    if (params.get('erro') === '2') {
        mensagem.textContent = 'Este e-mail já está em uso. Use outro e-mail.';
        mensagem.classList.add('mensagem-erro');
        return;
    }
}

function preencherReturnUrl() {
    const params = new URLSearchParams(window.location.search);
    const returnUrl = params.get('returnUrl');
    const input = document.getElementById('returnUrl');
    if (returnUrl && input) {
        input.value = returnUrl;
    }
}

function inicializarForms() {
    document.querySelectorAll('[data-toggle-senha]').forEach(button => {
        button.addEventListener('click', toggleSenha);
    });

    const cepButton = document.getElementById('buscar-cep');
    if (cepButton) {
        cepButton.addEventListener('click', buscarCEP);
    }

    preencherReturnUrl();
    carregarMensagemStatus();
}

document.addEventListener('DOMContentLoaded', inicializarForms);
