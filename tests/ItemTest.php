<?php

namespace Tests;

use App\Item;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ItemTest extends TestCase
{
    private Item $item;

    protected function setUp(): void
    {
        $this->item = new Item();
    }

    public function testNovoItemIniciaComDescricaoVaziaEValorZero(): void
    {
        $this->assertSame('', $this->item->getDescricao());
        $this->assertSame(0.0, $this->item->getValor());
    }

    public function testSetDescricaoAlteraDescricao(): void
    {
        $this->item->setDescricao('Cadeira de plástico');

        $this->assertSame('Cadeira de plástico', $this->item->getDescricao());
    }

    #[DataProvider('valores')]
    public function testSetValorAlteraValor(float $valor): void
    {
        $this->item->setValor($valor);

        $this->assertSame($valor, $this->item->getValor());
    }

    public static function valores(): array
    {
        return [
            'valor alto'     => [100.0],
            'valor pequeno'  => [2.0],
            'valor unitário' => [1.0],
            'com centavos'   => [35.42],
        ];
    }

    #[DataProvider('cenariosDeValidacao')]
    public function testItemValido(string $descricao, float $valor, bool $esperado): void
    {
        $this->item->setDescricao($descricao);
        $this->item->setValor($valor);

        $this->assertSame($esperado, $this->item->itemValido());
    }

    public static function cenariosDeValidacao(): array
    {
        return [
            'item válido'                 => ['Cadeira de plástico', 55.0, true],
            'valor mínimo positivo'       => ['Cadeira de plástico', 0.01, true],
            'descrição vazia'             => ['', 55.0, false],
            'descrição só com espaços'    => ['   ', 55.0, false],
            'valor zero'                  => ['Cadeira de plástico', 0.0, false],
            'valor negativo'              => ['Cadeira de plástico', -1.0, false],
            'descrição e valor inválidos' => ['', 0.0, false],
        ];
    }
}