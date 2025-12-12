<?php
require 'includes/funciones.php';

$errors = [];
$values = ['nombre'=>'','email'=>'','rol'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $values['nombre'] = $_POST['nombre'] ?? '';
    $values['email']  = $_POST['email'] ?? '';
    $values['rol']    = $_POST['rol'] ?? '';
    $password         = $_POST['password'] ?? '';

    // Validación base
    $errors = validate_user_input($values);

    // Contraseña obligatoria al crear
    if ($password === '') {
        $errors['password'] = 'Contraseña obligatoria';
    }

    // Email duplicado
    if (empty($errors['email'])) {
        $existing = find_user_by_email(trim($values['email']));
        if ($existing) {
            $errors['email'] = 'Email ya registrado';
        }
    }

    // Insertar usuario
    if (empty($errors)) {
        insertar_usuario($values, $password);
        header('Location: user_index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Crear usuario</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">

  <!-- HEADER -->
  <header class="header">
    <div class="brand">
      <span class="logo">U</span>
      <div>Crear usuario</div>
    </div>
    <div class="actions">
      <a href="user_index.php">Volver</a>
    </div>
  </header>

  <!-- FORMULARIO -->
  <form method="post" class="card" novalidate>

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
          <option value="">— Seleccionar rol —</option>
          <option value="administrador" <?= $values['rol']=='administrador'?'selected':'' ?>>Administrador</option>
          <option value="editor" <?= $values['rol']=='editor'?'selected':'' ?>>Editor</option>
          <option value="visitante" <?= $values['rol']=='visitante'?'selected':'' ?>>Visitante</option>
        </select>
        <div class="small error"><?= $errors['rol'] ?? '' ?></div>
      </div>

      <div class="full">
        <label>Contraseña</label>
        <input name="password" type="password">
        <div class="small error"><?= $errors['password'] ?? '' ?></div>
      </div>
    </div>

    <div class="actions-row">
      <button class="btn positive" type="submit">Crear usuario</button>
      <a class="btn ghost" href="user_index.php">Cancelar</a>
    </div>

  </form>
</div>

</body>
</html>
