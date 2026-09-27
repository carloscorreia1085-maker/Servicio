<?php

include "conexion_be.php";

$nombre_usuario = $_POST['Nombre_Usuario2'];
$correo2 = $_POST['Correo2'];

// Consulta preparada para evitar inyección SQL
$stmt = $conexion->prepare("SELECT * FROM usuario WHERE Nombre_Usuario=? AND Correo=?");
$stmt->bind_param("ss", $nombre_usuario, $correo2);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    header("Location: ../recuperar_clave.php?error=1");
    exit();
}

if ($result->num_rows > 0) {
    header("Location: ../php/reestablecer_clave.php?Nombre_Usuario=$nombre_usuario&Correo=$correo2");
    exit();
} else {
    header("Location: ../recuperar_clave.php?error=1");
    exit();
}

$stmt->close();
$conexion->close();
?>