<?php
include "conexion_be.php";

// Función para enviar respuesta JSON
function sendJsonResponse($success, $message, $httpCode = 200) {
    http_response_code($httpCode);
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message]);
    exit();
}

// Verificar conexión a la base de datos
if (!isset($conexion) || !($conexion instanceof mysqli)) {
    sendJsonResponse(false, 'Error de conexión con la base de datos.', 500);
}

// Obtener datos del POST
$data = json_decode(file_get_contents('php://input'), true);
if (json_last_error() !== JSON_ERROR_NONE) {
    $data = $_POST; // Fallback a POST normal
}

// Validar campos requeridos
$required_fields = [
    'Nombre' => 'nombre',
    'Apellido' => 'apellido',
    'Telefono' => 'teléfono',
    'Correo' => 'correo electrónico',
    'Nombre_Usuario' => 'nombre de usuario',
    'Clave' => 'contraseña',
    'pregunta_seguridad' => 'pregunta de seguridad',
    'respuesta_seguridad' => 'respuesta de seguridad',
    'FECHA_NACIMIENTO' => 'fecha de nacimiento' // ✅ AGREGADO
];

foreach ($required_fields as $field => $name) {
    if (empty($data[$field])) {
        sendJsonResponse(false, "El campo $name es requerido.");
    }
}

// Sanitizar datos
$Nombre = trim($data['Nombre']);
$Apellido = trim($data['Apellido']);
$Telefono = trim($data['Telefono']);
$Correo = trim($data['Correo']);
$Usuario = trim($data['Nombre_Usuario']);
$Clave = $data['Clave'];
$pregunta_seguridad = trim($data['pregunta_seguridad']);
$respuesta_seguridad = trim($data['respuesta_seguridad']);
$fecha_nacimiento = trim($data['FECHA_NACIMIENTO']); // ✅ AGREGADO

// Validaciones específicas con mensajes detallados
if (!preg_match('/^[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ\s]{1,29}$/u', $Nombre)) {
    sendJsonResponse(false, 'El nombre debe comenzar con mayúscula y contener solo letras (2-30 caracteres), incluyendo acentos y la letra Ñ.');
}

if (!preg_match('/^[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ\s]{1,29}$/u', $Apellido)) {
    sendJsonResponse(false, 'El apellido debe comenzar con mayúscula y contener solo letras (2-30 caracteres), incluyendo acentos y la letra Ñ.');
}

if (!preg_match('/^\d{10,15}$/', $Telefono)) {
    sendJsonResponse(false, 'El teléfono debe contener entre 10 y 15 dígitos numéricos.');
}

if (!filter_var($Correo, FILTER_VALIDATE_EMAIL)) {
    sendJsonResponse(false, 'Por favor ingrese un correo electrónico válido.');
}

if (!preg_match('/^(?=.*[a-záéíóúüñ])(?=.*[A-ZÁÉÍÓÚÜÑ])(?=.*\d)[A-Za-zÁÉÍÓÚÜÑáéíóúüñ\d._-]{2,30}$/u', $Usuario)) {
    sendJsonResponse(false, 'El usuario debe contener al menos una mayúscula, una minúscula y un número (2-30 caracteres).');
}

if (strlen($Clave) < 6 || strlen($Clave) > 20) {
    sendJsonResponse(false, 'La contraseña debe tener entre 6 y 20 caracteres.');
}

// ✅ VALIDAR FECHA DE NACIMIENTO
$fecha_obj = DateTime::createFromFormat('Y-m-d', $fecha_nacimiento);
if (!$fecha_obj) {
    sendJsonResponse(false, 'Por favor ingrese una fecha de nacimiento válida.');
}

// Calcular edad
$hoy = new DateTime();
$edad = $hoy->diff($fecha_obj)->y;

// Validar edad mínima (por ejemplo, 5 años) y máxima (150 años)
if ($edad < 5) {
    sendJsonResponse(false, 'Debes tener al menos 5 años para registrarte.');
}
if ($edad > 150) {
    sendJsonResponse(false, 'Por favor verifica tu fecha de nacimiento.');
}

// Validar que la fecha no sea futura
if ($fecha_obj > $hoy) {
    sendJsonResponse(false, 'La fecha de nacimiento no puede ser en el futuro.');
}

// Validar pregunta de seguridad (debe ser una de las opciones permitidas)
$preguntas_permitidas = [
    "¿Cómo se llamaba tu primera mascota?",
    "¿En qué ciudad naciste?",
    "¿Cuál es el nombre de tu madre?",
    "¿Cuál era el nombre de tu mejor amigo de la infancia?",
    "¿Cuál es tu comida favorita?"
];

if (!in_array($pregunta_seguridad, $preguntas_permitidas)) {
    sendJsonResponse(false, 'Por favor selecciona una pregunta de seguridad válida.');
}

// Validar respuesta de seguridad
if (strlen($respuesta_seguridad) < 2 || strlen($respuesta_seguridad) > 50) {
    sendJsonResponse(false, 'La respuesta de seguridad debe tener entre 2 y 50 caracteres.');
}

// Verificar duplicados
try {
    $stmt = $conexion->prepare("SELECT 
        SUM(Nombre_Usuario = ?) AS user_exists,
        SUM(Correo = ?) AS email_exists,
        SUM(Telefono = ?) AS phone_exists
        FROM usuario");
    
    $stmt->bind_param("sss", $Usuario, $Correo, $Telefono);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    if ($row['user_exists'] > 0) {
        sendJsonResponse(false, 'El nombre de usuario ya está registrado.');
    }
    if ($row['email_exists'] > 0) {
        sendJsonResponse(false, 'El correo electrónico ya está registrado.');
    }
    if ($row['phone_exists'] > 0) {
        sendJsonResponse(false, 'El número de teléfono ya está registrado.');
    }
} catch (Exception $e) {
    sendJsonResponse(false, 'Error al verificar datos existentes: ' . $e->getMessage(), 500);
}

// Registrar usuario
try {
    $Clave_hash = password_hash($Clave, PASSWORD_BCRYPT);
    if ($Clave_hash === false) {
        sendJsonResponse(false, 'Error al encriptar la contraseña.', 500);
    }

    // Encriptar la respuesta de seguridad
    $respuesta_hash = password_hash($respuesta_seguridad, PASSWORD_BCRYPT);
    if ($respuesta_hash === false) {
        sendJsonResponse(false, 'Error al encriptar la respuesta de seguridad.', 500);
    }

    $stmt_count = $conexion->prepare("SELECT COUNT(*) as total FROM usuario");
    $stmt_count->execute();
    $result_count = $stmt_count->get_result();
    $row_count = $result_count->fetch_assoc();
    $total_users = $row_count['total'];

    $ROL = ($total_users == 0) ? 'ADMIN' : 'USUARIO';

    // ✅ INCLUIR FECHA_NACIMIENTO EN LA INSERCIÓN
    $stmt = $conexion->prepare("INSERT INTO usuario 
        (Nombre, Apellido, Telefono, Correo, Nombre_Usuario, Clave, ROL, pregunta_seguridad, respuesta_seguridad, FECHA_NACIMIENTO) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("ssssssssss", $Nombre, $Apellido, $Telefono, $Correo, $Usuario, $Clave_hash, $ROL, $pregunta_seguridad, $respuesta_hash, $fecha_nacimiento);
    
    if ($stmt->execute()) {
        sendJsonResponse(true, 'Registro exitoso. ¡Bienvenido!');
    } else {
        sendJsonResponse(false, 'Error al guardar en la base de datos: ' . $stmt->error, 500);
    }
} catch (Exception $e) {
    sendJsonResponse(false, 'Error en el registro: ' . $e->getMessage(), 500);
} finally {
    if (isset($stmt)) $stmt->close();
    $conexion->close();
}
?>