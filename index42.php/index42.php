<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=<, initial-scale=1.0">
    <title>Atv1PHP</title>
</head>
<body>
<?php 
$x = 10;
$y = 5;

echo "Resultados entre 10 e 5 das quatro operações básicas: <br>";

echo "Adição: ",       $x + $y. "<br>";
echo "Subtração: ",    $x - $y. "<br>";
echo "Mutiplicação: ", $x * $y. "<br>";
echo "Divisão: ",      $x / $y. "<br>";

$z = $x / $y;

if( $z > 2){
    echo "o resultado da divisao é maior que 2.";}
        elseif( $z == 2){
            echo "o resultado da divisao é exatamente 2.";}
else {
    echo "o resultado da divisao é menor que 2.";}
   
?>
</body>
</html>