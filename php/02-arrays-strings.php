<?php
/**
 * AULA 2: ARRAYS E STRINGS
 * 
 * Manipulação de coleções e textos
 */

// ============ ARRAYS INDEXADOS ============

$frutas = ['Maçã', 'Banana', 'Laranja', 'Uva'];
$numeros = [10, 20, 30, 40, 50];

echo "=== ARRAYS INDEXADOS ===\n";
echo "Primeira fruta: " . $frutas[0] . "\n";
echo "Última fruta: " . $frutas[count($frutas) - 1] . "\n";

// Adicionar elementos
$frutas[] = 'Morango'; // Adiciona no final
array_push($frutas, 'Pêra'); // Outra forma
array_unshift($frutas, 'Abacaxi'); // Adiciona no início

// Remover elementos
array_pop($frutas); // Remove o último
array_shift($frutas); // Remove o primeiro
unset($frutas[2]); // Remove por índice

echo "Frutas após modificações: " . implode(', ', $frutas) . "\n";

// ============ ARRAYS ASSOCIATIVOS ============

$pessoa = [
    'nome' => 'Maria',
    'idade' => 28,
    'cidade' => 'Rio de Janeiro',
    'profissao' => 'Desenvolvedora'
];

echo "\n=== ARRAYS ASSOCIATIVOS ===\n";
echo "Nome: " . $pessoa['nome'] . "\n";
echo "Idade: " . $pessoa['idade'] . "\n";

// Adicionar novo campo
$pessoa['email'] = 'maria@email.com';

// Percorrer array associativo
foreach ($pessoa as $chave => $valor) {
    echo "$chave: $valor\n";
}

// ============ ARRAYS MULTIDIMENSIONAIS ============

$turma = [
    [
        'nome' => 'João',
        'notas' => [8.5, 7.0, 9.5]
    ],
    [
        'nome' => 'Ana',
        'notas' => [9.0, 8.5, 10.0]
    ]
];

echo "\n=== ARRAYS MULTIDIMENSIONAIS ===\n";
echo "Aluno: " . $turma[0]['nome'] . "\n";
echo "Notas: " . implode(', ', $turma[0]['notas']) . "\n";
echo "Média: " . array_sum($turma[0]['notas']) / count($turma[0]['notas']) . "\n";

// ============ FUNÇÕES DE ARRAY ============

$numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

echo "\n=== FUNÇÕES DE ARRAY ===\n";
echo "Soma: " . array_sum($numeros) . "\n";
echo "Média: " . array_sum($numeros) / count($numeros) . "\n";
echo "Máximo: " . max($numeros) . "\n";
echo "Mínimo: " . min($numeros) . "\n";

// Filtrar números pares
$pares = array_filter($numeros, function($n) {
    return $n % 2 == 0;
});
echo "Números pares: " . implode(', ', $pares) . "\n";

// Mapear (multiplicar por 2)
$dobro = array_map(function($n) {
    return $n * 2;
}, $numeros);
echo "Dobro: " . implode(', ', $dobro) . "\n";

// ============ STRINGS ============

$texto = "  Olá, mundo! Este é um texto de exemplo.  ";

echo "\n=== STRINGS ===\n";
echo "Original: '$texto'\n";
echo "Tamanho: " . strlen($texto) . " caracteres\n";
echo "Trim: '" . trim($texto) . "'\n";
echo "Maiúsculo: " . strtoupper($texto) . "\n";
echo "Minúsculo: " . strtolower($texto) . "\n";
echo "Substring: " . substr($texto, 10, 5) . "\n"; // "mundo"

// Buscar posição
$posicao = strpos($texto, 'mundo');
echo "Posição de 'mundo': $posicao\n";

// Substituir
$novoTexto = str_replace('mundo', 'PHP', $texto);
echo "Substituído: $novoTexto\n";

// Dividir string em array
$palavras = explode(' ', trim($texto));
echo "Palavras: " . implode(', ', $palavras) . "\n";

// ============ EXERCÍCIOS ============
// 1. Crie um array com 5 nomes de cidades
// 2. Ordene o array em ordem alfabética
// 3. Crie um array associativo com dados de um produto
// 4. Calcule a média de um array de notas
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aula 2 - PHP</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f0f0f0; }
        .box { background: white; padding: 20px; margin: 10px 0; border-radius: 5px; }
        h2 { color: #333; }
        .destacado { background: #e8f4f8; padding: 10px; border-radius: 3px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>📋 Lista de Pessoas</h2>
        <table border="1" cellpadding="10">
            <tr>
                <th>Nome</th>
                <th>Idade</th>
                <th>Cidade</th>
                <th>Média</th>
            </tr>
            <?php foreach ($turma as $aluno): ?>
            <tr>
                <td><?= $aluno['nome'] ?></td>
                <td><?= rand(18, 35) ?></td>
                <td><?= $pessoa['cidade'] ?></td>
                <td><?= number_format(array_sum($aluno['notas']) / count($aluno['notas']), 1) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>