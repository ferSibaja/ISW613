<?php
require __DIR__.'/db.php';
$id = (int)($_GET['id'] ?? 0);

// Si viene POST, borrar y volver
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $idp=(int)($_POST['id_epp'] ?? 0);
  if ($idp>0){
    $stmt=$pdo->prepare("DELETE FROM epp WHERE id_epp=:id");
    $stmt->execute([':id'=>$idp]);
  }
  header('Location: index.php'); exit;
}

// Traer registro para mostrar en confirmación
$stmt=$pdo->prepare("SELECT * FROM epp WHERE id_epp=:id");
$stmt->execute([':id'=>$id]);
$r=$stmt->fetch();
if(!$r){ header('Location:index.php'); exit; }
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Eliminar EPP</title>
<style>
  body{font-family:system-ui; padding:20px}
  .warn{background:#fff7ed; border:1px solid #fed7aa; padding:12px; border-radius:10px; max-width:560px}
  form{margin-top:12px}
  button,a{padding:.55rem .9rem; border-radius:8px; border:1px solid #111; background:#111; color:#fff; text-decoration:none}
  a{background:#6b7280; border-color:#6b7280}
</style>
</head>
<body>
  <h1>Eliminar EPP #<?= (int)$r['id_epp'] ?></h1>
  <div class="warn">
    <strong>¿Seguro que deseas eliminar este registro?</strong>
    <p><b><?= htmlspecialchars($r['nombre_equipo']) ?></b> (Cantidad: <?= (int)$r['cantidad_disponible'] ?>)</p>
    <form method="post">
      <input type="hidden" name="id_epp" value="<?= (int)$r['id_epp'] ?>">
      <button type="submit">Sí, eliminar</button>
      <a href="index.php">Cancelar</a>
    </form>
  </div>
</body>
</html>
