# ========================================
# AULA 5: PROGRAMAÇÃO ORIENTADA A OBJETOS - PARTE 1
# ========================================

# ---------- CLASSE BÁSICA ----------

class Pessoa
  # Atributos (getters e setters automáticos)
  attr_accessor :nome, :idade, :email
  
  # Construtor
  def initialize(nome, idade, email)
    @nome = nome
    @idade = idade
    @email = email
    puts "✅ Pessoa criada: #{nome}"
  end
  
  # Métodos
  def apresentar
    "Olá! Meu nome é #{@nome}, tenho #{@idade} anos."
  end
  
  def fazer_aniversario
    @idade += 1
    "🎉 #{@nome} agora tem #{@idade} anos!"
  end
  
  # Destrutor (chamado quando objeto é destruído)
  def finalize
    puts "🗑️ Objeto #{@nome} destruído"
  end
end

# ---------- CRIANDO OBJETOS ----------

puts "=== CRIANDO OBJETOS ==="
pessoa1 = Pessoa.new("João", 25, "joao@email.com")
pessoa2 = Pessoa.new("Maria", 30, "maria@email.com")

puts pessoa1.apresentar
puts pessoa2.apresentar

# Modificando propriedades
pessoa1.nome = "João Silva"
puts "\nApós modificar: #{pessoa1.apresentar}"

puts pessoa1.fazer_aniversario
puts pessoa2.fazer_aniversario

# ---------- MODIFICADORES DE ACESSO ----------

class Produto
  # attr_reader: apenas leitura
  # attr_writer: apenas escrita
  # attr_accessor: leitura e escrita
  
  attr_reader :codigo
  attr_accessor :nome
  
  def initialize(nome, preco, codigo)
    @nome = nome
    @preco = preco
    @codigo = codigo
  end
  
  # Getter personalizado
  def preco
    @preco
  end
  
  # Setter personalizado
  def preco=(novo_preco)
    raise "Preço não pode ser negativo" if novo_preco < 0
    @preco = novo_preco
  end
  
  def info
    "Produto: #{@nome} | Código: #{@codigo} | Preço: R$ #{format('%.2f', @preco)}"
  end
end

puts "\n=== MODIFICADORES DE ACESSO ==="
produto = Produto.new("Notebook", 3500.00, "NB-001")

# Acessando
puts "Nome: #{produto.nome}"
puts "Código: #{produto.codigo}"

# Modificando
produto.preco = 3200.00
puts "Novo preço: R$ #{format('%.2f', produto.preco)}"

puts produto.info

# ---------- MÉTODOS DE CLASSE (ESTÁTICOS) ----------

class Calculadora
  # Método de classe (self.)
  def self.somar(a, b)
    a + b
  end
  
  def self.subtrair(a, b)
    a - b
  end
  
  def self.multiplicar(a, b)
    a * b
  end
  
  def self.dividir(a, b)
    raise "Divisão por zero" if b == 0
    a / b
  end
  
  # Variável de classe
  @@versao = "1.0"
  
  def self.versao
    @@versao
  end
end

puts "\n=== MÉTODOS DE CLASSE ==="
puts "Soma: #{Calculadora.somar(10, 5)}"
puts "Subtração: #{Calculadora.subtrair(10, 5)}"
puts "Multiplicação: #{Calculadora.multiplicar(10, 5)}"
puts "Divisão: #{Calculadora.dividir(10, 5)}"
puts "Versão: #{Calculadora.versao}"

# ---------- MÉTODOS MÁGICOS ----------

class Usuario
  attr_reader :dados
  
  def initialize
    @dados = {}
  end
  
  # method_missing - chamado quando método inexistente é chamado
  def method_missing(nome, *args, &block)
    puts "❌ Método '#{nome}' não existe. Argumentos: #{args.join(', ')}"
    nil
  end
  
  # to_s - representação em string
  def to_s
    "Usuário: #{@dados[:nome] || 'Anônimo'}"
  end
end

puts "\n=== MÉTODOS MÁGICOS ==="
usuario = Usuario.new
usuario.metodo_inexistente("teste", 123)
puts usuario

# ---------- EXEMPLO PRÁTICO - SISTEMA DE PEDIDOS ----------

class Pedido
  attr_reader :itens, :status
  
  def initialize
    @itens = []
    @status = "aberto"
  end
  
  def adicionar_item(nome, quantidade, preco)
    @itens << { nome: nome, quantidade: quantidade, preco: preco }
  end
  
  def calcular_total
    @itens.sum { |item| item[:quantidade] * item[:preco] }
  end
  
  def finalizar
    raise "Pedido vazio não pode ser finalizado" if @itens.empty?
    @status = "finalizado"
    true
  end
  
  def resumo
    resumo = "PEDIDO - Status: #{@status}\n"
    resumo += "Itens:\n"
    @itens.each_with_index do |item, index|
      resumo += "  #{index + 1}. #{item[:nome]} x#{item[:quantidade]} = R$ #{format('%.2f', item[:quantidade] * item[:preco])}\n"
    end
    resumo += "Total: R$ #{format('%.2f', calcular_total)}"
    resumo
  end
end

puts "\n=== SISTEMA DE PEDIDOS ==="
pedido = Pedido.new
pedido.adicionar_item("Camiseta", 2, 49.90)
pedido.adicionar_item("Calça Jeans", 1, 129.90)
pedido.adicionar_item("Tênis", 1, 199.90)

puts pedido.resumo
puts "Status: #{pedido.status}"

begin
  pedido.finalizar
  puts "✅ Pedido finalizado com sucesso!"
rescue => e
  puts "❌ Erro: #{e.message}"
end

# ---------- EXERCÍCIOS ----------
# 1. Crie uma classe Carro com propriedades e métodos
# 2. Crie uma classe ContaBancaria com saldo, depósito e saque
# 3. Crie uma classe Aluno com notas e calcula média
# 4. Implemente validações nos setters