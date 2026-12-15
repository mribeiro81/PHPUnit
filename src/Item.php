<?php

namespace App;

class Item{

    private string $descricao;
    private float $valor;

    public function __construct()
    {
        $this->descricao = '';
        $this->valor = 0;
    }

    public function getDescricao(): string
    {
        return $this->descricao;
    }

    public function getValor(): float
    {
        return $this->valor;
    }

    public function setDescricao(string $descricao): void
    {
        $this->descricao = $descricao;
    }

    public function setValor(float $valor): void
    {
        $this->valor = $valor;
    }

    public function itemValido()
    {
        return trim($this->descricao) !== '' && $this->valor > 0;
    }
}