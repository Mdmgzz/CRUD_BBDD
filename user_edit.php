<?php
require 'includes/funciones.php';

// obtener el ID del usuario desde la URL
$id = $_GET['id'] ?? null;
$user = $id ? find_user($id) : null;

if (!$user) {
    echo "Usuario no encontrado";
    exit;
}

$values = $user;
$errors = [];

// Procesar POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $values['nombre'] = $_POST['nombre'] ?? '';
    $values['email']  = $_POST['email'] ?? '';
    $values['rol']    = $_POST['rol'] ?? '';
    $password         = $_POST['password'] ?? '';

    // Validar datos
    $errors = validate_user_input($values);

    // Comprobar email duplicado (excluyendo al propio usuario)
    if (empty($errors['email'])) {
        $other = find_user_by_email(trim($values['email']));
        if ($other && (int)$other['id'] !== (int)$id) {
            $errors['email'] = 'Email ya registrado';
        }
    }

    // Actualizar si no hay errores
    if (empty($errors)) {
        update_user($id, $values, $password);
        header('Location: user_index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Editar usuario</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">
  <header class="header">
    <div class="brand">
        <span class="logo">U</span>
        <div>Editar usuario</div>
    </div>
    <div class="actions">
      <a href="user_index.php">Volver</a>
    </div>
  </header>

  <form method="post" class="card">

    <div class="form-row">
      <div>
        <label>Nombre</label>
        <input name="nombre" type="text" value="<?= h($values['nombre']) ?>">
        <div class="small error"><?= $errors['nombre'] ?? '' ?></div>
      </div>

      <div>
        <label>Email</label>
        <input name="email" type="email" value="<?= h($values['email']) ?>">
        <div class="small error"><?= $errors['email'] ?? '' ?></div>
      </div>

      <div class="full">
        <label>Rol</label>
        <select name="rol">
          <option value="">— seleccionar —</option>
          <option value="administrador" <?= $values['rol']=='administrador'?'selected':'' ?>>Administrador</option>
          <option value="editor" <?= $values['rol']=='editor'?'selected':'' ?>>Editor</option>
          <option value="visitante" <?= $values['rol']=='visitante'?'selected':'' ?>>Visitante</option>
        </select>
        <div class="small error"><?= $errors['rol'] ?? '' ?></div>
      </div>

      <div class="full">
        <label>Nueva contraseña (dejar en blanco para no cambiarla)</label>
        <input name="password" type="password">
      </div>
    </div>

    <div class="actions-row">
      <button class="btn positive" type="submit">Guardar</button>
      <a class="btn ghost" href="user_index.php">Cancelar</a>
    </div>
  </form>
</div>

</body>
</html>
