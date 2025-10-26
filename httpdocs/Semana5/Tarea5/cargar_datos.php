<?php
include 'conexion.php';

$sql = "SELECT * FROM ventas";
$resultado = $conexion->query($sql);

$ventas = [];

if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $montoUnidad = $fila['monto_total'] / $fila['cantidad_elementos'];
        $impuesto = $fila['gravado'] ? $fila['monto_total'] * 0.13 : 0;

        $ventas[] = [
            'fecha' => $fila['fecha'],
            'cantidad' => $fila['cantidad_elementos'],
            'monto_total' => $fila['monto_total'],
            'gravado' => $fila['gravado'],
            'monto_unidad' => $montoUnidad,
            'impuesto' => $impuesto
        ];
    }
}

include 'cerrar_conexion.php';
?>
