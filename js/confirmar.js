
function formatarReal(valor) {

    return 'R$ ' + Number(valor).toFixed(2).replace('.', ',');

}

function montarItens(itens) {

    if (!itens || itens.length === 0) {
        return '<p>Carrinho vazio.</p>';
    }

    const subtotal = itens.reduce((soma, item) => {
        return soma + (item.preco * item.qtd);
    }, 0);

    const frete = subtotal >= 150 ? 0 : 15;

    const itensHtml = itens.map(item => {

        return `
            <div class="item-resumo">

                <img src="${item.img}" alt="${item.nome}">

                <div>

                    <p>
                        <strong>${item.nome}</strong>
                    </p>

                    <p>
                        Qtd: ${item.qtd} × ${formatarReal(item.preco)}
                    </p>

                </div>

                <p class="item-subtotal">
                    ${formatarReal(item.preco * item.qtd)}
                </p>

            </div>
        `;

    }).join('');

    return itensHtml + `

        <div class="item-resumo frete">

            <span>Frete</span>

            <span>
                ${frete === 0 ? '🎉 Grátis' : formatarReal(frete)}
            </span>

        </div>

    `;
}

async function carregarConfirmacao() {

    const dadosUsuario = document.getElementById('dados-usuario');

    const itensPedido = document.getElementById('itens-pedido');

    const totalPedido = document.getElementById('total-pedido');

    const itens = CarrinhoStore.listar();

    // carrinho vazio
    if (!itens || itens.length === 0) {

        window.location.href = 'index.html';

        return;

    }

    try {

        const response = await fetch('php/sessao.php');

        const dados = await response.json();

        // verifica login
        if (!dados.logado) {

            const loginUrl = new URL(
                'login.html',
                window.location.href
            );

            // TROQUEI AQUI
            loginUrl.searchParams.set(
                'returnUrl',
                'finalizar-compra.php'
            );

            window.location.href =
                loginUrl.toString();

            return;

        }

        // dados usuário
        if (dadosUsuario) {

            dadosUsuario.innerHTML = `
                <p>
                    <strong>Nome:</strong>
                    ${dados.nome || 'Não informado'}
                </p>

                <p>
                    <strong>E-mail:</strong>
                    ${dados.email}
                </p>
            `;

        }

    } catch (erro) {

        console.error(erro);

        window.location.href = 'login.html';

        return;

    }

    // mostra itens
    if (itensPedido) {

        itensPedido.innerHTML =
            montarItens(itens);

    }

    // subtotal
    const subtotal = itens.reduce((soma, item) => {
        return soma + (item.preco * item.qtd);
    }, 0);

    const frete = subtotal >= 150 ? 0 : 15;

    const total = subtotal + frete;

    // mostra total
    if (totalPedido) {

        totalPedido.textContent =
            formatarReal(total);

    }

}

async function confirmarCompra() {

    const pagamento = 'pix';

    const itens = CarrinhoStore.listar();

    // carrinho vazio
    if (!itens || itens.length === 0) {

        alert('Carrinho vazio.');

        return;

    }

    const subtotal = itens.reduce((soma, item) => {
        return soma + (item.preco * item.qtd);
    }, 0);

    const frete = subtotal >= 150 ? 0 : 15;

    const dadosVenda = {

        itens: itens.map(item => ({

            nome: item.nome,

            quantidade: item.qtd,

            preco: item.preco,

            subtotal: item.preco * item.qtd

        })),

        total: subtotal + frete,

        pagamento: pagamento

    };

    try {

        const resposta = await fetch(
            'php/salvar_venda.php',
            {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json'
                },

                body: JSON.stringify(dadosVenda)

            }
        );

        const resultado =
            await resposta.json();

        // erro
        if (!resultado.sucesso) {

            alert(
                'Erro ao registrar venda: ' +
                (resultado.erro || 'Erro desconhecido')
            );

            return;

        }

        // limpa carrinho
        CarrinhoStore.limpar();

        // número venda
        const numeroVenda =
            document.getElementById(
                'numero-venda'
            );

        if (numeroVenda) {

            numeroVenda.textContent =
                resultado.numero_venda;

        }

        // modal sucesso
        const modal =
            document.getElementById(
                'modal-sucesso'
            );

        if (modal) {

            modal.classList.remove(
                'hidden'
            );

        }

    } catch (erro) {

        console.error(erro);

        alert(
            'Erro de conexão. Tente novamente.'
        );

    }

}

function inicializarConfirmacao() {

    const btnConfirmar =
        document.getElementById(
            'btn-confirmar'
        );

    if (btnConfirmar) {

        btnConfirmar.addEventListener(
            'click',
            confirmarCompra
        );

    }

    carregarConfirmacao();

}

document.addEventListener(
    'DOMContentLoaded',
    inicializarConfirmacao
);