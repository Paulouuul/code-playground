<?php
/**
 * PROJETO FINAL: CRUD COMPLETO
 * 
 * Sistema de gerenciamento de produtos com operações CRUD
 */

// ============ CONFIGURAÇÃO ============

// Simulando banco de dados em memória
$produtos = [
    ['id' => 1, 'nome' => 'Notebook', 'preco' => 3500.00, 'quantidade' => 10, 'categoria' => 'Eletrônicos'],
    ['id' => 2, 'nome' => 'Smartphone', 'preco' => 2500.00, 'quantidade' => 15, 'categoria' => 'Eletrônicos'],
    ['id' => 3, 'nome' => 'Camiseta', 'preco' => 49.90, 'quantidade' => 30, 'categoria' => 'Vestuário'],
    ['id' => 4, 'nome' => 'Tênis', 'preco' => 199.90, 'quantidade' => 20, 'categoria' => 'Calçados'],
    ['id' => 5, 'nome' => 'Livro PHP', 'preco' => 89.90, 'quantidade' => 5, 'categoria' => 'Livros']
];

$nextId = 6;

// ============ FUNÇÕES CRUD ============

/**
 * CREATE - Adicionar novo produto
 */
function criarProduto(&$produtos, &$nextId, $nome, $preco, $quantidade, $categoria) {
    try {
        // Validações
        if (empty($nome)) {
            throw new Exception("Nome do produto é obrigatório");
        }
        if (!is_numeric($preco) || $preco <= 0) {
            throw new Exception("Preço deve ser um valor positivo");
        }
        if (!is_numeric($quantidade) || $quantidade < 0) {
            throw new Exception("Quantidade deve ser um número não negativo");
        }
        
        $produto = [
            'id' => $nextId++,
            'nome' => $nome,
            'preco' => (float)$preco,
            'quantidade' => (int)$quantidade,
            'categoria' => $categoria ?? 'Sem categoria'
        ];
        
        $produtos[] = $produto;
        return ['success' => true, 'message' => "Produto '$nome' criado com sucesso!", 'produto' => $produto];
    } catch (Exception $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

/**
 * READ - Listar produtos com filtros
 */
function listarProdutos($produtos, $categoria = null, $minPreco = null, $maxPreco = null) {
    $resultados = $produtos;
    
    // Filtrar por categoria
    if ($categoria) {
        $resultados = array_filter($resultados, function($p) use ($categoria) {
            return strtolower($p['categoria']) == strtolower($categoria);
        });
    }
    
    // Filtrar por preço mínimo
    if ($minPreco !== null) {
        $resultados = array_filter($resultados, function($p) use ($minPreco) {
            return $p['preco'] >= $minPreco;
        });
    }
    
    // Filtrar por preço máximo
    if ($maxPreco !== null) {
        $resultados = array_filter($resultados, function($p) use ($maxPreco) {
            return $p['preco'] <= $maxPreco;
        });
    }
    
    // Ordenar por nome
    usort($resultados, function($a, $b) {
        return strcmp($a['nome'], $b['nome']);
    });
    
    return array_values($resultados);
}

/**
 * READ - Buscar produto por ID
 */
function buscarProduto($produtos, $id) {
    foreach ($produtos as $produto) {
        if ($produto['id'] == $id) {
            return $produto;
        }
    }
    return null;
}

/**
 * UPDATE - Atualizar produto
 */
function atualizarProduto(&$produtos, $id, $nome, $preco, $quantidade, $categoria) {
    try {
        $index = null;
        foreach ($produtos as $key => $produto) {
            if ($produto['id'] == $id) {
                $index = $key;
                break;
            }
        }
        
        if ($index === null) {
            throw new Exception("Produto com ID $id não encontrado");
        }
        
        // Validações
        if (!empty($nome)) {
            $produtos[$index]['nome'] = $nome;
        }
        if (is_numeric($preco) && $preco > 0) {
            $produtos[$index]['preco'] = (float)$preco;
        }
        if (is_numeric($quantidade) && $quantidade >= 0) {
            $produtos[$index]['quantidade'] = (int)$quantidade;
        }
        if (!empty($categoria)) {
            $produtos[$index]['categoria'] = $categoria;
        }
        
        return ['success' => true, 'message' => "Produto ID $id atualizado com sucesso!", 'produto' => $produtos[$index]];
    } catch (Exception $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

/**
 * DELETE - Remover produto
 */
function deletarProduto(&$produtos, $id) {
    try {
        foreach ($produtos as $key => $produto) {
            if ($produto['id'] == $id) {
                unset($produtos[$key]);
                $produtos = array_values($produtos); // Reindexar
                return ['success' => true, 'message' => "Produto ID $id removido com sucesso!"];
            }
        }
        throw new Exception("Produto com ID $id não encontrado");
    } catch (Exception $e) {
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

/**
 * RELATÓRIOS - Estatísticas
 */
function getEstatisticas($produtos) {
    if (empty($produtos)) {
        return [
            'total' => 0,
            'preco_medio' => 0,
            'preco_maximo' => 0,
            'preco_minimo' => 0,
            'quantidade_total' => 0,
            'categorias' => []
        ];
    }
    
    $precos = array_column($produtos, 'preco');
    $quantidades = array_column($produtos, 'quantidade');
    
    $categorias = [];
    foreach ($produtos as $produto) {
        $cat = $produto['categoria'];
        if (!isset($categorias[$cat])) {
            $categorias[$cat] = 0;
        }
        $categorias[$cat]++;
    }
    
    return [
        'total' => count($produtos),
        'preco_medio' => array_sum($precos) / count($precos),
        'preco_maximo' => max($precos),
        'preco_minimo' => min($precos),
        'quantidade_total' => array_sum($quantidades),
        'categorias' => $categorias
    ];
}

// ============ TESTANDO O SISTEMA ============

echo "=== SISTEMA DE GERENCIAMENTO DE PRODUTOS ===\n\n";

// CREATE
echo ">>> CRIANDO PRODUTOS:\n";
$resultado = criarProduto($produtos, $nextId, 'Monitor', 1200.00, 8, 'Eletrônicos');
echo $resultado['message'] . "\n";

$resultado = criarProduto($produtos, $nextId, 'Teclado', 199.90, 15, 'Acessórios');
echo $resultado['message'] . "\n";

// READ - Listar todos
echo "\n>>> LISTANDO TODOS OS PRODUTOS:\n";
$todos = listarProdutos($produtos);
foreach ($todos as $produto) {
    echo "ID: {$produto['id']} | {$produto['nome']} | R$ " . number_format($produto['preco'], 2, ',', '.') . 
         " | Estoque: {$produto['quantidade']} | {$produto['categoria']}\n";
}

// READ - Com filtros
echo "\n>>> FILTRANDO POR CATEGORIA 'Eletrônicos':\n";
$eletronicos = listarProdutos($produtos, 'Eletrônicos');
foreach ($eletronicos as $produto) {
    echo "{$produto['nome']} - R$ " . number_format($produto['preco'], 2, ',', '.') . "\n";
}

// READ - Buscar por ID
echo "\n>>> BUSCANDO PRODUTO ID 3:\n";
$produtoId3 = buscarProduto($produtos, 3);
if ($produtoId3) {
    echo "Encontrado: {$produtoId3['nome']} - R$ " . number_format($produtoId3['preco'], 2, ',', '.') . "\n";
}

// UPDATE
echo "\n>>> ATUALIZANDO PRODUTO:\n";
$resultado = atualizarProduto($produtos, 1, 'Notebook Dell', 3800.00, null, null);
echo $resultado['message'] . "\n";

// DELETE
echo "\n>>> DELETANDO PRODUTO:\n";
$resultado = deletarProduto($produtos, 6);
echo $resultado['message'] . "\n";

// Relatórios
echo "\n>>> ESTATÍSTICAS:\n";
$stats = getEstatisticas($produtos);
echo "Total de produtos: {$stats['total']}\n";
echo "Preço médio: R$ " . number_format($stats['preco_medio'], 2, ',', '.') . "\n";
echo "Preço máximo: R$ " . number_format($stats['preco_maximo'], 2, ',', '.') . "\n";
echo "Preço mínimo: R$ " . number_format($stats['preco_minimo'], 2, ',', '.') . "\n";
echo "Quantidade total em estoque: {$stats['quantidade_total']}\n";
echo "Categorias:\n";
foreach ($stats['categorias'] as $categoria => $quantidade) {
    echo "  - $categoria: $quantidade produtos\n";
}

// ============ INTERFACE HTML ============
?>

<!DOCTYPE html>
<html>
<head>
    <title>PROJETO FINAL - CRUD de Produtos</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial; padding: 20px; background: #f0f2f5; }
        
        .header { background: #2c3e50; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .header h1 { margin: 0; }
        
        .container { max-width: 1200px; margin: 0 auto; }
        
        .row { display: flex; gap: 20px; margin-bottom: 20px; flex-wrap: wrap; }
        .col { flex: 1; min-width: 300px; }
        
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .card h2 { margin-bottom: 15px; color: #2c3e50; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input { 
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; 
            font-size: 14px;
        }
        .form-group input:focus { outline: none; border-color: #3498db; }
        
        .btn { 
            padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; 
            font-size: 14px; font-weight: bold; transition: all 0.3s;
        }
        .btn-primary { background: #3498db; color: white; }
        .btn-primary:hover { background: #2980b9; }
        .btn-success { background: #2ecc71; color: white; }
        .btn-success:hover { background: #27ae60; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-danger:hover { background: #c0392b; }
        .btn-warning { background: #f39c12; color: white; }
        .btn-warning:hover { background: #d68910; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #34495e; color: white; padding: 12px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #ddd; }
        tr:hover { background: #f8f9fa; }
        
        .badge { 
            display: inline-block; padding: 3px 8px; border-radius: 3px; 
            font-size: 0.8em; font-weight: bold;
        }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-purple { background: #ede9fe; color: #5b21b6; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; }
        .stat-item { 
            background: #f8f9fa; padding: 15px; border-radius: 4px; 
            text-align: center; border: 1px solid #e9ecef;
        }
        .stat-item .number { font-size: 24px; font-weight: bold; color: #2c3e50; }
        .stat-item .label { color: #7f8c8d; font-size: 12px; }
        
        .actions { display: flex; gap: 5px; }
        .actions button { padding: 5px 10px; font-size: 12px; }
        
        .alert { 
            padding: 10px; border-radius: 4px; margin-bottom: 15px; 
            border-left: 4px solid;
        }
        .alert-success { background: #d4edda; border-color: #28a745; color: #155724; }
        .alert-danger { background: #f8d7da; border-color: #dc3545; color: #721c24; }
        .alert-info { background: #d1ecf1; border-color: #17a2b8; color: #0c5460; }
        
        @media (max-width: 768px) {
            .row { flex-direction: column; }
            .col { min-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📦 Sistema de Gerenciamento de Produtos</h1>
            <p>CRUD completo com PHP (sem banco de dados)</p>
        </div>
        
        <!-- Formulário de Criação -->
        <div class="card" style="margin-bottom: 20px;">
            <h2>➕ Adicionar Novo Produto</h2>
            <form method="POST" action="">
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label>Nome do Produto</label>
                            <input type="text" name="nome" placeholder="Ex: Notebook" required>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label>Preço (R$)</label>
                            <input type="number" step="0.01" name="preco" placeholder="0.00" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label>Quantidade</label>
                            <input type="number" name="quantidade" placeholder="0" required>
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label>Categoria</label>
                            <input type="text" name="categoria" placeholder="Ex: Eletrônicos">
                        </div>
                    </div>
                </div>
                <button type="submit" name="action" value="create" class="btn btn-success">✅ Adicionar Produto</button>
            </form>
        </div>
        
        <?php
        // Processar ações do formulário
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'create':
                    $resultado = criarProduto(
                        $produtos, 
                        $nextId,
                        $_POST['nome'],
                        $_POST['preco'],
                        $_POST['quantidade'],
                        $_POST['categoria']
                    );
                    echo '<div class="alert ' . ($resultado['success'] ? 'alert-success' : 'alert-danger') . '">';
                    echo $resultado['message'];
                    echo '</div>';
                    break;
                    
                case 'update':
                    $resultado = atualizarProduto(
                        $produtos,
                        $_POST['id'],
                        $_POST['nome'],
                        $_POST['preco'],
                        $_POST['quantidade'],
                        $_POST['categoria']
                    );
                    echo '<div class="alert ' . ($resultado['success'] ? 'alert-success' : 'alert-danger') . '">';
                    echo $resultado['message'];
                    echo '</div>';
                    break;
                    
                case 'delete':
                    $resultado = deletarProduto($produtos, $_POST['id']);
                    echo '<div class="alert ' . ($resultado['success'] ? 'alert-success' : 'alert-danger') . '">';
                    echo $resultado['message'];
                    echo '</div>';
                    break;
            }
        }
        ?>
        
        <!-- Estatísticas -->
        <div class="card" style="margin-bottom: 20px;">
            <h2>📊 Estatísticas</h2>
            <?php $stats = getEstatisticas($produtos); ?>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="number"><?= $stats['total'] ?></div>
                    <div class="label">Total de Produtos</div>
                </div>
                <div class="stat-item">
                    <div class="number">R$ <?= number_format($stats['preco_medio'], 2, ',', '.') ?></div>
                    <div class="label">Preço Médio</div>
                </div>
                <div class="stat-item">
                    <div class="number"><?= $stats['quantidade_total'] ?></div>
                    <div class="label">Unidades em Estoque</div>
                </div>
                <div class="stat-item">
                    <div class="number"><?= count($stats['categorias']) ?></div>
                    <div class="label">Categorias</div>
                </div>
            </div>
        </div>
        
        <!-- Lista de Produtos -->
        <div class="card">
            <h2>📋 Lista de Produtos (<?= count($produtos) ?>)</h2>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Estoque</th>
                        <th>Categoria</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produtos as $produto): ?>
                    <tr>
                        <td><?= $produto['id'] ?></td>
                        <td><strong><?= htmlspecialchars($produto['nome']) ?></strong></td>
                        <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                        <td><?= $produto['quantidade'] ?></td>
                        <td>
                            <span class="badge badge-<?= 
                                $produto['categoria'] == 'Eletrônicos' ? 'blue' : 
                                ($produto['categoria'] == 'Vestuário' ? 'green' : 
                                ($produto['categoria'] == 'Livros' ? 'purple' : 'red'))
                            ?>">
                                <?= htmlspecialchars($produto['categoria']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <button class="btn btn-warning" onclick="editarProduto(
                                    <?= $produto['id'] ?>,
                                    '<?= htmlspecialchars($produto['nome']) ?>',
                                    <?= $produto['preco'] ?>,
                                    <?= $produto['quantidade'] ?>,
                                    '<?= htmlspecialchars($produto['categoria']) ?>'
                                )">✏️</button>
                                
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                                    <button type="submit" name="action" value="delete" class="btn btn-danger" 
                                            onclick="return confirm('Tem certeza que deseja excluir <?= htmlspecialchars($produto['nome']) ?>?')">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <?php if (empty($produtos)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #999; padding: 30px;">
                            Nenhum produto cadastrado
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Modal de Edição -->
    <div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
          background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center;">
        <div style="background:white; padding:30px; border-radius:8px; max-width:500px; width:90%;">
            <h2 style="margin-bottom:20px;">✏️ Editar Produto</h2>
            <form method="POST">
                <input type="hidden" name="id" id="edit-id">
                <input type="hidden" name="action" value="update">
                
                <div class="form-group">
                    <label>Nome</label>
                    <input type="text" name="nome" id="edit-nome" required>
                </div>
                <div class="form-group">
                    <label>Preço (R$)</label>
                    <input type="number" step="0.01" name="preco" id="edit-preco" required>
                </div>
                <div class="form-group">
                    <label>Quantidade</label>
                    <input type="number" name="quantidade" id="edit-quantidade" required>
                </div>
                <div class="form-group">
                    <label>Categoria</label>
                    <input type="text" name="categoria" id="edit-categoria">
                </div>
                
                <div style="display:flex; gap:10px; margin-top:20px;">
                    <button type="submit" class="btn btn-primary" style="flex:1;">💾 Salvar</button>
                    <button type="button" class="btn btn-danger" onclick="fecharModal()" style="flex:1;">❌ Cancelar</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function editarProduto(id, nome, preco, quantidade, categoria) {
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-nome').value = nome;
            document.getElementById('edit-preco').value = preco;
            document.getElementById('edit-quantidade').value = quantidade;
            document.getElementById('edit-categoria').value = categoria;
            document.getElementById('editModal').style.display = 'flex';
        }
        
        function fecharModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        // Fechar modal ao clicar fora
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                fecharModal();
            }
        });
    </script>
</body>
</html>