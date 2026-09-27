<?php
// Configurar headers para evitar caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Thu, 01 Jan 1970 00:00:00 GMT");

session_start();

// Simplemente actualiza la última actividad
if (isset($_SESSION['LAST_ACTIVITY'])) {
    $_SESSION['LAST_ACTIVITY'] = time();
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'No hay sesión activa']);
}
exit;
?>