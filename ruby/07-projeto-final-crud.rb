# ========================================
# PROJETO FINAL: CRUD COMPLETO EM RUBY
# ========================================

# ---------- CLASSE PRODUTO ----------

class Produto
  attr_accessor :id, :nome, :preco, :quantidade, :categoria
  
  def initialize(id, nome, preco, quantidade, categoria)
    @id = id
    @nome = nome
    @preco = preco.to_f
    @quantidade = quantidade.to_i
    @categoria = categoria || "Sem categoria"
  end
  
  def to_s
    "ID: #{@id} | #{@nome} | R$ #{format('%.2f', @preco)} | Estoque: #{@quantidade} | #{@categoria}"
  end
end

# ---------- CLASSE SISTEMA ----------

class SistemaProdutos
  def initialize
    @produtos = [
      Produto.new(1, "Notebook", 3500.00, 10, "Eletrônicos"),
      Produto.new(2, "Smartphone", 2500.00, 15, "Eletrônicos"),
      Produto.new(3, "Camiseta", 49.90, 30, "Vestuário"),
      Produto.new(4, "Tênis", 199.90, 20, "Calçados"),
      Produto.new(5, "Livro Ruby", 89.90, 5, "Livros")
    ]
    @next_id = 6
  end
  
  # CREATE
  def criar_produto(nome, preco, quantidade, categoria)
    begin
      raise "Nome do produto é obrigatório" if nome.nil? || nome.strip.empty?
      raise "Preço deve ser um valor positivo" if preco.to_f <= 0
      raise "Quantidade deve ser um número não negativo" if quantidade.to_i < 0
      
      produto = Produto.new(@next_id, nome, preco, quantidade, categoria)
      @produtos << produto
      @next_id += 1
      
      { success: true, message: "Produto '#{nome}' criado com sucesso!", produto: produto }
    rescue => e
      { success: false, message: e.message }
    end
  end
  
  # READ - Listar todos
  def listar_produtos(categoria: nil, min_preco: nil, max_preco: nil)
    resultados = @produtos
    
    # Filtrar por categoria
    if categoria
      resultados = resultados.select { |p| p.categoria.downcase == categoria.downcase }
    end
    
    # Filtrar por preço mínimo
    if min_preco
      resultados = resultados.select { |p| p.preco >= min_preco.to_f }
    end
    
    # Filtrar por preço máximo
    if max_preco
      resultados = resultados.select { |p| p.preco <= max_preco.to_f }
    end
    
    # Ordenar por nome
    resultados.sort_by! { |p| p.nome }
    
    resultados
  end
  
  # READ - Buscar por ID
  def buscar_produto(id)
    @produtos.find { |p| p.id == id }
  end
  
  # UPDATE
  def atualizar_produto(id, nome: nil, preco: nil, quantidade: nil, categoria: nil)
    begin
      produto = buscar_produto(id)
      raise "Produto com ID #{id} não encontrado" if produto.nil?
      
      produto.nome = nome if nome && !nome.strip.empty?
      produto.preco = preco.to_f if preco && preco.to_f > 0
      produto.quantidade = quantidade.to_i if quantidade && quantidade.to_i >= 0
      produto.categoria = categoria if categoria && !categoria.strip.empty?
      
      { success: true, message: "Produto ID #{id} atualizado com sucesso!", produto: produto }
    rescue => e
      { success: false, message: e.message }
    end
  end
  
  # DELETE
  def deletar_produto(id)
    begin
      produto = buscar_produto(id)
      raise "Produto com ID #{id} não encontrado" if produto.nil?
      
      @produtos.delete(produto)
      { success: true, message: "Produto ID #{id} removido com sucesso!" }
    rescue => e
      { success: false, message: e.message }
    end
  end
  
  # ESTATÍSTICAS
  def estatisticas
    return { total: 0, preco_medio: 0, preco_maximo: 0, preco_minimo: 0, quantidade_total: 0, categorias: {} } if @produtos.empty?
    
    precos = @produtos.map(&:preco)
    quantidades = @produtos.map(&:quantidade)
    
    categorias = {}
    @produtos.each do |p|
      categorias[p.categoria] = (categorias[p.categoria] || 0) + 1
    end
    
    {
      total: @produtos.length,
      preco_medio: precos.sum / precos.length,
      preco_maximo: precos.max,
      preco_minimo: precos.min,
      quantidade_total: quantidades.sum,
      categorias: categorias
    }
  end
  
  # RELATÓRIO HTML
  def to_html
    stats = estatisticas
    html = <<~HTML
      <!DOCTYPE html>
      <html>
      <head>
        <title>CRUD de Produtos - Ruby</title>
        <style>
          body { font-family: Arial; padding: 20px; background: #f0f2f5; }
          .header { background: #2c3e50; color: white; padding: 20px; border-radius: 8px; }
          .container { max-width: 1200px; margin: 0 auto; }
          .card { background: white; padding: 20px; border-radius: 8px; margin-top: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
          table { width: 100%; border-collapse: collapse; }
          th { background: #34495e; color: white; padding: 12px; text-align: left; }
          td { padding: 10px; border-bottom: 1px solid #ddd; }
          tr:hover { background: #f8f9fa; }
          .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; }
          .stat-item { background: #f8f9fa; padding: 15px; border-radius: 4px; text-align: center; }
          .stat-item .number { font-size: 24px; font-weight: bold; color: #2c3e50; }
          .stat-item .label { color: #7f8c8d; font-size: 12px; }
        </style>
      </head>
      <body>
        <div class="container">
          <div class="header">
            <h1>📦 Sistema de Gerenciamento de Produtos</h1>
            <p>CRUD completo em Ruby</p>
          </div>
          
          <div class="card">
            <h2>📊 Estatísticas</h2>
            <div class="stats-grid">
              <div class="stat-item">
                <div class="number">#{stats[:total]}</div>
                <div class="label">Total de Produtos</div>
              </div>
              <div class="stat-item">
                <div class="number">R$ #{format('%.2f', stats[:preco_medio])}</div>
                <div class="label">Preço Médio</div>
              </div>
              <div class="stat-item">
                <div class="number">#{stats[:quantidade_total]}</div>
                <div class="label">Unidades em Estoque</div>
              </div>
              <div class="stat-item">
                <div class="number">#{stats[:categorias].length}</div>
                <div class="label">Categorias</div>
              </div>
            </div>
          </div>
          
          <div class="card">
            <h2>📋 Lista de Produtos (#{@produtos.length})</h2>
            <table>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Nome</th>
                  <th>Preço</th>
                  <th>Estoque</th>
                  <th>Categoria</th>
                </tr>
              </thead>
              <tbody>
    HTML
    
    @produtos.each do |p|
      html += <<~HTML
        <tr>
          <td>#{p.id}</td>
          <td><strong>#{p.nome}</strong></td>
          <td>R$ #{format('%.2f', p.preco)}</td>
          <td>#{p.quantidade}</td>
          <td>#{p.categoria}</td>
        </tr>
      HTML
    end
    
    html += <<~HTML
              </tbody>
            </table>
          </div>
        </div>
      </body>
      </html>
    HTML
    
    html
  end
end

# ---------- TESTANDO O SISTEMA ----------

sistema = SistemaProdutos.new

puts "=== SISTEMA DE GERENCIAMENTO DE PRODUTOS ===\n\n"

# CREATE
puts ">>> CRIANDO PRODUTOS:"
resultado = sistema.criar_produto("Monitor", 1200.00, 8, "Eletrônicos")
puts resultado[:message]

resultado = sistema.criar_produto("Teclado", 199.90, 15, "Acessórios")
puts resultado[:message]

# READ - Listar todos
puts "\n>>> LISTANDO TODOS OS PRODUTOS:"
sistema.listar_produtos.each do |produto|
  puts produto
end

# READ - Com filtros
puts "\n>>> FILTRANDO POR CATEGORIA 'Eletrônicos':"
sistema.listar_produtos(categoria: "Eletrônicos").each do |produto|
  puts "#{produto.nome} - R$ #{format('%.2f', produto.preco)}"
end

# READ - Buscar por ID
puts "\n>>> BUSCANDO PRODUTO ID 3:"
produto = sistema.buscar_produto(3)
if produto
  puts "Encontrado: #{produto.nome} - R$ #{format('%.2f', produto.preco)}"
end

# UPDATE
puts "\n>>> ATUALIZANDO PRODUTO:"
resultado = sistema.atualizar_produto(1, nome: "Notebook Dell", preco: 3800.00)
puts resultado[:message]

# DELETE
puts "\n>>> DELETANDO PRODUTO:"
resultado = sistema.deletar_produto(6)
puts resultado[:message]

# Estatísticas
puts "\n>>> ESTATÍSTICAS:"
stats = sistema.estatisticas
puts "Total de produtos: #{stats[:total]}"
puts "Preço médio: R$ #{format('%.2f', stats[:preco_medio])}"
puts "Preço máximo: R$ #{format('%.2f', stats[:preco_maximo])}"
puts "Preço mínimo: R$ #{format('%.2f', stats[:preco_minimo])}"
puts "Quantidade total em estoque: #{stats[:quantidade_total]}"
puts "Categorias:"
stats[:categorias].each do |categoria, quantidade|
  puts "  - #{categoria}: #{quantidade} produtos"
end

# Gerar HTML
puts "\n>>> GERANDO RELATÓRIO HTML..."
html = sistema.to_html
File.write("relatorio_produtos.html", html)
puts "✅ Relatório gerado: relatorio_produtos.html"

# ---------- INTERFACE INTERATIVA ----------

def menu
  sistema = SistemaProdutos.new
  
  loop do
    puts "\n" + "="*50
    puts "📦 SISTEMA DE PRODUTOS - MENU"
    puts "="*50
    puts "1. Listar produtos"
    puts "2. Adicionar produto"
    puts "3. Buscar produto"
    puts "4. Atualizar produto"
    puts "5. Deletar produto"
    puts "6. Estatísticas"
    puts "7. Gerar relatório HTML"
    puts "0. Sair"
    puts "="*50
    print "Escolha uma opção: "
    
    opcao = gets.chomp.to_i
    
    case opcao
    when 0
      puts "👋 Até logo!"
      break
      
    when 1
      puts "\n📋 LISTA DE PRODUTOS:"
      sistema.listar_produtos.each { |p| puts p }
      
    when 2
      print "Nome: "
      nome = gets.chomp
      print "Preço: "
      preco = gets.chomp.to_f
      print "Quantidade: "
      quantidade = gets.chomp.to_i
      print "Categoria: "
      categoria = gets.chomp
      
      resultado = sistema.criar_produto(nome, preco, quantidade, categoria)
      puts resultado[:message]
      
    when 3
      print "ID do produto: "
      id = gets.chomp.to_i
      produto = sistema.buscar_produto(id)
      if produto
        puts produto
      else
        puts "❌ Produto não encontrado"
      end
      
    when 4
      print "ID do produto: "
      id = gets.chomp.to_i
      print "Novo nome (deixe em branco para manter): "
      nome = gets.chomp
      print "Novo preço (deixe em branco para manter): "
      preco = gets.chomp
      print "Nova quantidade (deixe em branco para manter): "
      quantidade = gets.chomp
      print "Nova categoria (deixe em branco para manter): "
      categoria = gets.chomp
      
      resultado = sistema.atualizar_produto(
        id,
        nome: nome.empty? ? nil : nome,
        preco: preco.empty? ? nil : preco,
        quantidade: quantidade.empty? ? nil : quantidade,
        categoria: categoria.empty? ? nil : categoria
      )
      puts resultado[:message]
      
    when 5
      print "ID do produto: "
      id = gets.chomp.to_i
      puts "Tem certeza? (s/N)"
      confirmacao = gets.chomp.downcase
      if confirmacao == 's'
        resultado = sistema.deletar_produto(id)
        puts resultado[:message]
      else
        puts "Operação cancelada"
      end
      
    when 6
      stats = sistema.estatisticas
      puts "\n📊 ESTATÍSTICAS:"
      puts "Total de produtos: #{stats[:total]}"
      puts "Preço médio: R$ #{format('%.2f', stats[:preco_medio])}"
      puts "Preço máximo: R$ #{format('%.2f', stats[:preco_maximo])}"
      puts "Preço mínimo: R$ #{format('%.2f', stats[:preco_minimo])}"
      puts "Quantidade total em estoque: #{stats[:quantidade_total]}"
      puts "Categorias:"
      stats[:categorias].each do |categoria, quantidade|
        puts "  - #{categoria}: #{quantidade} produtos"
      end
      
    when 7
      html = sistema.to_html
      File.write("relatorio_produtos.html", html)
      puts "✅ Relatório gerado: relatorio_produtos.html"
      
    else
      puts "❌ Opção inválida!"
    end
  end
end

# Descomente para executar o menu interativo
# menu()