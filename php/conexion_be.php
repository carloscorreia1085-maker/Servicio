<?php
$host = "localhost";
$dbname = "login_register_db";
$user = "root";
$password = "";

// Establecer conexión sin cerrarla
$conexion = mysqli_connect($host, $user, $password, $dbname);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Quitar cualquier mysqli_close() de este archivo
?>