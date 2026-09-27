<?php
// --- Configuración de la cookie de sesión ---
// Establece la ruta de la cookie a '/' para que sea válida en todo el sitio.
// El 'lifetime' 0 significa que dura hasta que se cierre el navegador.
// 'secure' a true si usas HTTPS (recomendado), false para HTTP.
// 'httponly' a true para mayor seguridad (previene acceso desde JavaScript).
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/', // <- ¡IMPORTANTE!
    'domain' => $_SERVER['HTTP_HOST'], // O tu dominio específico si es necesario
    'secure' => isset($_SERVER['HTTPS']), // true si usas HTTPS
    'httponly' => true
]);
// ---------------------------------------------

session_start(); // Ahora inicia la sesión

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js'></script>
    <style>
    /* Estilos existentes... */
    
    /* Nuevos estilos */
    .fc-daygrid-day-events {
        margin: 0;
    }
    
    .fc-event {
        border-radius: 4px;
        border: none;
        margin: 1px 2px;
        padding: 2px 4px;
    }
    
    .fc-daygrid-event {
        box-shadow: 0 1px 3px rgba(0,0,0,0.12);
    }
    
    .fc-daygrid-day.fc-day-today {
        background-color: rgba(255, 220, 40, 0.15);
    }
    
    .fc-daygrid-day.fc-day-has-events {
        background-color: rgba(76, 175, 80, 0.05);
    }
    
    .fc-daygrid-day.fc-day-has-multiple-events {
        background-color: rgba(76, 175, 80, 0.1);
    }
    
    .event-title {
        font-weight: bold;
        margin-bottom: 2px;
    }
    
    .event-user {
        font-size: 0.7em;
        color: #e0e0e0;
        margin-top: 2px;
    }
</style>
    <title>Calendario de Eventos</title>
</head>
<body>
    <div style="max-width: 1000px; margin: auto" id='calendar'></div>
    <script src="./calendar.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
</body>
</html>