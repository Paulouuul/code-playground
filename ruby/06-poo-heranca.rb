# ========================================
# AULA 6: POO - HERANÇA E INTERFACES
# ========================================

# ---------- CLASSE BASE (Pai) ----------
require 'securerandom'

class Animal
  attr_reader :nome, :idade
  
  def initialize(nome, idade)
    @nome = nome
    @idade = idade
  end
  
  # Método que será sobrescrito
  def fazer_som
    "Som genérico"
  end
  
  def apresentar
    "Eu sou #{@nome}, tenho #{@idade} anos."
  end
end

# ---------- CLASSE FILHA ----------

class Cachorro < Animal
  attr_reader :raca
  
  def initialize(nome, idade, raca)
    super(nome, idade)  # Chama construtor pai
    @raca = raca
  end
  
  # Sobrescrevendo método
  def fazer_som
    "🐕 Au au!"
  end
  
  # Método específico
  def correr
    "🏃 #{@nome} está correndo!"
  end
end

class Gato < Animal
  attr_reader :cor
  
  def initialize(nome, idade, cor)
    super(nome, idade)
    @cor = cor
  end
  
  def fazer_som
    "🐱 Miau!"
  end
  
  def dormir
    "😴 #{@nome} está dormindo..."
  end
end

# ---------- MÓDULOS (EQUIVALENTE A INTERFACES/TRAITS) ----------

module Voador
  def voar
    "✈️ Estou voando!"
  end
  
  def pousar
    "🛬 Estou pousando!"
  end
end

module Nadador
  def nadar
    "🏊 Estou nadando!"
  end
end

class Pato < Animal
  include Voador
  include Nadador
  
  def initialize(nome, idade)
    super(nome, idade)
  end
  
  def fazer_som
    "🦆 Quack quack!"
  end
end

# ---------- POLIMORFISMO ----------

puts "=== POLIMORFISMO ==="

def fazer_animal_falar(animal)
  puts "#{animal.nome}: #{animal.fazer_som}"
  puts animal.apresentar
end

cachorro = Cachorro.new("Rex", 3, "Labrador")
gato = Gato.new("Mimi", 2, "Branco")
pato = Pato.new("Donald", 1)

fazer_animal_falar(cachorro)
fazer_animal_falar(gato)
fazer_animal_falar(pato)

# ---------- EXEMPLO PRÁTICO - SISTEMA DE PAGAMENTOS ----------

class Pagamento
  attr_reader :valor, :status
  
  def initialize(valor)
    @valor = valor
    @status = "pendente"
  end
  
  def processar
    raise "Método deve ser implementado"
  end
  
  def metodo
    raise "Método deve ser implementado"
  end
end

class PagamentoCartao < Pagamento
  attr_reader :numero_cartao, :bandeira
  
  def initialize(valor, numero_cartao, bandeira)
    super(valor)
    @numero_cartao = numero_cartao
    @bandeira = bandeira
  end
  
  def processar
    @status = "aprovado"
    "✅ Pagamento de R$ #{format('%.2f', @valor)} aprovado no cartão #{@bandeira}"
  end
  
  def metodo
    "Cartão #{@bandeira}"
  end
end

class PagamentoBoleto < Pagamento
  attr_reader :codigo_boleto
  
  def initialize(valor)
    super(valor)
    @codigo_boleto = gerar_codigo
  end
  
  def processar
    @status = "gerado"
    "📄 Boleto gerado! Código: #{@codigo_boleto}\nValor: R$ #{format('%.2f', @valor)}"
  end
  
  def metodo
    "Boleto"
  end
  
  private
  
  def gerar_codigo
    "BR#{rand(100000..999999).to_s.rjust(6, '0')}"
  end
end

class PagamentoPix < Pagamento
  attr_reader :chave_pix, :qrcode
  
  def initialize(valor, chave_pix)
    super(valor)
    @chave_pix = chave_pix
    @qrcode = gerar_qrcode
  end
  
  def processar
    @status = "gerado"
    "📱 Pix gerado!\nChave: #{@chave_pix}\nQR Code: #{@qrcode}\nValor: R$ #{format('%.2f', @valor)}"
  end
  
  def metodo
    "Pix"
  end
  
  private
  
  def gerar_qrcode
    "QR_#{SecureRandom.hex(8).upcase}"
  end
end

# ---------- PROCESSANDO PAGAMENTOS ----------

puts "\n=== SISTEMA DE PAGAMENTOS ==="

def processar_pagamento(pagamento)
  puts "Método: #{pagamento.metodo}"
  puts "Valor: R$ #{format('%.2f', pagamento.valor)}"
  puts pagamento.processar
  puts "Status: #{pagamento.status}"
  puts "---"
end

pagamentos = [
  PagamentoCartao.new(150.00, "4111 1111 1111 1111", "Visa"),
  PagamentoBoleto.new(89.90),
  PagamentoPix.new(250.00, "email@exemplo.com")
]

pagamentos.each { |pagamento| processar_pagamento(pagamento) }

# ---------- EXERCÍCIOS ----------
# 1. Crie uma classe Funcionario e classes filhas (Gerente, Desenvolvedor, Designer)
# 2. Implemente um módulo Imprimivel com método imprimir
# 3. Crie um sistema de formas geométricas com área e perímetro
# 4. Use módulos para adicionar logging em diferentes classes