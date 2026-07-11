<?php
/**
 * AULA 6: PROGRAMAÇÃO ORIENTADA A OBJETOS - PARTE 2
 * 
 * Herança, abstração, interfaces e polimorfismo
 */

// ============ CLASSE BASE (Pai) ============

abstract class Animal {
    protected $nome;
    protected $idade;
    
    public function __construct($nome, $idade) {
        $this->nome = $nome;
        $this->idade = $idade;
    }
    
    // Método abstrato - deve ser implementado pelas filhas
    abstract public function fazerSom();
    
    // Método concreto - pode ser usado pelas filhas
    public function apresentar() {
        return "Eu sou {$this->nome}, tenho {$this->idade} anos.";
    }
    
    public function getNome() {
        return $this->nome;
    }
}

// ============ CLASSE FILHA ============

class Cachorro extends Animal {
    private $raca;
    
    public function __construct($nome, $idade, $raca) {
        parent::__construct($nome, $idade); // Chama construtor pai
        $this->raca = $raca;
    }
    
    // Implementando método abstrato
    public function fazerSom() {
        return "🐕 Au au!";
    }
    
    // Método específico
    public function correr() {
        return "🏃 {$this->nome} está correndo!";
    }
    
    public function getRaca() {
        return $this->raca;
    }
}

class Gato extends Animal {
    private $cor;
    
    public function __construct($nome, $idade, $cor) {
        parent::__construct($nome, $idade);
        $this->cor = $cor;
    }
    
    public function fazerSom() {
        return "🐱 Miau!";
    }
    
    public function dormir() {
        return "😴 {$this->nome} está dormindo...";
    }
    
    public function getCor() {
        return $this->cor;
    }
}

// ============ INTERFACES ============

interface Voador {
    public function voar();
    public function pousar();
}

interface Nadador {
    public function nadar();
}

// Classe que implementa múltiplas interfaces
class Pato extends Animal implements Voador, Nadador {
    public function __construct($nome, $idade) {
        parent::__construct($nome, $idade);
    }
    
    public function fazerSom() {
        return "🦆 Quack quack!";
    }
    
    public function voar() {
        return "✈️ O pato está voando!";
    }
    
    public function pousar() {
        return "🛬 O pato pousou!";
    }
    
    public function nadar() {
        return "🏊 O pato está nadando!";
    }
}

// ============ TRAITS (Reutilização de código) ============

trait Logger {
    public function log($mensagem) {
        $data = date('Y-m-d H:i:s');
        echo "[$data] LOG: $mensagem\n";
    }
}

trait Validador {
    public function validarEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}

// Classe usando traits
class UsuarioCompleto {
    use Logger, Validador;
    
    private $nome;
    private $email;
    
    public function __construct($nome, $email) {
        $this->nome = $nome;
        $this->email = $email;
        $this->log("Usuário criado: $nome");
    }
    
    public function getEmail() {
        return $this->email;
    }
    
    public function validar() {
        if ($this->validarEmail($this->email)) {
            $this->log("Email válido: {$this->email}");
            return true;
        } else {
            $this->log("Email inválido: {$this->email}");
            return false;
        }
    }
}

// ============ POLIMORFISMO ============

echo "=== POLIMORFISMO ===\n";

function fazerAnimalFalar(Animal $animal) {
    echo "{$animal->getNome()}: " . $animal->fazerSom() . "\n";
    echo $animal->apresentar() . "\n";
}

$cachorro = new Cachorro("Rex", 3, "Labrador");
$gato = new Gato("Mimi", 2, "Branco");
$pato = new Pato("Donald", 1);

fazerAnimalFalar($cachorro);
fazerAnimalFalar($gato);
fazerAnimalFalar($pato);

// ============ EXEMPLO PRÁTICO - SISTEMA DE PAGAMENTOS ============

abstract class Pagamento {
    protected $valor;
    protected $status = "pendente";
    
    public function __construct($valor) {
        $this->valor = $valor;
    }
    
    abstract public function processar();
    abstract public function getMetodo();
    
    public function getStatus() {
        return $this->status;
    }
    
    public function getValor() {
        return $this->valor;
    }
}

class PagamentoCartao extends Pagamento {
    private $numeroCartao;
    private $bandeira;
    
    public function __construct($valor, $numeroCartao, $bandeira) {
        parent::__construct($valor);
        $this->numeroCartao = $numeroCartao;
        $this->bandeira = $bandeira;
    }
    
    public function processar() {
        // Simula processamento de cartão
        $this->status = "aprovado";
        return "✅ Pagamento de R$ " . number_format($this->valor, 2, ',', '.') . 
               " aprovado no cartão {$this->bandeira}";
    }
    
    public function getMetodo() {
        return "Cartão {$this->bandeira}";
    }
}

class PagamentoBoleto extends Pagamento {
    private $codigoBoleto;
    
    public function __construct($valor) {
        parent::__construct($valor);
        $this->codigoBoleto = $this->gerarCodigo();
    }
    
    private function gerarCodigo() {
        return 'BR' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
    }
    
    public function processar() {
        $this->status = "gerado";
        return "📄 Boleto gerado! Código: {$this->codigoBoleto}\n" .
               "Valor: R$ " . number_format($this->valor, 2, ',', '.');
    }
    
    public function getMetodo() {
        return "Boleto";
    }
    
    public function getCodigo() {
        return $this->codigoBoleto;
    }
}

class PagamentoPix extends Pagamento {
    private $chavePix;
    private $qrcode;
    
    public function __construct($valor, $chavePix) {
        parent::__construct($valor);
        $this->chavePix = $chavePix;
        $this->qrcode = $this->gerarQRCode();
    }
    
    private function gerarQRCode() {
        return "QR_" . strtoupper(md5(uniqid()));
    }
    
    public function processar() {
        $this->status = "gerado";
        return "📱 Pix gerado!\n" .
               "Chave: {$this->chavePix}\n" .
               "QR Code: {$this->qrcode}\n" .
               "Valor: R$ " . number_format($this->valor, 2, ',', '.');
    }
    
    public function getMetodo() {
        return "Pix";
    }
}

// ============ PROCESSANDO PAGAMENTOS ============

echo "\n=== SISTEMA DE PAGAMENTOS ===\n";

function processarPagamento(Pagamento $pagamento) {
    echo "Método: " . $pagamento->getMetodo() . "\n";
    echo "Valor: R$ " . number_format($pagamento->getValor(), 2, ',', '.') . "\n";
    echo $pagamento->processar() . "\n";
    echo "Status: " . $pagamento->getStatus() . "\n";
    echo "---\n";
}

$pagamentos = [
    new PagamentoCartao(150.00, "4111 1111 1111 1111", "Visa"),
    new PagamentoBoleto(89.90),
    new PagamentoPix(250.00, "email@exemplo.com")
];

foreach ($pagamentos as $pagamento) {
    processarPagamento($pagamento);
}

// ============ EXERCÍCIOS ============
// 1. Crie uma classe Funcionario e classes filhas (Gerente, Desenvolvedor, Designer)
// 2. Implemente uma interface Imprimivel com método imprimir()
// 3. Crie um sistema de formas geométricas com área e perímetro
// 4. Use traits para adicionar logging em diferentes classes
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aula 6 - PHP POO Avançado</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f0f0f0; }
        .box { background: white; padding: 20px; margin: 10px 0; border-radius: 5px; }
        .pagamento { background: #e8f4f8; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .pagamento-cartao { border-left: 4px solid #2196F3; }
        .pagamento-boleto { border-left: 4px solid #4CAF50; }
        .pagamento-pix { border-left: 4px solid #9C27B0; }
        .status { display: inline-block; padding: 3px 8px; border-radius: 3px; font-size: 0.9em; }
        .aprovado { background: #d4edda; color: #155724; }
        .pendente { background: #fff3cd; color: #856404; }
        .gerado { background: #d1ecf1; color: #0c5460; }
    </style>
</head>
<body>
    <div class="box">
        <h2>💰 Resumo de Pagamentos</h2>
        
        <?php 
        // Criando alguns pagamentos para exibir no HTML
        $pagamentosExemplo = [
            new PagamentoCartao(150.00, "4111 **** **** 1111", "Visa"),
            new PagamentoBoleto(89.90),
            new PagamentoPix(250.00, "email@exemplo.com")
        ];
        ?>
        
        <?php foreach ($pagamentosExemplo as $p): ?>
        <div class="pagamento pagamento-<?= strtolower(str_replace(' ', '-', $p->getMetodo())) ?>">
            <h3><?= $p->getMetodo() ?></h3>
            <p><strong>Valor:</strong> R$ <?= number_format($p->getValor(), 2, ',', '.') ?></p>
            <p><strong>Status:</strong> <span class="status <?= $p->getStatus() ?>"><?= strtoupper($p->getStatus()) ?></span></p>
            
            <?php if ($p instanceof PagamentoBoleto): ?>
            <p><strong>Código:</strong> <?= $p->getCodigo() ?></p>
            <?php endif; ?>
            
            <p><strong>Processamento:</strong></p>
            <pre style="background: #f8f9fa; padding: 10px; border-radius: 3px;"><?= $p->processar() ?></pre>
        </div>
        <?php endforeach; ?>
    </div>
</body>
</html>