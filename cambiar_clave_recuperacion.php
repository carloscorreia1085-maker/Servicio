<?php
session_start();
include "php/conexion_be.php";

// Verificar si está autorizado para cambiar la contraseña
if (!isset($_SESSION['recovery_user_id']) || !isset($_SESSION['recovery_verified'])) {
    header("Location: recuperar_clave.php");
    exit;
}

// Procesar cambio de contraseña
$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nueva_clave = trim($_POST['nueva_clave']);
    $confirmar_clave = trim($_POST['confirmar_clave']);
    $usuario_id = $_SESSION['recovery_user_id'];

    // Validaciones
    if (empty($nueva_clave) || empty($confirmar_clave)) {
        $error_message = "Por favor, completa todos los campos.";
    } elseif ($nueva_clave !== $confirmar_clave) {
        $error_message = "Las contraseñas no coinciden.";
    } elseif (strlen($nueva_clave) < 8) {
        $error_message = "La contraseña debe tener al menos 8 caracteres.";
    } else {
        // Hash de la nueva contraseña
        $hash_clave = password_hash($nueva_clave, PASSWORD_DEFAULT);
        
        // Actualizar contraseña en la base de datos
        $stmt = $conexion->prepare("UPDATE usuario SET Clave = ? WHERE ID_USUARIO = ?");
        $stmt->bind_param("si", $hash_clave, $usuario_id);
        
        if ($stmt->execute()) {
            $success_message = "Contraseña actualizada correctamente.";
            
            // Limpiar variables de sesión y redirigir después de 3 segundos
            unset($_SESSION['recovery_user_id']);
            unset($_SESSION['recovery_verified']);
            unset($_SESSION['recovery_pregunta_codigo']);
            
            // Redirigir automáticamente después de 3 segundos
            header("Refresh: 3; URL=index.php");
        } else {
            $error_message = "Error al actualizar la contraseña. Intenta nuevamente.";
        }
        
        $stmt->close();
    }
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contraseña</title>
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

        .password-info {
            background-color: #e0f2fe;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #1e40af;
            font-size: 0.9rem;
        }

        .password-strength {
            margin-top: 5px;
            height: 5px;
            background: #e0e0e0;
            border-radius: 3px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            background: #dc2626;
            transition: width 0.3s, background 0.3s;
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
                <p>Serás redirigido automáticamente al inicio de sesión...</p>
            </div>
        <?php else: ?>
            <form action="" method="post">
                <h2>Establecer Nueva Contraseña</h2>
                
                <div class="password-info">
                    <p><strong>Requisitos de seguridad:</strong></p>
                    <ul>
                        <li>Mínimo 8 caracteres</li>
                        <li>La contraseña debe coincidir en ambos campos</li>
                    </ul>
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" placeholder="Nueva Contraseña" required name="nueva_clave" id="nueva_clave" minlength="8">
                </div>
                
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" placeholder="Confirmar Contraseña" required name="confirmar_clave" id="confirmar_clave" minlength="8">
                </div>
                
                <div class="password-strength">
                    <div class="password-strength-bar" id="password-strength-bar"></div>
                </div>
                
                <button type="submit">
                    <i class="fas fa-save"></i> Cambiar Contraseña
                </button>
            </form>
        <?php endif; ?>
        
        <div class="back-link">
            <a href="recuperar_clave.php">
                <i class="fas fa-arrow-left"></i> Volver atrás
            </a>
        </div>
    </main>

    <script>
        // Validación visual de fortaleza de contraseña
        document.getElementById('nueva_clave').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('password-strength-bar');
            let strength = 0;
            
            if (password.length >= 8) strength += 25;
            if (password.match(/[a-z]+/)) strength += 25;
            if (password.match(/[A-Z]+/)) strength += 25;
            if (password.match(/[0-9]+/)) strength += 25;
            
            strengthBar.style.width = strength + '%';
            
            if (strength < 50) {
                strengthBar.style.background = '#dc2626';
            } else if (strength < 75) {
                strengthBar.style.background = '#f59e0b';
            } else {
                strengthBar.style.background = '#10b981';
            }
        });

        // Validación de coincidencia de contraseñas
        document.getElementById('confirmar_clave').addEventListener('input', function() {
            const nuevaClave = document.getElementById('nueva_clave').value;
            const confirmarClave = this.value;
            
            if (confirmarClave && nuevaClave !== confirmarClave) {
                this.style.borderColor = '#dc2626';
            } else {
                this.style.borderColor = '#e0e0e0';
            }
        });
    </script>
</body>
</html>