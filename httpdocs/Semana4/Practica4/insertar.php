<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Insertar EPP</title>
<style>
  body{font-family:system-ui; padding:20px}
  label{display:block; margin:.6rem 0 .2rem; font-weight:600}
  input,select{width:320px; max-width:100%; padding:.55rem; border:1px solid #ccc; border-radius:8px}
  button,a{margin-top:1rem; display:inline-block; padding:.55rem .9rem; border-radius:8px; border:1px solid #111; background:#111; color:#fff; text-decoration:none}
</style>
</head>
<body>
  <h1>Insertar EPP</h1>
  <form action="guardar.php" method="post">
    <input type="hidden" name="accion" value="crear">

    <label>Nombre del equipo *</label>
    <input name="nombre_equipo" required maxlength="100">

    <label>Cantidad disponible</label>
    <input type="number" name="cantidad_disponible" min="0" value="0">

    <label>Estado</label>
    <select name="estado">
      <option>Nuevo</option>
      <option>Usado</option>
      <option>Dañado</option>
      <option>En mantenimiento</option>
    </select>

    <label>Fecha de adquisición</label>
    <input type="date" name="fecha_adquisicion">

    <label>Fecha de vencimiento</label>
    <input type="date" name="fecha_vencimiento">

    <div>
      <button type="submit">Guardar</button>
      <a href="index.php">Volver</a>
    </div>
  </form>
</body>
</html>
