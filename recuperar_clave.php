<?php
// Iniciar sesión AL PRINCIPIO del archivo
session_start();

include "php/conexion_be.php";

// Verificar si ya está logueado
if (isset($_SESSION['ID_USUARIO'])) {
    header("Location: Bienvenida.php");
    exit;
}

// Definir preguntas de seguridad (solo códigos y textos genéricos)
$preguntas_codigos = [
    "mascota" => "Pregunta sobre mascota",
    "ciudad" => "Pregunta sobre lugar de nacimiento", 
    "madre" => "Pregunta sobre familiar",
    "amigo" => "Pregunta sobre amistad",
    "comida" => "Pregunta sobre preferencia personal"
];

// Inicializar variables
$error_message = '';
$pregunta_codigo = '';
$usuario_id = '';
$mostrar_paso2 = false;

// Verificar si ya tenemos datos de paso 1 en sesión
if (isset($_SESSION['recovery_user_id']) && isset($_SESSION['recovery_pregunta_codigo'])) {
    $usuario_id = $_SESSION['recovery_user_id'];
    $pregunta_codigo = $_SESSION['recovery_pregunta_codigo'];
    $mostrar_paso2 = true;
}

// Procesar solicitud de recuperación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['step1'])) {
        // Paso 1: Verificar usuario
        $usuario = trim($_POST['Nombre_Usuario2']);
        
        if (!empty($usuario)) {
            $stmt = $conexion->prepare("SELECT ID_USUARIO, pregunta_seguridad FROM usuario WHERE Nombre_Usuario = ?");
            $stmt->bind_param("s", $usuario);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                $usuario_id = $user['ID_USUARIO'];
                $pregunta_codigo = $user['pregunta_seguridad'];
                
                // Guardar en sesión
                $_SESSION['recovery_user_id'] = $usuario_id;
                $_SESSION['recovery_pregunta_codigo'] = $pregunta_codigo;
                $_SESSION['recovery_username'] = $usuario;
                
                // Marcar para mostrar paso 2
                $mostrar_paso2 = true;
            } else {
                $error_message = "El usuario no existe.";
                // Limpiar sesión en caso de error
                unset($_SESSION['recovery_user_id']);
                unset($_SESSION['recovery_pregunta_codigo']);
                unset($_SESSION['recovery_username']);
            }
            
            $stmt->close();
        } else {
            $error_message = "Por favor ingresa un nombre de usuario.";
        }
        
    } elseif (isset($_POST['step2'])) {
        // Paso 2: Verificar respuesta
        if (!isset($_SESSION['recovery_user_id']) || !isset($_SESSION['recovery_pregunta_codigo'])) {
            $error_message = "Sesión expirada. Por favor, comienza de nuevo.";
            // Limpiar sesión
            unset($_SESSION['recovery_user_id']);
            unset($_SESSION['recovery_pregunta_codigo']);
            unset($_SESSION['recovery_username']);
            $mostrar_paso2 = false;
        } else {
            $respuesta = trim($_POST['respuesta_seguridad']);
            $usuario_id = $_SESSION['recovery_user_id'];
            $pregunta_codigo = $_SESSION['recovery_pregunta_codigo'];
            
            if (!empty($respuesta)) {
                $stmt = $conexion->prepare("SELECT respuesta_seguridad FROM usuario WHERE ID_USUARIO = ?");
                $stmt->bind_param("i", $usuario_id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows === 1) {
                    $user = $result->fetch_assoc();
                    
                    if (password_verify($respuesta, $user['respuesta_seguridad'])) {
                        // Respuesta correcta, redirigir a cambio de contraseña
                        $_SESSION['recovery_verified'] = true;
                        header("Location: cambiar_clave_recuperacion.php");
                        exit;
                    } else {
                        $error_message = "Respuesta incorrecta. Intenta nuevamente.";
                        $mostrar_paso2 = true; // Mantener en paso 2
                    }
                } else {
                    $error_message = "Error en la verificación. Intenta nuevamente.";
                    $mostrar_paso2 = true;
                }
                
                $stmt->close();
            } else {
                $error_message = "Por favor ingresa tu respuesta.";
                $mostrar_paso2 = true;
            }
        }
    } elseif (isset($_POST['reset'])) {
        // Botón para reiniciar el proceso
        unset($_SESSION['recovery_user_id']);
        unset($_SESSION['recovery_pregunta_codigo']);
        unset($_SESSION['recovery_username']);
        $mostrar_paso2 = false;
        $error_message = '';
    }
}

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - Pregunta de Seguridad</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Mantener los estilos anteriores */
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

        input, select {
            padding: 1rem 1rem 1rem 45px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        input:focus, select:focus {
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

        .button-secondary {
            background: #6b7280;
            margin-top: 10px;
        }

        .button-secondary:hover {
            background: #374151;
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

        .pregunta-info {
            background-color: #e0f2fe;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #1e40af;
        }

        .user-info {
            background-color: #f0f9ff;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            text-align: center;
            color: #1e40af;
            font-weight: 500;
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
        
        <!-- Debug temporal - remover después -->
        <?php if (isset($_GET['debug'])): ?>
            <div style="background: #f3f4f6; padding: 10px; margin-bottom: 15px; font-size: 12px;">
                <strong>Debug:</strong><br>
                Mostrar paso 2: <?php echo $mostrar_paso2 ? 'Sí' : 'No'; ?><br>
                Session recovery_user_id: <?php echo isset($_SESSION['recovery_user_id']) ? $_SESSION['recovery_user_id'] : 'No'; ?><br>
                Session recovery_pregunta_codigo: <?php echo isset($_SESSION['recovery_pregunta_codigo']) ? $_SESSION['recovery_pregunta_codigo'] : 'No'; ?><br>
                POST method: <?php echo $_SERVER['REQUEST_METHOD']; ?><br>
                Session ID: <?php echo session_id(); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!$mostrar_paso2): ?>
        <!-- Paso 1: Ingresar nombre de usuario -->
        <form action="" method="post">
            <h2>Recuperar Contraseña - Paso 1</h2>
            
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" placeholder="Nombre de Usuario" required name="Nombre_Usuario2" value="<?php echo isset($_POST['Nombre_Usuario2']) ? htmlspecialchars($_POST['Nombre_Usuario2']) : ''; ?>">
            </div>
            
            <button type="submit" name="step1">
                <i class="fas fa-arrow-right"></i> Continuar
            </button>
        </form>
        <?php else: ?>
        <!-- Paso 2: Responder pregunta de seguridad -->
        <form action="" method="post">
            <h2>Recuperar Contraseña - Paso 2</h2>
            
            <?php if (isset($_SESSION['recovery_username'])): ?>
            <div class="user-info">
                <i class="fas fa-user"></i> Usuario: <?php echo htmlspecialchars($_SESSION['recovery_username']); ?>
            </div>
            <?php endif; ?>
            
            <div class="pregunta-info">
                <p><strong>Por seguridad, no mostramos la pregunta completa.</strong></p>
                <p>Responde la pregunta que elegiste durante tu registro:</p>
                <p><em><?php echo isset($preguntas_codigos[$pregunta_codigo]) ? $preguntas_codigos[$pregunta_codigo] : 'Pregunta de seguridad'; ?></em></p>
            </div>
            
            <div class="input-group">
                <i class="fas fa-key"></i>
                <input type="text" placeholder="Tu respuesta" required name="respuesta_seguridad">
            </div>
            
            <button type="submit" name="step2">
                <i class="fas fa-check"></i> Verificar respuesta
            </button>
            
            <button type="submit" name="reset" class="button-secondary">
                <i class="fas fa-undo"></i> Comenzar de nuevo
            </button>
        </form>
        <?php endif; ?>
        
        <div class="back-link">
            <a href="index.php">
                <i class="fas fa-arrow-left"></i> Volver al Inicio de Sesión
            </a>
        </div>
    </main>
</body>
</html>