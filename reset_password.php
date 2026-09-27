<?php
session_start();
include "php/conexion_be.php";

// Verificar si el token es válido
$token_valido = false;
$error_message = '';
$success_message = '';

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    
    // Verificar si el token existe y no ha expirado
    $stmt = $conexion->prepare("SELECT ID_USUARIO FROM usuario WHERE token_recuperacion = ? AND expiracion_token > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $token_valido = true;
        $user_id = $result->fetch_assoc()['ID_USUARIO'];
        
        // Procesar el cambio de contraseña
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nueva_clave = $_POST['nueva_clave'];
            $confirmar_clave = $_POST['confirmar_clave'];
            
            if ($nueva_clave === $confirmar_clave) {
                if (strlen($nueva_clave) >= 6) {
                    // Hash de la nueva contraseña
                    $clave_hash = password_hash($nueva_clave, PASSWORD_DEFAULT);
                    
                    // Actualizar contraseña y limpiar token
                    $stmt2 = $conexion->prepare("UPDATE usuario SET Clave = ?, token_recuperacion = NULL, expiracion_token = NULL WHERE ID_USUARIO = ?");
                    $stmt2->bind_param("si", $clave_hash, $user_id);
                    
                    if ($stmt2->execute()) {
                        $success_message = "Contraseña restablecida correctamente. Ya puedes iniciar sesión con tu nueva contraseña.";
                        $token_valido = false; // Para mostrar el mensaje de éxito en lugar del formulario
                    } else {
                        $error_message = "Error al restablecer la contraseña. Por favor, intenta nuevamente.";
                    }
                    
                    $stmt2->close();
                } else {
                    $error_message = "La contraseña debe tener al menos 6 caracteres.";
                }
            } else {
                $error_message = "Las contraseñas no coinciden.";
            }
        }
    } else {
        $error_message = "El enlace de recuperación es inválido o ha expirado.";
    }
    
    $stmt->close();
} else {
    $error_message = "Enlace de recuperación no proporcionado.";
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña - Parroquia San Pablo Apóstol</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
            url('https://images.pexels.com/photos/372326/pexels-photo-372326.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 1.5rem;
            color: white;
        }
        
        .logo i {
            font-size: 3rem;
            margin-bottom: 0.5rem;
            color: #fbbf24;
        }
        
        .logo h1 {
            font-size: 1.8rem;
            font-weight: 600;
        }

        main {
            background: white;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        form h2 {
            color: #1e3a8a;
            font-size: 1.5rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 1rem;
        }
        
        .input-group {
            position: relative;
        }
        
        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }
        
        .input-group .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            cursor: pointer;
        }

        input {
            padding: 1rem 1rem 1rem 45px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        input:focus {
            outline: none;
            border-color: #1a73e8;
            box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.2);
        }

        button {
            background: #1e3a8a;
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }

        button:hover {
            background: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 58, 138, 0.3);
        }
        
        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .back-link a {
            color: #1e3a8a;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
        
        .notification {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .error {
            background-color: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        .success {
            background-color: #d1fae5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            main {
                padding: 1.5rem;
            }
            
            .logo h1 {
                font-size: 1.5rem;
            }
        }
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
        <?php elseif ($token_valido): ?>
            <form action="" method="post">
                <h2>Restablecer Contraseña</h2>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" placeholder="Nueva Contraseña" required name="nueva_clave" id="nueva_clave" minlength="6">
                    <i class="fas fa-eye toggle-password" id="toggleNuevaClave"></i>
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" placeholder="Confirmar Contraseña" required name="confirmar_clave" id="confirmar_clave">
                    <i class="fas fa-eye toggle-password" id="toggleConfirmarClave"></i>
                </div>
                
                <button type="submit">
                    <i class="fas fa-sync-alt"></i> Restablecer Contraseña
                </button>
            </form>
        <?php else: ?>
            <div class="back-link">
                <a href="recuperar_clave.php">
                    <i class="fas fa-arrow-left"></i> Volver a Recuperación de Contraseña
                </a>
            </div>
        <?php endif; ?>
    </main>

    <script>
        // Funcionalidad para mostrar/ocultar contraseñas
        document.getElementById('toggleNuevaClave').addEventListener('click', function() {
            togglePassword('nueva_clave', this);
        });
        
        document.getElementById('toggleConfirmarClave').addEventListener('click', function() {
            togglePassword('confirmar_clave', this);
        });
        
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>