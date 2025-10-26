<?php
$conexion = new mysqli("localhost", "fersibaja", "Sibaja123", "tarea5");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
