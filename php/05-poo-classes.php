<?php
/**
 * AULA 5: PROGRAMAÇÃO ORIENTADA A OBJETOS - PARTE 1
 * 
 * Classes, objetos, propriedades e métodos
 */

// ============ CLASSE BÁSICA ============

class Pessoa {
    // Propriedades (atributos)
    public $nome;
    public $idade;
    public $email;
    
    // Construtor - executado ao criar objeto
    public function __construct($nome, $idade, $email) {
        $this->nome = $nome;
        $this->idade = $idade;
        $this->email = $email;
        echo "✅ Pessoa criada: $nome\n";
    }
    
    // Métodos
    public function apresentar() {
        return "Olá! Meu nome é {$this->nome}, tenho {$this->idade} anos.";
    }
    
    public function fazerAniversario() {
        $this->idade++;
        return "🎉 {$this->nome} agora tem {$this->idade} anos!";
    }
    
    public function getEmail() {
        return $this->email;
    }
    
    // Destrutor - executado ao destruir objeto
    public function __destruct() {
        echo "🗑️ Objeto {$this->nome} destruído\n";
    }
}

// ============ CRIANDO OBJETOS ============

echo "=== CRIANDO OBJETOS ===\n";
$pessoa1 = new Pessoa("João", 25, "joao@email.com");
$pessoa2 = new Pessoa("Maria", 30, "maria@email.com");

echo $pessoa1->apresentar() . "\n";
echo $pessoa2->apresentar() . "\n";

// Modificando propriedades
$pessoa1->nome = "João Silva";
echo "\nApós modificar: " . $pessoa1->apresentar() . "\n";

echo $pessoa1->fazerAniversario() . "\n";
echo $pessoa2->fazerAniversario() . "\n";

// ============ MODIFICADORES DE ACESSO ============

class Produto {
    // Público - acessível de qualquer lugar
    public $nome;
    
    // Privado - acessível apenas dentro da classe
    private $preco;
    
    // Protegido - acessível na classe e subclasses
    protected $codigo;
    
    public function __construct($nome, $preco, $codigo) {
        $this->nome = $nome;
        $this->preco = $preco;
        $this->codigo = $codigo;
    }
    
    // Getters e Setters
    public function getPreco() {
        return $this->preco;
    }
    
    public function setPreco($preco) {
        if ($preco < 0) {
            throw new Exception("Preço não pode ser negativo");
        }
        $this->preco = $preco;
    }
    
    public function getCodigo() {
        return $this->codigo;
    }
    
    public function getInfo() {
        return "Produto: {$this->nome} | Código: {$this->codigo} | Preço: R$ " . number_format($this->preco, 2, ',', '.');
    }
}

echo "\n=== MODIFICADORES DE ACESSO ===\n";
$produto = new Produto("Notebook", 3500.00, "NB-001");

// Acessando público
echo "Nome: " . $produto->nome . "\n";

// Acessando privado (ERRO - não funciona)
// echo $produto->preco; // Gera erro

// Usando getter
echo "Preço via getter: R$ " . number_format($produto->getPreco(), 2, ',', '.') . "\n";

// Modificando via setter
$produto->setPreco(3200.00);
echo "Novo preço: R$ " . number_format($produto->getPreco(), 2, ',', '.') . "\n";

echo $produto->getInfo() . "\n";

// ============ MÉTODOS ESTÁTICOS ============

class Calculadora {
    // Método estático - pode ser chamado sem instanciar
    public static function somar($a, $b) {
        return $a + $b;
    }
    
    public static function subtrair($a, $b) {
        return $a - $b;
    }
    
    public static function multiplicar($a, $b) {
        return $a * $b;
    }
    
    public static function dividir($a, $b) {
        if ($b == 0) {
            throw new Exception("Divisão por zero");
        }
        return $a / $b;
    }
    
    // Propriedade estática
    private static $versao = "1.0";
    
    public static function getVersao() {
        return self::$versao;
    }
}

echo "\n=== MÉTODOS ESTÁTICOS ===\n";
echo "Soma: " . Calculadora::somar(10, 5) . "\n";
echo "Subtração: " . Calculadora::subtrair(10, 5) . "\n";
echo "Multiplicação: " . Calculadora::multiplicar(10, 5) . "\n";
echo "Divisão: " . Calculadora::dividir(10, 5) . "\n";
echo "Versão: " . Calculadora::getVersao() . "\n";

// ============ MÉGICA MÉTODOS (PHP Magic Methods) ============

class Usuario {
    private $dados = [];
    
    // __get - chamado quando tenta acessar propriedade inexistente
    public function __get($nome) {
        echo "🔍 Tentando acessar: $nome\n";
        return $this->dados[$nome] ?? null;
    }
    
    // __set - chamado quando tenta definir propriedade inexistente
    public function __set($nome, $valor) {
        echo "✏️ Definindo: $nome = $valor\n";
        $this->dados[$nome] = $valor;
    }
    
    // __toString - chamado quando objeto é convertido para string
    public function __toString() {
        return "Usuário: " . ($this->dados['nome'] ?? 'Anônimo');
    }
    
    // __call - chamado quando método inexistente é chamado
    public function __call($metodo, $args) {
        echo "❌ Método '$metodo' não existe. Argumentos: " . implode(', ', $args) . "\n";
        return null;
    }
}

echo "\n=== MÉTODOS MÁGICOS ===\n";
$usuario = new Usuario();
$usuario->nome = "Carlos";
$usuario->idade = 28;
echo "Nome: " . $usuario->nome . "\n";
echo "Idade: " . $usuario->idade . "\n";
echo $usuario . "\n"; // __toString
$usuario->metodoInexistente("teste", 123);

// ============ EXEMPLO PRÁTICO - SISTEMA DE PEDIDOS ============

class Pedido {
    private $itens = [];
    private $status = "aberto";
    
    public function adicionarItem($nome, $quantidade, $preco) {
        $this->itens[] = [
            'nome' => $nome,
            'quantidade' => $quantidade,
            'preco' => $preco
        ];
    }
    
    public function calcularTotal() {
        $total = 0;
        foreach ($this->itens as $item) {
            $total += $item['quantidade'] * $item['preco'];
        }
        return $total;
    }
    
    public function getStatus() {
        return $this->status;
    }
    
    public function finalizar() {
        if (count($this->itens) == 0) {
            throw new Exception("Pedido vazio não pode ser finalizado");
        }
        $this->status = "finalizado";
        return true;
    }
    
    public function getResumo() {
        $resumo = "PEDIDO - Status: {$this->status}\n";
        $resumo .= "Itens:\n";
        foreach ($this->itens as $index => $item) {
            $resumo .= "  " . ($index + 1) . ". {$item['nome']} x{$item['quantidade']} = R$ " . 
                       number_format($item['quantidade'] * $item['preco'], 2, ',', '.') . "\n";
        }
        $resumo .= "Total: R$ " . number_format($this->calcularTotal(), 2, ',', '.');
        return $resumo;
    }
}

echo "\n=== SISTEMA DE PEDIDOS ===\n";
$pedido = new Pedido();
$pedido->adicionarItem("Camiseta", 2, 49.90);
$pedido->adicionarItem("Calça Jeans", 1, 129.90);
$pedido->adicionarItem("Tênis", 1, 199.90);

echo $pedido->getResumo() . "\n";
echo "Status: " . $pedido->getStatus() . "\n";

try {
    $pedido->finalizar();
    echo "✅ Pedido finalizado com sucesso!\n";
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}

// ============ EXERCÍCIOS ============
// 1. Crie uma classe Carro com propriedades e métodos
// 2. Crie uma classe ContaBancaria com saldo, depósito e saque
// 3. Crie uma classe Aluno com notas e calcula média
// 4. Implemente validações nos setters
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aula 5 - PHP POO</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f0f0f0; }
        .box { background: white; padding: 20px; margin: 10px 0; border-radius: 5px; }
        .pedido { background: #e8f4f8; padding: 15px; border-radius: 5px; }
        .item-pedido { padding: 5px; margin: 2px 0; border-bottom: 1px solid #ddd; }
        .total { font-weight: bold; font-size: 1.2em; margin-top: 10px; }
        .status { display: inline-block; padding: 5px 10px; border-radius: 3px; }
        .aberto { background: #fff3cd; }
        .finalizado { background: #d4edda; }
    </style>
</head>
<body>
    <div class="box">
        <h2>🛒 Detalhes do Pedido</h2>
        
        <div class="pedido">
            <h3>Status: <span class="status <?= $pedido->getStatus() ?>"><?= strtoupper($pedido->getStatus()) ?></span></h3>
            
            <?php 
            // Criando um pedido de exemplo para exibir no HTML
            $pedidoExemplo = new Pedido();
            $pedidoExemplo->adicionarItem("Notebook", 1, 3500.00);
            $pedidoExemplo->adicionarItem("Mouse", 2, 89.90);
            $pedidoExemplo->adicionarItem("Teclado", 1, 199.90);
            ?>
            
            <?php foreach ($pedidoExemplo->getItens() as $index => $item): ?>
            <div class="item-pedido">
                <?= $index + 1 ?>. <?= $item['nome'] ?> x<?= $item['quantidade'] ?> = 
                <strong>R$ <?= number_format($item['quantidade'] * $item['preco'], 2, ',', '.') ?></strong>
            </div>
            <?php endforeach; ?>
            
            <div class="total">
                Total: R$ <?= number_format($pedidoExemplo->calcularTotal(), 2, ',', '.') ?>
            </div>
        </div>
    </div>
</body>
</html>

<?php
// Método auxiliar para o HTML
class Pedido {
    // ... (mesmo código anterior)
    public function getItens() {
        return $this->itens;
    }
}
?>