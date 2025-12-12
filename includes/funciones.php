<?php
// ==============================
// CONEXIÓN A BASE DE DATOS
// ==============================
require_once __DIR__ . '/../config/db.php';

// ==============================
// HELPERS GENERALES
// ==============================

/**
 * Escapar HTML (protección XSS)
 */
function h($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// ==============================
// VALIDACIONES
// ==============================

function validate_user_input($values) {
    $errors = [];

    if (trim($values['nombre'] ?? '') === '') {
        $errors['nombre'] = 'Nombre obligatorio';
    }

    if (trim($values['email'] ?? '') === '') {
        $errors['email'] = 'Email obligatorio';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email no válido';
    }

    if (trim($values['rol'] ?? '') === '') {
        $errors['rol'] = 'Rol obligatorio';
    }

    return $errors;
}

// ==============================
// CONSULTAS USUARIOS (CRUD)
// ==============================

function obtener_usuarios() {
    global $conexion;
    $stmt = $conexion->query(
        "SELECT id, nombre, email, rol, fecha_alta
         FROM usuarios
         ORDER BY id DESC"
    );
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function find_user($id) {
    global $conexion;
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function find_user_by_email($email) {
    global $conexion;
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function insertar_usuario($values, $password) {
    global $conexion;

    $sql = "INSERT INTO usuarios (nombre, email, rol, clave, fecha_alta)
            VALUES (?, ?, ?, ?, NOW())";

    $stmt = $conexion->prepare($sql);
    return $stmt->execute([
        trim($values['nombre']),
        trim($values['email']),
        $values['rol'],
        password_hash($password, PASSWORD_DEFAULT)
    ]);
}

function update_user($id, $values, $password = null) {
    global $conexion;

    if ($password !== null && $password !== '') {
        $sql = "UPDATE usuarios
                SET nombre = ?, email = ?, rol = ?, clave = ?
                WHERE id = ?";
        $params = [
            $values['nombre'],
            $values['email'],
            $values['rol'],
            password_hash($password, PASSWORD_DEFAULT),
            $id
        ];
    } else {
        $sql = "UPDATE usuarios
                SET nombre = ?, email = ?, rol = ?
                WHERE id = ?";
        $params = [
            $values['nombre'],
            $values['email'],
            $values['rol'],
            $id
        ];
    }

    $stmt = $conexion->prepare($sql);
    return $stmt->execute($params);
}

function delete_user($id) {
    global $conexion;
    $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
    return $stmt->execute([$id]);
}
