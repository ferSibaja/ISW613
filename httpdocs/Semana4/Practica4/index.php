<?php
require __DIR__.'/db.php';
$rows=$pdo->query("SELECT * FROM epp ORDER BY id_epp DESC")->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>EPP - CRUD</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
  body{font-family:system-ui,Segoe UI,Roboto,sans-serif; padding:20px}
  h1{margin:0 0 12px}
  a.btn{display:inline-flex; align-items:center; gap:8px; padding:.55rem .85rem; border-radius:10px; border:1px solid #111; background:#111; color:#fff; text-decoration:none}
  a.icon{display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; border:1px solid #e5e7eb; border-radius:8px; background:#fff; margin:0 3px}
  a.icon img{width:22px; height:22px}
  table{border-collapse:collapse; width:100%; margin-top:12px}
  th,td{border:1px solid #e5e7eb; padding:8px}
  th{background:#f8fafc; text-align:left}
  .actions{white-space:nowrap}
</style>
</head>
<body>
  <h1>Inventario de EPP</h1>

  <a class="btn" href="insertar.php">
    <img src="img/agregar.png" alt="" onerror="this.replaceWith('✏️')"> Insertar nuevo
  </a>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre equipo</th>
        <th>Cantidad</th>
        <th>Estado</th>
        <th>Fecha adquisición</th>
        <th>Fecha vencimiento</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= (int)$r['id_epp'] ?></td>
          <td><?= htmlspecialchars($r['nombre_equipo']) ?></td>
          <td><?= (int)$r['cantidad_disponible'] ?></td>
          <td><?= htmlspecialchars($r['estado'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['fecha_adquisicion'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['fecha_vencimiento'] ?? '') ?></td>
          <td class="actions">
            <a class="icon" title="Ver" href="leer.php?id=<?= (int)$r['id_epp'] ?>">
              <img src="img/ver.png" alt="Ver" onerror="this.replaceWith('🔍')">
            </a>
            <a class="icon" title="Editar" href="actualizar.php?id=<?= (int)$r['id_epp'] ?>">
              <img src="img/editar.png" alt="Editar" onerror="this.replaceWith('✏️')">
            </a>
            <a class="icon" title="Eliminar" href="eliminar.php?id=<?= (int)$r['id_epp'] ?>">
              <img src="img/eliminar.png" alt="Eliminar" onerror="this.replaceWith('🗑️')">
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
