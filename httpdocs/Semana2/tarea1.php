<?php
//Declarar variables
$num1= $_REQUEST['num1'];
$num2= $_REQUEST['num2'];
$num3= $_REQUEST['num3'];

//Muestro los números escritos
echo("<h1>Sumas de tres números</h1>");
echo("<p>Estos tres números se recibieron por medio de la URL<p>");
echo "-El primer número es: ". $num1 ."<br>";
echo "-El segundo número es: ". $num2 ."<br>";
echo "-El tercer número es: ". $num3 ."<br>";

//Suma
$suma = $num1 + $num2 + $num3;

//Muestro la suma
echo"<p><strong>La suma de los números es: $suma </strong></p>";

?>