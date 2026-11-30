const produtos = {

    flores: [

        {
            id: 'n1',

            nome: 'Lírio Rosa',

            preco: 50.00,

            img: 'imgs/flores/n1.jpg',

            desc: 'Lírio delicado e elegante.'
        },

        {
            id: 'n2',

            nome: 'Lírio Roxo',

            preco: 50.00,

            img: 'imgs/flores/n2.jpg',

            desc: 'Lírio roxo sofisticado.'
        },

        {
            id: 'n3',

            nome: 'Lírio Branco',

            preco: 50.00,

            img: 'imgs/flores/n3.jpg',

            desc: 'Lírio branco clássico.'
        },

         {
            id: 'n4',

            nome: 'Lírio do Vale',

            preco: 55.00,

            img: 'imgs/flores/n4.jpeg',

            desc: 'Lírio do Vale, venenoso!!!'
        },

         {
            id: 'n6',

            nome: 'Lírio vermelho',

            preco: 60.00,

            img: 'imgs/flores/n6.jpeg',

            desc: 'Lírio vermelho.'
        },

         {
            id: 'n5',

            nome: 'Lírio copo de leite',

            preco: 50.00,

            img: 'imgs/flores/n5.jpeg',

            desc: 'Lírio copo de leite branco.'
        }
    ]
};


function criarCard(produto) {

    const params = new URLSearchParams({

        id: produto.id,

        nome: produto.nome,

        preco: produto.preco,

        img: produto.img,

        desc: produto.desc
    });


    const card = document.createElement('a');

    card.className = 'card';

    card.href = 'produto.html?' + params.toString();


    card.innerHTML = `

        <img src="${produto.img}" alt="${produto.nome}">

        <div class="card-info">

            <h3>${produto.nome}</h3>

            <div class="preco">
                R$ ${produto.preco.toFixed(2).replace('.', ',')}
            </div>

        </div>

    `;

    return card;
}


function renderizarCategoria(containerId, itens) {

    const container = document.getElementById(containerId);

    if (!container) return;

    itens.forEach(item => {

        container.appendChild(criarCard(item));

    });
}


function atualizarContadorCarrinho() {

    const contador = document.getElementById('cart-count');

    if (contador && typeof CarrinhoStore !== 'undefined') {

        contador.textContent = CarrinhoStore.totalItens();
    }
}


document.addEventListener('DOMContentLoaded', () => {

    renderizarCategoria(
        'lista-flores',
        produtos.flores
    );

    atualizarContadorCarrinho();

});