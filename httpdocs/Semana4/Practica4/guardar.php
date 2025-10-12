<?php
require __DIR__.'/db.php';

$accion = $_POST['accion'] ?? '';
$id     = (int)($_POST['id_epp'] ?? 0);
$nombre = trim($_POST['nombre_equipo'] ?? '');
$cant   = (int)($_POST['cantidad_disponible'] ?? 0);
$estado = trim($_POST['estado'] ?? 'Nuevo');
$fadq   = $_POST['fecha_adquisicion'] ?? null;
$fven   = $_POST['fecha_vencimiento'] ?? null;

if ($nombre === '') { exit('El nombre del equipo es obligatorio'); }
if ($fadq === '') $fadq = null;
if ($fven === '') $fven = null;

if ($accion === 'crear') {
  $sql = "INSERT INTO epp (nombre_equipo,cantidad_disponible,estado,fecha_adquisicion,fecha_vencimiento)
          VALUES (:n,:c,:e,:fa,:fv)";
  $stmt=$pdo->prepare($sql);
  $stmt->execute([':n'=>$nombre,':c'=>$cant,':e'=>$estado,':fa'=>$fadq,':fv'=>$fven]);
  header('Location: index.php'); exit;
}

if ($accion === 'actualizar' && $id>0) {
  $sql = "UPDATE epp SET nombre_equipo=:n, cantidad_disponible=:c, estado=:e,
          fecha_adquisicion=:fa, fecha_vencimiento=:fv WHERE id_epp=:id";
  $stmt=$pdo->prepare($sql);
  $stmt->execute([':n'=>$nombre,':c'=>$cant,':e'=>$estado,':fa'=>$fadq,':fv'=>$fven,':id'=>$id]);
  header('Location: index.php'); exit;
}

header('Location: index.php'); // fallback
