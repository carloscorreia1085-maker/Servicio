<?php

session_start();
if (!isset($_SESSION['usuario_recuperacion']) || !isset($_SESSION['correo_recuperacion'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Contraseña</title>
    <style>
        /* ...tu CSS aquí... */
    </style>
</head>
<body>
    <header>
        <h1>Cambiar Contraseña</h1>
    </header>
    <main>
        <form action="actualizar_clave.php" method="post" class="formulario__login">
            <input type="hidden" name="Nombre_Usuario" value="<?php echo $_SESSION['usuario_recuperacion']; ?>">
            <input type="hidden" name="Correo" value="<?php echo $_SESSION['correo_recuperacion']; ?>">
            <h2>Ingresa tu nueva contraseña</h2>
            <input type="password" placeholder="Nueva Contraseña" required name="Clave2" minlength="6" maxlength="20">
            <button type="submit">Restablecer</button>
        </form>
    </main>
</body>
</html>