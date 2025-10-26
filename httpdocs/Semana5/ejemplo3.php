<?php

function makeCoffee( $type = "Capuccino"){
    
    return "Making a cup of $type. <br>";

}

echo makeCoffee();

echo makeCoffee(null);

echo makeCoffee("Espresso");


?>