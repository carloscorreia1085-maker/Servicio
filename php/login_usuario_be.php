<?php
// --- Configuración de la cookie de sesión ---
session_set_cookie_params([
    'lifetime' => 1200, // 20 minutos (1200 segundos) de duración
    'path' => '/', // <- ¡IMPORTANTE!
    'domain' => $_SERVER['HTTP_HOST'], // O tu dominio específico si es necesario
    'secure' => isset($_SERVER['HTTPS']), // true si usas HTTPS
    'httponly' => true
]);
// ---------------------------------------------

session_start(); // Ahora inicia la sesión

include "conexion_be.php";

// Recibir datos del formulario
$Usuario = $_POST["Nombre_Usuario"];
$Clave = $_POST["Clave"];

// Verificar si el usuario y la clave existen
$stmt = $conexion->prepare("SELECT ID_USUARIO, Clave, Rol FROM usuario WHERE Nombre_Usuario = ?");
if (!$stmt) {
    // Manejo de error si la preparación falla
    header("Location: ../index.php?error=db_error");
    exit();
}

$stmt->bind_param("s", $Usuario);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($id_usuario, $clave_hash, $ROL);
    $stmt->fetch();

    // Verificar si la clave proporcionada coincide con la almacenada
    if (password_verify($Clave, $clave_hash)) {
        $_SESSION['ID_USUARIO'] = $id_usuario;
        $_SESSION['Nombre_Usuario'] = $Usuario;
        $_SESSION['Rol'] = $ROL;

        if($ROL == "ADMIN") {
            $stmt->close();
            $conexion->close();
            header("Location: admin.php");
            exit();
        } elseif ($ROL == "USUARIO") {
            $stmt->close();
            $conexion->close();
            header("Location: ../Bienvenida.php");
            exit();
        }
    } else {
        // Clave incorrecta
        $stmt->close();
        $conexion->close();
        session_unset();
        session_destroy();
        header("Location: ../index.php?error=incorrect_password");
        exit();
    }
} else {
    // Usuario no existe
    $stmt->close();
    $conexion->close();
    session_unset();
    session_destroy();
    header("Location: ../index.php?error=user_not_found");
    exit();
}

// Es buena práctica cerrar la conexión si no se hizo antes
if (isset($stmt) && $stmt instanceof mysqli_stmt) $stmt->close();
if (isset($conexion) && $conexion instanceof mysqli) $conexion->close();
?>