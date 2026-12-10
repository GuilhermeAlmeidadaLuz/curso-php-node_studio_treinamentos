<?php
echo "04/06/2025";
// ✅ is_array($array) = verificar se uma determinada variável é um array
// ✅ in_array($valor, $array) = verifica se um determinado valor existe em alguma posição do array
// ✅ array_keys($array) = retorna um novo array com as chaves do array passado como parâmetro

// ✅ array_values($array) = retorna um novo array com os valores do array passado como parâmetro
// ✅ array_merge($array1, $array2) = agrega o conteúdo dos dois arrays
// ✅ array_pop($array) = exclui a última posição do array
// ✅ array_shift($array) = exclui a primeira posição do array
/*
 * array_unshift($arr, "valor") = adiciona um ou mais elementos no início do array
 * array_push($array, "valor", "valor") = adiciona um ou mais elementos no final de um array
 * array_combine($keys, $values) = mescla os dois arrays passados
 * array_sum() = calcula a soma dos elementos de um array
 * explode("/", "20/01/2001") = transforma string em array
 * implode("-", $arr) = transforma array em string
*/
echo "Funções de Arrays #3" . "<hr>";

$frutas = array("Uva", "Laranja", "Maça");
print_r($frutas);

// array_unshift()
echo '<hr><br>' . 'array_unshift($array, "valor")' . '<br>';
array_unshift($frutas, "Manga", "Acerola", "Morango");
echo "<br>";
print_r($frutas);

// array_push()
echo '<br><hr> array_push($array, "valor", "valor")' . '<br><br>';
array_push($frutas, "Goiaba", "Maracujá");
echo "<br>";
print_r($frutas);

// array_combine()
echo "<hr>" . 'array_combine()' . "<br>";
$keys = array("Campeão", "Vice", "Terceiro");
$values = array("Flamengo", "Real Madrid", "Liverpool");

$times = array_combine($keys, $values); // forma array associativo
print_r($times);
echo "<br>";

// array_sum()
echo "<hr>" . 'array_sum()' . "<br>";
$soma = array(5, 6, 10, 8);
echo array_sum($soma);

echo "<br>";
$soma = array(7.8, 5.5, 10, 7.2);
$total = array_sum($soma);
echo $total;

?>