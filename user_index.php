<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'includes/funciones.php';

// obtener usuarios desde la base de datos
$users = obtener_usuarios();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Usuarios — lista</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">
  <header class="header">
    <div class="brand">
      <span class="logo">U</span>
      <div>Gestión de usuarios</div>
    </div>
    <div class="actions">
      <a href="user_create.php" class="primary">Crear usuario</a>
    </div>
  </header>

  <div class="card">
    <table class="table" aria-label="Lista de usuarios">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Email</th>
          <th>Rol</th>
          <th>Alta</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>

        <?php if (empty($users)): ?>
          <tr>
            <td colspan="6" class="small">No hay usuarios todavía</td>
          </tr>
        <?php else: foreach ($users as $u): ?>

          <tr>
            <td><?= h($u['id']) ?></td>
            <td><?= h($u['nombre']) ?></td>
            <td class="small"><?= h($u['email']) ?></td>
            <td><?= h($u['rol']) ?></td>
            <td class="small"><?= h($u['fecha_alta']) ?></td>
            <td class="row-actions">
              <a href="user_info.php?id=<?= urlencode($u['id']) ?>">Ver</a>
              <a href="user_edit.php?id=<?= urlencode($u['id']) ?>">Editar</a>

              <form method="post"
                    action="user_delete.php"
                    style="display:inline"
                    onsubmit="return confirm('Confirmar eliminación')">
                <input type="hidden" name="id" value="<?= h($u['id']) ?>">
                <button type="submit"
                        style="background:none;border:none;padding:0;color:red;cursor:pointer;font-size:13px">
                  Eliminar
                </button>
              </form>
            </td>
          </tr>

        <?php endforeach; endif; ?>

      </tbody>
    </table>
  </div>

  <div class="footer">Listado de usuarios</div>
</div>

</body>
</html>
