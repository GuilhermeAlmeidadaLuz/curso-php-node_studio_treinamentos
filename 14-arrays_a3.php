03/06/2025
<hr>
</hr>

<?php
// Arrays - aula 13

// $carro1 = "BMW";
// $carro2 = "Veloster";
// $carro3 = "Hilux";

// ideal é criar um array para isso:
$carros = array("BMW", "Veloster", "Hilux");

// echo $carros;   // erro
print_r($carros);   // função específica para exibir na tela o array
echo "<hr>";
// índices automáticos:
echo $carros[0], "<hr>"; // com especificação de índice a exibição funciona
echo $carros[1], "<hr>";
echo $carros[2], "<hr>";

// índices criados:
echo "<br>Segundo array de carros: <br></br>";
$carros2 = array(1 => "Mustang", 2 => "Ferrari", 3 => "Corolla");
print_r($carros2);
echo "<hr>";

echo $carros2[1], "<hr>";
echo $carros2[2], "<hr>";
echo $carros2[3], "<hr>";

// inserção no array:
$carros2[] = "Amarok";  // sem especificar índice, insere ao final
print_r($carros2);
echo "<hr>";

$carros2[10] = "Camaro"; // insere no índice especificado
echo "Carro na posição 10: $carros2[10]", "<br>";
print_r($carros2);
echo "<hr>";

$motos = array();
print_r($motos);
echo "<br>";

$motos[] = "Yamaha";
print_r($motos);
echo "<br>";

$motos[] = "Honda";
print_r($motos);
echo "<br>";

$motos[5] = "Suzuki";
echo "<br>Moto inserida na posição 5 do array motos: $motos[5]", "<br></br>";

print_r($motos);
echo "<hr>";

$clientes = ["Rodrigo", "Felipe", "Bia"];
print_r($clientes);
echo "<hr><br>";

// Aula 13:
echo "<hr> Aula 13 - Arrays 2<br>";

// Count
echo count($carros), "<br>";
echo count($motos), "<br>";
$totalCLientes = count($clientes);
echo $totalCLientes, "<br>";
echo "<hr>";

// Foreach
foreach ($clientes as $valor) {
    echo $valor . "<br>";
}

// Aula 14:
echo "<hr> Aula 14 - Arrays 3 <br>";

// Arrays associativos
$pessoa = array("nome"=> "Guilherme", "idade"=> 21, "altura" => 1.75);
echo "<br>".$pessoa["nome"]."<br>";

$pessoa["cidade"] = "Boa Vista";
print_r($pessoa);
echo "<br>";

foreach($pessoa as $indice => $valor) {
    echo $indice.":".$valor."<br>";
}

echo "<hr>";
// Arrays multidimensionais
$times = array("cariocas"=> array("vasco", "flamengo", "botafogo"),
        "paulistas"=> array("campeao"=>"santos", "vice"=>"são paulo", "terceiro"=>"palmeiras"),
        "baianos"=> array("bahia", "vitoria", "itabuna")
    );
echo $times["cariocas"][1];
echo "<br>";

foreach($times["paulistas"] as $indice => $valor) {
    echo $indice.":".$valor."<br>";
};
?>