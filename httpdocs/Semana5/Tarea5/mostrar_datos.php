<?php
include 'cargar_datos.php';

// Calcular los totales
$totalVenta = 0;
$totalImpuesto = 0;
foreach ($ventas as $v) {
    $totalVenta += $v['monto_total'];
    $totalImpuesto += $v['impuesto'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tabla de Ventas</title>
    <style>
        table {
            border-collapse: collapse;
            width: 70%;
            margin: 30px auto;
        }
        th, td {
            border: 1px solid #555;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        tfoot {
            font-weight: bold;
            background-color: #e6ffe6;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Registro de Ventas</h2>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Cantidad</th>
                <th>Monto Total</th>
                <th>Gravado</th>
                <th>Monto por Unidad</th>
                <th>Impuesto (13%)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ventas as $v): ?>
                <tr>
                    <td><?= $v['fecha'] ?></td>
                    <td><?= $v['cantidad'] ?></td>
                    <td>₡<?= number_format($v['monto_total'], 2) ?></td>
                    <td><?= $v['gravado'] ? 'Sí' : 'No' ?></td>
                    <td>₡<?= number_format($v['monto_unidad'], 2) ?></td>
                    <td>₡<?= number_format($v['impuesto'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">Totales:</td>
                <td>₡<?= number_format($totalVenta, 2) ?></td>
                <td></td>
                <td></td>
                <td>₡<?= number_format($totalImpuesto, 2) ?></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
