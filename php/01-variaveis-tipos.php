<?php
/**
 * AULA 1: VARIÁVEIS E TIPOS DE DADOS
 * 
 * PHP é uma linguagem de tipagem dinâmica fraca
 * Os tipos são inferidos automaticamente
 */

// ============ TIPOS BÁSICOS ============

// String - texto
$nome = "João Silva";
$cidade = 'São Paulo';
echo "Meu nome é $nome\n"; // Interpolação com aspas duplas

// Integer - números inteiros
$idade = 25;
$ano = 2024;
$saldo = -100; // Pode ser negativo

// Float - números decimais
$altura = 1.75;
$preco = 99.99;
$pi = 3.14159;

// Boolean - verdadeiro/falso
$ativo = true;
$logado = false;
$maiorIdade = ($idade >= 18); // Resulta em true

// Null - valor vazio
$vazio = null;
$naoDefinido; // Não definido, mas PHP aceita

// ============ CONSTANTES ============

define('APP_NAME', 'Meu Sistema');
const APP_VERSION = '1.0.0';

echo "\n" . APP_NAME . " v" . APP_VERSION . "\n";

// ============ VARIÁVEIS DINÂMICAS ============

$variavel = "nome";
$$variavel = "João"; // Cria variável $nome
echo "\n" . $nome . "\n"; // Imprime "João"

// ============ VERIFICANDO TIPOS ============

echo "\n--- VERIFICANDO TIPOS ---\n";
echo "Tipo de \$nome: " . gettype($nome) . "\n";
echo "Tipo de \$idade: " . gettype($idade) . "\n";
echo "Tipo de \$ativo: " . gettype($ativo) . "\n";

// Verificando se é de um tipo específico
echo "É string? " . (is_string($nome) ? 'Sim' : 'Não') . "\n";
echo "É inteiro? " . (is_int($idade) ? 'Sim' : 'Não') . "\n";
echo "É float? " . (is_float($altura) ? 'Sim' : 'Não') . "\n";

// ============ CONVERSÃO DE TIPOS ============

$numeroString = "123";
$numeroInteiro = (int) $numeroString; // Casting
$numeroFloat = (float) "45.67";

echo "\n--- CONVERSÃO ---\n";
echo "String para int: $numeroInteiro\n";
echo "String para float: $numeroFloat\n";

// ============ EXERCÍCIOS ============
// 1. Crie uma variável com seu nome
// 2. Crie uma variável com sua idade
// 3. Crie uma constante com o ano atual
// 4. Verifique se você é maior de idade
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aula 1 - PHP</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f0f0f0; }
        .box { background: white; padding: 20px; margin: 10px 0; border-radius: 5px; }
        h2 { color: #333; }
    </style>
</head>
<body>
    <div class="box">
        <h2>📊 Dados Pessoais</h2>
        <p><strong>Nome:</strong> <?php echo $nome; ?></p>
        <p><strong>Idade:</strong> <?php echo $idade; ?> anos</p>
        <p><strong>Cidade:</strong> <?= $cidade ?></p> <!-- Shorthand echo -->
        <p><strong>Altura:</strong> <?= $altura ?>m</p>
        <p><strong>Status:</strong> <?= $ativo ? 'Ativo' : 'Inativo' ?></p>
        <p><strong>Maior de idade:</strong> <?= $maiorIdade ? 'Sim' : 'Não' ?></p>
    </div>
</body>
</html>