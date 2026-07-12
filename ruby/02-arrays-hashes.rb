# ========================================
# AULA 2: ARRAYS E HASHES
# ========================================

# ---------- ARRAYS ----------

# Criação
frutas = ["Maçã", "Banana", "Laranja"]
numeros = [10, 20, 30, 40, 50]

# Acessando
puts "Primeira fruta: #{frutas[0]}"
puts "Última fruta: #{frutas[-1]}"

# Adicionando elementos
frutas << "Morango"        # Adiciona no final
frutas.push("Pêra")        # Adiciona no final
frutas.unshift("Abacaxi")  # Adiciona no início

# Removendo
frutas.pop        # Remove o último
frutas.shift      # Remove o primeiro
frutas.delete_at(2)  # Remove por índice
frutas.delete("Banana")  # Remove por valor

puts "Frutas: #{frutas.join(', ')}"

# ---------- ARRAYS COM OPERADORES ----------

# Soma de arrays
array1 = [1, 2, 3]
array2 = [4, 5, 6]
soma = array1 + array2  # [1, 2, 3, 4, 5, 6]

# Subtração
diferenca = [1, 2, 2, 3] - [2, 3]  # [1]

# Multiplicação
repeticao = [1, 2] * 3  # [1, 2, 1, 2, 1, 2]

# ---------- HASHES (EQUIVALENTE A ARRAYS ASSOCIATIVOS) ----------

# Criação com => (hash rocket)
pessoa = {
  "nome" => "Maria",
  "idade" => 28,
  "cidade" => "Rio de Janeiro"
}

# Criação com símbolos (mais comum em Rails)
pessoa = {
  nome: "Maria",
  idade: 28,
  cidade: "Rio de Janeiro"
}

# Acessando
puts "Nome: #{pessoa[:nome]}"
puts "Idade: #{pessoa[:idade]}"

# Adicionar novo campo
pessoa[:email] = "maria@email.com"

# Percorrer hash
pessoa.each do |chave, valor|
  puts "#{chave}: #{valor}"
end

# ---------- ARRAYS DE HASHES ----------

turma = [
  { nome: "João", notas: [8.5, 7.0, 9.5] },
  { nome: "Ana", notas: [9.0, 8.5, 10.0] }
]

puts "Aluno: #{turma[0][:nome]}"
puts "Notas: #{turma[0][:notas].join(', ')}"
puts "Média: #{turma[0][:notas].sum / turma[0][:notas].length}"

# ---------- MÉTODOS DE ARRAY ----------

numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10]

puts "Soma: #{numeros.sum}"
puts "Média: #{numeros.sum / numeros.length.to_f}"
puts "Máximo: #{numeros.max}"
puts "Mínimo: #{numeros.min}"

# Filtrar números pares
pares = numeros.select { |n| n.even? }
puts "Pares: #{pares.join(', ')}"

# Mapear (multiplicar por 2)
dobro = numeros.map { |n| n * 2 }
puts "Dobro: #{dobro.join(', ')}"

# Reduzir (somar)
soma = numeros.reduce(:+)
puts "Soma com reduce: #{soma}"

# ---------- STRINGS ----------

texto = "  Olá, mundo! Este é um texto de exemplo.  "

puts "Original: '#{texto}'"
puts "Tamanho: #{texto.length} caracteres"
puts "Trim: '#{texto.strip}'"
puts "Maiúsculo: #{texto.upcase}"
puts "Minúsculo: #{texto.downcase}"

# Buscar posição
posicao = texto.index('mundo')
puts "Posição de 'mundo': #{posicao}"

# Substituir
novo_texto = texto.gsub('mundo', 'Ruby')
puts "Substituído: #{novo_texto}"

# Dividir string em array
palavras = texto.strip.split
puts "Palavras: #{palavras.join(', ')}"

# ---------- EXERCÍCIOS ----------
# 1. Crie um array com 5 nomes de cidades
# 2. Ordene o array em ordem alfabética
# 3. Crie um hash com dados de um produto
# 4. Calcule a média de um array de notas