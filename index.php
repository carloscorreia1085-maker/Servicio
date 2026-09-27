<?php
// Verificar si viene de logout o sesión expirada
if (isset($_GET['from_logout']) || isset($_GET['session_expired'])) {
    // Forzar no caché
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
    header("Expires: Thu, 01 Jan 1970 00:00:00 GMT");
    
    // Destruir cualquier posible sesión residual
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    session_unset();
    session_destroy();
    
    // Limpiar parámetros de la URL
    $clean_url = strtok($_SERVER["REQUEST_URI"], '?');
    header("Location: $clean_url");
    exit;
}

// Configuración normal de sesión para el login
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => $_SERVER['HTTP_HOST'],
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesion parroquia_sanpablo_apostol</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <style>:root {
    --primary: #1e3a8a;
    --primary-light: #3b82f6;
    --secondary: #fbbf24;
    --secondary-dark: #f59e0b;
    --accent: #dc2626;
    --accent-light: #ef4444;
    --white: #ffffff;
    --light: #f8fafc;
    --dark: #1e293b;
    --text-light: #64748b;
    --success: #10b981;
    --shadow-light: rgba(30, 58, 138, 0.1);
    --shadow-medium: rgba(30, 58, 138, 0.2);
    --shadow-strong: rgba(30, 58, 138, 0.3);
    --gradient-primary: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #60a5fa 100%);
    --gradient-secondary: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    --gradient-bg: linear-gradient(135deg, #1e40af 0%, #3730a3 25%, #5b21b6 75%, #7c3aed 100%);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    text-decoration: none;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

body {
    background: var(--gradient-bg);
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
    font-smooth: always;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

body::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 25% 25%, rgba(251, 191, 36, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 75% 75%, rgba(239, 68, 68, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
    animation: backgroundShift 20s ease-in-out infinite alternate;
}

@keyframes backgroundShift {
    0% { opacity: 0.8; }
    100% { opacity: 1; }
}

main {
    width: 100%;
    padding: 20px;
    margin: auto;
    margin-top: 20px;
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    min-height: calc(100vh - 40px);
}

.contenedor__todo {
    width: 100%;
    max-width: 1000px;
    margin: auto;
    position: relative;
    border-radius: 30px;
    overflow: visible;
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(25px);
    -webkit-backdrop-filter: blur(25px);
    box-shadow: 
        0 25px 50px var(--shadow-medium),
        0 0 0 1px rgba(255, 255, 255, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.5);
    animation: containerFadeIn 1s ease-out;
    border: 1px solid rgba(255, 255, 255, 0.2);
    min-height: 500px;
}

@keyframes containerFadeIn {
    from { 
        opacity: 0; 
        transform: translateY(30px) scale(0.95); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0) scale(1); 
    }
}

.caja__trasera {
    width: 100%;
    padding: 60px 40px;
    display: flex;
    justify-content: center;
    background: var(--gradient-primary);
    position: relative;
    overflow: hidden;
}

.caja__trasera::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -50px;
    width: 200px;
    height: 200px;
    background: var(--gradient-secondary);
    border-radius: 50%;
    opacity: 0.15;
    animation: float 6s ease-in-out infinite;
}

.caja__trasera::after {
    content: '✞';
    position: absolute;
    top: 30px;
    left: 40px;
    font-size: 40px;
    color: var(--secondary);
    opacity: 0.3;
    animation: glow 3s ease-in-out infinite alternate;
}

@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(5deg); }
}

@keyframes glow {
    0% { opacity: 0.3; text-shadow: 0 0 5px rgba(251, 191, 36, 0.3); }
    100% { opacity: 0.6; text-shadow: 0 0 20px rgba(251, 191, 36, 0.6); }
}

.caja__trasera div {
    margin: 40px 50px;
    color: var(--white);
    transition: all 600ms cubic-bezier(0.175, 0.885, 0.32, 1.275);
    text-align: center;
    position: relative;
    z-index: 2;
}

.caja__trasera div h3 {
    font-weight: 700;
    font-size: 32px;
    margin-bottom: 20px;
    text-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    letter-spacing: -0.5px;
    animation: titleSlide 0.8s ease-out 0.3s both;
}

.caja__trasera div p {
    font-size: 18px;
    font-weight: 400;
    line-height: 1.7;
    margin-bottom: 35px;
    opacity: 0.95;
    animation: textSlide 0.8s ease-out 0.5s both;
}

@keyframes titleSlide {
    from { opacity: 0; transform: translateX(-30px); }
    to { opacity: 1; transform: translateX(0); }
}

@keyframes textSlide {
    from { opacity: 0; transform: translateX(30px); }
    to { opacity: 0.95; transform: translateX(0); }
}

.caja__trasera button {
    padding: 16px 40px;
    border: 3px solid var(--white);
    font-size: 15px;
    background: transparent;
    font-weight: 700;
    cursor: pointer;
    color: var(--white);
    outline: none;
    border-radius: 50px;
    transition: all 400ms cubic-bezier(0.175, 0.885, 0.32, 1.275);
    text-transform: uppercase;
    letter-spacing: 1.5px;
    position: relative;
    overflow: hidden;
    animation: buttonSlide 0.8s ease-out 0.7s both;
}

@keyframes buttonSlide {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.caja__trasera button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: var(--gradient-secondary);
    transition: left 400ms cubic-bezier(0.175, 0.885, 0.32, 1.275);
    z-index: -1;
}

.caja__trasera button:hover::before {
    left: 0;
}

.caja__trasera button:hover {
    color: var(--dark);
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    border-color: var(--secondary);
}

.caja__trasera button:active {
    transform: translateY(-1px);
}

/* Formularios */
.contenedor__login-register {
    display: flex;
    align-items: center;
    width: 100%;
    max-width: 380px;
    position: relative;
    top: -180px;
    left: 20px;
    transition: all 500ms cubic-bezier(0.175, 0.885, 0.320, 1.275);
}

.contenedor__login-register.register-active {
    left: 350px;
    max-width: 580px;
}

.contenedor__login-register form {
    width: 105%;
    padding: 40px 35px;
    background: var(--white);
    position: absolute;
    border-radius: 25px;
    box-shadow: 
        0 20px 50px var(--shadow-light),
        0 0 0 1px rgba(30, 58, 138, 0.05),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
    border: 1px solid rgba(30, 58, 138, 0.08);
    animation: formSlideIn 0.8s ease-out 0.4s both;
    min-height: 450px;
}

@keyframes formSlideIn {
    from { opacity: 0; transform: translateX(50px) scale(0.95); }
    to { opacity: 1; transform: translateX(0) scale(1); }
}

.contenedor__login-register form h2 {
    font-size: 32px;
    text-align: center;
    margin-bottom: 30px;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 800;
    position: relative;
    letter-spacing: -1px;
}

.contenedor__login-register form h2::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 4px;
    background: var(--gradient-secondary);
    border-radius: 2px;
    animation: underlineGrow 0.6s ease-out 1s both;
}

@keyframes underlineGrow {
    from { width: 0; }
    to { width: 60px; }
}

.contenedor__login-register form .input-group {
    position: relative;
    margin-bottom: 20px;
    animation: inputSlideIn 0.6s ease-out both;
}

.contenedor__login-register form .input-group:nth-child(3) { animation-delay: 1.2s; }
.contenedor__login-register form .input-group:nth-child(4) { animation-delay: 1.3s; }
.contenedor__login-register form .input-group:nth-child(5) { animation-delay: 1.4s; }
.contenedor__login-register form .input-group:nth-child(6) { animation-delay: 1.5s; }

@keyframes inputSlideIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.contenedor__login-register form input {
    width: 100%;
    padding: 15px 20px;
    padding-left: 55px;
    border: 2px solid #e2e8f0;
    background: var(--light);
    font-size: 15px;
    outline: none;
    border-radius: 15px;
    transition: all 300ms cubic-bezier(0.175, 0.885, 0.32, 1.275);
    color: var(--dark);
    font-weight: 500;
}

.contenedor__login-register form input::placeholder {
    color: var(--text-light);
    font-weight: 400;
}

.contenedor__login-register form input:focus {
    border-color: var(--primary);
    background: var(--white);
    box-shadow: 
        0 0 0 4px rgba(30, 58, 138, 0.1),
        0 5px 15px rgba(30, 58, 138, 0.1);
    transform: translateY(-2px);
}

.contenedor__login-register form input:hover {
    border-color: var(--primary-light);
    background: var(--white);
}

.contenedor__login-register form .input-icon {
    position: absolute;
    left: 22px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--primary);
    font-size: 20px;
    transition: all 300ms ease;
    z-index: 1;
}

.contenedor__login-register form .input-group:focus-within .input-icon {
    color: var(--secondary-dark);
    transform: translateY(-50%) scale(1.1);
}

.contenedor__login-register form button {
    width: 100%;
    padding: 15px;
    margin-top: 20px;
    border: none;
    font-size: 16px;
    background: var(--gradient-primary);
    font-weight: 700;
    cursor: pointer;
    color: var(--white);
    outline: none;
    border-radius: 15px;
    transition: all 400ms cubic-bezier(0.175, 0.885, 0.32, 1.275);
    text-transform: uppercase;
    letter-spacing: 1px;
    position: relative;
    overflow: hidden;
    animation: buttonFadeIn 0.6s ease-out 1.6s both;
}

@keyframes buttonFadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.contenedor__login-register form button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    transition: left 400ms cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.contenedor__login-register form button:hover::before {
    left: 0;
}

.contenedor__login-register form button:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px var(--shadow-medium);
}

.contenedor__login-register form button:active {
    transform: translateY(-1px);
}

.contenedor__login-register form button span {
    position: relative;
    z-index: 1;
}

.formulario__login {
    opacity: 1;
    display: block;
}

.formulario__register {
    display: none;
}

/* Cruz decorativa mejorada */
.contenedor__login-register form::before {
    content: '✞';
    position: absolute;
    top: -20px;
    right: 40px;
    font-size: 35px;
    background: var(--gradient-secondary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    opacity: 0.8;
    animation: crossGlow 4s ease-in-out infinite alternate;
}

@keyframes crossGlow {
    0% { 
        opacity: 0.6;
        transform: scale(1);
        filter: drop-shadow(0 0 5px rgba(251, 191, 36, 0.3));
    }
    100% { 
        opacity: 1;
        transform: scale(1.05);
        filter: drop-shadow(0 0 15px rgba(251, 191, 36, 0.6));
    }
}

/* ========================================
   ESTILOS ESPECÍFICOS FORMULARIO REGISTRO
   ======================================== */

.formulario__register {
    max-width: 550px !important;
    width: 100% !important;
    padding: 30px 28px !important;
    min-height: auto !important;
}

.formulario__register h2 {
    font-size: 28px !important;
    margin-bottom: 20px !important;
}

/* Sistema de Grid para 2 columnas */
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-bottom: 8px;
    animation: inputSlideIn 0.5s ease-out both;
}

.form-row:nth-child(1) { animation-delay: 0.1s; }
.form-row:nth-child(2) { animation-delay: 0.2s; }
.form-row:nth-child(3) { animation-delay: 0.3s; }
.form-row:nth-child(4) { animation-delay: 0.4s; }
.form-row:nth-child(5) { animation-delay: 0.5s; }
.form-row:nth-child(6) { animation-delay: 0.6s; }

/* Contenedor para campos individuales */
.input-container {
    position: relative;
    margin-bottom: 0;
}

/* Campo de ancho completo */
.input-container.full-width {
    grid-column: 1 / -1;
}

/* Estilos de Labels */
.input-container label {
    display: block;
    margin-bottom: 4px;
    color: var(--dark);
    font-weight: 600;
    font-size: 13px;
    letter-spacing: 0.3px;
}

.input-container label::after {
    content: " *";
    color: var(--accent);
}

/* Estilos de Inputs y Select en formulario de registro */
.formulario__register .input-container input,
.formulario__register .input-container select {
    width: 100%;
    padding: 10px 13px;
    padding-left: 15px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 14px;
    box-sizing: border-box;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    background: var(--light);
    color: var(--dark);
    font-weight: 500;
}

.formulario__register .input-container input::placeholder {
    color: var(--text-light);
    font-weight: 400;
}

.formulario__register .input-container input:focus,
.formulario__register .input-container select:focus {
    border-color: var(--primary);
    outline: none;
    background: var(--white);
    box-shadow: 
        0 0 0 3px rgba(30, 58, 138, 0.1),
        0 4px 12px rgba(30, 58, 138, 0.08);
    transform: translateY(-1px);
}

.formulario__register .input-container input:hover,
.formulario__register .input-container select:hover {
    border-color: var(--primary-light);
    background: var(--white);
}

/* Select personalizado */
.formulario__register #pregunta_seguridad {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%231e3a8a' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 14px;
    padding-right: 40px;
}

.formulario__register #pregunta_seguridad option {
    padding: 10px;
    font-size: 14px;
    color: var(--dark);
    background: var(--white);
}

.formulario__register #pregunta_seguridad option:first-child {
    color: var(--text-light);
    font-style: italic;
}

.formulario__register #pregunta_seguridad:valid {
    border-color: var(--success);
}

/* Mensajes de error */
.error-message {
    color: var(--accent);
    font-size: 10px;
    margin-top: 2px;
    display: block;
    font-weight: 500;
}

/* Botón de envío del registro */
.formulario__register button[type="submit"] {
    width: 100%;
    padding: 12px;
    margin-top: 12px;
}

.formulario__register button[type="submit"]:disabled {
    background: #cbd5e1;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.formulario__register button[type="submit"]:disabled::before {
    display: none;
}

/* Estados hover para inputs del registro */
.input-container:hover label {
    color: var(--primary);
}

.input-container:focus-within label {
    color: var(--primary);
    font-weight: 700;
}

/* Estados de validación */
.formulario__register .input-container input:valid:not(:placeholder-shown),
.formulario__register .input-container select:valid {
    border-color: var(--success);
}

.formulario__register .input-container input:invalid:not(:placeholder-shown):not(:focus) {
    border-color: var(--accent-light);
}

/* ========================================
   NOTIFICACIONES
   ======================================== */

.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 20px;
    border-radius: 8px;
    color: white;
    font-weight: bold;
    z-index: 1000;
    transform: translateX(400px);
    transition: transform 0.3s ease;
    max-width: 300px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.notification.show {
    transform: translateX(0);
}

.notification.success {
    background: linear-gradient(135deg, #4CAF50, #45a049);
}

.notification.error {
    background: linear-gradient(135deg, #f44336, #d32f2f);
}

.notification.info {
    background: linear-gradient(135deg, #2196F3, #1976D2);
}

.notification .close-btn {
    position: absolute;
    top: 5px;
    right: 10px;
    background: none;
    border: none;
    color: white;
    font-size: 18px;
    cursor: pointer;
    opacity: 0.7;
}

.notification .close-btn:hover {
    opacity: 1;
}

/* Responsive mejorado */
@media screen and (max-width: 850px) {
    main {
        margin-top: 20px;
        padding: 15px;
    }
    
    .caja__trasera {
        max-width: 400px;
        height: auto;
        flex-direction: column;
        margin: auto;
        border-radius: 25px 25px 0 0;
        padding: 40px 30px;
    }
    
    .caja__trasera div {
        margin: 15px 0;
        position: relative;
    }
    
    .caja__trasera div h3 {
        font-size: 28px;
    }
    
    .caja__trasera div p {
        font-size: 16px;
        margin-bottom: 25px;
    }
    
    .contenedor__login-register {
        top: 0;
        left: 0;
        margin: auto;
        max-width: 400px;
    }

    .contenedor__login-register.register-active {
        left: 0;
        max-width: 450px;
    }
    
    .contenedor__login-register form {
        position: relative;
        border-radius: 0 0 25px 25px;
        margin-top: -15px;
        padding: 50px 30px;
    }
    
    .contenedor__login-register form h2 {
        font-size: 32px;
        margin-bottom: 35px;
    }

    .formulario__register {
        max-width: 450px !important;
        padding: 30px 25px !important;
    }

    .form-row {
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .input-container.full-width {
        grid-column: 1;
    }

    .formulario__register h2 {
        font-size: 26px !important;
    }
}

@media screen and (max-width: 480px) {
    .caja__trasera {
        max-width: 340px;
        padding: 30px 20px;
    }
    
    .contenedor__login-register {
        max-width: 340px;
    }

    .contenedor__login-register.register-active {
        max-width: 100%;
    }
    
    .contenedor__login-register form {
        padding: 40px 25px;
    }
    
    .contenedor__login-register form h2 {
        font-size: 28px;
    }
    
    .contenedor__login-register form input {
        padding: 16px 20px 16px 55px;
        font-size: 15px;
    }
    
    .contenedor__login-register form button {
        padding: 16px;
        font-size: 16px;
    }

    .formulario__register {
        max-width: 100% !important;
        padding: 25px 20px !important;
        border-radius: 20px !important;
    }

    .formulario__register h2 {
        font-size: 24px !important;
        margin-bottom: 20px !important;
    }

    .formulario__register .input-container input,
    .formulario__register .input-container select {
        padding: 10px 12px;
        font-size: 14px;
    }

    .formulario__register button[type="submit"] {
        padding: 12px;
        font-size: 14px;
    }

    .form-row {
        gap: 6px;
        margin-bottom: 6px;
    }
}

/* Botones de navegación mejorados */
.nav-button.active {
    background: var(--gradient-secondary);
    color: var(--dark);
    border-color: var(--secondary);
    box-shadow: 0 5px 15px rgba(251, 191, 36, 0.3);
}

.nav-button {
    position: relative;
    overflow: hidden;
}

.nav-button::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 4px;
    background: var(--gradient-secondary);
    transition: width 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border-radius: 2px;
}

.nav-button.active::after {
    width: 100%;
}

/* Mejoras de accesibilidad */
.contenedor__login-register form input:focus,
.caja__trasera button:focus,
.contenedor__login-register form button:focus {
    outline: 3px solid var(--secondary);
    outline-offset: 2px;
}

.formulario__register input:focus-visible,
.formulario__register select:focus-visible,
.formulario__register button:focus-visible {
    outline: 3px solid var(--secondary);
    outline-offset: 2px;
}

/* Efectos de carga */
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.loading {
    animation: pulse 1.5s ease-in-out infinite;
}

/* Estados de error */
.input-error {
    border-color: var(--accent) !important;
    background-color: rgba(220, 38, 38, 0.05) !important;
}

.input-error:focus {
    box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.1) !important;
}

/* Animación de éxito */
@keyframes successPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.success-animation {
    animation: successPulse 0.6s ease-in-out;
}</style>
    <main>
        <div class="contenedor__todo">
            <div class="caja__trasera">
                <div class="caja__trasera-login">
                    <h3>¿Ya tienes una cuenta?</h3>
                    <p>Inicia sesión para entrar en la página</p>
                    <button id="btn__iniciar-sesion">Iniciar Sesión</button>
                </div>
                <div class="caja__trasera-register">
                    <h3>¿Aún no tienes una cuenta?</h3>
                    <p>Regístrate para que puedas iniciar sesión</p>
                    <button id="btn__registrarse">Regístrarse</button>
                </div>
            </div>

            <!--Formulario de Login y registro-->
            <div class="contenedor__login-register">
                <!--Login-->
                <form action="php/login_usuario_be.php" class="formulario__login" method="post">
                    <h2>Iniciar Sesión</h2>
                    <input type="text" placeholder="Nombre de usuario" required name="Nombre_Usuario">
                    <input type="password" placeholder="Contraseña" required name="Clave">
                    <button>Entrar</button>
                    <div class="social-login">
                        <p>Conoce nuestras redes sociales:</p>
                        <a href="https://www.instagram.com/parroquia_sanpablo_apostol/" target="_blank" class="social-icon">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                    <div class="forgot-password">
                        <a href="recuperar_clave.php">¿Olvidaste tu contraseña?</a>
                    </div>
                </form>


    <!-- CSS para las notificaciones -->


    <!-- Contenedor para notificaciones (se crea automáticamente) -->
    
    <!-- Tu formulario adaptado -->
    <form id="registerForm" class="formulario__register" onsubmit="return submitForm(event)">
        <h2>Regístrarse</h2>
        
        <!-- Nombre - Permite acentos y espacios -->
        <div class="input-container">
            <input type="text" id="register-name" placeholder="Nombre" name="Nombre" required minlength="2" maxlength="30" pattern="[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ\s]+" title="El nombre debe comenzar con mayúscula y contener solo letras (2-30 caracteres), incluyendo acentos y la letra Ñ.">
        </div>
        
        <!-- Apellido - Permite acentos y espacios -->
        <div class="input-container">
            <input type="text" id="register-lastname" placeholder="Apellido" name="Apellido" required minlength="2" maxlength="30" pattern="[A-ZÁÉÍÓÚÜÑ][a-záéíóúüñ\s]+" title="El apellido debe comenzar con mayúscula y contener solo letras (2-30 caracteres), incluyendo acentos y la letra Ñ.">
        </div>
        
        <!-- Teléfono -->
        <div class="input-container">
            <input type="tel" id="register-phone" placeholder="Teléfono" name="Telefono" required minlength="10" maxlength="15" pattern="\d{10,15}" title="El número de teléfono debe contener entre 10 y 15 dígitos.">
        </div>
        
        <!-- Email -->
        <div class="input-container">
            <input type="email" id="register-email" placeholder="Correo Electronico" name="Correo" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Por favor, ingrese una dirección de correo electrónico válida." onblur="checkEmail('register-email', 'register-email-error')">
            <span id="register-email-error" style="color: red;"></span>
        </div>
        <div class="input-container">
    <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
    <input type="date" id="fecha_nacimiento" name="FECHA_NACIMIENTO" required max="<?php echo date('Y-m-d'); ?>">
</div>
        <!-- Usuario - Ahora permite acentos y caracteres especiales -->
        <div class="input-container">
            <input type="text" id="register-username" placeholder="Nombre de Usuario" name="Nombre_Usuario" required minlength="2" maxlength="30" pattern="(?=.*[a-záéíóúüñA-ZÁÉÍÓÚÜÑ])(?=.*\d)[a-záéíóúüñA-ZÁÉÍÓÚÜÑ\d._-]+" title="El nombre de usuario debe contener al menos una letra y un número (2-30 caracteres). Puede incluir acentos, guiones y puntos." onblur="checkUsername('register-username', 'register-username-error')">
            <span id="register-username-error" style="color: red;"></span>
        </div>
        
        <!-- Contraseña -->
        <div class="input-container">
            <input type="password" id="register-password" placeholder="Contraseña" name="Clave" required minlength="6" maxlength="20">
        </div>
       <style>
.input-container {
    margin-bottom: 1.5rem;
    position: relative;
}

.input-container label {
    display: block;
    margin-bottom: 0.5rem;
    color: #2c3e50;
    font-weight: 600;
    font-size: 1rem;
}

#pregunta_seguridad {
    width: 100%;
    padding: 14px 16px;
    font-size: 1rem;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    background: white;
    color: #333;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    background-size: 16px;
}

#pregunta_seguridad:hover {
    border-color: #3498db;
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.15);
}

#pregunta_seguridad:focus {
    outline: none;
    border-color: #2980b9;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
}

#pregunta_seguridad option {
    padding: 12px;
    font-size: 0.95rem;
    color: #333;
}

#pregunta_seguridad option:first-child {
    color: #95a5a6;
    font-style: italic;
}

#pregunta_seguridad option:checked {
    background: linear-gradient(to bottom, #3498db, #2980b9);
    color: white;
}

/* Efecto de enfoque suave */
.input-container:focus-within label {
    color: #2980b9;
}

/* Indicador visual de requerido */
.input-container label::after {
    content: " *";
    color: #e74c3c;
}

/* Responsive */
@media (max-width: 768px) {
    .input-container {
        margin-bottom: 1.2rem;
    }
    
    #pregunta_seguridad {
        padding: 12px 14px;
        font-size: 16px; /* Previene zoom en iOS */
    }
}

/* Animación suave al interactuar */
#pregunta_seguridad {
    transform: translateY(0);
    transition: transform 0.2s ease;
}

#pregunta_seguridad:active {
    transform: translateY(1px);
}

/* Estilo para estados de validación */
#pregunta_seguridad:valid {
    border-color: #27ae60;
}

#pregunta_seguridad:invalid {
    border-color: #e74c3c;
}

/* Mejora de legibilidad para opciones */
#pregunta_seguridad option {
    line-height: 1.6;
    padding: 10px 12px;
}
</style>   
    <!-- Pregunta de seguridad -->
    <div class="input-container">
        <label for="pregunta_seguridad">Pregunta de seguridad:</label>
        <select id="pregunta_seguridad" name="pregunta_seguridad" required>
            <option value="">Selecciona una pregunta de seguridad</option>
            <option value="¿Cómo se llamaba tu primera mascota?">¿Cómo se llamaba tu primera mascota?</option>
            <option value="¿En qué ciudad naciste?">¿En qué ciudad naciste?</option>
            <option value="¿Cuál es el nombre de tu madre?">¿Cuál es el nombre de tu madre?</option>
            <option value="¿Cuál era el nombre de tu mejor amigo de la infancia?">¿Cuál era el nombre de tu mejor amigo de la infancia?</option>
            <option value="¿Cuál es tu comida favorita?">¿Cuál es tu comida favorita?</option>
        </select>
    </div>
    
    <!-- Respuesta de seguridad -->
    <div class="input-container">
        <label for="respuesta_seguridad">Respuesta de seguridad:</label>
        <input type="text" id="respuesta_seguridad" placeholder="Respuesta de seguridad" name="respuesta_seguridad" required minlength="2" maxlength="50">
    </div>
    
        <button type="submit">Regístrarse</button>
    </form>

    <!-- JavaScript para las notificaciones -->
    <script>
        function showNotification(message, type = 'info') {
            // Crear contenedor si no existe
            let container = document.getElementById('notification-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'notification-container';
                document.body.appendChild(container);
            }
            
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <button class="close-btn" onclick="closeNotification(this)">&times;</button>
                ${message}
            `;
            
            container.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.add('show');
            }, 100);
            
            // Auto cerrar después de 5 segundos
            setTimeout(() => {
                if (notification.parentElement) {
                    closeNotification(notification.querySelector('.close-btn'));
                }
            }, 5000);
        }
        
        function closeNotification(closeBtn) {
            const notification = closeBtn.parentElement;
            notification.classList.remove('show');
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 300);
        }
        
        // Función para validar email en tiempo real
        function checkEmail(inputId, errorId) {
            const input = document.getElementById(inputId);
            const error = document.getElementById(errorId);
            const email = input.value;
            
            if (email && !email.match(/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/)) {
                error.textContent = 'Por favor ingrese un email válido';
                input.style.borderColor = '#f44336';
            } else {
                error.textContent = '';
                input.style.borderColor = '#ccc';
            }
        }
        
        // Función para validar username en tiempo real
        function checkUsername(inputId, errorId) {
            const input = document.getElementById(inputId);
            const error = document.getElementById(errorId);
            const username = input.value;
            
            if (username && !username.match(/^(?=.*[a-záéíóúüñA-ZÁÉÍÓÚÜÑ])(?=.*\d)[a-záéíóúüñA-ZÁÉÍÓÚÜÑ\d._-]{2,30}$/u)) {
                error.textContent = 'Debe contener al menos una letra y un número';
                input.style.borderColor = '#f44336';
            } else {
                error.textContent = '';
                input.style.borderColor = '#ccc';
            }
        }
        
        // Función para enviar el formulario con AJAX
        function submitForm(event) {
            event.preventDefault(); // Evitar que el formulario se envíe normalmente
            
            const form = document.getElementById('registerForm');
            const formData = new FormData(form);
            
            // Deshabilitar el botón durante el envío
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Registrando...';
            
            // Enviar datos con fetch
            fetch('php/registro_usuario_be.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    form.reset(); // Limpiar el formulario
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error de conexión. Por favor, inténtelo de nuevo.', 'error');
            })
            .finally(() => {
                // Rehabilitar el botón
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
            
            return false; // Evitar envío normal del formulario
        }

        // Ejemplo de uso (puedes probarlo en la consola del navegador)
        // showNotification('¡Registro exitoso!', 'success');
        // showNotification('Error en el registro', 'error');
        // showNotification('Información importante', 'info');
    </script>

    <!-- JavaScript para las notificaciones -->
    <script>
        function showNotification(message, type = 'info') {
            // Crear contenedor si no existe
            let container = document.getElementById('notification-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'notification-container';
                document.body.appendChild(container);
            }
            
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <button class="close-btn" onclick="closeNotification(this)">&times;</button>
                ${message}
            `;
            
            container.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.add('show');
            }, 100);
            
            // Auto cerrar después de 5 segundos
            setTimeout(() => {
                if (notification.parentElement) {
                    closeNotification(notification.querySelector('.close-btn'));
                }
            }, 5000);
        }
        
        function closeNotification(closeBtn) {
            const notification = closeBtn.parentElement;
            notification.classList.remove('show');
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 300);
        }
        
        // Función para validar email en tiempo real
        function checkEmail(inputId, errorId) {
            const input = document.getElementById(inputId);
            const error = document.getElementById(errorId);
            const email = input.value;
            
            if (email && !email.match(/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/)) {
                error.textContent = 'Por favor ingrese un email válido';
                input.style.borderColor = '#f44336';
            } else {
                error.textContent = '';
                input.style.borderColor = '#ccc';
            }
        }
        
        // Función para validar username en tiempo real
        function checkUsername(inputId, errorId) {
            const input = document.getElementById(inputId);
            const error = document.getElementById(errorId);
            const username = input.value;
            
            if (username && !username.match(/^(?=.*[a-záéíóúüñA-ZÁÉÍÓÚÜÑ])(?=.*\d)[a-záéíóúüñA-ZÁÉÍÓÚÜÑ\d._-]{2,30}$/u)) {
                error.textContent = 'Debe contener al menos una letra y un número';
                input.style.borderColor = '#f44336';
            } else {
                error.textContent = '';
                input.style.borderColor = '#ccc';
            }
        }
        
        // Función de validación del formulario
        function validateForm() {
            // Las validaciones principales las hace el PHP
            // Aquí solo validaciones básicas del frontend
            return true;
        }

        // Ejemplo de uso (puedes probarlo en la consola del navegador)
        // showNotification('¡Registro exitoso!', 'success');
        // showNotification('Error en el registro', 'error');
        // showNotification('Información importante', 'info');
    </script>
            </div>
        </div>
    </main>
    <script src="assets/js/script.js"></script>
    <script>
// Prevenir retroceso después de logout
if (performance.navigation.type === 2 || window.location.search.includes('session_expired')) {
    // Limpiar caché
    window.location.replace(window.location.pathname + '?from_logout=1');
    window.history.replaceState(null, null, window.location.pathname);
}

// Bloquear caché de páginas
window.onpageshow = function(event) {
    if (event.persisted) {
        window.location.reload();
    }
};
</script>
</body>
</html>