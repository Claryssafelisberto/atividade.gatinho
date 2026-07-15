<?php


echo "Miau, mundo!";

echo "<br><br>";



$nome = "Frederico";

echo "O nome do gato é: " . $nome;

echo "<br><br>";



$sachesFrango = 5;
$sachesPeixe = 3;

$total = $sachesFrango + $sachesPeixe;

echo "Total de sachês: " . $total;

echo "<br><br>";


$primeiroNome = "Frederico";
$sobrenome = "Henrico";

echo "Nome completo: " . $primeiroNome . " " . $sobrenome;

echo "<br><br>";


$estaComFome = true;

if ($estaComFome) {
    echo "Hora de miar por comida!";
} else {
    echo "Hora de tirar uma soneca";
}

echo "<br><br>";



$idadeGato = 8;

if ($idadeGato > 7) {
    echo "O gato é Sênior";
} else {
    echo "O gato é Jovem";
}

echo "<br><br>";



$favoritos = array(
    "Ratinho de borracha",
    "Caixa de papelão",
    "Catnip"
);

echo "Segundo item favorito: " . $favoritos[1];

echo "<br><br>";


function fazerCarinho($nomeGato) {
    return $nomeGato . " está ronronando... Purrr!";
}

echo fazerCarinho("Frederico");

?>