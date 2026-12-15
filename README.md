# app-carrinho-compra
 
Projeto de estudo de testes automatizados em PHP com **PHPUnit 11**, usando um carrinho de compras simples (`Item`, `CarrinhoCompra` e `Pedido`).
 
## Estrutura do projeto
 
```
app-carrinho-compra/
├── src/
│   ├── CarrinhoCompra.php
│   ├── Item.php
│   └── Pedido.php
├── tests/
│   ├── CarrinhoCompraTest.php
│   ├── ItemTest.php
│   └── PedidoTest.php
├── composer.json
└── phpunit.xml
```
 
> A pasta `tests/` espelha a pasta `src/`: para cada classe `X.php` existe um `XTest.php`.
 
---
 
## 1. Instalação do PHPUnit
 
### Requisitos
 
| Requisito | Versão |
|---|---|
| PHP | 8.2 ou superior (exigido pelo PHPUnit 11) |
| Composer | 2.x |
| Extensões PHP | `dom`, `json`, `libxml`, `mbstring`, `xml`, `xmlwriter` |
 
### Instalar o PHPUnit no projeto
 
O PHPUnit é instalado **por projeto**, como dependência de desenvolvimento (`--dev`):
 
```powershell
composer require --dev "phpunit/phpunit:~11.0"
```
 
> ⚠️ **Atenção ao `^` no Windows:** o comando `composer` roda através do `cmd`, onde o `^` é caractere de escape e é removido. `composer require --dev phpunit/phpunit ^11` vira `11` (versão exata 11.0.0) e pode falhar. Use `~11.0` (equivale a `>=11.0 <12.0`), `11.*` ou `^^11`.
 
### Criar o `phpunit.xml`
 
Na raiz do projeto:
 
```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="vendor/phpunit/phpunit/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true">
    <testsuites>
        <testsuite name="default">
            <directory>tests</directory>
        </testsuite>
    </testsuites>
 
    <source>
        <include>
            <directory>src</directory>
        </include>
    </source>
</phpunit>
```
 
- `<testsuites>`: onde ficam os testes. Por padrão, só arquivos terminados em `Test.php` são executados.
- `<source>`: quais arquivos entram no relatório de cobertura.
 
> Dica: `vendor\bin\phpunit --generate-configuration` cria um `phpunit.xml` interativamente.
 
---
 
## 2. Exemplo de classe de teste
 
### Convenções
 
- A classe de teste tem o nome da classe testada + sufixo **`Test`** (`Item` → `ItemTest`).
- O arquivo tem o mesmo nome da classe (`ItemTest.php`) e termina em `Test.php`.
- A classe estende `PHPUnit\Framework\TestCase`.
- Métodos de teste começam com `test` **ou** usam o atributo `#[Test]`.
- Cada teste segue o padrão **Arrange / Act / Assert** (preparar, executar, verificar).
 
### `tests/ItemTest.php`
 
```php
<?php
 
namespace Tests;
 
use App\Item;
use PHPUnit\Framework\TestCase;
 
final class ItemTest extends TestCase
{
    public function testItemComDescricaoEValorPositivoEValido(): void
    {
        // Arrange
        $item = new Item();
        $item->setDescricao('Cadeira de plástico');
        $item->setValor(55.0);
 
        // Act
        $resultado = $item->itemValido();
 
        // Assert
        $this->assertTrue($resultado);
    }
}
```
 
> Os demais testes do projeto, incluindo exemplos com `setUp()`, data providers e stubs, estão na pasta [`tests/`](tests/).
 
---
 
## 3. Rodando os testes no PowerShell
 
Todos os comandos são executados na **raiz do projeto**.
 
### Rodar todos os testes
 
```powershell
vendor\bin\phpunit
```
 
Saída esperada:
 
```
PHPUnit 11.5.x by Sebastian Bergmann and contributors.
 
Runtime:       PHP 8.2.x
Configuration: C:\...\app-carrinho-compra\phpunit.xml
 
...............                                                   15 / 15 (100%)
 
Time: 00:00.040, Memory: 8.00 MB
 
OK (15 tests, 22 assertions)
```
 
### Comandos úteis
 
```powershell
# Rodar um arquivo de teste específico
vendor\bin\phpunit tests\ItemTest.php
 
# Rodar apenas os testes cujo nome contém o texto informado
vendor\bin\phpunit --filter testItemValido
 
# Rodar um teste de uma classe específica
vendor\bin\phpunit --filter "ItemTest::testItemComDescricaoEValorPositivoEValido"
 
# Saída em formato de documentação (lista legível dos testes)
vendor\bin\phpunit --testdox
 
# Parar no primeiro erro ou falha
vendor\bin\phpunit --stop-on-defect
 
# Mostrar detalhes de avisos de deprecation
vendor\bin\phpunit --display-deprecations
```
 
Exemplo de saída com `--testdox`:
 
```
Item (Tests\Item)
 ✔ Item com descricao e valor positivo e valido
 ...
```
 
### Atalho com script do Composer
 
No `composer.json`:
 
```json
"scripts": {
    "test": "phpunit",
    "test:coverage": "phpunit --coverage-html coverage"
}
```
 
E então:
 
```powershell
composer test
composer test:coverage
```
 
---
 
## 4. Cobertura de código com Xdebug
 
O relatório de cobertura mostra quais linhas do código em `src/` foram executadas pelos testes. Para isso, o PHP precisa de um **driver de cobertura**; aqui usamos o **Xdebug**.
 
### 4.1 Verificar se o Xdebug já está instalado
 
```powershell
php -v
```
 
Se aparecer `with Xdebug v3.x.x`, pule para o item 4.3.
 
### 4.2 Instalar o Xdebug
 
1. Gere as informações do seu PHP:
 
   ```powershell
   php -i > phpinfo.txt
   ```
 
2. Acesse **https://xdebug.org/wizard**, cole **todo** o conteúdo de `phpinfo.txt` e clique em *Analyse my phpinfo() output*. O wizard indica a DLL exata para a sua versão (PHP, TS/NTS, x64, compilador).
3. Baixe a DLL e copie para a pasta `ext` do PHP (ex.: `C:\php\ext\`), renomeando-a para `php_xdebug.dll`.
4. Confira o nome real do arquivo (o Windows esconde extensões e pode gerar `php_xdebug.dll.dll`):
 
   ```powershell
   Get-ChildItem C:\php\ext\*xdebug*
   ```
 
5. No final do `php.ini`, adicione:
 
   ```ini
   [xdebug]
   zend_extension=xdebug
   xdebug.mode=off
   ```
 
   > Com `xdebug.mode=off`, o Xdebug fica carregado mas desligado, sem deixar o PHP mais lento no dia a dia. Ele é ativado só na hora de gerar a cobertura (item 4.3).
 
6. Abra um novo PowerShell e confirme:
 
   ```powershell
   php -v
   ```
 
### 4.3 Gerar o relatório de cobertura
 
Ative o modo de cobertura **apenas para a sessão atual** do PowerShell e rode o PHPUnit:
 
```powershell
$env:XDEBUG_MODE = "coverage"
```
 
**Relatório no terminal:**
 
```powershell
vendor\bin\phpunit --coverage-text
```
 
```
Code Coverage Report:
  Summary:
  Classes: 100.00% (3/3)
  Methods: 100.00% (14/14)
  Lines:   100.00% (32/32)
 
App\CarrinhoCompra
  Methods: 100.00% ( 3/ 3)   Lines: 100.00% (  8/  8)
App\Item
  Methods: 100.00% ( 5/ 5)   Lines: 100.00% (  6/  6)
...
```
 
**Relatório em HTML (mais completo):**
 
```powershell
vendor\bin\phpunit --coverage-html coverage
```
 
Abra o relatório no navegador:
 
```powershell
start coverage\index.html
```
 
No HTML, cada arquivo mostra as linhas em **verde** (executadas pelos testes) e em **vermelho** (não executadas).
 
Para desativar o modo de cobertura na sessão:
 
```powershell
Remove-Item Env:XDEBUG_MODE
```
 
> Adicione `coverage/` ao `.gitignore`.
 
> 💡 **Cobertura não é qualidade.** 100% de cobertura significa que todas as linhas **rodaram**, não que foram **bem verificadas**. Use o relatório para encontrar código não testado (por exemplo, o ramo `else` de um `if`), não como meta absoluta.
 
---
 
## 5. Principais asserções
 
Todas as asserções seguem o padrão `$this->assertXxx($esperado, $atual)`: **primeiro o valor esperado, depois o valor obtido**. Todas aceitam um último parâmetro opcional com uma mensagem personalizada de falha:
 
```php
$this->assertSame(10.0, $item->getValor(), 'O valor do item deveria ser 10.0');
```
 
### 5.1 Igualdade
 
| Asserção | Uso |
|---|---|
| `assertSame($esperado, $atual)` | Compara valor **e tipo** (`===`). Para objetos, verifica se é a **mesma instância**. **É a mais recomendada.** |
| `assertNotSame($esperado, $atual)` | O contrário de `assertSame`. |
| `assertEquals($esperado, $atual)` | Compara apenas o valor (`==`). Para objetos, compara se as propriedades são iguais. |
| `assertNotEquals($esperado, $atual)` | O contrário de `assertEquals`. |
| `assertEqualsWithDelta($esperado, $atual, $delta)` | Compara floats com uma margem de tolerância. |
 
```php
$this->assertSame(2.5, $item->getValor());          // falha se vier "2.5" (string)
$this->assertEquals(2.5, $item->getValor());        // passa mesmo se vier "2.5"
$this->assertEqualsWithDelta(0.3, 0.1 + 0.2, 0.0001); // 0.1 + 0.2 = 0.30000000000000004
```
 
> Prefira `assertSame`: `assertEquals(0, $valor)` passa com `0`, `'0'`, `false` e `null`, o que pode esconder bugs.
 
### 5.2 Booleanos e nulo
 
| Asserção | Uso |
|---|---|
| `assertTrue($valor)` | Verifica se é exatamente `true`. |
| `assertFalse($valor)` | Verifica se é exatamente `false`. |
| `assertNull($valor)` | Verifica se é `null`. |
| `assertNotNull($valor)` | Verifica se não é `null`. |
 
```php
$this->assertTrue($carrinho->validarCarrinho());
$this->assertFalse($pedido->confirmar());
```
 
> Use `assertTrue($x)` em vez de `assertEquals(true, $x)`: o primeiro é estrito, o segundo aceita `1`, `'abc'` etc.
 
### 5.3 Tipos
 
| Asserção | Verifica se o valor é... |
|---|---|
| `assertIsString($valor)` | string |
| `assertIsInt($valor)` | int |
| `assertIsFloat($valor)` | float |
| `assertIsBool($valor)` | bool |
| `assertIsArray($valor)` | array |
| `assertIsObject($valor)` | objeto (de qualquer classe) |
| `assertIsNumeric($valor)` | int, float ou string numérica |
| `assertIsCallable($valor)` | algo que pode ser chamado como função |
| `assertIsIterable($valor)` | array ou `Traversable` |
| `assertInstanceOf(Classe::class, $objeto)` | objeto da classe informada (ou de uma subclasse/interface) |
 
Todas têm a versão negada: `assertIsNotString`, `assertNotInstanceOf` etc.
 
```php
$this->assertInstanceOf(CarrinhoCompra::class, $pedido->getCarrinhoCompra());
```
 
> Se o método já declara o tipo de retorno (ex.: `: string`), `assertIsString` é redundante: o próprio PHP garante o tipo. Nesses casos, prefira `assertSame`, que verifica tipo e valor ao mesmo tempo. Já `assertInstanceOf` continua útil quando o retorno é genérico (`object`, uma interface etc.).
 
### 5.4 Arrays e contagem
 
| Asserção | Uso |
|---|---|
| `assertCount($quantidade, $array)` | Verifica o número de elementos. |
| `assertEmpty($valor)` | Verifica se está vazio (`[]`, `''`, `0`, `null`, `false`). |
| `assertNotEmpty($valor)` | Verifica se não está vazio. |
| `assertContains($elemento, $array)` | Verifica se o array contém o elemento (comparação estrita). |
| `assertNotContains($elemento, $array)` | O contrário de `assertContains`. |
| `assertArrayHasKey($chave, $array)` | Verifica se a chave existe no array. |
| `assertContainsOnlyInstancesOf(Classe::class, $array)` | Verifica se todos os elementos são da classe informada. |
 
```php
$this->assertSame([], $carrinho->getItens());           // array exatamente vazio
$this->assertCount(2, $carrinho->getItens());
$this->assertContains($item, $carrinho->getItens());
$this->assertContainsOnlyInstancesOf(Item::class, $carrinho->getItens());
```
 
> Para verificar um array vazio, `assertSame([], $x)` é o mais preciso: `assertEmpty` também passaria se o método retornasse `null` por engano.
 
### 5.5 Strings
 
| Asserção | Uso |
|---|---|
| `assertStringContainsString($trecho, $texto)` | O texto contém o trecho. |
| `assertStringStartsWith($prefixo, $texto)` | O texto começa com o prefixo. |
| `assertStringEndsWith($sufixo, $texto)` | O texto termina com o sufixo. |
| `assertMatchesRegularExpression($regex, $texto)` | O texto casa com a expressão regular. |
 
```php
$this->assertStringContainsString('Cadeira', $item->getDescricao());
$this->assertMatchesRegularExpression('/^\d{5}-\d{3}$/', $cep);
```
 
### 5.6 Comparações numéricas
 
| Asserção | Verifica se `$atual` é... |
|---|---|
| `assertGreaterThan($limite, $atual)` | maior que `$limite` |
| `assertGreaterThanOrEqual($limite, $atual)` | maior ou igual a `$limite` |
| `assertLessThan($limite, $atual)` | menor que `$limite` |
| `assertLessThanOrEqual($limite, $atual)` | menor ou igual a `$limite` |
 
```php
$this->assertGreaterThan(0, $item->getValor());
```
 
### 5.7 Exceções
 
Exceções não são verificadas com `assert`, e sim com `expectException`, **chamado antes** do código que deve lançar a exceção:
 
| Método | Uso |
|---|---|
| `expectException(Classe::class)` | Espera que uma exceção da classe informada seja lançada. |
| `expectExceptionMessage($mensagem)` | Espera que a mensagem contenha o texto informado. |
| `expectExceptionCode($codigo)` | Espera um código específico. |
 
```php
public function testValorNegativoLancaExcecao(): void
{
    $this->expectException(\InvalidArgumentException::class);
    $this->expectExceptionMessage('O valor deve ser positivo');
 
    $item = new Item();
    $item->setValor(-10); // a partir daqui, a exceção é esperada
}
```
 
> O teste **falha** se a exceção não for lançada. Qualquer código depois da linha que lança a exceção não é executado.
 
---
 
## Referências
 
- Documentação oficial do PHPUnit 11: https://docs.phpunit.de/en/11.5/
- Lista completa de asserções: https://docs.phpunit.de/en/11.5/assertions.html
- Xdebug: https://xdebug.org/docs/install
- Composer: https://getcomposer.org/doc/
 