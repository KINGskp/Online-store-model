const params = new URLSearchParams(window.location.search);

const produto = {

    id: params.get('id') || 'l1',

    nome: params.get('nome') || 'Lírio Rosa',

    preco: parseFloat(params.get('preco')) || 50.00,

    img: params.get('img') || 'imgs/flores/n1.jpg',

    desc: params.get('desc') ||
        'Lírio delicado com acabamento elegante, perfeito para decoração e presente.'

};

function atualizarPagina() {

    const img = document.getElementById('prod-img');

    const nome = document.getElementById('prod-nome');

    const desc = document.getElementById('prod-desc');

    const preco = document.getElementById('prod-preco');

    const parcelado = document.getElementById('prod-parcelado');

    const cartCount = document.getElementById('cart-count');

    if (img) {

        img.src = produto.img;

        img.alt = produto.nome;
    }


    if (nome) {

        nome.textContent = produto.nome;
    }


    if (desc) {

        desc.textContent = produto.desc;
    }


    if (preco) {

        preco.textContent =
            'R$ ' + produto.preco
                .toFixed(2)
                .replace('.', ',');
    }


    if (parcelado) {

        const parcela = (produto.preco / 5)
            .toFixed(2)
            .replace('.', ',');

        parcelado.textContent =
            'ou 5x de R$ ' + parcela + ' sem juros';
    }


    if (
        cartCount &&
        typeof CarrinhoStore !== 'undefined'
    ) {

        cartCount.textContent =
            CarrinhoStore.totalItens();
    }


    document.title =
        produto.nome + ' - K.H Flores';
}


function alterarQtd(valor) {

    const input = document.getElementById('qtd');

    if (!input) return;


    let qtd = parseInt(input.value) || 1;

    qtd += valor;


    if (qtd < 1) {

        qtd = 1;
    }

    if (qtd > 99) {

        qtd = 99;
    }


    input.value = qtd;
}


function showToast(msg) {

    const toast = document.getElementById('toast');

    if (!toast) return;


    toast.textContent = msg;

    toast.classList.add('show');


    setTimeout(() => {

        toast.classList.remove('show');

    }, 2500);
}


function adicionarCarrinho() {

    const qtd = parseInt(
        document.getElementById('qtd')?.value || 1
    );


    const item = {

        ...produto,

        qtd: qtd
    };


    if (typeof CarrinhoStore !== 'undefined') {

        CarrinhoStore.adicionar(item);
    }


    const cartCount =
        document.getElementById('cart-count');


    if (
        cartCount &&
        typeof CarrinhoStore !== 'undefined'
    ) {

        cartCount.textContent =
            CarrinhoStore.totalItens();
    }


    showToast(
        '💖 ' + produto.nome +
        ' adicionado ao carrinho!'
    );
}


function comprarAgora() {

    adicionarCarrinho();

    window.location.href = 'carrinho.html';
}


function inicializarProduto() {

    atualizarPagina();


    document
        .getElementById('btn-qtd-menos')
        ?.addEventListener(
            'click',
            () => alterarQtd(-1)
        );


    document
        .getElementById('btn-qtd-mais')
        ?.addEventListener(
            'click',
            () => alterarQtd(1)
        );


    document
        .getElementById('btn-adicionar')
        ?.addEventListener(
            'click',
            adicionarCarrinho
        );


    document
        .getElementById('btn-comprar')
        ?.addEventListener(
            'click',
            comprarAgora
        );
}


document.addEventListener(
    'DOMContentLoaded',
    inicializarProduto
);