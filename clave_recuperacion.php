<?php
session_start();
include "php/conexion_be.php";

// Verificar si el usuario pasó por la verificación de seguridad
if (!isset($_SESSION['recovery_verified']) || !$_SESSION['recovery_verified']) {
    header("Location: recuperar_clave.php");
    exit;
}

// Verificar si ya está logueado
if (isset($_SESSION['ID_USUARIO'])) {
    header("Location: Bienvenida.php");
    exit;
}

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nueva_clave = $_POST['nueva_clave'];
    $confirmar_clave = $_POST['confirmar_clave'];
    $usuario_id = $_SESSION['recovery_user_id'];
    
    if ($nueva_clave === $confirmar_clave) {
        if (strlen($nueva_clave) >= 6) {
            // Hash de la nueva contraseña
            $clave_hash = password_hash($nueva_clave, PASSWORD_DEFAULT);
            
            // Actualizar contraseña
            $stmt = $conexion->prepare("UPDATE usuario SET Clave = ? WHERE ID_USUARIO = ?");
            $stmt->bind_param("si", $clave_hash, $usuario_id);
            
            if ($stmt->execute()) {
                $success_message = "Contraseña restablecida correctamente. Ya puedes iniciar sesión con tu nueva contraseña.";
                
                // Limpiar sesión de recuperación
                unset($_SESSION['recovery_verified']);
                unset($_SESSION['recovery_user_id']);
            } else {
                $error_message = "Error al restablecer la contraseña. Por favor, intenta nuevamente.";
            }
            
            $stmt->close();
        } else {
            $error_message = "La contraseña debe tener al menos 6 caracteres.";
        }
    } else {
        $error_message = "Las contraseñas no coinciden.";
    }
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contraseña - Parroquia San Pablo Apóstol</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Estilos similares a los anteriores */
        /* ... (usar los mismos estilos que en recuperar_clave.php) ... */
    </style>
</head>
<body>
    <div class="logo">
        <i class="fas fa-church"></i>
        <h1>Parroquia San Pablo Apóstol</h1>
    </div>
    
    <main>
        <?php if (!empty($error_message)): ?>
            <div class="notification error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success_message)): ?>
            <div class="notification success">
                <i class="fas fa-check-circle"></i>
                <?php echo $success_message; ?>
            </div>
            
            <div class="back-link">
                <a href="index.php">
                    <i class="fas fa-sign-in-alt"></i> Ir al Inicio de Sesión
                </a>
            </div>
        <?php else: ?>
            <form action="" method="post">
                <h2>Establecer Nueva Contraseña</h2>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" placeholder="Nueva Contraseña" required name="nueva_clave" minlength="6">
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" placeholder="Confirmar Contraseña" required name="confirmar_clave">
                </div>
                
                <button type="submit">
                    <i class="fas fa-sync-alt"></i> Cambiar Contraseña
                </button>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>