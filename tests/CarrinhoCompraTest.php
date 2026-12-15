<?php

namespace Tests;

use App\CarrinhoCompra;
use App\Item;
use PHPUnit\Framework\TestCase;

final class CarrinhoCompraTest extends TestCase
{
    private CarrinhoCompra $carrinho;

    protected function setUp(): void
    {
        $this->carrinho = new CarrinhoCompra();
    }

    private function criarItemValido(string $descricao = 'Coca Cola', float $valor = 10.00): Item
    {
        $item = new Item();
        $item->setDescricao($descricao);
        $item->setValor($valor);

        return $item;
    }

    public function testNovoCarrinhoNaoTemItens(): void
    {
        $this->assertSame([], $this->carrinho->getItens());
    }

    public function testAdicionarItemValidoColocaOItemNoCarrinho(): void
    {
        $item = $this->criarItemValido();

        $resultado = $this->carrinho->adicionarItem($item);

        $this->assertTrue($resultado);
        $this->assertSame([$item], $this->carrinho->getItens());
    }

    public function testAdicionarVariosItensMantemTodosNaOrdem(): void
    {
        $coca = $this->criarItemValido('Coca Cola', 10.00);
        $smartphone = $this->criarItemValido('Smartphone', 2_000.00);

        $this->carrinho->adicionarItem($coca);
        $this->carrinho->adicionarItem($smartphone);

        $this->assertSame([$coca, $smartphone], $this->carrinho->getItens());
    }

    public function testAdicionarItemInvalidoNaoColocaNoCarrinho(): void
    {
        $itemInvalido = new Item(); // sem descrição e valor 0

        $resultado = $this->carrinho->adicionarItem($itemInvalido);

        $this->assertFalse($resultado);
        $this->assertSame([], $this->carrinho->getItens());
    }

    public function testCarrinhoVazioNaoEValido(): void
    {
        $this->assertFalse($this->carrinho->validarCarrinho());
    }

    public function testCarrinhoComItemEValido(): void
    {
        $this->carrinho->adicionarItem($this->criarItemValido());

        $this->assertTrue($this->carrinho->validarCarrinho());
    }
}