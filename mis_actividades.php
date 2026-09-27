<?php
include "php/conexion_be.php";

// Verificar sesión
session_start();
if (!isset($_SESSION['ID_USUARIO'])) {
    header("Location: index.php");
    exit;
}

$userId = $_SESSION['ID_USUARIO'];

// Procesar eliminación de actividad
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['eliminar_actividad'])) {
        $actividadId = $_POST['actividad_id'];
        
        // Verificar que la actividad pertenece al usuario
        $verificarQuery = "SELECT 1 FROM usuario_actividad WHERE ID_USUARIO = ? AND ID_ACTIVIDAD = ?";
        $verificarStmt = mysqli_prepare($conexion, $verificarQuery);
        mysqli_stmt_bind_param($verificarStmt, "ii", $userId, $actividadId);
        mysqli_stmt_execute($verificarStmt);
        mysqli_stmt_store_result($verificarStmt);
        
        if (mysqli_stmt_num_rows($verificarStmt) > 0) {
            $deleteQuery = "DELETE FROM usuario_actividad WHERE ID_USUARIO = ? AND ID_ACTIVIDAD = ?";
            $deleteStmt = mysqli_prepare($conexion, $deleteQuery);
            mysqli_stmt_bind_param($deleteStmt, "ii", $userId, $actividadId);
            mysqli_stmt_execute($deleteStmt);
            
            if (mysqli_stmt_affected_rows($deleteStmt) > 0) {
                $mensaje = "¡Actividad eliminada correctamente!";
            } else {
                $error = "No se pudo eliminar la actividad.";
            }
        } else {
            $error = "No tienes permiso para eliminar esta actividad.";
        }
    }
}

// Configuración de paginación
$actividadesPorPagina = 6;
$paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($paginaActual - 1) * $actividadesPorPagina;

// Consulta para obtener el total de actividades
$queryTotal = "SELECT COUNT(*) as total FROM usuario_actividad WHERE ID_USUARIO = ?";
$stmtTotal = mysqli_prepare($conexion, $queryTotal);
mysqli_stmt_bind_param($stmtTotal, "i", $userId);
mysqli_stmt_execute($stmtTotal);
$resultTotal = mysqli_stmt_get_result($stmtTotal);
$totalActividades = mysqli_fetch_assoc($resultTotal)['total'];
$totalPaginas = ceil($totalActividades / $actividadesPorPagina);

// Consulta para obtener actividades paginadas
$query = "SELECT 
            a.ID_ACTIVIDAD, 
            a.NOMBRE_ACTIVIDAD, 
            DATE_FORMAT(a.FECHA_ACTIVIDAD, '%d/%m/%Y') as FECHA_FORMATEADA,
            DATE_FORMAT(ua.FECHA_REGISTRO, '%d/%m/%Y') as REGISTRO_FORMATEADO,
            ua.PAGO,
            IF(ua.PAGO = 1, 'Pagado', 'Pendiente') as ESTADO_PAGO,
            IF(ua.PAGO = 1, 'success', 'warning') as CLASE_ESTADO
          FROM usuario_actividad ua
          INNER JOIN actividad a ON ua.ID_ACTIVIDAD = a.ID_ACTIVIDAD
          WHERE ua.ID_USUARIO = ?
          ORDER BY a.FECHA_ACTIVIDAD ASC
          LIMIT ? OFFSET ?";

$stmt = mysqli_prepare($conexion, $query);
mysqli_stmt_bind_param($stmt, "iii", $userId, $actividadesPorPagina, $offset);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$actividades = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Actividades - Parroquia San Pablo Apostol</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Estilos y fuentes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            /* Colores principales */
            --primary: #667eea;
            --primary-dark: #5a67d8;
            --primary-light: #7c3aed;
            --secondary: #f093fb;
            --secondary-dark: #f093fb;
            
            /* Colores de estado */
            --success: #10b981;
            --success-light: #34d399;
            --warning: #f59e0b;
            --warning-light: #fbbf24;
            --danger: #ef4444;
            --danger-light: #f87171;
            
            /* Colores neutros */
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            
            /* Sombras */
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            
            /* Fuentes */
            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-display: 'Playfair Display', serif;
        }

        /* Reset y base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-sans);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: var(--gray-800);
            line-height: 1.6;
        }

        /* Header con gradiente */
        .header-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 3rem 0;
            position: relative;
            overflow: hidden;
        }

        .header-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="white" opacity="0.1"/></svg>') repeat;
            background-size: 50px 50px;
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            position: relative;
            z-index: 1;
        }

        /* Título principal */
        .page-title {
            font-family: var(--font-display);
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 600;
            color: var(--white);
            text-align: center;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            animation: slideDown 0.8s ease-out;
        }

        .page-subtitle {
            text-align: center;
            color: rgba(255,255,255,0.9);
            font-size: 1.2rem;
            font-weight: 300;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Contenedor principal */
        .main-container {
            margin: -4rem auto 0;
            padding: 0 1.5rem 4rem;
            position: relative;
            z-index: 2;
        }

        /* Stats cards */
        .stats-card {
            background: var(--white);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: var(--shadow-lg);
            margin-bottom: 2rem;
            text-align: center;
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stats-label {
            color: var(--gray-600);
            font-weight: 500;
            margin-top: 0.5rem;
        }

        /* Grid de actividades */
        .activities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        /* Tarjetas de actividades */
        .activity-card {
            background: var(--white);
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            border: 1px solid var(--gray-100);
        }

        .activity-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-xl);
        }

        .activity-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--primary-light) 100%);
        }

        .activity-header {
            padding: 2rem 2rem 1rem;
            position: relative;
        }

        .activity-status {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .activity-status.success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .activity-status.warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .activity-title {
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 1rem;
            line-height: 1.3;
            padding-right: 8rem;
        }

        .activity-body {
            padding: 0 2rem 2rem;
        }

        .activity-info {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem;
            background: var(--gray-50);
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }

        .info-item:hover {
            background: var(--gray-100);
            transform: translateX(4px);
        }

        .info-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: var(--white);
            flex-shrink: 0;
        }

        .info-icon.calendar {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .info-icon.check {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .info-icon.status {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        }

        .info-text {
            color: var(--gray-700);
            font-weight: 500;
        }

        /* Botones */
        .btn-delete {
            width: 100%;
            padding: 1rem 1.5rem;
            background: linear-gradient(135deg, var(--danger) 0%, var(--danger-light) 100%);
            color: var(--white);
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .btn-delete::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.2);
            transition: left 0.5s ease;
        }

        .btn-delete:hover::before {
            left: 100%;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
        }

        /* Estado vacío */
        .empty-state {
            background: var(--white);
            border-radius: 2rem;
            padding: 4rem 2rem;
            text-align: center;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-100);
        }

        .empty-icon {
            width: 6rem;
            height: 6rem;
            margin: 0 auto 2rem;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--white);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
           0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .empty-title {
            font-family: var(--font-display);
            font-size: 2rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 1rem;
        }

        .empty-description {
            color: var(--gray-600);
            font-size: 1.1rem;
            margin-bottom: 2rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: var(--white);
            text-decoration: none;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        /* Paginación */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 3rem;
        }

        .pagination-btn {
            padding: 0.75rem 1rem;
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 0.5rem;
            text-decoration: none;
            color: var(--gray-700);
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 3rem;
            justify-content: center;
        }

        .pagination-btn:hover {
            background: var(--gray-50);
            border-color: var(--gray-300);
            transform: translateY(-1px);
        }

        .pagination-btn.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: var(--white);
            border-color: transparent;
            box-shadow: var(--shadow-md);
        }

        /* Alertas/Notificaciones */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        /* Animaciones de entrada */
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        .slide-in-up {
            animation: slideInUp 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideInUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Modal de confirmación */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
        }
        
        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .modal-container {
            background: var(--white);
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: var(--shadow-xl);
            max-width: 450px;
            width: 90%;
            transform: translateY(30px) scale(0.95);
            transition: all 0.3s ease;
            text-align: center;
            position: relative;
        }
        
        .modal-overlay.active .modal-container {
            transform: translateY(0) scale(1);
        }
        
        .modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--gray-500);
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .modal-close:hover {
            color: var(--danger);
        }
        
        .modal-icon {
            width: 5rem;
            height: 5rem;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--danger) 0%, var(--danger-light) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--white);
        }
        
        .modal-title {
            font-family: var(--font-display);
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 1rem;
        }
        
        .modal-text {
            color: var(--gray-600);
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .modal-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        .modal-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 1rem;
            min-width: 120px;
        }
        
        .modal-btn-cancel {
            background: var(--gray-100);
            color: var(--gray-700);
        }
        
        .modal-btn-cancel:hover {
            background: var(--gray-200);
            transform: translateY(-2px);
        }
        
        .modal-btn-confirm {
            background: linear-gradient(135deg, var(--danger) 0%, var(--danger-light) 100%);
            color: var(--white);
        }
        
        .modal-btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }

            .main-container {
                padding: 0 1rem 2rem;
                margin-top: -3rem;
            }

            .activities-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .activity-title {
                padding-right: 0;
                margin-bottom: 1.5rem;
            }

            .activity-status {
                position: static;
                align-self: flex-start;
                margin-bottom: 1rem;
            }

            .activity-header {
                padding: 1.5rem 1.5rem 1rem;
            }

            .activity-body {
                padding: 0 1.5rem 1.5rem;
            }

            .empty-state {
                padding: 3rem 1.5rem;
            }

            .pagination {
                flex-wrap: wrap;
                gap: 0.25rem;
            }

            .pagination-btn {
                padding: 0.5rem 0.75rem;
                font-size: 0.9rem;
            }

            /* Modal responsive */
            .modal-container {
                padding: 2rem 1.5rem;
            }
            
            .modal-buttons {
                flex-direction: column;
            }
            
            .modal-btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 2rem;
            }

            .stats-number {
                font-size: 2rem;
            }

            .activity-card {
                border-radius: 1rem;
            }

            .info-item {
                padding: 0.5rem;
            }

            .info-icon {
                width: 2rem;
                height: 2rem;
                font-size: 0.875rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-bg">
        <div class="container">
            <h1 class="page-title">
                <i class="fas fa-calendar-heart" style="margin-right: 1rem;"></i>
                Mis Actividades
            </h1>
        </div>
    </div>

    <!-- Contenido principal -->
    <div class="main-container">
        <!-- Stats Card -->
        <div class="stats-card fade-in">
            <div class="stats-number"><?php echo $totalActividades; ?></div>
            <div class="stats-label">
                <?php echo $totalActividades == 1 ? 'Actividad Inscrita' : 'Actividades Inscritas'; ?>
            </div>
        </div>

        <!-- Alertas -->
        <?php if (isset($mensaje)): ?>
            <div class="alert alert-success fade-in">
                <i class="fas fa-check-circle"></i>
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger fade-in">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($actividades)): ?>
            <!-- Estado vacío -->
            <div class="empty-state slide-in-up">
                <div class="empty-icon">
                    <i class="fas fa-calendar-plus"></i>
                </div>
                <h3 class="empty-title">¡Aún no tienes actividades!</h3>
                <p class="empty-description">
                    No estás inscrito en ninguna actividad actualmente. Explora nuestras actividades disponibles y únete a la comunidad.
                </p>
                <a href="php/actividades.php" class="btn-primary">
                    <i class="fas fa-search"></i>
                    Inscribir Actividades
                </a>
            </div>
        <?php else: ?>
            <!-- Grid de actividades -->
            <div class="activities-grid">
                <?php foreach ($actividades as $index => $actividad): ?>
                    <div class="activity-card slide-in-up" style="animation-delay: <?php echo $index * 0.1; ?>s;">
                        <div class="activity-header">
                            <div class="activity-status <?php echo $actividad['CLASE_ESTADO']; ?>">
                                <i class="fas <?php echo $actividad['PAGO'] ? 'fa-check-circle' : 'fa-clock'; ?>"></i>
                                <?php echo htmlspecialchars($actividad['ESTADO_PAGO']); ?>
                            </div>
                            <h3 class="activity-title">
                                <?php echo htmlspecialchars($actividad['NOMBRE_ACTIVIDAD']); ?>
                            </h3>
                        </div>
                        
                        <div class="activity-body">
                            <div class="activity-info">
                                <div class="info-item">
                                    <div class="info-icon calendar">
                                        <i class="fas fa-calendar-day"></i>
                                    </div>
                                    <div class="info-text">
                                        <strong>Fecha del evento:</strong><br>
                                        <?php echo htmlspecialchars($actividad['FECHA_FORMATEADA']); ?>
                                    </div>
                                </div>
                                
                                <div class="info-item">
                                    <div class="info-icon check">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <div class="info-text">
                                        <strong>Inscrito el:</strong><br>
                                        <?php echo htmlspecialchars($actividad['REGISTRO_FORMATEADO']); ?>
                                    </div>
                                </div>
                                
                                <div class="info-item">
                                    <div class="info-icon status">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div class="info-text">
                                        <strong>Estado de pago:</strong><br>
                                        <span style="color: var(--<?php echo $actividad['PAGO'] ? 'success' : 'warning'; ?>);">
                                            <?php echo htmlspecialchars($actividad['ESTADO_PAGO']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <form method="POST" class="delete-form">
                                <input type="hidden" name="actividad_id" value="<?php echo $actividad['ID_ACTIVIDAD']; ?>">
                                <button type="button" class="btn-delete delete-btn">
                                    <i class="fas fa-trash-alt"></i>
                                    Eliminar Inscripción
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Paginación -->
            <?php if ($totalPaginas > 1): ?>
                <div class="pagination">
                    <?php if ($paginaActual > 1): ?>
                        <a href="?pagina=<?php echo $paginaActual - 1; ?>" class="pagination-btn">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    <?php endif; ?>
                    
                    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                        <a href="?pagina=<?php echo $i; ?>" class="pagination-btn <?php echo $i == $paginaActual ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($paginaActual < $totalPaginas): ?>
                        <a href="?pagina=<?php echo $paginaActual + 1; ?>" class="pagination-btn">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Modal de confirmación -->
    <div class="modal-overlay" id="confirmModal">
        <div class="modal-container">
            <button class="modal-close" id="closeModal">
                <i class="fas fa-times"></i>
            </button>
            <div class="modal-icon">
                <i class="fas fa-exclamation"></i>
            </div>
            <h3 class="modal-title">¿Estás seguro?</h3>
            <p class="modal-text">Esta acción eliminará tu inscripción a la actividad. Esta operación no se puede deshacer.</p>
            <div class="modal-buttons">
                <button class="modal-btn modal-btn-cancel" id="cancelDelete">Cancelar</button>
                <button class="modal-btn modal-btn-confirm" id="confirmDelete">Eliminar</button>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        // Variables para el modal de confirmación
        let currentForm = null;
        
        // Configurar los event listeners para los formularios de eliminación
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-btn');
            
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    currentForm = this.closest('form');
                    showDeleteConfirmation();
                });
            });
            
            // Configurar event listeners para el modal
            document.getElementById('closeModal').addEventListener('click', hideModal);
            document.getElementById('cancelDelete').addEventListener('click', hideModal);
            document.getElementById('confirmDelete').addEventListener('click', function() {
                if (currentForm) {
                    // Agregar el campo necesario para procesar la eliminación
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'eliminar_actividad';
                    hiddenInput.value = '1';
                    currentForm.appendChild(hiddenInput);
                    
                    // Enviar el formulario
                    currentForm.submit();
                }
            });
            
            // Cerrar modal al hacer clic fuera del contenido
            document.getElementById('confirmModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    hideModal();
                }
            });
            
            // Cerrar modal con la tecla Escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    hideModal();
                }
            });
        });
        
        // Mostrar el modal de confirmación
        function showDeleteConfirmation() {
            document.getElementById('confirmModal').classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevenir scroll
        }
        
        // Ocultar el modal
        function hideModal() {
            document.getElementById('confirmModal').classList.remove('active');
            document.body.style.overflow = ''; // Permitir scroll nuevamente
            currentForm = null;
        }

        // Función para mostrar notificaciones Toast
        function mostrarNotificacion(mensaje, tipo = 'success') {
            const backgroundColor = tipo === 'success' ? 
                "linear-gradient(135deg, #10b981, #059669)" : 
                "linear-gradient(135deg, #ef4444, #dc2626)";
                
            Toastify({
                text: mensaje,
                duration: 4000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: backgroundColor,
                stopOnFocus: true,
                style: {
                    borderRadius: "12px",
                    boxShadow: "0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1)",
                    fontWeight: "600"
                }
            }).showToast();
        }
        
        // Mostrar notificaciones si hay mensajes PHP
        <?php if (isset($mensaje)): ?>
            mostrarNotificacion("<?php echo addslashes($mensaje); ?>", 'success');
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            mostrarNotificacion("<?php echo addslashes($error); ?>", 'error');
        <?php endif; ?>
        
        // Función de logout
        function logout() {
            mostrarNotificacion("Cerrando sesión...", 'success');
            
            setTimeout(() => {
                window.location.href = 'logout1.php';
            }, 2000);
        }

        // Manipular el historial del navegador
        history.pushState(null, null, window.location.href);
        window.addEventListener('popstate', function(event) {
            window.location.href = 'http://localhost/Login_Register/Bienvenida.php';
        });

        // Animaciones suaves al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            // Añadir animaciones de entrada a las tarjetas
            const cards = document.querySelectorAll('.activity-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Efectos de parallax suave en el header
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const header = document.querySelector('.header-bg');
            if (header) {
                header.style.transform = `translateY(${scrolled * 0.5}px)`;
            }
        });
    </script>
    
</body>
</html>