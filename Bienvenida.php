<?php
// --- INICIO CÓDIGO PHP ORIGINAL (SIN MODIFICAR) ---
// Configuración de sesión de 20 minutos (1200 segundos)
ini_set('session.gc_maxlifetime', 1200);
ini_set('session.cookie_lifetime', 1200);
session_set_cookie_params([
    'lifetime' => 1200, // 20 minutos en segundos
    'path' => '/',
    'domain' => $_SERVER['HTTP_HOST'],
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Strict'
]);
session_start();

// Verificar sesión activa
if (!isset($_SESSION['ID_USUARIO'])) {
    // No redirigir inmediatamente si es una solicitud AJAX (como check_session.php)
    // Esta verificación simple asume que las solicitudes AJAX no tendrán 'session_expired' como parámetro GET directo en la URL
    // Podrías necesitar una lógica más robusta si tus llamadas AJAX son más complejas.
    $is_ajax_request = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

    if (!$is_ajax_request) {
        if (isset($_GET['session_expired'])) {
            // Guardar el mensaje en la sesión para mostrarlo DESPUÉS de la redirección
             $_SESSION['show_session_expired_message'] = true;
        }
        header("Location: index.php"); // Redirige a la página de login
        exit;
    } else {
         // Para solicitudes AJAX, simplemente termina la ejecución o devuelve un error JSON
         // La lógica JS que llama a check_session.php manejará la redirección
         // o mostrará el modal basado en la respuesta JSON.
         // Asegúrate que check_session.php devuelva { "active": false }
         exit;
         // Opcional: podrías devolver un error HTTP 401 No Autorizado
         // header('HTTP/1.1 401 Unauthorized');
         // echo json_encode(['error' => 'Session expired']);
         // exit;
    }
}


// Verificar tiempo de inactividad (20 minutos)
// Esta lógica se ejecuta en cada carga de página completa, no en llamadas AJAX de keepalive
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1200)) {
    $user_id = $_SESSION['ID_USUARIO']; // Guarda el ID por si lo necesitas registrar en logs
    session_unset();
    session_destroy();
     // Inicia una nueva sesión solo para pasar el mensaje de expiración
     session_start();
     $_SESSION['show_session_expired_message'] = true;
    header("Location: index.php?session_expired=1"); // Redirige a login con indicador
    exit;
}

// Actualizar tiempo de actividad en cada carga de página
$_SESSION['LAST_ACTIVITY'] = time();
// Verificar si debemos mostrar el modal de sesión expirada (después de una redirección)
$show_modal_on_load = false;
if (isset($_SESSION['show_session_expired_message']) && $_SESSION['show_session_expired_message']) {
    $show_modal_on_load = true;
    unset($_SESSION['show_session_expired_message']); // Limpia la bandera para que no se muestre de nuevo
}

// --- FIN CÓDIGO PHP ORIGINAL ---
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido - Parroquia San Pablo Aposol</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/main.min.css' rel='stylesheet' />

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
/* ================================================================================
   DISEÑO SAGRADO Y PROFESIONAL PARA PÁGINA DE IGLESIA
   Inspirado en la serenidad, elegancia y espiritualidad, con animaciones suaves.
   ================================================================================
*/

/* --- Importación de Tipografías desde Google Fonts --- */
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Great+Vibes&family=Lato:wght@300;400;700&display=swap');
/* --- Variables Globales del Tema --- */
:root {
  --bg-light: #FFFCF6;
  --text-dark: #3E3C38;
  --primary-blue: #1A2954;
  --primary-blue-light: #2A3A6A;
  --accent-gold: #D4AF37;
  --accent-gold-light: #F6E7B2;
  --accent-green: #4B7B5B;
  --accent-green-light: #A7C7A3;
  --white: #FFFFFF;
  --danger-red: #B83E2C;
  --danger-red-dark: #9A3425;
  --font-primary: 'Lato', sans-serif;
  --font-secondary: 'Cormorant Garamond', serif;
  --font-decorative: 'Great Vibes', cursive;
  --shadow: 0 8px 32px rgba(26,41,84,0.08);
  --shadow-strong: 0 12px 40px rgba(26,41,84,0.13);
  --light-effect: linear-gradient(135deg, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0) 60%);
}

/* --- Reset y Base --- */
* { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; font-size: 16px; }
body {
  background: var(--bg-light);
  color: var(--text-dark);
  font-family: var(--font-primary);
  font-weight: 400;
  line-height: 1.8;
  overflow-x: hidden;
  min-height: 100vh;
  animation: fadeIn 1.2s;
}

/* --- Animaciones --- */
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes slideUp { from { transform: translateY(40px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
@keyframes float {
  0% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
  100% { transform: translateY(0); }
}
@keyframes glow {
  0% { box-shadow: 0 0 10px var(--accent-gold-light); }
  50% { box-shadow: 0 0 30px var(--accent-gold); }
  100% { box-shadow: 0 0 10px var(--accent-gold-light); }
}

/* --- Navegación --- */
.nav {
  background: linear-gradient(90deg, var(--primary-blue), var(--primary-blue-light));
  padding: 1rem 2rem;
  position: sticky;
  top: 0;
  z-index: 1000;
  box-shadow: var(--shadow);
  border-bottom: 3px solid var(--accent-gold);
  animation: fadeIn 1.2s;
}
.nav-list {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1.5rem;
  list-style: none;
  flex-wrap: wrap;
}
.nav-link {
  color: var(--white);
  text-decoration: none;
  font-weight: 500;
  font-size: 1rem;
  padding: 0.7rem 1.7rem;
  border-radius: 50px;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  position: relative;
  overflow: hidden;
  transition: all 0.3s;
  background: transparent;
}
.nav-link::before {
  content: '';
  position: absolute;
  top: 0; left: -100%;
  width: 100%; height: 100%;
  background: var(--light-effect);
  transition: all 0.5s;
}
.nav-link:hover::before { left: 100%; }
.nav-link:hover, .nav-link:focus {
  background: var(--accent-gold);
  color: var(--primary-blue);
  transform: translateY(-3px) scale(1.04);
  box-shadow: 0 5px 15px rgba(212,175,55,0.25);
}
.nav-link.logout-btn {
  background: var(--danger-red);
  color: var(--white);
  font-weight: 600;
}
.nav-link.logout-btn:hover, .nav-link.logout-btn:focus {
  background: var(--danger-red-dark);
  color: var(--white);
  box-shadow: 0 5px 15px rgba(184,62,44,0.25);
}

/* --- Encabezado Hero --- */
.header {
  background: linear-gradient(rgba(26,41,84,0.7), rgba(26,41,84,0.9)),
    url('https://images.unsplash.com/photo-1481277542470-605612bd2d61?auto=format&fit=crop&w=2000&q=80') center/cover no-repeat;
  min-height: 80vh;
  color: var(--white);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 4rem 1.5rem 2rem 1.5rem;
  position: relative;
  overflow: hidden;
  animation: fadeIn 1.5s;
}
.header::after {
  content: '';
  position: absolute;
  bottom: 0; left: 0; right: 0;
  height: 120px;
  background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120' preserveAspectRatio='none'%3E%3Cpath d='M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z' style='fill:%23FFFCF6;'%3E%3C/path%3E%3C/svg%3E");
  background-size: 100% 100%;
}
.header-content {
  max-width: 900px;
  margin: 0 auto;
  z-index: 2;
  animation: slideUp 1s 0.3s both;
}
.header-content h1 {
  font-family: var(--font-decorative);
  font-size: clamp(3rem, 7vw, 5rem);
  font-weight: 400;
  text-shadow: 2px 2px 8px rgba(0,0,0,0.25);
  letter-spacing: 1px;
  margin-bottom: 1rem;
  animation: glow 2.5s infinite alternate;
}
.header-content p {
  font-size: clamp(1.2rem, 2.8vw, 1.6rem);
  font-weight: 300;
  max-width: 700px;
  margin: 0 auto 2rem;
  opacity: 0.95;
  letter-spacing: 0.5px;
}
.header-verse {
  font-style: italic;
  margin-top: 2rem;
  font-size: 1.1rem;
  color: var(--accent-gold);
  position: relative;
  display: inline-block;
}
.header-verse::before, .header-verse::after {
  content: '"';
  font-size: 2rem;
  color: var(--accent-gold-light);
  position: absolute;
  top: -10px;
}
.header-verse::before { left: -15px; }
.header-verse::after { right: -15px; }

/* --- Secciones --- */
.section {
  padding: 6rem 1.5rem;
  max-width: 1200px;
  margin: 0 auto;
  animation: fadeIn 1s;
}
.section:nth-of-type(even) { background: #F9F6F2; }
.section-title {
  text-align: center;
  margin-bottom: 4rem;
  color: var(--primary-blue);
  font-size: clamp(2.2rem, 6vw, 3.5rem);
  font-family: var(--font-secondary);
  font-weight: 700;
  position: relative;
  padding-bottom: 1.5rem;
  letter-spacing: 0.5px;
}
.section-title::after {
  content: '';
  position: absolute;
  bottom: 0; left: 50%;
  transform: translateX(-50%);
  width: 110px; height: 4px;
   background: linear-gradient(to right, var(--accent-gold), var(--accent-green));
  border-radius: 2px;
  animation: glow 2.5s infinite alternate;
}

/* --- Tarjetas de Actividades y Noticias --- */
.activities-grid, .news-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(min(100%, 350px), 1fr));
  gap: 3rem;
}
.activity-card, .news-card {
  background: var(--white);
  border-radius: 16px;
  box-shadow: var(--shadow);
  transition: all 0.4s;
  overflow: hidden;
  border: none;
  animation: slideUp 0.8s;
  position: relative;
}
.activity-card::before, .news-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 5px;
  background: linear-gradient(to right, var(--accent-gold), var(--accent-green));
}
.activity-card:hover, .news-card:hover {
  transform: translateY(-10px) scale(1.03);
  box-shadow: var(--shadow-strong);
}
.activity-card {
  padding: 2.5rem 2rem;
  text-align: center;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}
.activity-card i {
  font-size: 2.7rem;
  color: var(--accent-gold);
  margin-bottom: 1.5rem;
  transition: all 0.4s;
  animation: float 3s infinite;
}
.activity-card:hover i { color: var(--accent-green); }
.activity-card h3 {
  font-family: var(--font-secondary);
  color: var(--primary-white);
  font-size: 1.5rem;
  margin-bottom: 1rem;
  font-weight: 600;
}
.activity-card p {
  font-size: 1.05rem;
  margin-bottom: 2rem;
  color: var(--text-dark);
  flex-grow: 1;
}

/* Noticias */
.news-image-container {
  overflow: hidden;
  position: relative;
  height: 250px;
}
.news-image {
  width: 100%; height: 100%;
  object-fit: cover;
  transition: transform 0.6s;
}
.news-card:hover .news-image { transform: scale(1.08); }
.news-content { padding: 2rem; }
.news-content h3 {
  font-family: var(--font-secondary);
  color: var(--primary-blue);
  font-size: 1.4rem;
  margin-bottom: 1rem;
  font-weight: 600;
  line-height: 1.4;
}
.news-content p {
  font-size: 1rem;
  margin-bottom: 1.5rem;
  color: var(--text-dark);
}
.news-content small {
  font-size: 0.9rem;
  color: #777;
  display: block;
  font-style: italic;
}

/* --- Botones --- */
.btn {
  padding: 1rem 2.5rem;
  border: none;
  border-radius: 50px;
  background: linear-gradient(to right, var(--accent-gold), var(--accent-green));
  color: var(--white);
  font-weight: 700;
  cursor: pointer;
  transition: all 0.4s;
  margin-top: 1rem;
  text-transform: uppercase;
  letter-spacing: 1px;
  font-size: 1rem;
  display: inline-block;
  position: relative;
  overflow: hidden;
  z-index: 1;
  box-shadow: 0 5px 15px rgba(212,175,55,0.10);
}
.btn::before {
  content: '';
  position: absolute;
  top: 0; left: 0;
  width: 0; height: 100%;
  background: linear-gradient(to right, var(--accent-gold-light), var(--accent-green-light));
  transition: all 0.4s;
  z-index: -1;
}
.btn:hover::before { width: 100%; }
.btn:hover {
  color: var(--primary-blue);
  transform: translateY(-3px) scale(1.05);
  box-shadow: 0 8px 25px rgba(212,175,55,0.18);
}

/* --- Calendario --- */
.calendar-container {
  background: var(--white);
  padding: 3rem;
  border-radius: 14px;
  box-shadow: var(--shadow);
  border: none;
  position: relative;
  overflow: hidden;
}
.calendar-container::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 5px;
  background: linear-gradient(to right, var(--primary-blue), var(--accent-gold));
}
#calendar { max-width: 100%; margin: auto; }
.fc {
  font-family: var(--font-primary) !important;
  color: var(--text-dark);
}
.fc .fc-toolbar-title {
  font-family: var(--font-secondary) !important;
  color: var(--primary-blue);
  font-size: 2em !important;
  font-weight: 600;
  letter-spacing: 0.5px;
}
.fc .fc-button-primary {
  background-color: var(--primary-blue) !important;
  border-color: var(--primary-blue) !important;
  color: var(--white) !important;
  text-transform: capitalize !important;
  transition: all 0.3s !important;
  font-weight: 500;
  border-radius: 6px !important;
}
.fc .fc-button-primary:not(:disabled):hover {
  background-color: var(--accent-gold) !important;
  border-color: var(--accent-gold) !important;
  color: var(--primary-blue) !important;
  transform: translateY(-2px);
}
.fc-daygrid-day.fc-day-today {
  background-color: rgba(212,175,55,0.10) !important;
}
.fc-daygrid-day-number {
  color: var(--text-dark);
  font-weight: 500;
}
.fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
  font-weight: 700;
  color: var(--accent-gold);
}
.fc-event {
  border-radius: 6px !important;
  border: none !important;
  margin: 3px !important;
  padding: 5px 8px !important;
  font-size: 13px !important;
  cursor: pointer;
  transition: all 0.3s !important;
  line-height: 1.4;
  background: linear-gradient(to right, var(--accent-green), var(--primary-blue)) !important;
  color: var(--white) !important;
  box-shadow: 0 3px 10px rgba(0,0,0,0.10) !important;
}
.fc-event:hover {
  background: linear-gradient(to right, var(--accent-green-light), var(--primary-blue-light)) !important;
  transform: translateY(-2px) scale(1.03);
  box-shadow: 0 5px 15px rgba(0,0,0,0.18) !important;
}
.fc-event-main {
  overflow: hidden !important;
  white-space: nowrap !important;
  text-overflow: ellipsis;
  display: block;
  padding: 2px 0;
  font-weight: 500;
}
.fc-event:hover .fc-event-main {
  white-space: normal !important;
  overflow: visible !important;
}
.fc .fc-daygrid-day-frame {
  min-height: 120px;
  transition: all 0.3s;
}
.fc .fc-daygrid-day-frame:hover {
  background: rgba(212,175,55,0.05);
}

/* --- Pie de Página --- */
footer {
  background: linear-gradient(90deg, var(--primary-blue), var(--primary-blue-light));
  color: rgba(255,255,255,0.92);
  padding: 4rem 1.5rem 2rem 1.5rem;
  text-align: center;
  margin-top: 6rem;
  font-size: 1rem;
  border-top: 5px solid var(--accent-gold);
  position: relative;
}
footer::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 10px;
  background: linear-gradient(to right, var(--accent-gold), var(--accent-green));
}
.footer-logo {
  font-family: var(--font-decorative);
  font-size: 2.5rem;
  color: var(--accent-gold);
  margin-bottom: 1.5rem;
  display: inline-block;
  animation: glow 2.5s infinite alternate;
}
.footer-links {
  display: flex;
  justify-content: center;
  gap: 2rem;
  margin: 2rem 0;
  flex-wrap: wrap;
}
.footer-link {
  color: var(--white);
  text-decoration: none;
  transition: all 0.3s;
  font-weight: 500;
}
.footer-link:hover { color: var(--accent-gold); transform: translateY(-2px); }
.footer-social {
  display: flex;
  justify-content: center;
  gap: 1.5rem;
  margin: 2rem 0;
}
.social-icon {
  width: 40px; height: 40px;
  border-radius: 50%;
  background: rgba(255,255,255,0.10);
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s;
  color: var(--white);
  font-size: 1.2rem;
  text-decoration: none;
}
.social-icon:hover {
  background: var(--accent-gold);
  color: var(--primary-blue);
  transform: translateY(-3px) scale(1.1);
}
.footer-copyright {
  margin-top: 2rem;
  font-size: 0.9rem;
  opacity: 0.7;
}

/* --- Modal de Sesión Expirada --- */
.session-expired-modal {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(26,41,84,0.92);
  display: none;
  justify-content: center;
  align-items: center;
  z-index: 10001;
  backdrop-filter: blur(8px);
  opacity: 0;
  transition: opacity 0.5s;
}
.session-expired-modal.visible {
  display: flex;
  opacity: 1;
}
.session-expired-content {
  background: var(--white);
  padding: 3rem;
  border-radius: 16px;
  max-width: 500px;
  width: 90%;
  text-align: center;
  box-shadow: var(--shadow-strong);
  transform: scale(0.9);
  transition: all 0.5s;
  position: relative;
  overflow: hidden;
}
.session-expired-modal.visible .session-expired-content { transform: scale(1); }
.session-expired-content::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 5px;
  background: linear-gradient(to right, var(--danger-red), var(--accent-gold));
}
.session-expired-content h2 {
  color: var(--danger-red);
  font-family: var(--font-secondary);
  font-size: 2rem;
  margin-bottom: 1.5rem;
  font-weight: 600;
}
.session-expired-content p {
  font-size: 1.1rem;
  color: var(--text-dark);
  margin-bottom: 2rem;
  line-height: 1.6;
}
.session-expired-content button {
  margin-top: 1.5rem;
  padding: 1rem 2.5rem;
  background: linear-gradient(to right, var(--danger-red), var(--accent-gold));
  color: var(--white);
  border: none;
  border-radius: 50px;
  cursor: pointer;
  transition: all 0.4s;
  font-weight: 600;
  font-size: 1rem;
  letter-spacing: 0.5px;
  box-shadow: 0 5px 15px rgba(184,62,44,0.18);
  position: relative;
  overflow: hidden;
  z-index: 1;
}
.session-expired-content button::before {
  content: '';
  position: absolute;
  top: 0; left: 0;
  width: 0; height: 100%;
  background: linear-gradient(to right, var(--danger-red-dark), var(--accent-gold-light));
  transition: all 0.4s;
  z-index: -1;
}
.session-expired-content button:hover::before { width: 100%; }
.session-expired-content button:hover {
  transform: translateY(-3px) scale(1.05);
  box-shadow: 0 8px 25px rgba(184,62,44,0.22);
}

/* --- Responsividad --- */
@media (max-width: 992px) {
  .section { padding: 5rem 1.5rem; }
  .section-title { margin-bottom: 3.5rem; }
  .activities-grid, .news-grid { gap: 2.5rem; }
}
@media (max-width: 768px) {
  .nav-list { gap: 0.8rem; }
  .nav-link { padding: 0.6rem 1rem; font-size: 0.95rem; }
  .header { min-height: 60vh; }
  .header-content h1 { font-size: clamp(2.2rem, 8vw, 3rem); }
  .section { padding: 4rem 1rem; }
  .section-title { font-size: clamp(2rem, 7vw, 3rem); margin-bottom: 3rem; }
  .activities-grid, .news-grid { grid-template-columns: 1fr; gap: 2rem; }
  .activity-card, .news-card { border-radius: 12px; }
  .activity-card { padding: 2rem 1.2rem; }
  .news-content { padding: 1.2rem; }
  .calendar-container { padding: 2rem 1rem; }
  .fc .fc-toolbar.fc-header-toolbar { flex-direction: column; gap: 1rem; margin-bottom: 1.5rem !important; }
  .fc .fc-toolbar-title { font-size: 1.6em !important; }
  .fc .fc-daygrid-day-frame { min-height: 90px; }
  .fc-event { font-size: 12px !important; padding: 4px 6px !important; }
  footer { padding: 3rem 1rem; }
  .footer-links { gap: 1.5rem; }
  .session-expired-content { padding: 2.5rem 1.2rem; }
}
@media (max-width: 480px) {
  .header { min-height: 50vh; padding: 2rem 0.5rem; }
  .header-content h1 { font-size: clamp(1.5rem, 9vw, 2.2rem); }
  .header-content p { font-size: clamp(1rem, 4vw, 1.2rem); }
  .section { padding: 2rem 0.5rem; }
  .section-title { font-size: clamp(1.3rem, 8vw, 2rem); margin-bottom: 2rem; }
  .btn { padding: 0.8rem 1.5rem; font-size: 0.9rem; }
  .footer-logo { font-size: 1.5rem; }
  .footer-links { flex-direction: column; gap: 1rem; }
}
    </style>
</head>
<body>

<nav class="nav">
    <ul class="nav-list">
        <li><a href="#inicio" class="nav-link"><i class="fas fa-home"></i> Inicio</a></li>
        <li><a href="#actividades" class="nav-link"><i class="fas fa-people-group"></i> Actividades</a></li>
        <li><a href="#noticias" class="nav-link"><i class="fas fa-newspaper"></i> Noticias</a></li>
        <li><a href="#calendario" class="nav-link"><i class="fas fa-calendar-alt"></i> Calendario</a></li>
        <li>
            <a href="#" class="nav-link logout-btn" onclick="logout(); return false;">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </li>
        <li><a href="mis_actividades.php" class="nav-link"><i class="fas fa-list-check"></i> Mis Actividades</a></li>
    </ul>
</nav>

<div id="inicio"></div>

<header class="header">
    <div class="header-content">
        <h1>Bienvenidos a la Parroquia San Pablo Apostol</h1>
        <p>Un faro de fe, esperanza y caridad en nuestra comunidad.</p>
    </div>
</header>
<section id="actividades" class="section actividades-disponibles">
    <h2 class="section-title">
        <i class="fas fa-cross"></i> Grupos Pastorales y Actividades
    </h2>
    <div class="actividades-intro">
        <p class="intro-text">
            Descubre todas las actividades espirituales, formativas y comunitarias que nuestra parroquia 
            tiene preparadas para ti. Cada una es una oportunidad única de crecimiento en la fe y servicio.
        </p>
    </div>

    <h3 class="group-title">Liturgia</h3>
    <div class="actividades-showcase">
        <div class="actividad-item" data-category="liturgia">
            <div class="actividad-icon"><i class="fas fa-book-bible"></i></div>
            <div class="actividad-content">
                <h3>Proclamadores de la Palabra</h3>
                <p>Servicio de proclamación de las Sagradas Escrituras durante la Santa Misa y celebraciones.</p>
                <p class="horario"><strong>Horario:</strong> Requiere formación y compromiso en misas.</p>
                <span class="actividad-tag">Liturgia</span>
            </div>
        </div>
        <div class="actividad-item" data-category="liturgia">
            <div class="actividad-icon"><i class="fas fa-hand-holding-heart"></i></div>
            <div class="actividad-content">
                <h3>Ministros de la Comunión</h3>
                <p>Asisten en la distribución de la Sagrada Comunión en la Misa y a los enfermos.</p>
                 <p class="horario"><strong>Horario:</strong> Según turnos asignados en las Eucaristías.</p>
                <span class="actividad-tag">Liturgia</span>
            </div>
        </div>
        <div class="actividad-item" data-category="liturgia">
            <div class="actividad-icon"><i class="fas fa-church"></i></div>
            <div class="actividad-content">
                <h3>Servidores del Altar</h3>
                <p>Jóvenes y adultos que asisten al sacerdote en el altar durante las celebraciones litúrgicas.</p>
                 <p class="horario"><strong>Horario:</strong> Participación activa en misas dominicales y festivas.</p>
                <span class="actividad-tag">Liturgia</span>
            </div>
        </div>
        <div class="actividad-item" data-category="arte">
            <div class="actividad-icon"><i class="fas fa-microphone-alt"></i></div>
            <div class="actividad-content">
                <h3>Coro Parroquial</h3>
                <p>Ministerio musical que embellece y acompaña las celebraciones con cantos sagrados.</p>
                 <p class="horario"><strong>Ensayos:</strong> Consultar en oficina parroquial.</p>
                <span class="actividad-tag">Arte</span>
            </div>
        </div>
    </div>

    <h3 class="group-title">Caridad</h3>
    <div class="actividades-showcase">
        <div class="actividad-item" data-category="familia">
            <div class="actividad-icon"><i class="fas fa-hands-helping"></i></div>
            <div class="actividad-content">
                <h3>San Joaquín y Santa Ana</h3>
                <p>Grupo dedicado al acompañamiento y apoyo de los abuelos y personas mayores de nuestra comunidad.</p>
                 <p class="horario"><strong>Reuniones:</strong> Encuentros periódicos de oración y compartir.</p>
                <span class="actividad-tag">Familia</span>
            </div>
        </div>
        <div class="actividad-item" data-category="bienestar">
            <div class="actividad-icon"><i class="fas fa-stethoscope"></i></div>
            <div class="actividad-content">
                <h3>Consultas Médicas</h3>
                <p>Servicios de salud a bajo costo: Psicología, Pediatría, Ginecología, Odontología, Oftalmología y más.</p>
                 <p class="horario"><strong>Atención:</strong> Consultar días y horarios específicos para cada especialidad.</p>
                <span class="actividad-tag">Bienestar</span>
            </div>
        </div>
    </div>

    <h3 class="group-title">Catequesis</h3>
    <div class="actividades-showcase">
        <div class="actividad-item" data-category="sacramentos">
            <div class="actividad-icon"><i class="fas fa-bread-slice"></i></div>
            <div class="actividad-content">
                <h3>Primera Comunión</h3>
                <p>Camino de preparación para que los niños reciban por primera vez a Jesús en la Eucaristía.</p>
                <p class="horario"><strong>Inscripciones:</strong> Abiertas al inicio del año escolar.</p>
                <span class="actividad-tag">Sacramentos</span>
            </div>
        </div>
        <div class="actividad-item" data-category="formacion">
            <div class="actividad-icon"><i class="fas fa-cross"></i></div>
            <div class="actividad-content">
                <h3>Confirmación</h3>
                <p>Formación para jóvenes y adultos que desean confirmar su fe y recibir los dones del Espíritu Santo.</p>
                <p class="horario"><strong>Encuentros:</strong> Generalmente los fines de semana.</p>
                <span class="actividad-tag">Formación</span>
            </div>
        </div>
        <div class="actividad-item" data-category="sacramentos">
            <div class="actividad-icon"><i class="fas fa-water"></i></div>
            <div class="actividad-content">
                <h3>Bautismo</h3>
                <p>Preparación para padres y padrinos para el primer sacramento de iniciación cristiana.</p>
                <p class="horario"><strong>Charlas:</strong> Consultar fechas en la oficina parroquial.</p>
                <span class="actividad-tag">Sacramentos</span>
            </div>
        </div>
    </div>
    
    <h3 class="group-title">Actividades Especiales</h3>
    <div class="actividades-showcase">
        <div class="actividad-item" data-category="espiritualidad">
            <div class="actividad-icon"><i class="fas fa-mountain-sun"></i></div>
            <div class="actividad-content">
                <h3>Retiros Espirituales</h3>
                <p>Jornadas de silencio, oración y encuentro profundo con Dios en momentos clave del año litúrgico.</p>
                <p class="horario"><strong>Fechas:</strong> Anunciadas en el boletín y cartelera parroquial.</p>
                <span class="actividad-tag">Espiritualidad</span>
            </div>
        </div>
        <div class="actividad-item" data-category="mision">
            <div class="actividad-icon"><i class="fas fa-route"></i></div>
            <div class="actividad-content">
                <h3>Peregrinaciones</h3>
                <p>Viajes de fe a santuarios y lugares sagrados para fortalecer nuestra devoción y vida comunitaria.</p>
                <p class="horario"><strong>Organización:</strong> Se anuncian con antelación para la inscripción.</p>
                <span class="actividad-tag">Misión</span>
            </div>
        </div>
        <div class="actividad-item" data-category="comunidad">
            <div class="actividad-icon"><i class="fas fa-sitemap"></i></div>
            <div class="actividad-content">
                <h3>Actividades Arquidiocesanas</h3>
                <p>Participación en eventos, misas y convocatorias de nuestra Arquidiócesis, unidos como Iglesia.</p>
                <p class="horario"><strong>Calendario:</strong> Según programación de la Arquidiócesis.</p>
                <span class="actividad-tag">Comunidad</span>
            </div>
        </div>
    </div>

    <h3 class="group-title">Apostolado</h3>
    <div class="actividades-showcase">
        <div class="actividad-item" data-category="devocional">
            <div class="actividad-icon"><i class="fas fa-rosary"></i></div>
            <div class="actividad-content">
                <h3>Legión de María</h3>
                <p>Apostolado mariano de oración y servicio, llevando el amor de la Virgen a todos los hogares.</p>
                <span class="actividad-tag">Devocional</span>
            </div>
        </div>
        <div class="actividad-item" data-category="devocional">
            <div class="actividad-icon"><i class="fas fa-heart"></i></div>
            <div class="actividad-content">
                <h3>Sagrado Corazón de Jesús</h3>
                <p>Devoción y apostolado del Corazón Misericordioso de Cristo a través de la oración y la caridad.</p>
                <span class="actividad-tag">Devocional</span>
            </div>
        </div>
         <div class="actividad-item" data-category="devocional">
            <div class="actividad-icon"><i class="fas fa-praying-hands"></i></div>
            <div class="actividad-content">
                <h3>Hijos e Hijas de San José</h3>
                <p>Movimiento familiar que busca imitar las virtudes de San José, custodio de la Sagrada Familia.</p>
                <span class="actividad-tag">Familia</span>
            </div>
        </div>
        <div class="actividad-item" data-category="retiros">
            <div class="actividad-icon"><i class="fas fa-dove"></i></div>
            <div class="actividad-content">
                <h3>Fraternidad de Emaús</h3>
                <p>Experiencia de retiro para un encuentro profundo y transformador con Cristo resucitado.</p>
                <span class="actividad-tag">Retiros</span>
            </div>
        </div>
        <div class="actividad-item" data-category="jovenes">
            <div class="actividad-icon"><i class="fas fa-users"></i></div>
            <div class="actividad-content">
                <h3>Pastoral Juvenil</h3>
                <p>Espacio de encuentro, formación y apostolado para los jóvenes de nuestra comunidad.</p>
                <span class="actividad-tag">Jóvenes</span>
            </div>
        </div>
        <div class="actividad-item" data-category="mision">
            <div class="actividad-icon"><i class="fas fa-globe-americas"></i></div>
            <div class="actividad-content">
                <h3>Infancia Misionera</h3>
                <p>Formación misionera para los más pequeños, enseñándoles a ser "pequeños misioneros".</p>
                <span class="actividad-tag">Misión</span>
            </div>
        </div>
    </div>

    <div class="actividades-footer">
        <div class="call-to-action">
            <h3><i class="fas fa-star"></i> ¿Te interesa alguna actividad?</h3>
            <p>No esperes más, únete a nuestra comunidad de fe y crecimiento espiritual.</p>
            <button class="btn-inscribirse" onclick="window.location.href='php/actividades.php'">
                <i class="fas fa-pen-to-square"></i>
                ¡Inscríbete Ahora!
            </button>
        </div>
    </div>
</section>

<style>
/* Estilos específicos para la sección de actividades disponibles */
.actividades-disponibles {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 20px;
    margin: 4rem auto;
    padding: 5rem 2rem;
    box-shadow: var(--shadow-strong);
    position: relative;
    overflow: hidden;
}

.actividades-disponibles::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    background: linear-gradient(90deg, var(--accent-gold), var(--accent-green), var(--primary-blue));
}

/* Estilo para los títulos de grupo */
.group-title {
    font-family: var(--font-secondary);
    font-size: 2.5rem;
    color: var(--primary-blue);
    text-align: center;
    margin: 4rem 0 2.5rem 0;
    padding-bottom: 1rem;
    border-bottom: 3px solid var(--accent-gold-light);
    position: relative;
}
.group-title::after {
    content: '🕊️';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    color: var(--accent-green);
    font-size: 1.5rem;
}


.actividades-intro {
    text-align: center;
    margin-bottom: 4rem;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}

.intro-text {
    font-size: 1.2rem;
    color: var(--text-dark);
    line-height: 1.8;
    font-weight: 400;
    font-style: italic;
    position: relative;
    padding: 0 2rem;
}

.intro-text::before,
.intro-text::after {
    content: '✨';
    position: absolute;
    font-size: 1.5rem;
    color: var(--accent-gold);
    animation: float 2s ease-in-out infinite;
}

.intro-text::before {
    left: 0;
    top: 0;
}

.intro-text::after {
    right: 0;
    bottom: 0;
    animation-delay: 1s;
}

.actividades-showcase {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 2rem;
    margin-bottom: 4rem;
}

.actividad-item {
    background: var(--white);
    border-radius: 16px;
    padding: 2rem;
    box-shadow: var(--shadow);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    border: 2px solid transparent;
    cursor: pointer;
    display: flex;
    flex-direction: column;
}

.actividad-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--accent-gold), var(--accent-green));
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s ease;
}

.actividad-item:hover::before {
    transform: scaleX(1);
}

.actividad-item:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: var(--shadow-strong);
    border-color: var(--accent-gold-light);
}

.actividad-item:nth-child(even):hover {
    border-color: var(--accent-green-light);
}

.actividad-icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent-gold-light), var(--accent-gold));
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
    transition: all 0.4s;
    position: relative;
    overflow: hidden;
}

.actividad-icon::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--accent-green-light), var(--accent-green));
    opacity: 0;
    transition: opacity 0.3s;
}

.actividad-item:hover .actividad-icon::before {
    opacity: 1;
}

.actividad-icon i {
    font-size: 1.8rem;
    color: var(--primary-blue);
    z-index: 2;
    position: relative;
    transition: all 0.3s;
}

.actividad-item:hover .actividad-icon i {
    color: var(--white);
    transform: scale(1.1) rotate(5deg);
}

.actividad-item:hover .actividad-icon {
    animation: float 2s ease-in-out infinite;
}

.actividad-content {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.actividad-content h3 {
    font-family: var(--font-secondary);
    font-size: 1.4rem;
    color: var(--primary-blue);
    margin-bottom: 0.8rem;
    font-weight: 600;
    line-height: 1.3;
}

.actividad-content p {
    color: var(--text-dark);
    font-size: 1rem;
    line-height: 1.6;
    margin-bottom: 1.2rem;
    opacity: 0.9;
    flex-grow: 1;
}

.actividad-content p.horario {
    font-size: 0.9rem;
    font-style: italic;
    color: var(--accent-green);
    margin-top: auto;
    flex-grow: 0;
}

.actividad-tag {
    display: inline-block;
    padding: 0.4rem 1rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: linear-gradient(135deg, var(--accent-gold-light), var(--accent-green-light));
    color: var(--primary-blue);
    box-shadow: 0 2px 8px rgba(212,175,55,0.2);
    transition: all 0.3s;
    margin-top: 1rem; /* Margen para separar del contenido */
    align-self: flex-start; /* Alinear a la izquierda */
}

.actividad-item:hover .actividad-tag {
    background: linear-gradient(135deg, var(--accent-gold), var(--accent-green));
    color: var(--white);
    transform: scale(1.05);
}

.actividades-footer {
    text-align: center;
    background: linear-gradient(135deg, var(--primary-blue), var(--primary-blue-light));
    color: var(--white);
    padding: 3rem 2rem;
    border-radius: 16px;
    position: relative;
    overflow: hidden;
    box-shadow: var(--shadow);
    margin-top: 4rem; /* Separación de la última grilla */
}

.actividades-footer::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: rotate 20s linear infinite;
}

@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.call-to-action {
    position: relative;
    z-index: 2;
}

.call-to-action h3 {
    font-family: var(--font-secondary);
    font-size: 2rem;
    margin-bottom: 1rem;
    color: var(--accent-gold);
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.call-to-action p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    opacity: 0.95;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.btn-inscribirse {
    background: linear-gradient(135deg, var(--accent-gold), var(--accent-green));
    color: var(--white);
    padding: 1.2rem 3rem;
    border: none;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.4s;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 8px 25px rgba(212,175,55,0.3);
    position: relative;
    overflow: hidden;
    z-index: 1;
}

.btn-inscribirse::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--white), var(--accent-gold-light));
    transition: all 0.5s;
    z-index: -1;
}

.btn-inscribirse:hover::before {
    left: 0;
}

.btn-inscribirse:hover {
    color: var(--primary-blue);
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 12px 35px rgba(212,175,55,0.4);
}

.btn-inscribirse i {
    margin-right: 0.7rem;
    transition: transform 0.3s;
}

.btn-inscribirse:hover i {
    transform: rotate(15deg) scale(1.1);
}

/* Efectos especiales para categorías */
.actividad-item[data-category="espiritualidad"] .actividad-icon,
.actividad-item[data-category="retiros"] .actividad-icon {
    background: linear-gradient(135deg, #e3f2fd, #2196f3);
}

.actividad-item[data-category="arte"] .actividad-icon {
    background: linear-gradient(135deg, #f3e5f5, #9c27b0);
}

.actividad-item[data-category="jovenes"] .actividad-icon {
    background: linear-gradient(135deg, #e8f5e8, #4caf50);
}

.actividad-item[data-category="devocional"] .actividad-icon,
.actividad-item[data-category="familia"] .actividad-icon {
    background: linear-gradient(135deg, #fff3e0, #ff9800);
}

.actividad-item[data-category="liturgia"] .actividad-icon,
.actividad-item[data-category="sacramentos"] .actividad-icon {
    background: linear-gradient(135deg, #fce4ec, #e91e63);
}

/* Responsividad mejorada */
@media (max-width: 768px) {
    .actividades-disponibles {
        padding: 3rem 1rem;
        margin: 2rem auto;
    }
    
    .actividades-showcase {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .actividad-item {
        padding: 1.5rem;
    }

    .group-title {
        font-size: 2rem;
    }
    
    .actividades-footer {
        padding: 2rem 1rem;
    }
    
    .call-to-action h3 {
        font-size: 1.6rem;
    }
    
    .btn-inscribirse {
        padding: 1rem 2rem;
        font-size: 1rem;
    }
    
    .intro-text {
        font-size: 1.1rem;
        padding: 0 1rem;
    }
}

@media (max-width: 480px) {
    .actividad-icon {
        width: 60px;
        height: 60px;
    }
    
    .actividad-icon i {
        font-size: 1.5rem;
    }
    
    .actividad-content h3 {
        font-size: 1.2rem;
    }
    
    .actividad-content p {
        font-size: 0.95rem;
    }
}
</style>

<section id="calendario" class="section">
    <h2 class="section-title">Calendario Parroquial</h2>
    <div class="calendar-container">
        <div id='calendar'></div>
    </div>
</section>

<footer>
    <p>© <?php echo date("Y"); ?> Parroquia San Pablo Apostol- Todos los derechos reservados</p>
    </footer>

<div id="sessionExpiredModal" class="session-expired-modal">
     <div class="session-expired-content">
         <h2><i class="fas fa-clock"></i> Sesión Expirada</h2>
         <p>Tu sesión ha finalizado por inactividad (20 minutos). Por favor, inicia sesión nuevamente.</p>
         <button onclick="redirectToLogin()">
             <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
         </button>
     </div>
</div>
<li><a href="mis_actividades.php" class="nav-link"><i class="fas fa-list-check"></i> Mis Actividades</a></li>

<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js'></script>
<script src="calendar_usuario.js"></script> <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<script>
    // --- INICIO CÓDIGO JAVASCRIPT ORIGINAL (Ligeramente adaptado para el modal) ---

    // Redirección botón "Inscribirse" (si no se hizo en el HTML)
    document.querySelectorAll('.btn').forEach(button => {
        // Asegúrate que la condición sea robusta si hay más botones "Inscribirse"
        if (button.textContent.trim().toLowerCase() === 'inscribirse') {
            button.addEventListener('click', function(e) {
                e.preventDefault(); // Previene comportamiento default si es un link
                window.location.href = 'php/actividades.php'; // Redirige
            });
        }
        // Puedes añadir más listeners para otros botones si es necesario
    });
    // Variable global para el temporizador de inactividad
    let inactivityTimeout;
    const inactivityPeriod = 1200000; // 20 minutos en milisegundos

    // Función para mostrar el modal de sesión expirada
    function showSessionExpiredModal() {
        const modal = document.getElementById('sessionExpiredModal');
        if (modal) {
             modal.classList.add('visible'); // Usa la clase para mostrar con animación
        }
    }

    // Función para redirigir al login (usada por el botón del modal)
    function redirectToLogin() {
        window.location.href = 'index.php?session_expired=1'; // Redirige a login
    }

    // Función de Logout (manual o por inactividad)
    function logout(isTimeout = false) { // Parámetro para saber si es por timeout
         clearTimeout(inactivityTimeout); // Detiene cualquier temporizador pendiente

         // Si no es por timeout (logout manual), muestra mensaje
         if (!isTimeout) {
             Toastify({
                 text: "Cerrando sesión...",
                 duration: 2000,
                 close: true,
                 gravity: "top",
                 position: "right",
                 style: {
                     background: "linear-gradient(to right, #c84b31, #a33a24)", // Tonos rojos
                 }
             }).showToast();
         }

        // Llama al script PHP para destruir la sesión en el servidor
        fetch('logout1.php', { // Asegúrate que logout1.php exista y funcione
            method: 'POST', // O GET, según cómo esté configurado logout1.php
            cache: 'no-store',
            headers: {
                'Cache-Control': 'no-cache'
            }
        })
        .then(response => {
            // No es necesario esperar la respuesta del logout para redirigir
            // Redirige inmediatamente para una mejor experiencia
            // Añade el parámetro correcto según si es timeout o manual
            const redirectUrl = isTimeout
                ? 'index.php?session_expired=1' // Timeout -> mensaje específico en login
                : 'index.php?from_logout=1';    // Logout manual -> puede no necesitar mensaje

            window.location.replace(redirectUrl + '&nocache=' + Date.now());

        })
        .catch(error => {
             console.error('Error en el proceso de logout:', error);
             // Informar al usuario incluso si la redirección falla (poco probable)
             if (!isTimeout) {
                 Toastify({
                     text: "❌ Error al cerrar sesión. Intenta de nuevo.",
                     duration: 3000,
                      close: true,
                     gravity: "top",
                      position: "right",
                      style: {
                         background: "linear-gradient(to right, #c84b31, #a33a24)",
                      }
                 }).showToast();
             } else {
                  // Si falla el fetch durante el logout por timeout,
                  // la redirección es la mejor opción de todos modos
                  const redirectUrl = 'index.php?session_expired=1&fetch_error=1';
                  window.location.replace(redirectUrl + '&nocache=' + Date.now());
             }
        });
    }


    // Función para resetear el temporizador de inactividad
    const resetInactivityTimer = () => {
        clearTimeout(inactivityTimeout);
        // Llama a logout(true) cuando pase el tiempo de inactividad
        inactivityTimeout = setTimeout(() => logout(true), inactivityPeriod);
        // Opcional: Ping al servidor para mantener la sesión PHP activa si el usuario está activo
        // Esto es útil si session.gc_maxlifetime es estricto y quieres extenderlo
        // mientras el usuario navega por la página.
        fetch('keepalive.php', { // Asegúrate que keepalive.php exista y solo actualice $_SESSION['LAST_ACTIVITY']
             method: 'POST', // O GET
             cache: 'no-store'
        }).catch(() => { /* No hacer nada si falla el keepalive */ });
    };

    // Eventos que resetean el temporizador
    window.onload = resetInactivityTimer; // Al cargar la página
    window.onmousemove = resetInactivityTimer;
    window.onmousedown = resetInactivityTimer;
    window.ontouchstart = resetInactivityTimer;
    window.onkeypress = resetInactivityTimer;
    window.onclick = resetInactivityTimer;
    window.onscroll = resetInactivityTimer; // También al hacer scroll


    // --- Verificación Periódica de Sesión y Modal al Cargar ---
     document.addEventListener('DOMContentLoaded', function() {
         // Verifica si la variable PHP indica mostrar el modal al cargar
         const shouldShowModalOnLoad = <?php echo json_encode($show_modal_on_load); ?>;
         if (shouldShowModalOnLoad) {
             showSessionExpiredModal();
         }

         // Configurar temporizador para verificar sesión cada X tiempo
         checkSessionStatusPeriodically();
     });

    function checkSessionStatusPeriodically() {
         // Verificar cada 1 minuto (60000 ms) si la sesión sigue activa en el servidor
         setInterval(() => {
             fetch('check_session.php', { // Asegúrate que check_session.php devuelva { "active": true/false }
                 method: 'GET',
                 cache: 'no-store'
             })
             .then(response => {
                 if (!response.ok) {
                     // Si hay un error de red o servidor, podría ser indicativo
                     // de problemas, pero no necesariamente sesión expirada.
                     // Podrías optar por no hacer nada o intentar de nuevo más tarde.
                     console.warn('Advertencia: No se pudo verificar el estado de la sesión.');
                     return null; // Devuelve null para evitar errores en el .json()
                 }
                 return response.json();
             })
             .then(data => {
                 if (data && !data.active) {
                     // Si la sesión NO está activa en el servidor
                     logout(true); // Llama a logout indicando que es por timeout/expiración
                 }
                 // Si data.active es true, no hacemos nada, la sesión está bien.
                 // Si data es null (por error de fetch), tampoco hacemos nada aquí.
             })
             .catch(error => {
                 console.error('Error al verificar el estado de la sesión:', error);
                 // Podrías decidir si un error de fetch implica redirigir o no.
                 // Por seguridad, si no puedes verificar, asumir que puede haber expirado
                 // podría ser una opción, pero depende de tu política.
                 // logout(true); // Descomentar si quieres forzar logout en caso de error
             });
         }, 60000); // Verificar cada 1 minuto (ajustable)
     }


    // --- Prevención de Caché y Retroceso ---
    // (Esta parte parece correcta y debería mantenerse)
    window.addEventListener('pageshow', function(event) {
        // Si la página se carga desde el bfcache (al usar atrás/adelante)
        if (event.persisted) {
             // Forzar una recarga completa para asegurar estado de sesión actualizado
             window.location.reload();
        }
    });
    // Intento adicional de limpiar historial al cargar si viene de logout/expiración
     if (window.history.replaceState) {
         const urlParams = new URLSearchParams(window.location.search);
         if (urlParams.has('from_logout') || urlParams.has('session_expired')) {
             const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
             // Reemplaza la entrada actual en el historial para quitar los parámetros
             window.history.replaceState(null, null, cleanUrl);
         }
     }
     // --- FIN CÓDIGO JAVASCRIPT ORIGINAL ---
</script>

</body>
</html>