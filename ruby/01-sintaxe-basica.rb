# ========================================
# AULA 1: SINTAXE BÁSICA DO RUBY
# ========================================

# ---------- VARIÁVEIS ----------

# String
nome = "João Silva"
cidade = 'São Paulo'
puts "Meu nome é #{nome}"  # Interpolação

# Integer
idade = 25
ano = 2024
saldo = -100

# Float
altura = 1.75
preco = 99.99

# Boolean
ativo = true
logado = false
maior_idade = idade >= 18

# Nil (equivalente ao null)
vazio = nil
nao_definido  = nil

# ---------- CONSTANTES ----------

APP_NAME = "Meu Sistema"
APP_VERSION = "1.0.0"

puts "#{APP_NAME} v#{APP_VERSION}"

# ---------- TIPOS E VERIFICAÇÃO ----------

puts "Tipo de nome: #{nome.class}"
puts "Tipo de idade: #{idade.class}"
puts "Tipo de ativo: #{ativo.class}"

# Verificando tipos
puts "É string? #{nome.is_a?(String)}"
puts "É inteiro? #{idade.is_a?(Integer)}"
puts "É nil? #{vazio.nil?}"

# ---------- CONVERSÃO DE TIPOS ----------

numero_string = "123"
numero_inteiro = numero_string.to_i
numero_float = "45.67".to_f

puts "String para int: #{numero_inteiro}"
puts "String para float: #{numero_float}"

# ---------- SYMBOLS (IMPORTANTE EM RAILS) ----------

# Symbol é como uma string imutável e única
:meu_simbolo
:status_ativo

# Symbols usam menos memória que strings
status = :ativo
puts "Tipo: #{status.class}"  # Symbol

# ---------- RANGES ----------

(1..5).each { |i| print i }  # 1 2 3 4 5
puts
(1...5).each { |i| print i }  # 1 2 3 4
puts

# ---------- EXERCÍCIOS ----------
# 1. Crie uma variável com seu nome
# 2. Crie uma variável com sua idade
# 3. Crie uma constante com o ano atual
# 4. Verifique se você é maior de idade