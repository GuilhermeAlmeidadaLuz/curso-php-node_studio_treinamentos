<?php
echo "04/06/2025";
/*
 * is_array($array) = verificar se uma determinada variável é um array
 * in_array($valor, $array) = verifica se um determinado valor existe em alguma posição do array
 * array_keys($array) = retorna um novo array com as chaves do array passado como parâmetro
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
echo "Funções de Arrays #1"."<hr>";
$nomes = array("Rodrigo", "Felipe", "Maria", "José");

// is_array()
echo 'is_array($array)'.'<br>';
echo is_array($nomes)."<br>";
var_dump( (is_array($nomes) ) );

if(is_array($nomes)):
    echo "é um array";
else:
    echo "não é um array";
endif;

// in_array
echo '<hr> in_array($valor, $array)'.'<br>';

echo in_array("Rodrigo", $nomes)."<br>";
if (in_array("Elsa", $nomes)):
    echo "Existe no array";
else:
    echo "Não existe no array";
endif;

// array_keys()
echo "<hr>".'array_keys()'."<br>";

$nomes2 = array("Primo"=>"Rodrigo", "Vizinho"=>"Felipe", "Mãe"=>"Maria", "Pai"=>"José");
$keys = array_keys($nomes2);
print_r($keys);
?>