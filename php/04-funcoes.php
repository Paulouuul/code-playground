<?php
/**
 * AULA 4: FUNÇÕES
 * 
 * Reutilização de código e organização
 */

// ============ FUNÇÕES BÁSICAS ============

function saudacao($nome) {
    return "Olá, $nome! Seja bem-vindo(a)!";
}

function soma($a, $b) {
    return $a + $b;
}

function calcularMedia($notas) {
    return array_sum($notas) / count($notas);
}

echo "=== FUNÇÕES BÁSICAS ===\n";
echo saudacao("João") . "\n";
echo "Soma: " . soma(10, 20) . "\n";
echo "Média: " . calcularMedia([7, 8, 9, 10]) . "\n";

// ============ PARÂMETROS COM VALOR PADRÃO ============

function apresentar($nome, $cidade = "desconhecida", $idade = 0) {
    return "Nome: $nome, Cidade: $cidade, Idade: $idade anos";
}

echo "\n=== PARÂMETROS COM VALOR PADRÃO ===\n";
echo apresentar("Maria", "São Paulo", 25) . "\n";
echo apresentar("João", "Rio") . "\n"; // Idade padrão 0
echo apresentar("Ana") . "\n"; // Cidade e idade padrão

// ============ FUNÇÕES COM RETORNO MÚLTIPLO ============

function getUsuario() {
    return [
        'nome' => 'Pedro',
        'email' => 'pedro@email.com',
        'idade' => 30,
        'ativo' => true
    ];
}

$usuario = getUsuario();
echo "\n=== RETORNO MÚLTIPLO ===\n";
echo "Nome: {$usuario['nome']}\n";
echo "Email: {$usuario['email']}\n";

// ============ FUNÇÕES ANÔNIMAS ============

$multiplicar = function($a, $b) {
    return $a * $b;
};

echo "\n=== FUNÇÕES ANÔNIMAS ===\n";
echo "Multiplicação: " . $multiplicar(5, 3) . "\n";

// Arrow Functions (PHP 7.4+)
$dividir = fn($a, $b) => $a / $b;
echo "Divisão: " . $dividir(10, 2) . "\n";

// ============ FUNÇÕES COM ARRAYS ============

$numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

// Filter
$pares = array_filter($numeros, function($n) {
    return $n % 2 == 0;
});

// Map
$quadrados = array_map(function($n) {
    return $n * $n;
}, $numeros);

// Reduce
$soma = array_reduce($numeros, function($acc, $n) {
    return $acc + $n;
}, 0);

echo "\n=== OPERAÇÕES COM ARRAYS ===\n";
echo "Pares: " . implode(', ', $pares) . "\n";
echo "Quadrados: " . implode(', ', $quadrados) . "\n";
echo "Soma total: $soma\n";

// ============ FUNÇÃO VARIAVEL (Vários parâmetros) ============

function calcular(...$numeros) {
    $total = array_sum($numeros);
    $media = $total / count($numeros);
    return [
        'total' => $total,
        'media' => $media,
        'quantidade' => count($numeros)
    ];
}

$resultado = calcular(10, 20, 30, 40, 50);
echo "\n=== FUNÇÃO VARIAVEL ===\n";
echo "Total: {$resultado['total']}\n";
echo "Média: {$resultado['media']}\n";
echo "Quantidade: {$resultado['quantidade']}\n";

// ============ FUNÇÕES RECURSIVAS ============

function fatorial($n) {
    if ($n <= 1) {
        return 1;
    }
    return $n * fatorial($n - 1);
}

echo "\n=== FUNÇÃO RECURSIVA ===\n";
echo "Fatorial de 5: " . fatorial(5) . "\n";
echo "Fatorial de 7: " . fatorial(7) . "\n";

// ============ VALIDAÇÃO COM FUNÇÕES ============

function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validarTelefone($telefone) {
    // Remove caracteres não numéricos
    $telefone = preg_replace('/[^0-9]/', '', $telefone);
    return strlen($telefone) >= 10 && strlen($telefone) <= 11;
}

function formatarPreco($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

echo "\n=== VALIDAÇÕES ===\n";
echo "Email válido? " . (validarEmail('joao@email.com') ? 'Sim' : 'Não') . "\n";
echo "Telefone válido? " . (validarTelefone('11999999999') ? 'Sim' : 'Não') . "\n";
echo "Preço: " . formatarPreco(1999.90) . "\n";

// ============ FUNÇÃO DE ALTA ORDEM ============

function executarOperacao($a, $b, $operacao) {
    return $operacao($a, $b);
}

$somaFn = fn($x, $y) => $x + $y;
$multiplicaFn = fn($x, $y) => $x * $y;

echo "\n=== FUNÇÕES DE ALTA ORDEM ===\n";
echo "Soma: " . executarOperacao(10, 5, $somaFn) . "\n";
echo "Multiplicação: " . executarOperacao(10, 5, $multiplicaFn) . "\n";

// ============ EXERCÍCIOS ============
// 1. Crie uma função que verifica se um número é primo
// 2. Crie uma função que formata um CPF
// 3. Crie uma função que calcula o IMC
// 4. Crie uma função que gera um relatório de um array
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aula 4 - PHP</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f0f0f0; }
        .box { background: white; padding: 20px; margin: 10px 0; border-radius: 5px; }
        .function-demo { background: #e8f4f8; padding: 10px; margin: 5px 0; border-left: 3px solid #2196F3; }
    </style>
</head>
<body>
    <div class="box">
        <h2>📱 Funções Utilitárias</h2>
        
        <div class="function-demo">
            <h3>Validações</h3>
            <p>Email: <strong>joao@email.com</strong> - <?= validarEmail('joao@email.com') ? '✅ Válido' : '❌ Inválido' ?></p>
            <p>Telefone: <strong>(11) 99999-9999</strong> - <?= validarTelefone('11999999999') ? '✅ Válido' : '❌ Inválido' ?></p>
            <p>Preço: <strong><?= formatarPreco(1999.90) ?></strong></p>
        </div>
        
        <div class="function-demo">
            <h3>Estatísticas</h3>
            <?php 
            $dados = [10, 20, 30, 40, 50];
            $stats = calcular(...$dados);
            ?>
            <p>Dados: <?= implode(', ', $dados) ?></p>
            <p>Total: <strong><?= $stats['total'] ?></strong></p>
            <p>Média: <strong><?= number_format($stats['media'], 1) ?></strong></p>
            <p>Quantidade: <strong><?= $stats['quantidade'] ?></strong></p>
        </div>
    </div>
</body>
</html>