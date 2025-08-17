<?php

// QUESTÃO 01
// Sistema de climatização com 5 temperaturas


$temp1 = 12;
$temp2 = 18;
$temp3 = 25;
$temp4 = 32;
$temp5 = 28;

$temperaturas = [$temp1, $temp2, $temp3, $temp4, $temp5];
$soma = 0;

echo "<h2>Questão 01</h2>";
foreach ($temperaturas as $t) {
    echo "Temperatura registrada: $t °C <br>";

    if ($t > 30) {
        echo " Alerta: temperatura ALTA! <br>";
    } elseif ($t < 15) {
        echo " Alerta: temperatura BAIXA! <br>";
    } else {
        echo " Temperatura normal. <br>";
    }
    echo "<br>";
    $soma += $t;
}

$media = $soma / count($temperaturas);
echo "📊 Média das temperaturas: $media °C";
echo "<hr>";



// QUESTÃO 02
// Tabuada de um número com verificação de par/ímpar


$numero = 3;

echo "<h2>Questão 02</h2>";
for ($i = 1; $i <= 10; $i++) {
    $resultado = $numero * $i;
    echo "$numero x $i = $resultado";

    if ($resultado % 2 == 0) {
        echo " → Par<br>";
    } else {
        echo " → Ímpar<br>";
    }
}
echo "<hr>";



// QUESTÃO 03
// Loja com 5 produtos e desconto se total > 200


$p1 = 50;
$p2 = 80;
$p3 = 40;
$p4 = 60;
$p5 = 30;

$total = $p1 + $p2 + $p3 + $p4 + $p5;

echo "<h2>Questão 03</h2>";
echo "Total da compra: R$ $total <br>";

if ($total > 200) {
    $desconto = $total * 0.10;
    $final = $total - $desconto;
    echo "Desconto aplicado: R$ $desconto <br>";
    echo "Valor final com desconto: R$ $final <br>";
} else {
    echo "Sem desconto. Valor final: R$ $total <br>";
}
echo "<hr>";



// QUESTÃO 04
// Classificação de idades


$idades = [10, 15, 22, 35, 70];

echo "<h2>Questão 04</h2>";
foreach ($idades as $idade) {
    echo "Idade: $idade → ";

    if ($idade < 13) {
        echo "Criança<br>";
    } elseif ($idade < 18) {
        echo "Adolescente<br>";
    } elseif ($idade < 60) {
        echo "Adulto<br>";
    } else {
        echo "Idoso<br>";
    }
}
?>
