async function carregarUsuario() {

    try {

        const response = await fetch('php/sessao.php');
        const dados = await response.json();

        console.log(dados);

        const conta = document.getElementById('link-conta');

        if (conta) {

            if (dados.logado) {
                conta.href = 'conta.html';
            } else {
                conta.href = 'login.html';
            }

        }

        if (dados.logado) {

            const nome = document.getElementById('nome');
            const email = document.getElementById('email');
            const cpf = document.getElementById('cpf');
            const cep = document.getElementById('cep');
            const endereco = document.getElementById('endereco');
            const bairro = document.getElementById('bairro');
            const cidade = document.getElementById('cidade');
            const estado = document.getElementById('estado');

            if (nome) {
                nome.textContent = dados.nome || '';
            }

            if (email) {
                email.textContent = dados.email || '';
            }

            if (cpf) {
                cpf.textContent = dados.cpf || '';
            }

            if (cep) {
                cep.textContent = dados.cep || '';
            }

            if (endereco) {
                endereco.textContent = dados.endereco || '';
            }

            if (bairro) {
                bairro.textContent = dados.bairro || '';
            }

            if (cidade) {
                cidade.textContent = dados.cidade || '';
            }

            if (estado) {
                estado.textContent = dados.estado || '';
            }

        }

    } catch (erro) {

        console.error('Erro ao carregar usuário:', erro);

    }
}

document.addEventListener(
    'DOMContentLoaded',
    carregarUsuario
);