<?php
//Asignación de variables
$lCuadrado=5;
$bRectangulo =8; 
$alRectangulo=10;
$bTriangulo =5; 
$alTriangulo=10;
$radioCirculo = 7;            
$diagonalMayorRombo = 10;     
$diagonalMenorRombo = 6;   

//Calculo de areas
$areaCuadrado = $lCuadrado * $lCuadrado;
$areaRectangulo = $bRectangulo * $alRectangulo;
$areaTriangulo = ($bTriangulo * $alTriangulo) / 2;
$areaCirculo = pi() * pow($radioCirculo, 2);
$areaRombo = ($diagonalMayorRombo * $diagonalMenorRombo) / 2;

//Mostrar area de las figuras solicitadas 
echo"<h1>Áreas calculadas de las figuras: <h1>";

echo"<h2>Cuadrado<h2>";
echo"Lado: ". $lCuadrado . "<br>";
echo"Área: ". $areaCuadrado;

echo"<h2>Rectangulo<h2>";
echo"Base: ". $bRectangulo . "<br>";
echo"Altura: ". $alRectangulo ."<br>";
echo"Área: ". $areaRectangulo;

echo"<h2>Triangulo<h2>";
echo "Base: " . $bTriangulo . "<br>";
echo "Altura: " . $alTriangulo . "<br>";
echo "Área: " . $areaTriangulo . "<br>";

echo "<h2>Círculo</h2>";
echo "Radio: " . $radioCirculo . "<br>";
echo "Área: " . number_format($areaCirculo, 2) . "<br>";

echo "<h2>Rombo</h2>";
echo "Diagonal Mayor: " . $diagonalMayorRombo . "<br>";
echo "Diagonal Menor: " . $diagonalMenorRombo . "<br>";
echo "Área: " . $areaRombo . "<br>";
?>