<?php

function addTwo(&$x){
        $x = $x + 2;
    echo $x;
}

$x = 10;
$mayor = 5;
addTwo($x);
addTwo($mayor);
echo $x ;
echo $mayor;

?>