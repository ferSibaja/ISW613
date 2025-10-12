<?php
require __DIR__.'/db.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM epp WHERE id_epp=:id");
$stmt->execute([':id'=>$id]);
$data = $stmt->fetch();
if(!$data){ header('Location: index.php'); exit; }
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Editar EPP</title>
<style>
  body{font-family:system-ui; padding:20px}
  label{display:block; margin:.6rem 0 .2rem; font-weight:600}
  input,select{width:320px; max-width:100%; padding:.55rem; border:1px solid #ccc; border-radius:8px}
  button,a{margin-top:1rem; display:inline-block; padding:.55rem .9rem; border-radius:8px; border:1px solid #111; background:#111; color:#fff; text-decoration:none}
</style>
</head>
<body>
  <h1>Editar EPP #<?= (int)$data['id_epp'] ?></h1>
  <form action="guardar.php" method="post">
    <input type="hidden" name="accion" value="actualizar">
    <input type="hidden" name="id_epp" value="<?= (int)$data['id_epp'] ?>">

    <label>Nombre del equipo *</label>
    <input name="nombre_equipo" required maxlength="100" value="<?= htmlspecialchars($data['nombre_equipo']) ?>">

    <label>Cantidad disponible</label>
    <input type="number" name="cantidad_disponible" min="0" value="<?= (int)$data['cantidad_disponible'] ?>">

    <label>Estado</label>
    <select name="estado">
      <?php
        $estados=['Nuevo','Usado','Dañado','En mantenimiento'];
        foreach($estados as $e){
          $sel = ($e===($data['estado']??'')) ? 'selected':'';
          echo "<option $sel>".htmlspecialchars($e)."</option>";
        }
      ?>
    </select>

    <label>Fecha de adquisición</label>
    <input type="date" name="fecha_adquisicion" value="<?= htmlspecialchars($data['fecha_adquisicion'] ?? '') ?>">

    <label>Fecha de vencimiento</label>
    <input type="date" name="fecha_vencimiento" value="<?= htmlspecialchars($data['fecha_vencimiento'] ?? '') ?>">

    <div>
      <button type="submit">Guardar cambios</button>
      <a href="index.php">Volver</a>
    </div>
  </form>
</body>
</html>
