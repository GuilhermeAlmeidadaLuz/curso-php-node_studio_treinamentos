<?php
echo "04/06/2025";
// ✅ is_array($array) = verificar se uma determinada variável é um array
// ✅ in_array($valor, $array) = verifica se um determinado valor existe em alguma posição do array
// ✅ array_keys($array) = retorna um novo array com as chaves do array passado como parâmetro
/*
 * array_values($array) = retorna um novo array com os valores do array passado como parâmetro
 * array_merge($array1, $array2) = agrega o conteúdo dos dois arrays
 * array_pop($array) = exclui a última posição do array
 * array_shift($array) = exclui a primeira posição do array
 * array_unshift($arr, "valor") = adiciona um ou mais elementos no início do array
 * array_push($array, "valor", "valor") = adiciona um ou mais elementos no final de um array
 * array_combine($keys, $values) = mescla os dois arrays passados
 * array_sum() = calcula a soma dos elementos de um array
 * explode("/", "20/01/2001") = transforma string em array
 * implode("-", $arr) = transforma array em string
*/
echo "Funções de Arrays #2" . "<hr>";
$nomes = array("Rodrigo", "Felipe", "Maria", "José");
$nomes2 = array("Primo" => "Rodrigo", "Vizinho" => "Felipe", "Mãe" => "Maria", "Pai" => "José");

// array_values()
echo 'array_values($array)' . '<br>';
$values = array_values($nomes2);
print_r($values);

// array_merge()
echo '<hr> array_merge($array1, $array2)' . '<br><br>';
$carros = array("Camaro", "Uno", "Gol");
$motos = array("Pop100", "50cc", "cb1000");
print_r(array_merge($carros, $motos));
echo "<br><br>";

$veiculos = array_merge($carros, $motos);
print_r($veiculos);

// array_pop()
echo "<hr>" . 'array_pop()' . "<br>";
print_r($carros);
echo '<br>Excluído com pop: ' . array_pop($carros) . '<br>';
print_r($carros);

echo "<br><br>Aplicando array_pop novamente:";
array_pop($carros);
echo "<br>";
print_r($carros);

// array_shift()
echo "<hr>" . 'array_shift()' . "<br>";
$carros[] = "Uno";
$carros[] = "Gol";

print_r($carros);

echo '<br>Excluído pela mudança com shift: ' . array_shift($carros) .'<br>';
print_r($carros);

echo "<br><br>Aplicando array_shift novamente:";
array_shift($carros);
echo "<br> O que ficou: ";
print_r($carros);

?>