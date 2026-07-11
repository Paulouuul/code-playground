<?php
/**
 * AULA 3: CONDICIONAIS E LOOPS
 * 
 * Estruturas de controle de fluxo
 */

// ============ CONDICIONAIS ============

$idade = 20;
$temCarteira = true;

echo "=== CONDICIONAIS ===\n";

// IF/ELSE
if ($idade >= 18 && $temCarteira) {
    echo "Pode dirigir\n";
} elseif ($idade >= 18 && !$temCarteira) {
    echo "Precisa de carteira de motorista\n";
} else {
    echo "Não pode dirigir\n";
}

// Ternário (shorthand)
$status = ($idade >= 18) ? 'Maior de idade' : 'Menor de idade';
echo "Status: $status\n";

// Switch
$dia = date('N'); // 1 (Segunda) a 7 (Domingo)

echo "\n=== SWITCH ===\n";
switch ($dia) {
    case 1:
        echo "Segunda-feira\n";
        break;
    case 2:
        echo "Terça-feira\n";
        break;
    case 3:
        echo "Quarta-feira\n";
        break;
    case 4:
        echo "Quinta-feira\n";
        break;
    case 5:
        echo "Sexta-feira\n";
        break;
    default:
        echo "Final de semana!\n";
}

// Match Expression (PHP 8+)
$tipo = 'usuario';
$permissao = match($tipo) {
    'admin' => 'Acesso total',
    'usuario' => 'Acesso limitado',
    'convidado' => 'Apenas leitura',
    default => 'Sem acesso'
};
echo "Permissão: $permissao\n";

// ============ LOOPS ============

echo "\n=== LOOPS ===\n";

// WHILE
echo "While: ";
$i = 1;
while ($i <= 5) {
    echo $i . " ";
    $i++;
}
echo "\n";

// DO-WHILE (executa pelo menos uma vez)
echo "Do-While: ";
$j = 10;
do {
    echo $j . " ";
    $j--;
} while ($j >= 5);
echo "\n";

// FOR
echo "For: ";
for ($k = 1; $k <= 10; $k++) {
    echo $k . " ";
}
echo "\n";

// FOREACH (arrays)
$nomes = ['Ana', 'Carlos', 'Mariana', 'Pedro'];
echo "\nForeach (índices): ";
foreach ($nomes as $indice => $nome) {
    echo "[$indice]$nome ";
}
echo "\n";

// ============ BREAK E CONTINUE ============

echo "\n=== BREAK E CONTINUE ===\n";

// Break - interrompe o loop
echo "Break (pular 5): ";
for ($i = 1; $i <= 10; $i++) {
    if ($i == 5) {
        break;
    }
    echo $i . " ";
}
echo "\n";

// Continue - pula iteração
echo "Continue (pular pares): ";
for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 == 0) {
        continue;
    }
    echo $i . " ";
}
echo "\n";

// ============ EXEMPLO PRÁTICO ============

echo "\n=== EXEMPLO PRÁTICO: TABUADA ===\n";

function tabuada($numero) {
    echo "Tabuada do $numero:\n";
    for ($i = 1; $i <= 10; $i++) {
        $resultado = $numero * $i;
        echo "$numero x $i = $resultado\n";
    }
    echo "\n";
}

tabuada(7);

// ============ EXEMPLO COM ARRAYS ============

$alunos = [
    ['nome' => 'João', 'nota' => 8.5],
    ['nome' => 'Maria', 'nota' => 7.0],
    ['nome' => 'Pedro', 'nota' => 9.5],
    ['nome' => 'Ana', 'nota' => 6.0]
];

echo "=== APROVADOS E REPROVADOS ===\n";
foreach ($alunos as $aluno) {
    $status = ($aluno['nota'] >= 7) ? '✅ Aprovado' : '❌ Reprovado';
    echo "{$aluno['nome']} - Nota: {$aluno['nota']} - $status\n";
}

// ============ EXERCÍCIOS ============
// 1. Crie um loop que imprima números de 1 a 20
// 2. Pule os números divisíveis por 3
// 3. Crie um sistema de classificação de nota (A, B, C, D, F)
// 4. Calcule a soma de 1 a 100 usando loop
?>

<!DOCTYPE html>
<html>
<head>
    <title>Aula 3 - PHP</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f0f0f0; }
        .box { background: white; padding: 20px; margin: 10px 0; border-radius: 5px; }
        .aprovado { color: green; font-weight: bold; }
        .reprovado { color: red; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="box">
        <h2>📊 Boletim de Alunos</h2>
        <table>
            <tr>
                <th>Nome</th>
                <th>Nota</th>
                <th>Status</th>
            </tr>
            <?php foreach ($alunos as $aluno): ?>
            <tr>
                <td><?= $aluno['nome'] ?></td>
                <td><?= number_format($aluno['nota'], 1) ?></td>
                <td class="<?= $aluno['nota'] >= 7 ? 'aprovado' : 'reprovado' ?>">
                    <?= $aluno['nota'] >= 7 ? '✅ Aprovado' : '❌ Reprovado' ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>