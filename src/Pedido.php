<?php

namespace App;

use App\CarrinhoCompra;

class Pedido{

    private string $status;
    private object $carrinhoCompra;
    private float $valorPedido;

    public function __construct(?CarrinhoCompra $carrinhoCompra = null)
    {
        $this->status = 'aberto';
        $this->carrinhoCompra = $carrinhoCompra ?? new CarrinhoCompra();
        $this->valorPedido = 0;
    }

    public function getCarrinhoCompra(): object
    {
        return $this->carrinhoCompra;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getValorPedido(): float
    {
        return $this->valorPedido;
    }


    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function confirmar(): bool
    {
        if($this->carrinhoCompra->validarCarrinho() == true){
            $this->setStatus('confirmado');
            return true;
        }

        return false;
    }
}