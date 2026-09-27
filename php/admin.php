
<?php

// Configuración de sesión segura con tiempo limitado (20 minutos)
session_set_cookie_params([
    'lifetime' => 1200, // 20 minutos
    'path' => '/',
    'domain' => $_SERVER['HTTP_HOST'],
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Strict'
]);

// Configurar headers para evitar caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Thu, 01 Jan 1970 00:00:00 GMT");

session_start();

// Verificar autenticación y tiempo de sesión
if (!isset($_SESSION['ID_USUARIO']) || $_SESSION['Rol'] !== 'ADMIN') {
    header("Location: ../index.php?session_expired=1");
    exit();
}

// Verificar inactividad (20 minutos)
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1200)) {
    // Sesión expirada
    session_unset();
    session_destroy();
    header("Location: ../index.php?session_expired=1");
    exit();
}

// Actualizar tiempo de última actividad
$_SESSION['LAST_ACTIVITY'] = time();

// Regenerar ID de sesión periódicamente para seguridad
if (!isset($_SESSION['CREATED'])) {
    $_SESSION['CREATED'] = time();
} elseif (time() - $_SESSION['CREATED'] > 1800) { // 30 minutos
    session_regenerate_id(true);
    $_SESSION['CREATED'] = time();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <link href='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.8/main.min.css' rel='stylesheet'>
    <link href='https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.8/main.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@6.1.8/main.min.css' rel='stylesheet'>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js'></script>
    <style>
 :root {
  --color-primario: #5c2d91; /* Púrpura eclesiástico */
  --color-secundario: #d4af37; /* Dorado litúrgico */
  --color-terciario: #1e3a8a; /* Azul mariano */
  --color-texto: #333333;
  --color-texto-claro: #f8f8f8;
  --sombra-suave: 0 4px 6px rgba(0, 0, 0, 0.1);
  --transicion: all 0.3s ease-in-out;
}

/* Estilos base mejorados */
body {
  font-family: 'Merriweather', serif;
  background-color: #f5f5f5;
}

.container-admin {
  display: grid;
  grid-template-columns: 300px 1fr;
  gap: 20px;
  padding: 20px;
  min-height: 100vh;
  background: linear-gradient(135deg, #f9f9f9 0%, #e6e6e6 100%);
}

/* Panel lateral con temática eclesiástica */
.sidebar {
  background: linear-gradient(to bottom, var(--color-primario), var(--color-terciario));
  border-radius: 15px;
  box-shadow: var(--sombra-suave);
  padding: 20px;
  color: var(--color-texto-claro);
  position: relative;
  overflow: hidden;
}

.sidebar::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 10px;
  background: var(--color-secundario);
}

.management-sections {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

/* Secciones con diseño de vitral */
.search-section, #calendar-container {
  background: white;
  padding: 25px;
  border-radius: 15px;
  box-shadow: var(--sombra-suave);
  transition: var(--transicion);
  position: relative;
  overflow: hidden;
  border: 1px solid rgba(212, 175, 55, 0.3);
}

.search-section:hover, #calendar-container:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
}

.search-section::after, #calendar-container::after {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 5px;
  background: linear-gradient(90deg, var(--color-primario), var(--color-secundario));
}

/* Calendario con estilo eclesiástico */
#calendar {
  height: 800px;
}

.fc-header-toolbar {
  margin-bottom: 1em;
  background: var(--color-primario);
  color: white;
  padding: 10px;
  border-radius: 8px;
}

.fc-daygrid-day-events {
  margin: 0;
  min-height: 1.5em;
}

.fc-event {
  border-radius: 4px;
  border: none !important;
  margin: 1px 2px;
  padding: 3px 5px !important;
  overflow: visible !important;
  min-height: 24px;
  font-size: 12px;
  background-color: var(--color-primario);
  color: white;
  transition: var(--transicion);
}

.fc-event:hover {
  background-color: var(--color-terciario);
  transform: scale(1.02);
}

.fc-daygrid-event {
  box-shadow: 0 1px 3px rgba(0,0,0,0.12);
}

.fc-daygrid-day.fc-day-today {
  background-color: rgba(212, 175, 55, 0.15);
}

/* Resultados de usuarios */
.user-result {
  cursor: pointer;
  padding: 12px 15px;
  border-radius: 8px;
  margin: 5px 0;
  transition: var(--transicion);
  background: #fff;
  border: 1px solid #dee2e6;
  position: relative;
}

.user-result:hover {
  background: rgba(92, 45, 145, 0.1);
  transform: translateX(5px);
  border-left: 4px solid var(--color-secundario);
}

.user-result::before {
  content: "✝";
  margin-right: 10px;
  color: var(--color-secundario);
}

.table-responsive {
  max-height: 400px;
  overflow-y: auto;
  border-radius: 10px;
  box-shadow: inset 0 0 10px rgba(0,0,0,0.1);
}

/* Botón de cerrar sesión */
.search-section.text-center {
  margin-top: auto;
  padding: 15px;
  background: linear-gradient(to right, var(--color-primario), var(--color-terciario));
  color: white;
  border-radius: 15px;
}

.btn-danger {
  background-color: #dc3545;
  border-color: #dc3545;
  transition: var(--transicion);
  padding: 10px 20px;
  font-weight: bold;
  letter-spacing: 1px;
}

.btn-danger:hover {
  background-color: #c82333;
  border-color: #bd2130;
  transform: translateY(-2px) scale(1.05);
  box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
}

/* Ajustes responsivos */
@media (max-width: 768px) {
  .container-admin {
    grid-template-columns: 1fr;
  }
  
  .fc-event {
    font-size: 11px !important;
    padding: 1px 3px !important;
  }
  
  .fc .fc-daygrid-day-frame {
    min-height: 80px;
  }
}

/* Animaciones adicionales */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.search-section, #calendar-container {
  animation: fadeIn 0.5s ease-out forwards;
}

/* Efecto de vitral para elementos */
.vitral-effect {
  background: linear-gradient(135deg, 
    rgba(92, 45, 145, 0.1) 0%, 
    rgba(212, 175, 55, 0.1) 50%, 
    rgba(30, 58, 138, 0.1) 100%);
  border-radius: 15px;
  padding: 20px;
  margin-bottom: 20px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
}
.floating-activity-buttons {
    position: fixed;
    right: 30px;
    bottom: 30px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 220px;
    pointer-events: none; /* Solo los botones reciben eventos */
}
.floating-activity-buttons button {
    pointer-events: auto;
    box-shadow: 0 4px 12px rgba(30,58,138,0.15);
    font-weight: 600;
    font-size: 1rem;
}
@media (max-width: 600px) {
    .floating-activity-buttons {
        right: 10px;
        bottom: 10px;
        width: 90vw;
        max-width: 320px;
    }
}
    </style>
</head>
<body>
    <!-- AGREGAR DESPUÉS DE LA SECCIÓN DE GESTIÓN DE ACTIVIDADES -->

<!-- Modal para eliminar usuario -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteUserModalLabel">
                    <i class="fas fa-user-slash me-2"></i>Eliminar Usuario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="deleteUserAuthSection" class="mb-4 p-3 bg-light rounded">
                    <h6 class="text-danger">
                        <i class="fas fa-lock me-2"></i>Verificación de Seguridad
                    </h6>
                    <p class="small text-muted mb-3">
                        Para eliminar un usuario, ingrese la contraseña del administrador principal
                    </p>
                    <div class="input-group">
                        <input type="password" class="form-control" id="deleteUserPassword" 
                               placeholder="Contraseña del administrador principal">
                        <button class="btn btn-outline-danger" type="button" onclick="validateDeleteUserPassword()">
                            <i class="fas fa-key"></i> Verificar
                        </button>
                    </div>
                    <div id="deleteUserAuthStatus" class="mt-2"></div>
                </div>

                <div id="deleteUserSection" style="display: none;">
                    <div class="mb-3">
                        <label for="userToDelete" class="form-label">Seleccionar Usuario a Eliminar</label>
                        <select class="form-select" id="userToDelete">
                            <option value="">Seleccione un usuario</option>
                            <!-- Los usuarios se cargarán aquí -->
                        </select>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Advertencia:</strong> Esta acción eliminará permanentemente al usuario y todas sus inscripciones a actividades.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteUserBtn" disabled>
                    <i class="fas fa-trash"></i> Eliminar Usuario
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para eliminar actividad -->
<div class="modal fade" id="deleteActivityModal" tabindex="-1" aria-labelledby="deleteActivityModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteActivityModalLabel">
                    <i class="fas fa-trash-alt me-2"></i>Eliminar Actividad
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="deleteActivityAuthSection" class="mb-4 p-3 bg-light rounded">
                    <h6 class="text-danger">
                        <i class="fas fa-lock me-2"></i>Verificación de Seguridad
                    </h6>
                    <p class="small text-muted mb-3">
                        Para eliminar una actividad, ingrese la contraseña del administrador principal
                    </p>
                    <div class="input-group">
                        <input type="password" class="form-control" id="deleteActivityPassword" 
                               placeholder="Contraseña del administrador principal">
                        <button class="btn btn-outline-danger" type="button" onclick="validateDeleteActivityPassword()">
                            <i class="fas fa-key"></i> Verificar
                        </button>
                    </div>
                    <div id="deleteActivityAuthStatus" class="mt-2"></div>
                </div>

                <div id="deleteActivitySection" style="display: none;">
                    <div class="mb-3">
                        <label for="activityToDelete" class="form-label">Seleccionar Actividad a Eliminar</label>
                        <select class="form-select" id="activityToDelete">
                            <option value="">Seleccione una actividad</option>
                            <!-- Las actividades se cargarán aquí -->
                        </select>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Advertencia:</strong> Esta acción eliminará permanentemente la actividad y todas las inscripciones asociadas.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteActivityBtn" disabled>
                    <i class="fas fa-trash"></i> Eliminar Actividad
                </button>
            </div>
        </div>
    </div>
</div>
<script> // Variables para control de autenticación
let isDeleteUserAuthenticated = false;
let isDeleteActivityAuthenticated = false;

// Mostrar modal para eliminar usuario
async function showDeleteUserModal() {
    const modal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
    modal.show();
    
    // Resetear estado
    isDeleteUserAuthenticated = false;
    document.getElementById('deleteUserPassword').value = '';
    document.getElementById('deleteUserAuthStatus').innerHTML = '';
    document.getElementById('deleteUserSection').style.display = 'none';
    document.getElementById('confirmDeleteUserBtn').disabled = true;
}

// Validar contraseña para eliminar usuario
async function validateDeleteUserPassword() {
    const password = document.getElementById('deleteUserPassword').value;
    const authStatus = document.getElementById('deleteUserAuthStatus');
    const verifyBtn = document.querySelector('#deleteUserAuthSection button');
    
    if (!password.trim()) {
        authStatus.innerHTML = '<div class="alert alert-warning small mt-2">Ingrese la contraseña</div>';
        return;
    }
    
    // Mostrar loading
    verifyBtn.innerHTML = '<span class="loading-spinner me-2"></span>Verificando...';
    verifyBtn.disabled = true;
    
    try {
        const response = await axios.post('validate_admin_password.php', {
            password: password
        });
        
        if (response.data.success) {
            isDeleteUserAuthenticated = true;
            authStatus.innerHTML = `
                <div class="alert alert-success small mt-2">
                    <i class="fas fa-check-circle me-2"></i>Autenticación exitosa
                </div>
            `;
            document.getElementById('deleteUserAuthSection').classList.add('auth-success');
            
            // Cargar lista de usuarios
            await loadUsersForDeletion();
            document.getElementById('deleteUserSection').style.display = 'block';
            
        } else {
            authStatus.innerHTML = `
                <div class="alert alert-danger small mt-2">
                    <i class="fas fa-times-circle me-2"></i>${response.data.error || 'Contraseña incorrecta'}
                </div>
            `;
            document.getElementById('deleteUserPassword').focus();
        }
        
    } catch (error) {
        authStatus.innerHTML = `
            <div class="alert alert-danger small mt-2">
                <i class="fas fa-exclamation-triangle me-2"></i>Error de conexión
            </div>
        `;
    } finally {
        verifyBtn.innerHTML = '<i class="fas fa-key"></i> Verificar';
        verifyBtn.disabled = false;
    }
}

// Cargar usuarios para eliminación
async function loadUsersForDeletion() {
    try {
        const response = await axios.get('get_all_users.php');
        
        if (response.data.success) {
            const users = response.data.users;
            const select = document.getElementById('userToDelete');
            
            // Limpiar opciones existentes (excepto la primera)
            while (select.options.length > 1) {
                select.remove(1);
            }
            
            // Agregar usuarios (excluyendo al administrador principal ID 1)
            users.forEach(user => {
                if (user.ID_USUARIO !== 1) { // No permitir eliminar al admin principal
                    const option = document.createElement('option');
                    option.value = user.ID_USUARIO;
                    option.textContent = `${user.Nombre} ${user.Apellido} (${user.Correo})`;
                    select.appendChild(option);
                }
            });
            
            // Habilitar el botón de eliminar cuando se seleccione un usuario
            select.addEventListener('change', function() {
                document.getElementById('confirmDeleteUserBtn').disabled = !this.value;
            });
            
        } else {
            throw new Error(response.data.error || 'Error al cargar usuarios');
        }
        
    } catch (error) {
        console.error('Error loading users for deletion:', error);
        document.getElementById('deleteUserAuthStatus').innerHTML += `
            <div class="alert alert-danger small mt-2">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Error al cargar usuarios
            </div>
        `;
    }
}

// Eliminar usuario
async function deleteUser() {
    if (!isDeleteUserAuthenticated) {
        Toastify({
            text: "Error: No está autenticado como administrador",
            duration: 3000,
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
        return;
    }
    
    const userId = document.getElementById('userToDelete').value;
    const password = document.getElementById('deleteUserPassword').value;
    
    if (!userId) {
        Toastify({
            text: "Seleccione un usuario para eliminar",
            duration: 3000,
            backgroundColor: "linear-gradient(to right, #ff9800, #ffc107)",
        }).showToast();
        return;
    }
    
    const deleteBtn = document.getElementById('confirmDeleteUserBtn');
    const originalText = deleteBtn.innerHTML;
    
    // Mostrar loading
    deleteBtn.innerHTML = '<span class="loading-spinner me-2"></span>Eliminando...';
    deleteBtn.disabled = true;
    
    try {
        const response = await axios.post('delete_user.php', {
            user_id: userId,
            admin_password: password
        });
        
        if (response.data.success) {
            const modal = bootstrap.Modal.getInstance(document.getElementById('deleteUserModal'));
            modal.hide();
            
            Toastify({
                text: "✅ Usuario eliminado correctamente",
                duration: 4000,
                backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
            }).showToast();
            
            // Recargar la página para actualizar los datos
            setTimeout(() => {
                location.reload();
            }, 1500);
            
        } else {
            throw new Error(response.data.error || 'Error al eliminar el usuario');
        }
        
    } catch (error) {
        Toastify({
            text: `❌ Error: ${error.response?.data?.error || error.message}`,
            duration: 4000,
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
    } finally {
        deleteBtn.innerHTML = originalText;
        deleteBtn.disabled = false;
    }
}

// Asignar la función de eliminar al botón
document.getElementById('confirmDeleteUserBtn').addEventListener('click', deleteUser);

// Funciones para eliminar actividad (similar a eliminar usuario)
async function showDeleteActivityModal() {
    const modal = new bootstrap.Modal(document.getElementById('deleteActivityModal'));
    modal.show();
    
    // Resetear estado
    isDeleteActivityAuthenticated = false;
    document.getElementById('deleteActivityPassword').value = '';
    document.getElementById('deleteActivityAuthStatus').innerHTML = '';
    document.getElementById('deleteActivitySection').style.display = 'none';
    document.getElementById('confirmDeleteActivityBtn').disabled = true;
}

async function validateDeleteActivityPassword() {
    const password = document.getElementById('deleteActivityPassword').value;
    const authStatus = document.getElementById('deleteActivityAuthStatus');
    const verifyBtn = document.querySelector('#deleteActivityAuthSection button');
    
    if (!password.trim()) {
        authStatus.innerHTML = '<div class="alert alert-warning small mt-2">Ingrese la contraseña</div>';
        return;
    }
    
    // Mostrar loading
    verifyBtn.innerHTML = '<span class="loading-spinner me-2"></span>Verificando...';
    verifyBtn.disabled = true;
    
    try {
        const response = await axios.post('validate_admin_password.php', {
            password: password
        });
        
        if (response.data.success) {
            isDeleteActivityAuthenticated = true;
            authStatus.innerHTML = `
                <div class="alert alert-success small mt-2">
                    <i class="fas fa-check-circle me-2"></i>Autenticación exitosa
                </div>
            `;
            document.getElementById('deleteActivityAuthSection').classList.add('auth-success');
            
            // Cargar lista de actividades
            await loadActivitiesForDeletion();
            document.getElementById('deleteActivitySection').style.display = 'block';
            
        } else {
            authStatus.innerHTML = `
                <div class="alert alert-danger small mt-2">
                    <i class="fas fa-times-circle me-2"></i>${response.data.error || 'Contraseña incorrecta'}
                </div>
            `;
            document.getElementById('deleteActivityPassword').focus();
        }
        
    } catch (error) {
        authStatus.innerHTML = `
            <div class="alert alert-danger small mt-2">
                <i class="fas fa-exclamation-triangle me-2"></i>Error de conexión
            </div>
        `;
    } finally {
        verifyBtn.innerHTML = '<i class="fas fa-key"></i> Verificar';
        verifyBtn.disabled = false;
    }
}

async function loadActivitiesForDeletion() {
    try {
        const response = await axios.get('get_all_activities.php');
        
        if (response.data.success) {
            const activities = response.data.activities;
            const select = document.getElementById('activityToDelete');
            
            // Limpiar opciones existentes (excepto la primera)
            while (select.options.length > 1) {
                select.remove(1);
            }
            
            // Agregar actividades
            activities.forEach(activity => {
                const option = document.createElement('option');
                option.value = activity.ID_ACTIVIDAD;
                option.textContent = `${activity.NOMBRE_ACTIVIDAD} (${activity.FECHA_ACTIVIDAD})`;
                select.appendChild(option);
            });
            
            // Habilitar el botón de eliminar cuando se seleccione una actividad
            select.addEventListener('change', function() {
                document.getElementById('confirmDeleteActivityBtn').disabled = !this.value;
            });
            
        } else {
            throw new Error(response.data.error || 'Error al cargar actividades');
        }
        
    } catch (error) {
        console.error('Error loading activities for deletion:', error);
        document.getElementById('deleteActivityAuthStatus').innerHTML += `
            <div class="alert alert-danger small mt-2">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Error al cargar actividades
            </div>
        `;
    }
}

async function deleteActivity() {
    if (!isDeleteActivityAuthenticated) {
        Toastify({
            text: "Error: No está autenticado como administrador",
            duration: 3000,
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
        return;
    }
    
    const activityId = document.getElementById('activityToDelete').value;
    const password = document.getElementById('deleteActivityPassword').value;
    
    if (!activityId) {
        Toastify({
            text: "Seleccione una actividad para eliminar",
            duration: 3000,
            backgroundColor: "linear-gradient(to right, #ff9800, #ffc107)",
        }).showToast();
        return;
    }
    
    const deleteBtn = document.getElementById('confirmDeleteActivityBtn');
    const originalText = deleteBtn.innerHTML;
    
    // Mostrar loading
    deleteBtn.innerHTML = '<span class="loading-spinner me-2"></span>Eliminando...';
    deleteBtn.disabled = true;
    
    try {
        const response = await axios.post('delete_activity.php', {
            activity_id: activityId,
            admin_password: password
        });
        
        if (response.data.success) {
            const modal = bootstrap.Modal.getInstance(document.getElementById('deleteActivityModal'));
            modal.hide();
            
            Toastify({
                text: "✅ Actividad eliminada correctamente",
                duration: 4000,
                backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
            }).showToast();
            
            // Recargar la página para actualizar los datos
            setTimeout(() => {
                location.reload();
            }, 1500);
            
        } else {
            throw new Error(response.data.error || 'Error al eliminar la actividad');
        }
        
    } catch (error) {
        Toastify({
            text: `❌ Error: ${error.response?.data?.error || error.message}`,
            duration: 4000,
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
    } finally {
        deleteBtn.innerHTML = originalText;
        deleteBtn.disabled = false;
    }
}

// Asignar la función de eliminar al botón
document.getElementById('confirmDeleteActivityBtn').addEventListener('click', deleteActivity);

// Permitir envío con Enter en los campos de contraseña
document.getElementById('deleteUserPassword').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        validateDeleteUserPassword();
    }
});

document.getElementById('deleteActivityPassword').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        validateDeleteActivityPassword();
    }
});</script>
<!-- MODAL PARA GESTIÓN DE ROLES -->
<div class="modal fade" id="roleManagementModal" tabindex="-1" aria-labelledby="roleManagementModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--color-primario), var(--color-terciario)); color: white;">
                <h5 class="modal-title" id="roleManagementModalLabel">
                    <i class="fas fa-users-cog me-2"></i>Gestión de Roles de Usuario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Autenticación del administrador -->
                <div id="adminAuthSection" class="mb-4 p-3 bg-light rounded">
                    <h6 class="text-warning">
                        <i class="fas fa-lock me-2"></i>Verificación de Seguridad
                    </h6>
                    <p class="small text-muted mb-3">
                        Para cambiar roles, ingrese la contraseña 
                    </p>
                    <div class="input-group">
                        <input type="password" class="form-control" id="adminPassword" 
                               placeholder="Contraseña del administrador principal">
                        <button class="btn btn-outline-primary" type="button" onclick="validateAdminPassword()">
                            <i class="fas fa-key"></i> Verificar
                        </button>
                    </div>
                    <div id="authStatus" class="mt-2"></div>
                </div>

                <!-- Lista de usuarios (oculta inicialmente) -->
                <div id="usersListSection" style="display: none;">
                    <h6 class="mb-3">
                        <i class="fas fa-users me-2"></i>Usuarios del Sistema
                    </h6>
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-hover" id="usersRoleTable">
                            <thead class="table-dark sticky-top">
                                <tr>
                                    <th>Usuario</th>
                                    <th>Correo</th>
                                    <th>Rol Actual</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="usersRoleTableBody">
                                <!-- Los usuarios se cargarán aquí -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DE CONFIRMACIÓN PARA CAMBIO DE ROL -->
<div class="modal fade" id="changeRoleConfirmModal" tabindex="-1" aria-labelledby="changeRoleConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="changeRoleConfirmModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirmar Cambio de Rol
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-user-shield fa-3x text-warning mb-3"></i>
                    <h6>¿Está seguro de cambiar el rol?</h6>
                    <p class="mb-1" id="roleChangeDescription"></p>
                    <p class="small text-muted">Esta acción afectará los permisos del usuario</p>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="button" class="btn btn-warning" id="confirmRoleChangeBtn">
                    <i class="fas fa-check"></i> Confirmar Cambio
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ESTILOS ADICIONALES PARA GESTIÓN DE ROLES -->
<style>
.role-badge {
    font-size: 0.8rem;
    padding: 0.3rem 0.6rem;
    border-radius: 15px;
}

.role-admin {
    background: linear-gradient(45deg, #dc3545, #e74c3c);
    color: white;
}

.role-usuario {
    background: linear-gradient(45deg, #28a745, #2ecc71);
    color: white;
}

.role-actions .btn {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    margin: 0 2px;
}

#usersRoleTable {
    font-size: 0.9rem;
}

#usersRoleTable th {
    border-top: none;
    font-size: 0.85rem;
}

.auth-success {
    border: 2px solid #28a745;
    background: #d4edda;
}

.loading-spinner {
    display: inline-block;
    width: 1rem;
    height: 1rem;
    border: 0.15rem solid currentColor;
    border-right-color: transparent;
    border-radius: 50%;
    animation: spinner-border 0.75s linear infinite;
}

@keyframes spinner-border {
    to { transform: rotate(360deg); }
}
</style>

<!-- JAVASCRIPT PARA GESTIÓN DE ROLES -->
<script>
let isAdminAuthenticated = false;
let currentUsers = [];
let pendingRoleChange = null;

// Mostrar modal de gestión de roles
async function showRoleManagementModal() {
    const modal = new bootstrap.Modal(document.getElementById('roleManagementModal'));
    modal.show();
    
    // Resetear estado
    isAdminAuthenticated = false;
    document.getElementById('adminPassword').value = '';
    document.getElementById('authStatus').innerHTML = '';
    document.getElementById('usersListSection').style.display = 'none';
}

// Validar contraseña del administrador
async function validateAdminPassword() {
    const password = document.getElementById('adminPassword').value;
    const authStatus = document.getElementById('authStatus');
    const verifyBtn = document.querySelector('#adminAuthSection button');
    
    if (!password.trim()) {
        authStatus.innerHTML = '<div class="alert alert-warning small mt-2">Ingrese la contraseña</div>';
        return;
    }
    
    // Mostrar loading
    verifyBtn.innerHTML = '<span class="loading-spinner me-2"></span>Verificando...';
    verifyBtn.disabled = true;
    
    try {
        
        const response = await axios.post('validate_admin_password.php', {
            
            password: password
        });
        
        if (response.data.success) {
            isAdminAuthenticated = true;
            authStatus.innerHTML = `
                <div class="alert alert-success small mt-2">
                    <i class="fas fa-check-circle me-2"></i>Autenticación exitosa
                </div>
            `;
            document.getElementById('adminAuthSection').classList.add('auth-success');
            
            // Cargar lista de usuarios
            await loadUsersList();
            document.getElementById('usersListSection').style.display = 'block';
            
        } else {
            authStatus.innerHTML = `
                <div class="alert alert-danger small mt-2">
                    <i class="fas fa-times-circle me-2"></i>${response.data.error || 'Contraseña incorrecta'}
                </div>
            `;
            document.getElementById('adminPassword').focus();
        }
        
    } catch (error) {
        authStatus.innerHTML = `
            <div class="alert alert-danger small mt-2">
                <i class="fas fa-exclamation-triangle me-2"></i>Error de conexión
            </div>
        `;
    } finally {
        verifyBtn.innerHTML = '<i class="fas fa-key"></i> Verificar';
        verifyBtn.disabled = false;
    }
}

// Cargar lista de usuarios
async function loadUsersList() {
    try {
        const response = await axios.get('get_all_users.php');
        
        if (response.data.success) {
            currentUsers = response.data.users;
            renderUsersTable();
        } else {
            throw new Error(response.data.error || 'Error al cargar usuarios');
        }
        
    } catch (error) {
        console.error('Error loading users:', error);
        document.getElementById('usersRoleTableBody').innerHTML = `
            <tr>
                <td colspan="4" class="text-center text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error al cargar usuarios
                </td>
            </tr>
        `;
    }
}

// Renderizar tabla de usuarios
function renderUsersTable() {
    const tbody = document.getElementById('usersRoleTableBody');
    
    if (currentUsers.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4" class="text-center text-muted">
                    No hay usuarios para gestionar
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = currentUsers.map(user => `
        <tr>
            <td>
                <strong>${user.Nombre} ${user.Apellido}</strong><br>
                <small class="text-muted">@${user.Nombre_Usuario}</small>
            </td>
            <td>
                <small>${user.Correo}</small>
            </td>
            <td>
                <span class="badge role-badge role-${user.ROL.toLowerCase()}">
                    <i class="fas fa-${user.ROL === 'ADMIN' ? 'crown' : 'user'}"></i>
                    ${user.ROL}
                </span>
            </td>
            <td class="role-actions">
                ${user.ROL === 'ADMIN' ? 
                    `<button class="btn btn-outline-success btn-sm" onclick="confirmRoleChange(${user.ID_USUARIO}, '${user.Nombre} ${user.Apellido}', 'USUARIO')">
                        <i class="fas fa-arrow-down"></i> Hacer Usuario
                    </button>` :
                    `<button class="btn btn-outline-danger btn-sm" onclick="confirmRoleChange(${user.ID_USUARIO}, '${user.Nombre} ${user.Apellido}', 'ADMIN')">
                        <i class="fas fa-arrow-up"></i> Hacer Admin
                    </button>`
                }
            </td>
        </tr>
    `).join('');
}

// Confirmar cambio de rol
// Confirmar cambio de rol
// JAVASCRIPT PARA GESTIÓN DE ROLES

// ... (otras funciones como showRoleManagementModal, validateAdminPassword, etc. se quedan igual) ...

// FUNCIÓN CORREGIDA
function confirmRoleChange(userId, userName, newRole) {
    if (!isAdminAuthenticated) {
        Toastify({
            text: "Error: No está autenticado como administrador",
            duration: 3000,
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
        return;
    }

    // Guardamos los detalles del cambio en un objeto local
    const roleChangeDetails = { userId, userName, newRole };

    // Actualizamos la descripción en el modal
    const description = `Cambiar rol de <strong>${userName}</strong> a <span class="badge role-badge role-${newRole.toLowerCase()}">${newRole}</span>`;
    document.getElementById('roleChangeDescription').innerHTML = description;

    const confirmModal = new bootstrap.Modal(document.getElementById('changeRoleConfirmModal'));
    const confirmBtn = document.getElementById('confirmRoleChangeBtn');

    // **LA SOLUCIÓN CLAVE ESTÁ AQUÍ**
    // Asignamos la función 'onclick' directamente.
    // Esto asegura que se llame a executeRoleChange con los datos correctos.
    confirmBtn.onclick = () => {
        executeRoleChange(roleChangeDetails);
    };

    confirmModal.show();
}
// Ejecutar cambio de rol
// FUNCIÓN CORREGIDA
async function executeRoleChange(roleChangeDetails) {
    // Verificamos el parámetro en lugar de la variable global
    if (!roleChangeDetails || !isAdminAuthenticated) {
        console.error('Llamada a executeRoleChange sin detalles válidos o sin autenticación.');
        return;
    }

    const confirmBtn = document.getElementById('confirmRoleChangeBtn');
    const originalText = confirmBtn.innerHTML;

    // Mostrar loading
    confirmBtn.innerHTML = '<span class="loading-spinner me-2"></span>Cambiando...';
    confirmBtn.disabled = true;

    try {
        // Usamos los datos del parámetro para la solicitud
                    console.log("Enviando datos:", {
    user_id: roleChangeDetails.userId,
    new_role: roleChangeDetails.newRole,
    admin_password: document.getElementById('adminPassword').value
});
        const response = await axios.post('update_user_role.php', {
            user_id: roleChangeDetails.userId,
            new_role: roleChangeDetails.newRole,
            admin_password: document.getElementById('adminPassword').value
        });

        if (response.data.success) {
            const confirmModal = bootstrap.Modal.getInstance(document.getElementById('changeRoleConfirmModal'));
            if (confirmModal) {
                confirmModal.hide();
            }

            Toastify({
                text: `✅ ${response.data.message || 'Rol cambiado con éxito'}`,
                duration: 4000,
                backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
            }).showToast();

            await loadUsersList(); // Recargar la lista de usuarios
        } else {
            throw new Error(response.data.error || 'Error al cambiar el rol');
        }

    } catch (error) {
        Toastify({
            text: `❌ Error: ${error.response?.data?.error || error.message}`,
            duration: 4000,
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
    } finally {
        confirmBtn.innerHTML = originalText;
        confirmBtn.disabled = false;
        confirmBtn.onclick = null; // Limpiamos el evento onclick después de usarlo
    }
}
// Permitir envío con Enter en el campo de contraseña
document.getElementById('adminPassword').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        validateAdminPassword();
    }
});
</script>
<style> 
    /* Modal para eventos del calendario */
.event-modal .modal-header {
    background: linear-gradient(135deg, var(--color-primario), var(--color-terciario));
    color: white;
    border-radius: 15px 15px 0 0;
    position: relative;
    overflow: hidden;
}

.event-modal .modal-header::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--color-secundario);
}

.event-modal .modal-content {
    border: none;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.event-modal .form-control:focus {
    border-color: var(--color-primario);
    box-shadow: 0 0 0 0.2rem rgba(92, 45, 145, 0.25);
}

.color-picker {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 10px;
}

.color-option {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 3px solid transparent;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
}

.color-option:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.color-option.selected {
    border-color: #333;
    transform: scale(1.15);
}

.color-option.selected::after {
    content: "✓";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: white;
    font-weight: bold;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

.date-info {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 20px;
    border-left: 4px solid var(--color-secundario);
}

.time-inputs {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}
</style>

    <div class="container-admin">
        <!-- Secciones de gestión -->
        <div class="management-sections">
            <!-- Gestión de Usuarios -->
             <div class="d-flex gap-2 mb-3">
    <button class="btn btn-info flex-fill" onclick="downloadAllUsers()">
        <i class="fas fa-users"></i> Descargar Todos los Usuarios
    </button>
</div>
            <div class="search-section">
                <h4 class="mb-4">Gestión de Usuarios</h4>
                <div class="input-group mb-3">
                    <input type="text" class="form-control" id="userSearch" placeholder="Buscar usuario...">
                </div>
                <div id="searchResults" class="mt-3"></div>
                <div id="userDetails" class="mt-4"></div>
                
            </div>
            <!-- Modal para agregar evento al calendario -->
<div class="modal fade event-modal" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addEventModalLabel">
                    <i class="fas fa-calendar-plus me-2"></i>Nuevo Evento
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="date-info">
                    <h6><i class="fas fa-calendar-day me-2"></i>Fecha Seleccionada</h6>
                    <span id="selectedDate" class="fw-bold"></span>
                </div>

                <form id="eventForm">
                    <div class="mb-4">
                        <label for="eventTitle" class="form-label">
                            <i class="fas fa-heading me-2"></i>Título del Evento
                        </label>
                        <input type="text" class="form-control" id="eventTitle" 
                               placeholder="Ingrese el nombre del evento..." 
                               maxlength="100" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-palette me-2"></i>Color del Evento
                        </label>
                        <div class="color-picker">
                            <div class="color-option selected" data-color="#2196F3" style="background-color: #2196F3;"></div>
                            <div class="color-option" data-color="#4CAF50" style="background-color: #4CAF50;"></div>
                            <div class="color-option" data-color="#FF9800" style="background-color: #FF9800;"></div>
                            <div class="color-option" data-color="#9C27B0" style="background-color: #9C27B0;"></div>
                            <div class="color-option" data-color="#E91E63" style="background-color: #E91E63;"></div>
                            <div class="color-option" data-color="#607D8B" style="background-color: #607D8B;"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancelar
                </button>
                <button type="button" class="btn btn-primary" onclick="saveEventFromModal()">
                    <i class="fas fa-save me-2"></i>Guardar Evento
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Modal de confirmación personalizado -->
<div class="modal fade confirm-modal" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-center">
                <div class="w-100">
                    <i class="fas fa-exclamation-triangle warning-icon"></i>
                    <h5 class="modal-title mb-0" id="confirmDeleteModalLabel">¿Eliminar Evento?</h5>
                </div>
            </div>
            <div class="modal-body text-center p-4">
                <p class="mb-3">¿Está seguro que desea eliminar el evento?</p>
                <p class="fw-bold text-danger mb-0" id="eventToDelete"></p>
                <small class="text-muted">Esta acción no se puede deshacer</small>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-3">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancelar
                </button>
                <button type="button" class="btn btn-danger px-4" id="confirmDeleteBtn">
                    <i class="fas fa-trash me-2"></i>Eliminar
                </button>
            </div>
        </div>
    </div>
</div>
<style> /* Modal de confirmación personalizado */
.confirm-modal .modal-content {
    border: none;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    overflow: hidden;
}

.confirm-modal .modal-header {
    background: linear-gradient(135deg, #ff6b6b, #ee5a52);
    color: white;
    border: none;
    padding: 25px 30px;
    position: relative;
}

.confirm-modal .modal-header::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--color-secundario);
}

.confirm-modal .warning-icon {
    font-size: 3rem;
    margin-bottom: 15px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.confirm-modal .modal-body {
    background: #f8f9fa;
    font-size: 1.1rem;
}

.confirm-modal .btn {
    border-radius: 25px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}

.confirm-modal .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}</style>
<script> // NUEVA FUNCIÓN: Descargar todas las actividades
// 2. Agrega esta función JS en tu archivo (después de las funciones de Excel)
async function downloadAllUsers() {
    const loadingToast = Toastify({
        text: "Cargando todos los usuarios...",
        duration: -1,
        close: true,
        gravity: "top",
        position: "right",
        backgroundColor: "linear-gradient(to right, #2196F3, #4CAF50)",
    }).showToast();

    try {
        const response = await axios.get('get_all_users.php');
        if (!response.data || !Array.isArray(response.data.users)) {
            throw new Error('No se recibieron usuarios');
        }
        const users = response.data.users;
        if (users.length === 0) {
            Toastify({
                text: "No hay usuarios para descargar",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #ff9800, #ffc107)",
            }).showToast();
            return;
        }
        createAllUsersExcel(users);
        Toastify({
            text: `Descargados ${users.length} usuarios correctamente`,
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #2196F3, #4CAF50)",
        }).showToast();
    } catch (error) {
        Toastify({
            text: `Error: ${error.message}`,
            duration: 4000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
    } finally {
        loadingToast.hideToast();
    }
}

// 3. Función para crear el Excel de usuarios
function createAllUsersExcel(users) {
    const wb = XLSX.utils.book_new();
    const parroquia = "Parroquia San Pablo Apóstol";
    const direccion = "Av Caurimare, Colinas de Bello Monte";
    const fechaReporte = `Fecha del reporte: ${new Date().toLocaleDateString('es-ES')}`;

    // Encabezado institucional
    const header = [
        ["✝️", parroquia],
        ["", direccion],
        ["", ""],
        ["", "REPORTE GENERAL DE USUARIOS"],
        ["", fechaReporte],
        ["", `Total de usuarios: ${users.length}`],
        [],
        ["Nombre", "Apellido", "Usuario", "Correo", "Teléfono", "Fecha de Nacimiento", "Edad"]
    ];

    // Datos de usuarios (sin rol, sin datos de seguridad)
    const data = users.map(user => [
        user.Nombre || '',
        user.Apellido || '',
        user.Nombre_Usuario || '',
        user.Correo || '',
        user.Telefono ? `'${user.Telefono}` : '', // <-- Apóstrofe para Excel y validación
        user.FECHA_NACIMIENTO || '',
        calcularEdad(user.FECHA_NACIMIENTO)
    ]);

    const ws = XLSX.utils.aoa_to_sheet([...header, ...data]);

    // Formato bonito: colores, bordes y ancho de columnas
    const cellBorder = {
        top: { style: "medium", color: { rgb: "5C2D91" } },
        bottom: { style: "medium", color: { rgb: "5C2D91" } },
        left: { style: "medium", color: { rgb: "5C2D91" } },
        right: { style: "medium", color: { rgb: "5C2D91" } }
    };

    // Logo y parroquia
    const cellLogo = XLSX.utils.encode_cell({ r: 0, c: 0 });
    if (ws[cellLogo]) {
        ws[cellLogo].s = {
            font: { bold: true, sz: 22, color: { rgb: "D4AF37" } },
            alignment: { horizontal: "center", vertical: "center" }
        };
    }
    const cellParroquia = XLSX.utils.encode_cell({ r: 0, c: 1 });
    if (ws[cellParroquia]) {
        ws[cellParroquia].s = {
            font: { bold: true, sz: 18, color: { rgb: "5C2D91" } },
            alignment: { horizontal: "left", vertical: "center" }
        };
    }
    // Dirección
    const cellDireccion = XLSX.utils.encode_cell({ r: 1, c: 1 });
    if (ws[cellDireccion]) {
        ws[cellDireccion].s = {
            font: { sz: 13, color: { rgb: "1E3A8A" } },
            alignment: { horizontal: "left", vertical: "center" }
        };
    }
    // Título del reporte
    const cellTitulo = XLSX.utils.encode_cell({ r: 3, c: 1 });
    if (ws[cellTitulo]) {
        ws[cellTitulo].s = {
            font: { bold: true, sz: 16, color: { rgb: "D4AF37" } },
            alignment: { horizontal: "center", vertical: "center" }
        };
    }

    // Encabezados de tabla (fila 7)
    for (let C = 0; C <= 6; ++C) {
        const cell_address = XLSX.utils.encode_cell({ r: 7, c: C });
        if (ws[cell_address]) {
            ws[cell_address].s = {
                font: { bold: true, color: { rgb: "FFFFFF" }, sz: 12 },
                fill: { fgColor: { rgb: "5C2D91" } },
                border: cellBorder,
                alignment: { horizontal: "center", vertical: "center" }
            };
        }
    }

    // Celdas de datos
    for (let R = 8; R < 8 + data.length; ++R) {
        for (let C = 0; C <= 6; ++C) {
            const cell_address = XLSX.utils.encode_cell({ r: R, c: C });
            if (ws[cell_address]) {
                ws[cell_address].s = {
                    fill: { fgColor: { rgb: (R % 2 === 0) ? "F5F5F5" : "E6E6E6" } },
                    border: cellBorder,
                    alignment: { horizontal: "center", vertical: "center" }
                };
            }
        }
    }

    // Ajustar ancho de columnas
    ws['!cols'] = [
        { wch: 18 }, // Nombre
        { wch: 18 }, // Apellido
        { wch: 18 }, // Usuario
        { wch: 25 }, // Correo
        { wch: 15 }, // Teléfono
        { wch: 16 }, // Fecha Nacimiento
        { wch: 8 }   // Edad
    ];

    XLSX.utils.book_append_sheet(wb, ws, "Usuarios");

    const fileName = `Reporte_Todos_Usuarios_${new Date().toLocaleDateString('es-ES').replace(/\//g, '-')}.xlsx`;
    XLSX.writeFile(wb, fileName);
}
// 4. Función para calcular la edad desde la fecha de nacimiento
function calcularEdad(fechaNacimiento) {
    if (!fechaNacimiento) return '';
    const fecha = new Date(fechaNacimiento);
    if (isNaN(fecha)) return '';
    const hoy = new Date();
    let edad = hoy.getFullYear() - fecha.getFullYear();
    const m = hoy.getMonth() - fecha.getMonth();
    if (m < 0 || (m === 0 && hoy.getDate() < fecha.getDate())) {
        edad--;
    }
    return edad;
}
async function downloadAllActivities() {
    const loadingToast = Toastify({
        text: "Cargando todas las actividades...",
        duration: -1,
        close: true,
        gravity: "top",
        position: "right",
        backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
    }).showToast();

    try {
        const response = await axios.get('get_all_activities.php');
        
        console.log('Respuesta del servidor:', response.data); // Debug
        
        // Validar estructura de respuesta
        if (!response.data) {
            throw new Error('No se recibió respuesta del servidor');
        }

        if (!response.data.success) {
            throw new Error(response.data.error || 'Error al obtener actividades');
        }

        // Validar que exista el array de actividades
        if (!response.data.activities || !Array.isArray(response.data.activities)) {
            throw new Error('Formato de respuesta inválido');
        }

        const activities = response.data.activities;

        if (activities.length === 0) {
            Toastify({
                text: "⚠️ No hay actividades para descargar",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #ff9800, #ffc107)",
            }).showToast();
            return;
        }

        // Crear el Excel con todas las actividades
        createAllActivitiesExcel(activities);

        Toastify({
            text: `✅ Descargadas ${activities.length} actividades correctamente`,
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
        }).showToast();

    } catch (error) {
        console.error('Error completo:', error);
        console.error('Respuesta completa:', error.response);
        
        Toastify({
            text: `❌ Error: ${error.response?.data?.error || error.message || 'Error desconocido'}`,
            duration: 4000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
    } finally {
        loadingToast.hideToast();
    }
}
// NUEVA FUNCIÓN: Crear Excel con todas las actividades
function createAllActivitiesExcel(activities) {
    console.log('Activities recibidas:', activities);
    
    const wb = XLSX.utils.book_new();
    const parroquia = "Parroquia San Pablo Apóstol";
    const direccion = "Av Caurimare, Colinas de Bello Monte";
    const fechaReporte = `Fecha del reporte: ${new Date().toLocaleDateString('es-ES')}`;
    
    // Crear hoja de resumen
    const summaryData = [
        ["✝️", parroquia],
        ["", direccion],
        ["", ""],
        ["", "REPORTE GENERAL DE ACTIVIDADES"],
        ["", fechaReporte],
        ["", `Total de actividades: ${activities.length}`],
        [],
        ["Actividad", "Fecha", "Inscritos", "Pagaron", "Pendientes"]
    ];

    let totalInscritos = 0;
    let totalPagaron = 0;

    for (let i = 0; i < activities.length; i++) {
        const activity = activities[i];
        const usuarios = activity.usuarios || [];
        
        const inscritos = usuarios.length;
        const pagaron = usuarios.filter(u => u.PAGO == 1).length;
        const pendientes = inscritos - pagaron;
        
        totalInscritos += inscritos;
        totalPagaron += pagaron;
        
        const nombreActividad = activity.NOMBRE_ACTIVIDAD || 'Sin nombre';
        const fechaActividad = activity.FECHA_ACTIVIDAD || 'Sin fecha';
        
        summaryData.push([
            nombreActividad,
            fechaActividad,
            inscritos,
            pagaron,
            pendientes
        ]);
    }

    summaryData.push([]);
    summaryData.push([
        "TOTALES",
        "",
        totalInscritos,
        totalPagaron,
        totalInscritos - totalPagaron
    ]);

    const summaryWs = XLSX.utils.aoa_to_sheet(summaryData);
    applySummaryStyles(summaryWs, activities.length);
    XLSX.utils.book_append_sheet(wb, summaryWs, "Resumen General");

    // ✅ CREAR HOJA PARA CADA ACTIVIDAD CON EDAD
    for (let i = 0; i < activities.length; i++) {
        const activity = activities[i];
        const usuarios = activity.usuarios || [];
        
        if (usuarios.length > 0) {
            const nombreActividad = activity.NOMBRE_ACTIVIDAD || 'Sin nombre';
            const fechaActividad = activity.FECHA_ACTIVIDAD || 'Sin fecha';
            
            const activityData = [
                ["✝️", parroquia],
                ["", direccion],
                ["", ""],
                ["", `Actividad: ${nombreActividad}`],
                ["", `Fecha: ${fechaActividad}`],
                ["", `Total de inscritos: ${usuarios.length}`],
                [],
                ["Nombre", "Apellido", "Edad", "Teléfono", "Correo", "Pago", "Fecha Registro"] // ✅ EDAD AGREGADA
            ];

            usuarios.forEach(user => {
                activityData.push([
                    user.Nombre || '',
                    user.Apellido || '',
                    user.Edad || 'N/A', // ✅ EDAD
                    user.Telefono || '',
                    user.Correo || '',
                    user.PAGO == 1 ? 'Sí' : 'No',
                    user.FECHA_REGISTRO || 'N/A'
                ]);
            });

            const activityWs = XLSX.utils.aoa_to_sheet(activityData);
            applyActivityStyles(activityWs, usuarios.length);
            
            let sheetName = nombreActividad.substring(0, 28);
            if (nombreActividad.length > 28) {
                sheetName += "...";
            }
            
            let finalSheetName = sheetName;
            let counter = 1;
            while (wb.SheetNames.includes(finalSheetName)) {
                finalSheetName = `${sheetName.substring(0, 25)}(${counter})`;
                counter++;
            }
            
            XLSX.utils.book_append_sheet(wb, activityWs, finalSheetName);
        }
    }

    const fileName = `Reporte_Todas_Actividades_${new Date().toLocaleDateString('es-ES').replace(/\//g, '-')}.xlsx`;
    XLSX.writeFile(wb, fileName);
    
    console.log('Excel generado correctamente');
}
// NUEVA FUNCIÓN: Aplicar estilos al resumen
function applySummaryStyles(ws, numActivities) {
    const range = XLSX.utils.decode_range(ws['!ref']);
    
    // Logo
    const cellLogo = XLSX.utils.encode_cell({ r: 0, c: 0 });
    if (ws[cellLogo]) {
        ws[cellLogo].s = {
            font: { bold: true, sz: 22, color: { rgb: "D4AF37" } },
            alignment: { horizontal: "center", vertical: "center" }
        };
    }
    
    // Parroquia
    const cellParroquia = XLSX.utils.encode_cell({ r: 0, c: 1 });
    if (ws[cellParroquia]) {
        ws[cellParroquia].s = {
            font: { bold: true, sz: 16, color: { rgb: "5C2D91" } },
            alignment: { horizontal: "center", vertical: "center" }
        };
    }
    
    // Título del reporte
    const cellTitulo = XLSX.utils.encode_cell({ r: 3, c: 1 });
    if (ws[cellTitulo]) {
        ws[cellTitulo].s = {
            font: { bold: true, sz: 18, color: { rgb: "D4AF37" } },
            alignment: { horizontal: "center", vertical: "center" }
        };
    }
    
    // Encabezados de tabla (fila 7)
    for (let C = 0; C <= 4; ++C) {
        const cell_address = XLSX.utils.encode_cell({ r: 7, c: C });
        if (ws[cell_address]) {
            ws[cell_address].s = {
                font: { bold: true, color: { rgb: "FFFFFF" }, sz: 12 },
                fill: { fgColor: { rgb: "5C2D91" } },
                alignment: { horizontal: "center", vertical: "center" }
            };
        }
    }
    
    // Fila de totales
    const totalRow = 8 + numActivities + 1;
    for (let C = 0; C <= 4; ++C) {
        const cell_address = XLSX.utils.encode_cell({ r: totalRow, c: C });
        if (ws[cell_address]) {
            ws[cell_address].s = {
                font: { bold: true, sz: 12, color: { rgb: "5C2D91" } },
                fill: { fgColor: { rgb: "E6E6FA" } },
                alignment: { horizontal: "center", vertical: "center" }
            };
        }
    }
    
    // Ajustar ancho de columnas
    ws['!cols'] = [
        { wch: 5 },   // Logo
        { wch: 35 },  // Actividad
        { wch: 18 },  // Fecha
        { wch: 12 },  // Inscritos
        { wch: 12 },  // Pagaron
        { wch: 12 }   // Pendientes
    ];
}

// NUEVA FUNCIÓN: Aplicar estilos a las hojas de actividades individuales
function applyActivityStyles(ws, numUsers) {
    const cellBorder = {
        top: { style: "thin", color: { rgb: "5C2D91" } },
        bottom: { style: "thin", color: { rgb: "5C2D91" } },
        left: { style: "thin", color: { rgb: "5C2D91" } },
        right: { style: "thin", color: { rgb: "5C2D91" } }
    };
    
    // ✅ AHORA SON 7 COLUMNAS (INCLUYE EDAD)
    for (let C = 0; C <= 6; ++C) {
        const cell_address = XLSX.utils.encode_cell({ r: 7, c: C });
        if (ws[cell_address]) {
            ws[cell_address].s = {
                font: { bold: true, color: { rgb: "FFFFFF" }, sz: 11 },
                fill: { fgColor: { rgb: "5C2D91" } },
                border: cellBorder,
                alignment: { horizontal: "center", vertical: "center" }
            };
        }
    }
    
    for (let R = 8; R < 8 + numUsers; ++R) {
        for (let C = 0; C <= 6; ++C) {
            const cell_address = XLSX.utils.encode_cell({ r: R, c: C });
            if (ws[cell_address]) {
                ws[cell_address].s = {
                    fill: { fgColor: { rgb: (R % 2 === 0) ? "F8F8F8" : "FFFFFF" } },
                    border: cellBorder,
                    alignment: { horizontal: "left", vertical: "center" }
                };
            }
        }
    }
    
    // ✅ AJUSTAR ANCHO DE COLUMNAS CON EDAD
    ws['!cols'] = [
        { wch: 5 },   // Logo
        { wch: 18 },  // Nombre
        { wch: 18 },  // Apellido
        { wch: 8 },   // Edad ✅
        { wch: 15 },  // Teléfono
        { wch: 25 },  // Correo
        { wch: 8 },   // Pago
        { wch: 18 }   // Fecha Registro
    ];
}
// FUNCIÓN MEJORADA: Modificar la función exportTableToExcel existente para incluir título de actividad
function exportTableToExcelWithTitle(tableId, filename = '', activityTitle = '') {
    const table = document.getElementById(tableId);
    if (!table) return;

    // Datos institucionales
    const parroquia = "Parroquia San Pablo Apóstol";
    const direccion = "Av Caurimare, Colinas de Bello Monte";
    const tituloActividad = activityTitle ? `Actividad: ${activityTitle}` : '';
    const fechaReporte = `Fecha del reporte: ${new Date().toLocaleDateString('es-ES')}`;

    // 1. Obtener los datos de la tabla
    const data = [];
    const headers = [];
    table.querySelectorAll('thead th').forEach(th => headers.push(th.innerText));
    data.push(headers);

    table.querySelectorAll('tbody tr').forEach(tr => {
        const row = [];
        tr.querySelectorAll('td').forEach(td => row.push(td.innerText));
        data.push(row);
    });

    // 2. Insertar filas institucionales y título antes de la tabla
    const extraRows = [
        ["✝️", parroquia],
        ["", direccion],
        ["", ""],
        ["", tituloActividad],
        ["", fechaReporte],
        ["", `Total de registros: ${data.length - 1}`],
        [] // Fila vacía antes de la tabla
    ];
    const finalData = [...extraRows, ...data];

    // 3. Crear la hoja de trabajo
    const ws = XLSX.utils.aoa_to_sheet(finalData);

    // 4. Aplicar estilos mejorados
    const range = XLSX.utils.decode_range(ws['!ref']);
    const cellBorder = {
        top: { style: "medium", color: { rgb: "5C2D91" } },
        bottom: { style: "medium", color: { rgb: "5C2D91" } },
        left: { style: "medium", color: { rgb: "5C2D91" } },
        right: { style: "medium", color: { rgb: "5C2D91" } }
    };

    // Estilo para logo y parroquia (primera fila)
    const cellLogo = XLSX.utils.encode_cell({ r: 0, c: 0 });
    if (ws[cellLogo]) {
        ws[cellLogo].s = {
            font: { bold: true, sz: 22, color: { rgb: "D4AF37" } },
            alignment: { horizontal: "center", vertical: "center" }
        };
    }
    const cellParroquia = XLSX.utils.encode_cell({ r: 0, c: 1 });
    if (ws[cellParroquia]) {
        ws[cellParroquia].s = {
            font: { bold: true, sz: 18, color: { rgb: "5C2D91" } },
            alignment: { horizontal: "left", vertical: "center" }
        };
    }

    // Título de actividad centrado y grande
    const cellTitulo = XLSX.utils.encode_cell({ r: 3, c: 1 });
    if (ws[cellTitulo]) {
        ws[cellTitulo].s = {
            font: { bold: true, sz: 16, color: { rgb: "D4AF37" } },
            alignment: { horizontal: "center", vertical: "center" }
        };
    }

    // Encabezados de tabla
    for (let C = range.s.c; C <= range.e.c; ++C) {
        const cell_address = XLSX.utils.encode_cell({ r: 6, c: C });
        if (!ws[cell_address]) continue;
        ws[cell_address].s = {
            font: { bold: true, color: { rgb: "FFFFFF" }, sz: 12 },
            fill: { fgColor: { rgb: "5C2D91" } },
            border: cellBorder,
            alignment: { horizontal: "center", vertical: "center" }
        };
    }

    // Celdas de datos
    for (let R = 7; R <= range.e.r; ++R) {
        for (let C = range.s.c; C <= range.e.c; ++C) {
            const cell_address = XLSX.utils.encode_cell({ r: R, c: C });
            if (!ws[cell_address]) continue;
            ws[cell_address].s = {
                fill: { fgColor: { rgb: (R % 2 === 0) ? "F5F5F5" : "E6E6E6" } },
                border: cellBorder,
                alignment: { horizontal: "center", vertical: "center" }
            };
        }
    }

    // Ajustar ancho de columnas
    ws['!cols'] = [{ wch: 5 }]; // Logo pequeño
    for (let C = 1; C < headers.length + 1; ++C) {
        ws['!cols'].push({ wch: C === 1 ? 32 : 22 }); // Parroquia más ancha
    }

    // 5. Crear el libro y exportar
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Reporte");
    XLSX.writeFile(wb, (filename ? filename : 'reporte_actividad') + ".xlsx");
}</script>
            <!-- Gestión de Actividades -->
<!-- Gestión de Actividades -->
<div class="search-section">
    <h4 class="mb-4">Gestión de Actividades</h4>
    <div class="d-flex gap-2 mb-3">
        <button class="btn btn-success flex-fill" onclick="downloadAllActivities()">
            <i class="fas fa-file-excel"></i> Descargar Todas las Actividades
        </button>
    </div>
    <div class="input-group mb-3">
        <input type="text" class="form-control" id="activitySearch" placeholder="Buscar actividad...">
    </div>
    <div id="activitySearchResults" class="mt-3"></div>
    <div id="activityDetails" class="mt-4"></div>
</div>
            <div style="position: sticky; bottom: 0; padding: 10px 20px; background: white; border-top: 1px solid #eee;">
    <button class="btn btn-sm btn-outline-danger w-100" onclick="logout()">
        <i class="bi bi-power"></i> Salir
    </button>
</div>
        </div>
        
        

        <!-- Calendario -->
        <div id="calendar-container">
            <div id='calendar'></div>
        </div>
    </div>
<!-- 1. AGREGAR ESTE BOTÓN EN LA SECCIÓN DE BOTONES FLOTANTES -->
<!-- Reemplaza la sección de botones flotantes existente con esta: -->
<div class="floating-activity-buttons">
    <button class="btn btn-warning mb-2 w-100" onclick="showAddActivityModal()">
        <i class="fas fa-plus-circle"></i> Crear Actividad
    </button>
    <button class="btn btn-primary mb-2 w-100" onclick="window.location.href='actividades.php'">
        <i class="fas fa-pen-to-square"></i> Inscribirse en Actividades
    </button>
    <button class="btn btn-success mb-2 w-100" onclick="window.location.href='../mis_actividades.php'">
        <i class="fas fa-list-check"></i> Mis Actividades
    </button>
    <button class="btn btn-danger w-100" onclick="showRoleManagementModal()">
        <i class="fas fa-user-shield"></i> Gestionar Roles
    </button>
</div>

<!-- 2. AGREGAR ESTE MODAL DESPUÉS DEL CONTAINER-ADMIN (antes del cierre de </body>) -->
<!-- Modal para agregar actividad -->
<div class="modal fade" id="addActivityModal" tabindex="-1" aria-labelledby="addActivityModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: var(--color-primario); color: white;">
                <h5 class="modal-title" id="addActivityModalLabel">
                    <i class="fas fa-plus-circle"></i> Nueva Actividad
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addActivityForm">
                    <div class="mb-3">
                        <label for="nombreActividad" class="form-label">Nombre de la Actividad</label>
                        <input type="text" class="form-control" id="nombreActividad" required maxlength="60">
                        <div class="form-text">Máximo 60 caracteres</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="fechaActividad" class="form-label">Fecha y Hora</label>
                        <input type="datetime-local" class="form-control" id="fechaActividad" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tipoActividad" class="form-label">Tipo de Actividad</label>
                        <select class="form-select" id="tipoActividad">
                            <option value="">Seleccione un tipo (opcional)</option>
                            <option value="1">Liturgia</option>
                            <option value="2">Caritas parroquial</option>
                            <option value="3">Catequesis</option>
                            <option value="4">Actividades especiales</option>
                            <option value="5">Grupos de Apostolado</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="button" class="btn btn-primary" onclick="saveActivity()" style="background: var(--color-primario);">
                    <i class="fas fa-save"></i> Guardar Actividad
                </button>
            </div>
        </div>
    </div>
</div>

<!-- 3. AGREGAR ESTAS FUNCIONES JAVASCRIPT EN LA SECCIÓN DE SCRIPTS -->
<script>
// Mostrar modal para agregar actividad
function showAddActivityModal() {
    const modal = new bootstrap.Modal(document.getElementById('addActivityModal'));
    modal.show();
    
    // Limpiar formulario
    document.getElementById('addActivityForm').reset();
}

// Guardar nueva actividad
async function saveActivity() {
    const nombreActividad = document.getElementById('nombreActividad').value.trim();
    const fechaActividad = document.getElementById('fechaActividad').value;
    const tipoActividad = document.getElementById('tipoActividad').value;
    
    // Validaciones
    if (!nombreActividad) {
        Toastify({
            text: "⚠️ El nombre de la actividad es obligatorio",
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff9800, #ffc107)",
        }).showToast();
        return;
    }
    
    if (!fechaActividad) {
        Toastify({
            text: "⚠️ La fecha y hora son obligatorias",
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff9800, #ffc107)",
        }).showToast();
        return;
    }
    
    // Mostrar loader
    const loadingToast = Toastify({
        text: "Guardando actividad...",
        duration: -1,
        close: true,
        gravity: "top",
        position: "right",
        backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
    }).showToast();
    
    try {
        const response = await axios.post('save_activity.php', {
            nombre_actividad: nombreActividad,
            fecha_actividad: fechaActividad,
            id_tipo_actividad: tipoActividad || null
        });
        
        if (response.data.success) {
            // Cerrar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('addActivityModal'));
            modal.hide();
            
            // Mostrar éxito
            Toastify({
                text: "✅ Actividad creada correctamente",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
            }).showToast();
            
            // Limpiar formulario
            document.getElementById('addActivityForm').reset();
            
        } else {
            throw new Error(response.data.error || 'Error desconocido');
        }
        
    } catch (error) {
        console.error('Error al guardar actividad:', error);
        Toastify({
            text: `❌ Error: ${error.response?.data?.error || error.message || 'Error al guardar la actividad'}`,
            duration: 4000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
    } finally {
        loadingToast.hideToast();
    }
}
</script>
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style/dist/xlsx.bundle.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.8/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.8/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.8/main.min.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script>    // ...existing code...
function exportTableToExcel(tableId, filename = '', activityTitle = '') {
    const table = document.getElementById(tableId);
    if (!table) return;

    // Datos institucionales
    const parroquia = "Parroquia San Pablo Apóstol";
    const direccion = "Av Caurimare, Colinas de Bello Monte";
    const tituloActividad = activityTitle ? `Actividad: ${activityTitle}` : '';

    // 1. Obtener los datos de la tabla
    const data = [];
    const headers = [];
    table.querySelectorAll('thead th').forEach(th => headers.push(th.innerText));
    data.push(headers);

    table.querySelectorAll('tbody tr').forEach(tr => {
        const row = [];
        tr.querySelectorAll('td').forEach(td => row.push(td.innerText));
        data.push(row);
    });

    // 2. Insertar filas institucionales y título antes de la tabla
    // El logo solo puede ser un texto o emoji en XLSX.js Community (no imagen real)
    // Si tienes SheetJS Pro puedes insertar imágenes reales
    const logo = "✝️"; // Puedes cambiar por otro emoji o texto
    const extraRows = [
        [logo, parroquia],
        ["", direccion],
        ["", ""],
        ["", tituloActividad],
        [] // Fila vacía antes de la tabla
    ];
    const finalData = [...extraRows, ...data];

    // 3. Crear la hoja de trabajo
    const ws = XLSX.utils.aoa_to_sheet(finalData);

    // 4. Aplicar estilos
    const range = XLSX.utils.decode_range(ws['!ref']);
    const cellBorder = {
        top: { style: "medium", color: { rgb: "5C2D91" } },
        bottom: { style: "medium", color: { rgb: "5C2D91" } },
        left: { style: "medium", color: { rgb: "5C2D91" } },
        right: { style: "medium", color: { rgb: "5C2D91" } }
    };

    // Estilo para logo y parroquia
    const cellLogo = XLSX.utils.encode_cell({ r: 0, c: 0 });
    if (ws[cellLogo]) {
        ws[cellLogo].s = {
            font: { bold: true, sz: 22, color: { rgb: "D4AF37" } },
            alignment: { horizontal: "center", vertical: "center" }
        };
    }
    const cellParroquia = XLSX.utils.encode_cell({ r: 0, c: 1 });
    if (ws[cellParroquia]) {
        ws[cellParroquia].s = {
            font: { bold: true, sz: 18, color: { rgb: "5C2D91" } },
            alignment: { horizontal: "left", vertical: "center" }
        };
    }
    // Dirección
    const cellDireccion = XLSX.utils.encode_cell({ r: 1, c: 1 });
    if (ws[cellDireccion]) {
        ws[cellDireccion].s = {
            font: { sz: 13, color: { rgb: "1E3A8A" } },
            alignment: { horizontal: "left", vertical: "center" }
        };
    }
    // Título de actividad centrado y grande
    const cellTitulo = XLSX.utils.encode_cell({ r: 3, c: 1 });
    if (ws[cellTitulo]) {
        ws[cellTitulo].s = {
            font: { bold: true, sz: 16, color: { rgb: "D4AF37" } },
            alignment: { horizontal: "center", vertical: "center" }
        };
    }

    // Encabezados de tabla
    for (let C = range.s.c; C <= range.e.c; ++C) {
        const cell_address = XLSX.utils.encode_cell({ r: 5, c: C });
        if (!ws[cell_address]) continue;
        ws[cell_address].s = {
            font: { bold: true, color: { rgb: "FFFFFF" }, sz: 12 },
            fill: { fgColor: { rgb: "5C2D91" } },
            border: cellBorder,
            alignment: { horizontal: "center", vertical: "center" }
        };
    }
    // Celdas de datos
    for (let R = 6; R <= range.e.r; ++R) {
        for (let C = range.s.c; C <= range.e.c; ++C) {
            const cell_address = XLSX.utils.encode_cell({ r: R, c: C });
            if (!ws[cell_address]) continue;
            ws[cell_address].s = {
                fill: { fgColor: { rgb: (R % 2 === 0) ? "F5F5F5" : "E6E6E6" } },
                border: cellBorder,
                alignment: { horizontal: "center", vertical: "center" }
            };
        }
    }

    // Ajustar ancho de columnas (logo más pequeño)
    ws['!cols'] = [{ wch: 5 }, { wch: 32 }];
    for (let C = 2; C < headers.length + 2; ++C) {
        ws['!cols'].push({ wch: 22 });
    }

    // 5. Crear el libro y exportar
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Reporte");
    XLSX.writeFile(wb, (filename ? filename : 'reporte_actividad') + ".xlsx");
}
// ...existing code...</script>
<script>
// Variables para el modal
let selectedColor = '#2196F3';
let selectedDateInfo = null;

// Inicializar modal cuando cargue la página
document.addEventListener('DOMContentLoaded', function() {
    // Manejar selector de colores
    const colorOptions = document.querySelectorAll('.color-option');
    colorOptions.forEach(option => {
        option.addEventListener('click', function() {
            colorOptions.forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
            selectedColor = this.dataset.color;
        });
    });
});

// Mostrar modal para agregar evento

function showEventModal(dateInfo) {
    selectedDateInfo = dateInfo;
    
    // Mostrar fecha seleccionada
    const date = new Date(dateInfo.dateStr);
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    };
    document.getElementById('selectedDate').textContent = date.toLocaleDateString('es-ES', options);
    
    // Limpiar formulario
    document.getElementById('eventForm').reset();
    document.getElementById('eventTitle').focus();
    
    // Resetear color seleccionado
    document.querySelectorAll('.color-option').forEach(opt => opt.classList.remove('selected'));
    document.querySelector('[data-color="#2196F3"]').classList.add('selected');
    selectedColor = '#2196F3';
    
    // Mostrar modal
    const modal = new bootstrap.Modal(document.getElementById('addEventModal'));
    modal.show();
}

// Guardar evento desde el modal
// Guardar evento desde el modal
async function saveEventFromModal() {
    const title = document.getElementById('eventTitle').value.trim();
    
    if (!title) {
        Toastify({
            text: "El título del evento es obligatorio",
            duration: 3000,
            backgroundColor: "linear-gradient(to right, #ff9800, #ffc107)",
        }).showToast();
        return;
    }

    const newEvent = {
        title: title,
        start: selectedDateInfo.dateStr,
        color: selectedColor // Enviar el color seleccionado
    };
    
    // Mostrar loader
    const saveButton = document.querySelector('#addEventModal .btn-primary');
    const originalText = saveButton.innerHTML;
    saveButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Guardando...';
    saveButton.disabled = true;
    
    try {
        const response = await fetch('save_event.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(newEvent)
        });
        
        const eventData = await response.json();
        
        if (eventData.success) {
            // Agregar el evento al calendario con su color
            calendar.addEvent({
                id: eventData.id,
                title: eventData.event.NOMBRE_EVENTO,
                start: eventData.event.FECHA_EVENTO,
                color: eventData.event.COLOR_EVENTO
            });
            
            // Cerrar modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('addEventModal'));
            modal.hide();
            
            Toastify({
                text: "Evento guardado correctamente",
                duration: 3000,
                backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
            }).showToast();
        } else {
            throw new Error(eventData.error || 'Error al guardar el evento');
        }
        
    } catch (error) {
        Toastify({
            text: `Error: ${error.message}`,
            duration: 3000,
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
    } finally {
        saveButton.innerHTML = originalText;
        saveButton.disabled = false;
    }
}
</script>
    <script>
        
        // Función para generar colores aleatorios
        function getRandomColor() {
            const colors = ['#2196F3', '#4CAF50', '#FF9800', '#9C27B0', '#E91E63', '#607D8B'];
            return colors[Math.floor(Math.random() * colors.length)];
        }

        // Inicialización del calendario (basado en tu calendar.js)
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'es',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: './get_events.php',
                
                // Configuración mejorada para eventos
                eventDisplay: 'block',
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    meridiem: 'short'
                },
                
                // Configuración de colores
                eventColor: '#2196F3',
                eventBackgroundColor: '#2196F3',
                eventBorderColor: '#1976D2',
                eventTextColor: '#ffffff',
                
                // Ajustes para mostrar el contenido completo
                dayMaxEvents: true,
                dayPopoverFormat: { month: 'long', day: 'numeric', year: 'numeric' },
                
dateClick: function(info) {
    showEventModal(info);
},
                eventContent: function(info) {
                    return {
                        html: `
                        <div class="fc-event-content">
                            <div class="event-title">${info.event.title}</div>
                        </div>
                        `
                    }
                },

eventClick: function(info) {
    // Mostrar el modal personalizado en lugar del confirm()
    document.getElementById('eventToDelete').textContent = `"${info.event.title}"`;
    const modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
    modal.show();
    
    // Manejar la confirmación
    document.getElementById('confirmDeleteBtn').onclick = function() {
        const loadingToast = Toastify({
            text: "Eliminando evento...",
            duration: -1,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();

        fetch('delete_event.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: info.event.id })
        })
        .then(response => {
            if (!response.ok) throw new Error('Error al eliminar evento');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                info.event.remove();
                modal.hide();
                Toastify({
                    text: "✅ Evento eliminado correctamente",
                    duration: 3000,
                    backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                }).showToast();
            } else {
                Toastify({
                    text: `❌ Error al eliminar: ${data.error || 'Razón desconocida'}`,
                    duration: 3000,
                    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                }).showToast();
            }
        })
        .catch(error => {
            Toastify({
                text: `❌ Error: ${error.message}`,
                duration: 3000,
                backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
            }).showToast();
        })
        .finally(() => loadingToast.hideToast());
    };
}
            });
            
            calendar.render();
        });

        // Búsqueda de usuarios (original)
        const userSearch = document.getElementById('userSearch');
        userSearch.addEventListener('input', debounce(async (e) => {
            const query = e.target.value.trim();
            if(query.length > 1) {
                try {
                    const response = await axios.get(`search_users.php?query=${encodeURIComponent(query)}`);
                    showSearchResults(response.data);
                } catch (error) {
                    console.error('Error en búsqueda:', error);
                    document.getElementById('searchResults').innerHTML =
                        '<div class="alert alert-danger">Error en la búsqueda</div>';
                }
            } else {
                document.getElementById('searchResults').innerHTML = '';
            }
        }, 300));

        function showSearchResults(users) {
            const resultsContainer = document.getElementById('searchResults');
            if(users.length === 0) {
                resultsContainer.innerHTML = '<div class="text-muted p-2">No se encontraron resultados</div>';
                return;
            }
            resultsContainer.innerHTML = users.map(user => `
                <div class="user-result" onclick="showUserDetails(${user.ID_USUARIO})">
                    <div class="fw-bold">${user.Nombre} ${user.Apellido}</div>
                    <small class="text-muted">@${user.Nombre_Usuario}</small>
                </div>
            `).join('');
        }

// ...existing code...
async function showUserDetails(userId) {
    try {
        const response = await axios.get(`get_user.php?id=${userId}`);
        const user = response.data;
        let actividadesHTML = '';

        if (user.actividades && user.actividades.length > 0) {
            actividadesHTML = `
                <div class="mt-4">
                    <h6 class="border-bottom pb-2">Actividades Inscritas</h6>
                    <div class="table-responsive">
                        <table id="user-activities-table" class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Actividad</th>
                                    <th>Fecha</th>
                                    <th>Registro</th>
                                    <th>Pago</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${user.actividades.map(act => `
                                    <tr>
                                        <td>${act.NOMBRE_ACTIVIDAD}</td>
                                        <td>${act.FECHA_ACTIVIDAD}</td>
                                        <td>${act.FECHA_REGISTRO}</td>
                                        <td>
                                            <span id="pago-${act.ID_USUARIO_ACTIVIDAD}" 
                                                  style="cursor: pointer; color: blue;" 
                                                  onclick="togglePago(${act.ID_USUARIO_ACTIVIDAD}, '${act.PAGO}')">
                                                ${act.PAGO}
                                            </span>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        } else {
            actividadesHTML = `
                <div class="mt-4">
                    <h6 class="border-bottom pb-2">Actividades Inscritas</h6>
                    <div class="alert alert-info">No hay actividades</div>
                </div>
            `;
        }

        function calcularEdad(fechaNacimiento) {
            if (!fechaNacimiento) return '';
            const fecha = new Date(fechaNacimiento);
            if (isNaN(fecha)) return '';
            const hoy = new Date();
            let edad = hoy.getFullYear() - fecha.getFullYear();
            const m = hoy.getMonth() - fecha.getMonth();
            if (m < 0 || (m === 0 && hoy.getDate() < fecha.getDate())) {
                edad--;
            }
            return edad;
        }

        document.getElementById('userDetails').innerHTML = `
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">${user.Nombre} ${user.Apellido}</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <span class="badge bg-primary">Teléfono</span><br>
                                ${user.Telefono}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <span class="badge bg-success">Correo</span><br>
                                ${user.Correo}
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <span class="badge bg-info">Fecha de Nacimiento</span><br>
                                ${user.FECHA_NACIMIENTO || 'No registrada'}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <span class="badge bg-warning">Edad</span><br>
                                ${user.FECHA_NACIMIENTO ? calcularEdad(user.FECHA_NACIMIENTO) : 'No disponible'}
                            </p>
                        </div>
                    </div>
                    <div class="mt-2">
                        <span class="badge bg-info">Rol: ${user.ROL}</span>
                        <span class="badge bg-secondary">Usuario: ${user.Nombre_Usuario}</span>
                    </div>
                    
                    <!-- BOTÓN NUEVO PARA DESCARGAR ACTIVIDADES DEL USUARIO -->
                    <button class="btn btn-primary my-3" onclick="downloadUserActivities(${userId}, '${user.Nombre} ${user.Apellido}')">
                        <i class="fas fa-file-excel"></i> Descargar Actividades del Usuario
                    </button>
                    
                    <button class="btn btn-danger mt-2" onclick="showDeleteUserModal()">
                        <i class="fas fa-user-slash"></i> Eliminar Usuario
                    </button>
                    ${actividadesHTML}
                </div>
            </div>
        `;
    } catch (error) {
        console.error('Error cargando detalles:', error);
        document.getElementById('userDetails').innerHTML = `
            <div class="alert alert-danger">Error al cargar detalles</div>
        `;
    }
}
// ...existing code...
// funcion paea obener las actividades de cada usuario individualmente 
// Función para descargar actividades de un usuario específico
async function downloadUserActivities(userId, userName) {
    const loadingToast = Toastify({
        text: `Descargando actividades de ${userName}...`,
        duration: -1,
        close: true,
        gravity: "top",
        position: "right",
        backgroundColor: "linear-gradient(to right, #2196F3, #4CAF50)",
    }).showToast();

    try {
        const response = await axios.get(`get_user_activities_excel.php?id=${userId}`);
        
        if (!response.data.success) {
            throw new Error(response.data.error || 'Error al obtener datos');
        }

        const { user, activities } = response.data;
        
        if (activities.length === 0) {
            Toastify({
                text: "⚠️ Este usuario no tiene actividades inscritas",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #ff9800, #ffc107)",
            }).showToast();
            return;
        }

        // Crear el Excel
        createUserActivitiesExcel(user, activities);

        Toastify({
            text: `✅ Descargadas ${activities.length} actividades correctamente`,
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
        }).showToast();

    } catch (error) {
        console.error('Error:', error);
        Toastify({
            text: `❌ Error: ${error.message}`,
            duration: 4000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
    } finally {
        loadingToast.hideToast();
    }
}

// Función para crear el Excel con las actividades del usuario
function createUserActivitiesExcel(user, activities) {
    const wb = XLSX.utils.book_new();
    const parroquia = "Parroquia San Pablo Apóstol";
    const direccion = "Av Caurimare, Colinas de Bello Monte";
    const fechaReporte = `Fecha del reporte: ${new Date().toLocaleDateString('es-ES')}`;
    
    // Encabezado institucional
    const header = [
        ["✝️", parroquia],
        ["", direccion],
        ["", ""],
        ["", "ACTIVIDADES DEL USUARIO"],
        ["", fechaReporte],
        [],
        ["DATOS DEL USUARIO"],
        ["Nombre", user.Nombre],
        ["Apellido", user.Apellido],
        ["Teléfono", user.Telefono],
        ["Correo", user.Correo],
        [],
        ["ACTIVIDADES INSCRITAS"],
        [`Total de actividades: ${activities.length}`],
        [],
        ["Actividad", "Fecha Actividad", "Fecha Registro", "Pago"]
    ];

    // Datos de actividades
    const data = activities.map(act => [
        act.NOMBRE_ACTIVIDAD,
        act.FECHA_ACTIVIDAD,
        act.FECHA_REGISTRO,
        act.PAGO == 1 ? 'Sí' : 'No'
    ]);

    const ws = XLSX.utils.aoa_to_sheet([...header, ...data]);

    // Aplicar estilos
    const cellBorder = {
        top: { style: "medium", color: { rgb: "5C2D91" } },
        bottom: { style: "medium", color: { rgb: "5C2D91" } },
        left: { style: "medium", color: { rgb: "5C2D91" } },
        right: { style: "medium", color: { rgb: "5C2D91" } }
    };

    // Logo (fila 0, columna 0)
    const cellLogo = XLSX.utils.encode_cell({ r: 0, c: 0 });
    if (ws[cellLogo]) {
        ws[cellLogo].s = {
            font: { bold: true, sz: 22, color: { rgb: "D4AF37" } },
            alignment: { horizontal: "center", vertical: "center" }
        };
    }

    // Parroquia (fila 0, columna 1)
    const cellParroquia = XLSX.utils.encode_cell({ r: 0, c: 1 });
    if (ws[cellParroquia]) {
        ws[cellParroquia].s = {
            font: { bold: true, sz: 18, color: { rgb: "5C2D91" } },
            alignment: { horizontal: "left", vertical: "center" }
        };
    }

    // Dirección (fila 1, columna 1)
    const cellDireccion = XLSX.utils.encode_cell({ r: 1, c: 1 });
    if (ws[cellDireccion]) {
        ws[cellDireccion].s = {
            font: { sz: 13, color: { rgb: "1E3A8A" } },
            alignment: { horizontal: "left", vertical: "center" }
        };
    }

    // Título "ACTIVIDADES DEL USUARIO" (fila 3, columna 1)
    const cellTitulo = XLSX.utils.encode_cell({ r: 3, c: 1 });
    if (ws[cellTitulo]) {
        ws[cellTitulo].s = {
            font: { bold: true, sz: 16, color: { rgb: "D4AF37" } },
            alignment: { horizontal: "center", vertical: "center" }
        };
    }

    // "DATOS DEL USUARIO" (fila 6, columna 0)
    const cellDatosUsuario = XLSX.utils.encode_cell({ r: 6, c: 0 });
    if (ws[cellDatosUsuario]) {
        ws[cellDatosUsuario].s = {
            font: { bold: true, sz: 14, color: { rgb: "5C2D91" } },
            fill: { fgColor: { rgb: "E6E6FA" } },
            alignment: { horizontal: "left", vertical: "center" }
        };
    }

    // Datos del usuario (filas 7-10)
    for (let R = 7; R <= 10; R++) {
        for (let C = 0; C <= 1; C++) {
            const cell_address = XLSX.utils.encode_cell({ r: R, c: C });
            if (ws[cell_address]) {
                ws[cell_address].s = {
                    font: { sz: 11, bold: C === 0 },
                    fill: { fgColor: { rgb: "F8F8F8" } },
                    border: cellBorder,
                    alignment: { horizontal: "left", vertical: "center" }
                };
            }
        }
    }

    // "ACTIVIDADES INSCRITAS" (fila 12, columna 0)
    const cellActividadesTitulo = XLSX.utils.encode_cell({ r: 12, c: 0 });
    if (ws[cellActividadesTitulo]) {
        ws[cellActividadesTitulo].s = {
            font: { bold: true, sz: 14, color: { rgb: "5C2D91" } },
            fill: { fgColor: { rgb: "E6E6FA" } },
            alignment: { horizontal: "left", vertical: "center" }
        };
    }

    // Encabezados de tabla de actividades (fila 15)
    for (let C = 0; C <= 3; C++) {
        const cell_address = XLSX.utils.encode_cell({ r: 15, c: C });
        if (ws[cell_address]) {
            ws[cell_address].s = {
                font: { bold: true, color: { rgb: "FFFFFF" }, sz: 12 },
                fill: { fgColor: { rgb: "5C2D91" } },
                border: cellBorder,
                alignment: { horizontal: "center", vertical: "center" }
            };
        }
    }

    // Celdas de datos de actividades
    for (let R = 16; R < 16 + data.length; R++) {
        for (let C = 0; C <= 3; C++) {
            const cell_address = XLSX.utils.encode_cell({ r: R, c: C });
            if (ws[cell_address]) {
                ws[cell_address].s = {
                    fill: { fgColor: { rgb: (R % 2 === 0) ? "F5F5F5" : "FFFFFF" } },
                    border: cellBorder,
                    alignment: { horizontal: "center", vertical: "center" }
                };
            }
        }
    }

    // Ajustar ancho de columnas
    ws['!cols'] = [
        { wch: 5 },   // Logo
        { wch: 35 },  // Columna 1 (más ancha para actividades)
        { wch: 18 },  // Fecha Actividad
        { wch: 18 },  // Fecha Registro
        { wch: 8 }    // Pago
    ];

    XLSX.utils.book_append_sheet(wb, ws, "Actividades Usuario");

    const fileName = `Actividades_${user.Nombre}_${user.Apellido}_${new Date().toLocaleDateString('es-ES').replace(/\//g, '-')}.xlsx`;
    XLSX.writeFile(wb, fileName);
}
// Alternar estado de PAGO para actividades (función específica)
// Alternar estado de PAGO para actividades
// Alternar estado de PAGO para actividades
// Función corregida para alternar pago de actividades
async function togglePagoActividad(idUsuarioActividad, currentPago) {
    // Convertir el valor actual a numérico (1/0)
    const currentStatus = (currentPago === 'Sí') ? 1 : 0;
    const newStatus = currentStatus ? 0 : 1;
    const newText = newStatus ? 'Sí' : 'No';
console.log("ID_USUARIO_ACTIVIDAD:", idUsuarioActividad);
console.log("Tipo de ID:", typeof idUsuarioActividad);
console.log("CurrentPago:", currentPago);
    try {
        console.log("Enviando datos:", {
            id_usuario_actividad: idUsuarioActividad,
            pago: newStatus
        });

        const response = await axios.post('update_pago2.php', {
            id_usuario_actividad: idUsuarioActividad,
            pago: newStatus
        });

        if (response.data.success) {
            const element = document.getElementById(`pago-${idUsuarioActividad}`);
            if (element) {
                element.textContent = newText;
                // Actualizar el onclick con el nuevo estado
                element.setAttribute('onclick', `togglePagoActividad(${idUsuarioActividad}, '${newText}')`);
                
                Toastify({
                    text: "✅ Estado de pago actualizado",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                }).showToast();
            }
        } else {
            throw new Error(response.data.error);
        }
    } catch (error) {
        console.error("Error completo:", error);
        Toastify({
            text: `❌ Error: ${error.response?.data?.error || error.message}`,
            duration: 4000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
    }
}
async function togglePago(idUsuarioActividad, currentPago) {
    // Convertir el valor actual a booleano (1/0)
    const currentStatus = currentPago === 1 || currentPago === 'Sí' ? 1 : 0;
    const newStatus = currentStatus ? 0 : 1;
    const newText = newStatus ? 'Sí' : 'No';

    try {
        // Enviar solicitud al backend para actualizar el estado de pago
        const response = await axios.post('update_pago.php', {
            id_usuario_actividad: idUsuarioActividad,
            pago: newStatus
        });

        if (response.data.success) {
            const element = document.getElementById(`pago-${idUsuarioActividad}`);
            if (element) {
                // Actualizar visualmente el estado
                element.textContent = newText;
                // Actualizar la función onclick con el nuevo estado
                element.setAttribute('onclick', `togglePago(${idUsuarioActividad}, '${newText}')`);
                // Mostrar notificación de éxito
                Toastify({
                    text: "✅ Estado de pago actualizado",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                }).showToast();
            }
        } else {
            Toastify({
                text: `❌ Error: ${response.data.error || 'Error al actualizar el pago'}`,
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
            }).showToast();
        }
    } catch (error) {
        console.error('Error al actualizar el pago:', error);
        Toastify({
            text: `❌ Error de conexión: ${error.message}`,
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
    }
}
// ...existing code...
        // Búsqueda de actividades
        const activitySearch = document.getElementById('activitySearch');
        activitySearch.addEventListener('input', debounce(async (e) => {
            const query = e.target.value.trim();
            if(query.length > 1) {
                try {
                    const response = await axios.get(`search_activities.php?query=${encodeURIComponent(query)}`);
                    showActivitySearchResults(response.data);
                } catch (error) {
                    console.error('Error en búsqueda de actividades:', error);
                    document.getElementById('activitySearchResults').innerHTML =
                        '<div class="alert alert-danger">Error en la búsqueda</div>';
                }
            } else {
                document.getElementById('activitySearchResults').innerHTML = '';
            }
        }, 300));

        function showActivitySearchResults(activities) {
            const resultsContainer = document.getElementById('activitySearchResults');
            if(activities.length === 0) {
                resultsContainer.innerHTML = '<div class="text-muted p-2">No se encontraron resultados</div>';
                return;
            }
            resultsContainer.innerHTML = activities.map(activity => `
                <div class="user-result" onclick="showActivityDetails(${activity.ID_ACTIVIDAD})">
                    <div class="fw-bold">${activity.NOMBRE_ACTIVIDAD}</div>
                    <small class="text-muted">${activity.FECHA_ACTIVIDAD}</small>
                </div>
            `).join('');
        }

        // Mostrar detalles de actividad
async function showActivityDetails(activityId) {
    try {
        const response = await axios.get(`get_actividad_usuarios.php?id=${activityId}`);
        const activity = response.data;
        let usuariosHTML = '';

        if (activity.usuarios && activity.usuarios.length > 0) {
            usuariosHTML = `
                <div class="mt-4">
                    <h6 class="border-bottom pb-2">Usuarios Inscritos</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover" id="activity-users-table">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Edad</th>
                                    <th>Teléfono</th>
                                    <th>Correo</th>
                                    <th>Pago</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${activity.usuarios.map(user => `
                                    <tr>
                                        <td>${user.Nombre} ${user.Apellido}</td>
                                        <td>${user.Edad || 'N/A'}</td>
                                        <td>${user.Telefono}</td>
                                        <td>${user.Correo}</td>
                                        <td>
                                            <span id="pago-${user.ID_USUARIO_ACTIVIDAD}" 
                                                  style="cursor: pointer; color: blue; text-decoration: underline;" 
                                                  onclick="togglePagoActividad(${user.ID_USUARIO_ACTIVIDAD}, '${user.PAGO == 1 ? 'Sí' : 'No'}')">
                                                ${user.PAGO == 1 ? 'Sí' : 'No'}
                                            </span>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        }

        document.getElementById('activityDetails').innerHTML = `
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">${activity.NOMBRE_ACTIVIDAD}</h5>
                    <p class="mb-2"><span class="badge bg-primary">Fecha</span><br>${activity.FECHA_ACTIVIDAD}</p>
                    <button class="btn btn-success my-3" onclick="exportTableToExcel('activity-users-table', 'Usuarios_${activity.NOMBRE_ACTIVIDAD}')">
                        <i class="fas fa-file-excel"></i> Descargar Usuarios en Excel
                    </button>
                    <button class="btn btn-danger mt-2" onclick="showDeleteActivityModal()">
                        <i class="fas fa-trash-alt"></i> Eliminar Actividad
                    </button>
                    ${usuariosHTML}
                </div>
            </div>
        `;
    } catch (error) {
        console.error('Error cargando detalles de la actividad:', error);
        document.getElementById('activityDetails').innerHTML = `
            <div class="alert alert-danger">Error al cargar detalles</div>
        `;
    }
}
        // Utilidades
        function debounce(func, timeout = 300) {
            let timer;
            return (...args) => {
                clearTimeout(timer);
                timer = setTimeout(() => func.apply(this, args), timeout);
            };
        }

        function logout() {
    fetch('logout.php')
        .then(response => {
            if(response.ok) {
                window.location.href = 'logout.php';
            } else {
                Toastify({
                    text: "❌ Error al cerrar sesión",
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
                }).showToast();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Toastify({
                text: "❌ Error de conexión",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
            }).showToast();
        });
}
    </script>
    <script>
function logout() {
    // Mostrar mensaje de cerrando sesión
    const logoutToast = Toastify({
        text: "Cerrando sesión...",
        duration: -1,
        close: true,
        gravity: "top",
        position: "right",
        backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
    }).showToast();
    
    // Realizar logout y limpiar caché
    fetch('logout.php', {
        cache: 'no-store',
        headers: {
            'Cache-Control': 'no-cache'
        }
    })
    .then(response => {
        if (response.ok) {
            // Forzar recarga sin cachéA
            window.location.replace('index.php?from_logout=1&nocache=' + Date.now());
        } else {
            throw new Error('Error en el servidor');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Toastify({
            text: "❌ Error al cerrar sesión",
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff5f6d, #ffc371)",
        }).showToast();
    })
    .finally(() => {
        logoutToast.hideToast();
    });
}

// Manejar inactividad del usuario
let inactivityTimer = function() {
    let timeout;
    const inactivityPeriod = 1200000; // 20 minutos en milisegundos
    
    const resetTimer = () => {
        clearTimeout(timeout);
        timeout = setTimeout(logout, inactivityPeriod);
        
        // Opcional: enviar ping al servidor para mantener sesión activa
        fetch('keepalive.php', {
            cache: 'no-store'
        }).catch(() => {});
    };
    
    // Eventos que resetearán el temporizador
    window.onload = resetTimer;
    window.onmousemove = resetTimer;
    window.onmousedown = resetTimer;
    window.ontouchstart = resetTimer;
    window.onkeypress = resetTimer;
    window.onclick = resetTimer;
inactivityTimer();l = resetTimer;
};
// Prevenir retroceso después de logout o sesión expirada
window.onload = function() {
    if (performance.navigation.type === 2 || 
        window.location.search.includes('from_logout') || 
        window.location.search.includes('session_expired')) {
        performance.navigation.type === 2 || 
        // Limpiar caché y evitar retrocesoom_logout') || 
        window.location.replace('index.php?nocache=' + Date.now());
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }indow.location.replace('index.php?nocache=' + Date.now());
    }   if (window.history.replaceState) {
};          window.history.replaceState(null, null, window.location.href);
        }
// Bloquear caché de páginas
window.onpageshow = function(event) {
    if (event.persisted) {
        window.location.reload();
    }w.onpageshow = function(event) {
};  if (event.persisted) {
</body> window.location.reload();

<!-- Botones flotantes de actividades -->', 'admin.php');
<div class="floating-activity-buttons">
    <button class="btn btn-primary mb-2 w-100" onclick="window.location.href='actividades.php'">
        <i class="fas fa-pen-to-square"></i> Inscribirse en Actividades
    
    <button class="btn btn-success w-100" onclick="window.location.href='../mis_actividades.php'">
        <i class="fas fa-list-check"></i> Mis Actividades
    </button>
</div>utton class="btn btn-success w-100" onclick="window.location.href='../mis_actividades.php'">
<!-- FontAwesome para iconos -->eck"></i> Mis Actividades
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</html>
<!-- FontAwesome para iconos -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</html>