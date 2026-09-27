<?php
include "conexion_be.php"; // Asegúrate de que este archivo existe y contiene la conexión a la base de datos
session_start();
if (!isset($_POST['codigo'])) {
    header("Location: ../index.php");
    exit();
}

$codigo_ingresado = $_POST['codigo'];
$codigo_correcto = $_SESSION['codigo_recuperacion'] ?? null;

if ($codigo_ingresado == $codigo_correcto) {
    // Permitir cambiar la contraseña
    header("Location: cambiar_clave.php");
    exit();
} else {
    echo "<script>
            alert('El código ingresado es incorrecto.');
            window.location = 'reestablecer_clave.php?Nombre_Usuario={$_SESSION['usuario_recuperacion']}&Correo={$_SESSION['correo_recuperacion']}';
          </script>";
    exit();
}
?>