<?php
require __DIR__.'/db.php';
$id = (int)($_GET['id'] ?? 0);
$stmt=$pdo->prepare("SELECT * FROM epp WHERE id_epp=:id");
$stmt->execute([':id'=>$id]);
$r=$stmt->fetch();
if(!$r){ header('Location:index.php'); exit; }
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Ver EPP</title>
<style>
  body{font-family:system-ui; padding:20px}
  dl{display:grid; grid-template-columns:180px 1fr; gap:8px}
  dt{font-weight:700} dd{margin:0}
  a.btn{display:inline-block; margin-top:1rem; padding:.55rem .9rem; border-radius:8px; border:1px solid #111; background:#111; color:#fff; text-decoration:none}
</style>
</head>
<body>
  <h1>Detalle de EPP #<?= (int)$r['id_epp'] ?></h1>
  <dl>
    <dt>Nombre equipo</dt><dd><?= htmlspecialchars($r['nombre_equipo']) ?></dd>
    <dt>Cantidad</dt><dd><?= (int)$r['cantidad_disponible'] ?></dd>
    <dt>Estado</dt><dd><?= htmlspecialchars($r['estado'] ?? '') ?></dd>
    <dt>Fecha adquisición</dt><dd><?= htmlspecialchars($r['fecha_adquisicion'] ?? '') ?></dd>
    <dt>Fecha vencimiento</dt><dd><?= htmlspecialchars($r['fecha_vencimiento'] ?? '') ?></dd>
  </dl>
  <a class="btn" href="index.php">Volver</a>
</body>
</html>
