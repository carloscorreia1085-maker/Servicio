<?php

session_start();
include("conexion_be.php");

if (
    !isset($_POST['Nombre_Usuario'], $_POST['Correo'], $_POST['Clave2']) ||
    empty($_POST['Nombre_Usuario']) ||
    empty($_POST['Correo']) ||
    empty($_POST['Clave2'])
) {
    echo "<script>
            alert('Datos incompletos.');
            window.location = '../index.php';
          </script>";
    exit();
}

$usuario = $_POST['Nombre_Usuario'];
$correo = $_POST['Correo'];
$nueva_clave = password_hash($_POST['Clave2'], PASSWORD_DEFAULT);

// Verifica que el usuario y correo existan
$query = "SELECT * FROM usuario WHERE Nombre_Usuario=? AND Correo=?";
$stmt = $conexion->prepare($query);
$stmt->bind_param("ss", $usuario, $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<script>
            alert('Usuario o correo no válido.');
            window.location = '../index.php';
          </script>";
    exit();
}

// Actualiza la contraseña
$update = $conexion->prepare("UPDATE usuario SET Clave=? WHERE Nombre_Usuario=? AND Correo=?");
$update->bind_param("sss", $nueva_clave, $usuario, $correo);

if ($update->execute()) {
    // Limpia las variables de recuperación
    unset($_SESSION['codigo_recuperacion']);
    unset($_SESSION['usuario_recuperacion']);
    unset($_SESSION['correo_recuperacion']);

    echo "<script>
            alert('¡Contraseña actualizada correctamente! Ahora puedes iniciar sesión.');
            window.location = '../index.php';
          </script>";
} else {
    echo "<script>
            alert('Error al actualizar la contraseña. Intenta de nuevo.');
            window.location = '../index.php';
          </script>";
}
?>