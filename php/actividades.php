<?php
// --- INICIO CÓDIGO PHP ORIGINAL (SIN MODIFICAR) ---
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => $_SERVER['HTTP_HOST'],
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true
]);
// ---------------------------------------------

session_start();
include "conexion_be.php";
// --- FIN CÓDIGO PHP ORIGINAL ---

// 1. Obtener los Tipos de Actividad
$sql_tipos = "SELECT ID_TIPO_ACTIVIDAD, NOMBRE_TIPO_ACTIVIDAD FROM tipo_actividad ORDER BY NOMBRE_TIPO_ACTIVIDAD ASC";
$result_tipos = $conexion->query($sql_tipos);
$tipos_actividad = [];
if ($result_tipos->num_rows > 0) {
    while($row = $result_tipos->fetch_assoc()) {
        $tipos_actividad[] = $row;
    }
}

// Ya no necesitamos cargar todas las actividades al inicio
// Solo cargamos los tipos

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscripción a Actividades Parroquiales</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --accent: #f72585;
            --success: #4cc9f0;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --hover-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
            --transition: all 0.3s ease;
            --border-radius: 16px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            line-height: 1.6;
        }

        .registration-container {
            width: 100%;
            max-width: 700px;
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--card-shadow);
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-header {
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .form-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transform: rotate(30deg);
        }

        .form-header h2 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
        }

        .form-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        .form-header i {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
            position: relative;
            z-index: 2;
        }

        .form-body {
            padding: 2.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
            display: flex;
            align-items: center;
        }

        .form-label i {
            margin-right: 0.5rem;
            color: var(--primary);
            font-size: 1.1rem;
        }

        .form-control {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 1px solid var(--light-gray);
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            transition: var(--transition);
            background: #fafbff;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%234361ee' viewBox='0 0 16 16'%3E%3Cpath d='M8 12L2 6h12L8 12z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1.2rem center;
            background-size: 1rem;
            padding-right: 3rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1.1rem 2rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 4px 14px rgba(67, 97, 238, 0.4);
            width: 100%;
            margin-top: 1rem;
        }

        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.45);
        }

        .btn i {
            font-size: 1.2rem;
        }

        #loading-actividades {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
            color: var(--primary);
            font-size: 0.9rem;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal.visible {
            display: flex;
            opacity: 1;
        }

        .modal-content {
            background: white;
            padding: 2.5rem;
            border-radius: var(--border-radius);
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            transform: scale(0.9);
            transition: transform 0.4s ease;
        }

        .modal.visible .modal-content {
            transform: scale(1);
        }

        .modal-icon {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
        }

        .success .modal-icon {
            color: var(--success);
        }

        .error .modal-icon {
            color: var(--accent);
        }

        .modal-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .modal-message {
            color: var(--gray);
            margin-bottom: 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .form-header {
                padding: 2rem 1.5rem;
            }
            
            .form-header h2 {
                font-size: 1.8rem;
            }
            
            .form-body {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>
<div class="registration-container">
    <div class="form-header">
        <i class="fas fa-church"></i>
        <h2>Inscripción a Actividades Parroquiales</h2>
        <p>Forma parte de nuestra comunidad participando en nuestras actividades</p>
    </div>
    
    <div class="form-body">
        <form id="registrationForm" action="procesar_inscripcion.php" method="post">
            <div class="form-group">
                <label for="tipo_actividad" class="form-label">
                    <i class="fas fa-tags"></i>Seleccione Tipo de Actividad:
                </label>
                <select id="tipo_actividad" name="tipo_actividad" class="form-control" required>
                    <option value="" disabled selected>-- Elija un tipo --</option>
                    <?php foreach ($tipos_actividad as $tipo): ?>
                        <option value="<?php echo htmlspecialchars($tipo['ID_TIPO_ACTIVIDAD']); ?>">
                            <?php echo htmlspecialchars($tipo['NOMBRE_TIPO_ACTIVIDAD']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="actividad" class="form-label">
                    <i class="fas fa-calendar-check"></i>Seleccione Actividad:
                </label>
                <select id="actividad" name="actividad" class="form-control" required disabled>
                    <option value="" disabled selected>-- Primero elija un tipo --</option>
                </select>
                <div id="loading-actividades" style="display: none;">
                    <i class="fas fa-spinner fa-spin"></i> Cargando actividades...
                </div>
            </div>
            
            <div class="form-group">
                <label for="fecha" class="form-label">
                    <i class="fas fa-calendar-day"></i>Fecha Estimada de Inicio / Participación:
                </label>
                <input type="date" id="fecha" name="fecha" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            
            <button type="submit" class="btn">
                <i class="fas fa-paper-plane"></i>
                Registrarse en Actividad
            </button>
        </form>
    </div>
</div>

    <div class="modal" id="modal">
        <div class="modal-content">
            <div class="modal-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3 class="modal-title" id="modal-title"></h3>
            <p class="modal-message" id="modal-message"></p>
            <button class="btn" onclick="closeModal()">
                <i class="fas fa-times"></i>
                Cerrar
            </button>
        </div>
    </div>

    <script>
        // Event listener para cuando cambia el tipo de actividad
        document.getElementById('tipo_actividad').addEventListener('change', function() {
            const tipoId = this.value;
            const selectActividad = document.getElementById('actividad');
            const loadingElement = document.getElementById('loading-actividades');
            
            if (!tipoId) {
                selectActividad.innerHTML = '<option value="" disabled selected>-- Primero elija un tipo --</option>';
                selectActividad.disabled = true;
                return;
            }
            
            // Mostrar indicador de carga
            loadingElement.style.display = 'flex';
            selectActividad.disabled = true;
            selectActividad.innerHTML = '<option value="" disabled selected>-- Cargando actividades --</option>';
            
            // Hacer la solicitud AJAX para obtener las actividades del tipo seleccionado
            fetch(`get_actividades.php?tipo_id=${tipoId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`Error HTTP: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    // Limpiar el select de actividades
                    selectActividad.innerHTML = '';
                    
                    if (data.error) {
                        // Mostrar mensaje de error
                        selectActividad.innerHTML = `<option value="" disabled selected>-- ${data.error} --</option>`;
                    } else if (data.length === 0) {
                        // No hay actividades para este tipo
                        selectActividad.innerHTML = '<option value="" disabled selected>-- No hay actividades para este tipo --</option>';
                    } else {
                        // Agregar opción por defecto
                        const defaultOption = document.createElement('option');
                        defaultOption.value = '';
                        defaultOption.disabled = true;
                        defaultOption.selected = true;
                        defaultOption.textContent = '-- Elija una actividad --';
                        selectActividad.appendChild(defaultOption);
                        
                        // Agregar cada actividad como opción
                        data.forEach(actividad => {
                            const option = document.createElement('option');
                            option.value = actividad.ID_ACTIVIDAD;
                            option.textContent = actividad.NOMBRE_ACTIVIDAD;
                            selectActividad.appendChild(option);
                        });
                        
                        // Habilitar el select
                        selectActividad.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error al cargar actividades:', error);
                    selectActividad.innerHTML = '<option value="" disabled selected>-- Error al cargar actividades --</option>';
                })
                .finally(() => {
                    // Ocultar indicador de carga
                    loadingElement.style.display = 'none';
                });
        });

        // --- CÓDIGO JAVASCRIPT ORIGINAL PARA EL FORMULARIO ---
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Previene el envío normal

            const formData = new FormData(document.getElementById('registrationForm'));
            const submitButton = this.querySelector('button[type="submit"]'); // Selecciona el botón
            const originalButtonText = submitButton.innerHTML; // Guarda texto original
            submitButton.disabled = true; // Deshabilita botón
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...'; // Cambia texto

            fetch('procesar_inscripcion.php', { // Llama al script PHP
                method: 'POST',
                body: new URLSearchParams(formData) // Envía datos como x-www-form-urlencoded
            })
            .then(response => {
                if (!response.ok) { // Verifica si la respuesta HTTP fue exitosa
                     throw new Error(`Error HTTP: ${response.status}`);
                }
                 // Intenta parsear como JSON, si falla, lanza error
                 return response.json().catch(() => { throw new Error('Respuesta inválida del servidor'); });
            })
            .then(data => {
                if(data.success) {
                    // Éxito: Muestra modal de éxito, resetea formulario
                    showModal('Éxito', data.message, true); // true indica éxito
                    document.getElementById('registrationForm').reset();
                    // Resetear también el select de actividades
                    document.getElementById('actividad').innerHTML = '<option value="" disabled selected>-- Primero elija un tipo --</option>';
                    document.getElementById('actividad').disabled = true;
                } else {
                    // Error conocido (devuelto por el PHP): Muestra modal de error
                    showModal('Error', data.message || 'Ocurrió un error inesperado.', false); // false indica error
                }
            })
            .catch(error => {
                // Error de conexión o respuesta inválida: Muestra modal de error genérico
                 console.error('Error en fetch:', error); // Loguea el error real
                 showModal('Error', `No se pudo completar la inscripción. ${error.message}`, false);
            })
            .finally(() => {
                // Siempre se ejecuta, re-habilita el botón y restaura texto
                submitButton.disabled = false;
                submitButton.innerHTML = '<i class="fas fa-paper-plane"></i> Registrarse en Actividad';
            });
        });

        // Función para mostrar el modal
        function showModal(title, message, isSuccess) {
            const modal = document.getElementById('modal');
            const modalTitle = document.getElementById('modal-title');
            const modalMessage = document.getElementById('modal-message');
            const modalIcon = document.querySelector('.modal-icon i');
            
            modalTitle.textContent = title;
            modalMessage.textContent = message;
            
            if (isSuccess) {
                modalIcon.className = 'fas fa-check-circle';
                modal.querySelector('.modal-content').classList.add('success');
                modal.querySelector('.modal-content').classList.remove('error');
            } else {
                modalIcon.className = 'fas fa-times-circle';
                modal.querySelector('.modal-content').classList.add('error');
                modal.querySelector('.modal-content').classList.remove('success');
            }
            
            modal.classList.add('visible');
        }

        // Función para cerrar el modal
        function closeModal() {
            document.getElementById('modal').classList.remove('visible');
        }

        // Opcional: Cerrar modal al hacer clic fuera del contenido
        document.getElementById('modal').addEventListener('click', function(event) {
            if (event.target === this) { // Si se hizo clic en el fondo (overlay)
                closeModal();
            }
        });
        // --- FIN CÓDIGO JAVASCRIPT ORIGINAL ---
    </script>
</body>
</html>