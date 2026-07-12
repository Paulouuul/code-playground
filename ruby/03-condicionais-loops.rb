# ========================================
# AULA 3: CONDICIONAIS E LOOPS
# ========================================

# ---------- CONDICIONAIS ----------

idade = 20
tem_carteira = true

# IF/ELSE
if idade >= 18 && tem_carteira
  puts "Pode dirigir"
elsif idade >= 18 && !tem_carteira
  puts "Precisa de carteira de motorista"
else
  puts "Não pode dirigir"
end

# IF (forma inline)
puts "É maior de idade" if idade >= 18

# UNLESS (negativa do if)
puts "É menor de idade" unless idade >= 18

# TERNÁRIO
status = idade >= 18 ? "Maior de idade" : "Menor de idade"
puts "Status: #{status}"

# CASE (equivalente ao switch)
dia = Date.today.wday  # 0 (Domingo) a 6 (Sábado)

case dia
when 1, 2, 3, 4, 5
  puts "Dia útil"
when 6, 7
  puts "Final de semana"
else
  puts "Dia inválido"
end

# CASE com condicionais
nota = 8.5
case nota
when 9..10
  puts "A - Excelente"
when 7...9
  puts "B - Bom"
when 5...7
  puts "C - Regular"
else
  puts "D - Insuficiente"
end

# ---------- LOOPS ----------

# WHILE
i = 1
while i <= 5
  print "#{i} "
  i += 1
end
puts

# WHILE (forma inline)
i = 1
print "#{i} " while (i += 1) <= 5
puts

# UNTIL (equivalente ao while com condição negativa)
i = 1
until i > 5
  print "#{i} "
  i += 1
end
puts

# FOR
for i in 1..10
  print "#{i} "
end
puts

# EACH (mais ruby way)
(1..10).each do |i|
  print "#{i} "
end
puts

# TIMES
5.times do |i|
  print "#{i + 1} "
end
puts

# ---------- FOREACH ----------

nomes = ["Ana", "Carlos", "Mariana", "Pedro"]

# Só valores
nomes.each do |nome|
  puts nome
end

# Com índice
nomes.each_with_index do |nome, indice|
  puts "[#{indice}] #{nome}"
end

# ---------- BREAK E NEXT ----------

puts "Break (pular 5):"
for i in 1..10
  break if i == 5
  print "#{i} "
end
puts

puts "Next (pular pares):"
for i in 1..10
  next if i.even?
  print "#{i} "
end
puts

# ---------- EXEMPLO PRÁTICO: TABUADA ----------

def tabuada(numero)
  puts "Tabuada do #{numero}:"
  1.upto(10) do |i|
    resultado = numero * i
    puts "#{numero} x #{i} = #{resultado}"
  end
  puts
end

tabuada(7)

# ---------- EXEMPLO COM ARRAYS ----------

alunos = [
  { nome: "João", nota: 8.5 },
  { nome: "Maria", nota: 7.0 },
  { nome: "Pedro", nota: 9.5 },
  { nome: "Ana", nota: 6.0 }
]

puts "APROVADOS E REPROVADOS:"
alunos.each do |aluno|
  status = aluno[:nota] >= 7 ? "✅ Aprovado" : "❌ Reprovado"
  puts "#{aluno[:nome]} - Nota: #{aluno[:nota]} - #{status}"
end

# ---------- EXERCÍCIOS ----------
# 1. Crie um loop que imprima números de 1 a 20
# 2. Pule os números divisíveis por 3
# 3. Crie um sistema de classificação de nota (A, B, C, D, F)
# 4. Calcule a soma de 1 a 100 usando loop