<?php

namespace Tests;

use App\CarrinhoCompra;
use App\Item;
use App\Pedido;
use PHPUnit\Framework\TestCase;

final class PedidoTest extends TestCase
{
    private Pedido $pedido;

    protected function setUp(): void
    {
        $this->pedido = new Pedido();
    }

    public function testNovoPedidoIniciaComStatusAberto(): void
    {
        $this->assertSame('aberto', $this->pedido->getStatus());
    }

    public function testNovoPedidoIniciaComValorZero(): void
    {
        $this->assertSame(0.0, $this->pedido->getValorPedido());
    }

    public function testNovoPedidoPossuiCarrinhoDeCompra(): void
    {
        $this->assertInstanceOf(CarrinhoCompra::class, $this->pedido->getCarrinhoCompra());
    }

    public function testSetStatusAlteraOStatus(): void
    {
        $this->pedido->setStatus('confirmado');

        $this->assertSame('confirmado', $this->pedido->getStatus());
    }

    public function testConfirmarComCarrinhoVazioRetornaFalseEMantemStatus(): void
    {
        $resultado = $this->pedido->confirmar();

        $this->assertFalse($resultado);
        $this->assertSame('aberto', $this->pedido->getStatus());
    }

    public function testConfirmarComCarrinhoValidoRetornaTrueEConfirmaPedido(): void
    {
        $item = new Item();
        $item->setDescricao('Tênis');
        $item->setValor(250.60);
        $this->pedido->getCarrinhoCompra()->adicionarItem($item);
    
        $this->assertTrue($this->pedido->confirmar());
        $this->assertSame('confirmado', $this->pedido->getStatus());
    }

    public function testConfirmarComCarrinhoValidoConfirmaPedido(): void
    {
        $carrinho = $this->createStub(CarrinhoCompra::class);
        $carrinho->method('validarCarrinho')->willReturn(true);

        $pedido = new Pedido($carrinho);

        $this->assertTrue($pedido->confirmar());
        $this->assertSame('confirmado', $pedido->getStatus());
    }
}