<?php
echo "04/06/2025";
// #1:
// ✅ is_array($array) = verificar se uma determinada variável é um array
// ✅ in_array($valor, $array) = verifica se um determinado valor existe em alguma posição do array
// ✅ array_keys($array) = retorna um novo array com as chaves do array passado como parâmetro
// #2:
// ✅ array_values($array) = retorna um novo array com os valores do array passado como parâmetro
// ✅ array_merge($array1, $array2) = agrega o conteúdo dos dois arrays
// ✅ array_pop($array) = exclui a última posição do array
// ✅ array_shift($array) = exclui a primeira posição do array
// #3:
// ✅ array_unshift($arr, "valor") = adiciona um ou mais elementos no início do array
// ✅ array_push($array, "valor", "valor") = adiciona um ou mais elementos no final de um array
// ✅ array_combine($keys, $values) = mescla os dois arrays passados
// ✅ array_sum() = calcula a soma dos elementos de um array
/* #4:
 * explode("/", "20/01/2001") = transforma string em array
 * implode("-", $arr) = transforma array em string
*/
echo "<br>Funções de Arrays #4" . "<hr>";

// explode():
echo '<br>' . 'explode(delimiter, string)' . '<br>';
$data = "04/06/2025";
$novaData = explode('/', $data);
print_r($novaData);

echo "<br>";
$frase = "meu nome não é johnny";

$array = explode(" ", $frase);
print_r($array);

// implode()
echo '<hr><br>' . 'implode(delimiter, array)' . '<br>';
$nomes = array("Rodrigo", "Carlos", "Neusa", "Tayna");

$string = implode(", ", $nomes);

echo $string;


// explode e combine juntos
echo '<hr><br>' . 'explode e combine juntos:' . '<br>';

$periodo = array("dia", "mês", "ano");
$data = "19/06/2025";

$data_explodida = explode("/", $data);

$data_info = array_combine($periodo, $data_explodida);

echo "Dia: " . $data_info["dia"] . " Mês: " . $data_info["mês"] . " Ano: " . $data_info["ano"];

?>