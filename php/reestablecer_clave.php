<?php

error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
session_start();
include("conexion_be.php");

$usuario = $_GET['Nombre_Usuario'];
$correo = $_GET['Correo'];

// Verificar si el usuario y correo existen
$query = "SELECT * FROM usuario WHERE Nombre_Usuario=? AND Correo=?";
$stmt = $conexion->prepare($query);
$stmt->bind_param("ss", $usuario, $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<script>
            alert('El usuario ingresado no corresponde con el correo establecido. Por favor, intente de nuevo.');
            window.location = '../index.php';
          </script>";
    exit();
}

// Generar código de recuperación alfanumérico
function generarCodigo($longitud = 6) {
    $caracteres = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789'; // Sin caracteres ambiguos
    $codigo = '';
    for ($i = 0; $i < $longitud; $i++) {
        $codigo .= $caracteres[random_int(0, strlen($caracteres) - 1)];
    }
    return $codigo;
}
$codigo = generarCodigo(6);
$_SESSION['codigo_recuperacion'] = $codigo;
$_SESSION['usuario_recuperacion'] = $usuario;
$_SESSION['correo_recuperacion'] = $correo;

// Enviar el código por correo
$asunto = "Código de recuperación de contraseña";
$mensaje = "Tu código de recuperación es: $codigo";
$headers = "From: no-reply@tusitio.com\r\n";
mail($correo, $asunto, $mensaje, $headers);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verifica tu código</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body > pre, body > .php-error, body > b {
            display: none !important;
        }
        html, body {
            height: 100%;
        }
        body {
            min-height: 100vh;
            height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Roboto', Arial, sans-serif;
            position: relative;
        }
        .container-verifica {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(40,40,80,0.18);
            padding: 40px 32px 32px 32px;
            max-width: 370px;
            width: 100%;
            text-align: center;
            animation: fadeIn 1s;
            position: relative;
            z-index: 2;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(40px);}
            to { opacity: 1; transform: translateY(0);}
        }
        .container-verifica h1 {
            font-family: 'Montserrat', Arial, sans-serif;
            font-size: 2.1rem;
            color: #2575fc;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .container-verifica h2 {
            font-size: 1.1rem;
            color: #444;
            margin-bottom: 28px;
            font-weight: 500;
        }
        .formulario__login {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .formulario__login input[type="text"] {
            padding: 12px 14px;
            border: 1.5px solid #d1d9e6;
            border-radius: 8px;
            font-size: 1.1rem;
            outline: none;
            transition: border 0.2s;
            background: #f6f8fc;
        }
        .formulario__login input[type="text"]:focus {
            border-color: #2575fc;
            background: #eef4fd;
        }
        .formulario__login button {
            background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px 0;
            font-size: 1.1rem;
            font-family: 'Montserrat', Arial, sans-serif;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(40,40,80,0.08);
            transition: background 0.2s, transform 0.1s;
        }
        .formulario__login button:hover {
            background: linear-gradient(90deg, #2575fc 0%, #6a11cb 100%);
            transform: translateY(-2px) scale(1.03);
        }
        @media (max-width: 500px) {
            .container-verifica {
                padding: 24px 8px 18px 8px;
                max-width: 98vw;
            }
            .container-verifica h1 {
                font-size: 1.4rem;
            }
        }
        .info-codigo {
            background: #e3f0ff;
            color: #2575fc;
            border-radius: 7px;
            padding: 10px 0;
            margin-bottom: 18px;
            font-size: 1rem;
        }
    </style>
</head>
<body>
    <div class="container-verifica">
        <h1>Verifica tu código</h1>
        <div class="info-codigo">
            Revisa tu correo y escribe el código de recuperación que te enviamos.
        </div>
        <form action="verificar_codigo.php" method="post" class="formulario__login">
            <input type="text" name="codigo" placeholder="Código de recuperación" required maxlength="10" autocomplete="off">
            <button type="submit">Verificar</button>
        </form>
    </div>
</body>
</html>