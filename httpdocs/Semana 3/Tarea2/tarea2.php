<?php

// Establece la zona horaria a la de tu ubicación
date_default_timezone_set('America/Costa_Rica');

// Usa la función date() para obtener y formatear la fecha y hora
$fecha = date('d/m/Y');

//Mostrar fecha y titulos del formulario
echo("<div>Fecha: $fecha</div>");
echo("<h1>Bienvenido a TU RAYO!</h1>");
echo("<p>Ingrese los siguientes datos por favor:</p>");

//Formulario para solicitar y recibir la información para el registro del usuario
echo(
     '<form method="post" action="print4.php">
        <label for="identificacion">Identificación:</label><br>
        <input type="text" name="identificacion" id="identificacion" required><br><br>

        <label for="nombre">Nombre:</label><br>
        <input type="text" name="nombre" id="nombre" required><br><br>

        <label for="apellido1">Primer Apellido:</label><br>
        <input type="text" name="apellido1" id="apellido1" required><br><br>

        <label for="apellido2">Segundo Apellido:</label><br>
        <input type="text" name="apellido2" id="apellido2" required><br><br>

        <label for="departamento">Departamento:</label><br><br>
        <select name="departamento" id="departamento" required>
            <option value="">Seleccione...</option>
            <option value="Financiero">Financiero</option>
            <option value="Gerencia">Gerencia</option>
            <option value="Ventas">Ventas</option>
            <option value="TI">TI</option>
        </select><br><br>

        <input type="submit" value="Registrar">
    </form>'
);

?>


