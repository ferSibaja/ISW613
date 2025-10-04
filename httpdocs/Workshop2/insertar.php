<?php
// Incluir la conexión
include("conexion.php");

// Obtener los datos del formulario
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];

$nombreMayus= strtoupper($nombre);
$apellidoMayus= strtoupper($apellido);
$correoMayus= strtoupper($correo);
$telefonoMayus= strtoupper($telefono);


// Preparar la consulta
$sql = "INSERT INTO usuarios (nombre, apellido, correo, telefono) 
        VALUES ('$nombreMayus', '$apellidoMayus', '$correoMayus', '$telefonoMayus')";

// Ejecutar la consulta
if ($conn->query($sql) === TRUE) {
    echo "<h2>Registro exitoso</h2>";
    echo "<p><a href='index.php'>Volver al formulario</a></p>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Cerrar conexión
$conn->close();
?>
