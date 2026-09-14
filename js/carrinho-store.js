
const CarrinhoStore = (() => {
    const KEY = 'K.H';

    function listar() {
        return JSON.parse(sessionStorage.getItem(KEY) || '[]');
    }

    function salvar(itens) {
        sessionStorage.setItem(KEY, JSON.stringify(itens));
    }

    function adicionar(produto) {
        const itens = listar();
        const idx = itens.findIndex(i => i.id === produto.id);
        if (idx >= 0) {
            itens[idx].qtd += produto.qtd || 1;
        } else {
            itens.push({ ...produto, qtd: produto.qtd || 1 });
        }
        salvar(itens);
    }

    function remover(id) {
        salvar(listar().filter(i => i.id !== id));
    }

    function alterarQtd(id, delta) {
        const itens = listar().map(i => {
            if (i.id === id) {
                return { ...i, qtd: Math.max(1, i.qtd + delta) };
            }
            return i;
        });
        salvar(itens);
    }

    function limpar() {
        sessionStorage.removeItem(KEY);
    }

    function totalItens() {
        return listar().reduce((s, i) => s + i.qtd, 0);
    }

    return { listar, adicionar, remover, alterarQtd, limpar, totalItens };
})();
