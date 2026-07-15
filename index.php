<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Atividades PHP</title>
</head>
<body>

<h2>1. O Primeiro Miau</h2>
<?php
echo "Miau, mundo!";
?>

<hr>

<h2>2. Identidade Felina</h2>
<?php
$nome = "Mingau";
echo "O nome do gato é: $nome";
?>

<hr>

<h2>3. Contador de Sachês</h2>
<?php
$frango = 5;
$peixe = 3;
$total = $frango + $peixe;

echo "Total de sachês: $total";
?>

<hr>

<h2>4. Nome Completo (Concatenação)</h2>
<?php
$primeiroNome = "Mingau";
$sobrenome = "Joshua";

echo $primeiroNome . " " . $sobrenome;
?>

<hr>

<h2>5. Hora do Lanche (If)</h2>
<?php
$estaComFome = true;

if ($estaComFome) {
    echo "Hora de miar por comida!";
} else {
    echo "Hora de tirar uma soneca.";
}
?>

<hr>

<h2>6. Verificador de Idade</h2>
<?php
$idadeDoGato = 8;

if ($idadeDoGato > 7) {
    echo "O gato é Sênior.";
} else {
    echo "O gato é Jovem.";
}
?>

<hr>

<h2>7. Lista de Compras (Arrays)</h2>
<?php
$favoritos = array("Ratinho de borracha", "Caixa de papelão", "Catnip");

echo "Segundo item: " . $favoritos[1];
?>

<hr>

<h2>8. Função de Ronronar</h2>
<?php
function fazerCarinho($nome) {
    return "$nome está ronronando... Purrr!";
}

echo fazerCarinho("Mingau");
?>

</body>
</html>