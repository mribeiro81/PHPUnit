<?php

require_once './vendor/autoload.php';

use App\CarrinhoCompra;
use App\item;
use App\Pedido;
use App\EmailService;

echo '<h3>Com Single Responsibility Principle</h3>';

$pedido = new Pedido();

$item1 = new Item();
$item1->setDescricao('Porta Copo');
$item1->setValor(4.55);

$item2 = new Item();
$item2->setDescricao('Lâmpada');
$item2->setValor(8.32);
//------------------------------------------

echo '<h4>Pedido iniciado</h4>';
echo '<pre>';
print_r($pedido);

//------------------------------------------

$pedido->getCarrinhoCompra()->adicionarItem($item1);
$pedido->getCarrinhoCompra()->adicionarItem($item2);

//------------------------------------------

echo '<h4>Pedido com itens</h4>';
echo '<pre>';
print_r($pedido);

//------------------------------------------

echo '<h4>Itens do carrinho</h4>';
echo '<pre>';
print_r($pedido->getCarrinhoCompra()->getItens());


//------------------------------------------

echo '<h4>Valor do pedido</h4>';
echo '<pre>';
$total = 0;
foreach($pedido->getCarrinhoCompra()->getItens() as $chave => $item)
{
    $total+= $item->getValor();

}

echo $total;

//------------------------------------------

echo '<h4>Carrinho está válido?</h4>';
echo $pedido->getCarrinhoCompra()->validarCarrinho() ? 'Sim' : 'Não';

//------------------------------------------

echo '<h4>Status do pedido</h4>';
echo $pedido->getStatus();

//------------------------------------------

echo '<h4>Confirmar pedido</h4>';
echo $pedido->confirmar();
