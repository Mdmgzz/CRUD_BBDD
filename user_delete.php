<?php
require 'includes/funciones.php';

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: user_index.php');
    exit;
}

// Validar ID
$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: user_index.php');
    exit;
}

// Eliminar usuario
delete_user($id);

// Redirigir siempre al listado
header('Location: user_index.php');
exit;
