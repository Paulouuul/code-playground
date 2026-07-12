# ========================================
# AULA 4: MÉTODOS
# ========================================

# ---------- MÉTODOS BÁSICOS ----------

def saudacao(nome)
  "Olá, #{nome}! Seja bem-vindo(a)!"
end

def soma(a, b)
  a + b
end

def calcular_media(notas)
  notas.sum / notas.length.to_f
end

puts "MÉTODOS BÁSICOS:"
puts saudacao("João")
puts "Soma: #{soma(10, 20)}"
puts "Média: #{calcular_media([7, 8, 9, 10])}"

# ---------- PARÂMETROS COM VALOR PADRÃO ----------

def apresentar(nome, cidade = "desconhecida", idade = 0)
  "Nome: #{nome}, Cidade: #{cidade}, Idade: #{idade} anos"
end

puts "\nPARÂMETROS COM VALOR PADRÃO:"
puts apresentar("Maria", "São Paulo", 25)
puts apresentar("João", "Rio")  # Idade padrão 0
puts apresentar("Ana")  # Cidade e idade padrão

# ---------- MÉTODOS COM RETORNO MÚLTIPLO ----------

def get_usuario
  { nome: "Pedro", email: "pedro@email.com", idade: 30, ativo: true }
end

usuario = get_usuario
puts "\nRETORNO MÚLTIPLO:"
puts "Nome: #{usuario[:nome]}"
puts "Email: #{usuario[:email]}"

# ---------- BLOQUES E PROC ----------

# Blocks (blocos anônimos)
numeros = [1, 2, 3, 4, 5]

# Com do/end
numeros.each do |n|
  puts n * 2
end

# Com {}
numeros.each { |n| puts n * 2 }

# ---------- PROCS (Funções anônimas armazenáveis) ----------

multiplicar = Proc.new { |a, b| a * b }
puts "\nPROC:"
puts "Multiplicação: #{multiplicar.call(5, 3)}"
puts "Multiplicação: #{multiplicar[5, 3]}"

# ---------- LAMBDAS (Outro tipo de função anônima) ----------

dividir = lambda { |a, b| a / b }
puts "\nLAMBDA:"
puts "Divisão: #{dividir.call(10, 2)}"

# Diferenças entre Proc e Lambda
# Lambda: cheque de argumentos rigoroso, retorno controlado
# Proc: cheque de argumentos flexível, retorno pode sair do método pai

# ---------- MÉTODOS COM ARRAYS ----------

numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]

# Select (filter)
pares = numeros.select { |n| n.even? }

# Map (transform)
quadrados = numeros.map { |n| n * n }

# Reduce (soma)
soma = numeros.reduce(:+)

puts "\nOPERAÇÕES COM ARRAYS:"
puts "Pares: #{pares.join(', ')}"
puts "Quadrados: #{quadrados.join(', ')}"
puts "Soma total: #{soma}"

# ---------- MÉTODO VARIÁVEL (Vários parâmetros) ----------

def calcular(*numeros)
  total = numeros.sum
  media = total / numeros.length.to_f
  { total: total, media: media, quantidade: numeros.length }
end

resultado = calcular(10, 20, 30, 40, 50)
puts "\nMÉTODO VARIÁVEL:"
puts "Total: #{resultado[:total]}"
puts "Média: #{resultado[:media]}"
puts "Quantidade: #{resultado[:quantidade]}"

# ---------- MÉTODOS RECURSIVOS ----------

def fatorial(n)
  return 1 if n <= 1
  n * fatorial(n - 1)
end

puts "\nMÉTODO RECURSIVO:"
puts "Fatorial de 5: #{fatorial(5)}"
puts "Fatorial de 7: #{fatorial(7)}"

# ---------- VALIDAÇÃO COM MÉTODOS ----------

def validar_email(email)
  email =~ /^[^\s@]+@[^\s@]+\.[^\s@]+$/ ? true : false
end

def validar_telefone(telefone)
  telefone.gsub!(/[^0-9]/, '')
  telefone.length >= 10 && telefone.length <= 11
end

def formatar_preco(valor)
  "R$ #{format('%.2f', valor)}"
end

puts "\nVALIDAÇÕES:"
puts "Email válido? #{validar_email('joao@email.com') ? 'Sim' : 'Não'}"
puts "Telefone válido? #{validar_telefone('11999999999') ? 'Sim' : 'Não'}"
puts "Preço: #{formatar_preco(1999.90)}"

# ---------- MÉTODO DE ALTA ORDEM ----------

def executar_operacao(a, b, operacao)
  operacao.call(a, b)
end

soma_fn = ->(x, y) { x + y }
multiplica_fn = ->(x, y) { x * y }

puts "\nMÉTODOS DE ALTA ORDEM:"
puts "Soma: #{executar_operacao(10, 5, soma_fn)}"
puts "Multiplicação: #{executar_operacao(10, 5, multiplica_fn)}"

# ---------- EXERCÍCIOS ----------
# 1. Crie um método que verifica se um número é primo
# 2. Crie um método que formata um CPF
# 3. Crie um método que calcula o IMC
# 4. Crie um método que gera um relatório de um array