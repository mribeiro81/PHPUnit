<?php

namespace App;
use App\Item;

class CarrinhoCompra{

    private array $itens;

    public function __construct()
    {
        $this->itens = [];
    }

    public function getItens(): array
    {
        return $this->itens;
    }

    public function adicionarItem(Item $item): bool
{
        if (!$item->itemValido()) {
            return false;
        }

        $this->itens[] = $item;
        return true;
    }

    public function validarCarrinho(): bool
    {
        return count($this->itens) > 0;
    }
}