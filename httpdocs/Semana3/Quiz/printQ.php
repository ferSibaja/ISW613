<?php
$num1 = $_POST['num1'];
$num2 = $_POST['num2'];
$operacion = $_POST['operacion'];
$suma= $num1 + $num2;
$resta= $num1 - $num2;
$multiplicacion= $num1 * $num2;
$division= $num1 / $num2;

echo("<h1>Operaciones matemáticas</h1>");
echo("Primer número: ". $num1 ."<br>");
echo("Segundo número: ". $num2 ."<br>");
echo("Operación seleccionada: ". $operacion ."<br>");

if($operacion == "Suma"){
    echo("<p>El resultado de la suma es: $suma </p>");
}elseif($operacion == "Resta")
{
    echo("<p>El resultado de la suma es: $resta </p>");

}elseif ($operacion == "Multiplicacion") {

    echo("<p>El resultado de la suma es: $multiplicacion </p>");

}elseif ($operacion == "Division") {

    echo("<p>El resultado de la suma es: $division </p>");

}

?>