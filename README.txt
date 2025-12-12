Una vez descargado el proyecto y con el servidor Apache y MariaDB en ejecución, es necesario crear la base de datos y la tabla de usuarios.

Primero, accedemos al cliente de MariaDB/MySQL desde la terminal:

```bash
/opt/lampp/bin/mysql -u root
A continuación, creamos la base de datos y la seleccionamos:


CREATE DATABASE crud_usuarios CHARACTER SET utf8mb4;
USE crud_usuarios;
Después, creamos la tabla usuarios:


CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    rol ENUM('administrador','editor','visitante') NOT NULL,
    clave VARCHAR(255) NOT NULL,
    fecha_alta DATETIME NOT NULL
);
Una vez creada la base de datos y la tabla, con el servidor Apache en ejecución, accedemos a la aplicación desde el navegador:

bash

http://localhost/CRUD_BBDD/user_index.php
Desde esta página se puede utilizar el CRUD completo de usuarios.