//Ejecutando funciones
document.getElementById("btn__iniciar-sesion").addEventListener("click", iniciarSesion);
document.getElementById("btn__registrarse").addEventListener("click", register);
window.addEventListener("resize", anchoPage);

//Declarando variables
var formulario_login = document.querySelector(".formulario__login");
var formulario_register = document.querySelector(".formulario__register");
var contenedor_login_register = document.querySelector(".contenedor__login-register");
var caja_trasera_login = document.querySelector(".caja__trasera-login");
var caja_trasera_register = document.querySelector(".caja__trasera-register");

//FUNCIONES

function anchoPage(){
    if (window.innerWidth > 850){
        caja_trasera_register.style.display = "block";
        caja_trasera_login.style.display = "block";
    }else{
        caja_trasera_register.style.display = "block";
        caja_trasera_register.style.opacity = "1";
        caja_trasera_login.style.display = "none";
        formulario_login.style.display = "block";
        contenedor_login_register.style.left = "0px";
        formulario_register.style.display = "none";   
    }
}

anchoPage();

function iniciarSesion(){
    if (window.innerWidth > 850){
        formulario_login.style.display = "block";
        contenedor_login_register.style.left = "10px";
        formulario_register.style.display = "none";
        caja_trasera_register.style.opacity = "1";
        caja_trasera_login.style.opacity = "0";
    }else{
        formulario_login.style.display = "block";
        contenedor_login_register.style.left = "0px";
        formulario_register.style.display = "none";
        caja_trasera_register.style.display = "block";
        caja_trasera_login.style.display = "none";
    }
}

function register(){
    if (window.innerWidth > 850){
        formulario_register.style.display = "block";
        contenedor_login_register.style.left = "410px";
        formulario_login.style.display = "none";
        caja_trasera_register.style.opacity = "0";
        caja_trasera_login.style.opacity = "1";
    }else{
        formulario_register.style.display = "block";
        contenedor_login_register.style.left = "0px";
        formulario_login.style.display = "none";
        caja_trasera_register.style.display = "none";
        caja_trasera_login.style.display = "block";
        caja_trasera_login.style.opacity = "1";
    }
}

function checkUsername(usernameId, errorId) {
    var username = document.getElementById(usernameId).value;
    var errorElement = document.getElementById(errorId);
    // Aquí deberías hacer una llamada AJAX para verificar si el usuario existe en la base de datos
    // Por simplicidad, se asume que la lista de usuarios existentes se obtiene de alguna manera
    var existingUsers = ["UsuarioExistente1", "UsuarioExistente2"];
    if (existingUsers.includes(username)) {
        errorElement.textContent = "El nombre de usuario ya existe.";
    } else {
        errorElement.textContent = "";
    }
}

function validateForm() {
    var username = document.getElementById("register-username").value;
    // Aquí deberías hacer una llamada AJAX para verificar si el usuario existe en la base de datos
    // Por simplicidad, se asume que la lista de usuarios existentes se obtiene de alguna manera
    var existingUsers = ["UsuarioExistente1", "UsuarioExistente2"];
    if (existingUsers.includes(username)) {
        alert("El nombre de usuario ya existe. Por favor, elija otro.");
        return false;
    }
    return true;
}


function showSection(sectionId) { // Pagina Principal 
    // Actualizar estado activo de los botones
    document.querySelectorAll('.nav-button').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelector(`[onclick="showSection('${sectionId}')"]`).classList.add('active');
    
    // Resto del código original...
}

// Modifica la función showSearchResults
function showSearchResults(users) {
    const resultsContainer = document.getElementById('searchResults');
    resultsContainer.innerHTML = users.map(user => `
        <div class="user-result" onclick="showUserDetails(${user.id || user.ID_USUARIO})">
            ${user.nombre || user.Nombre} ${user.apellido || user.Apellido} (${user.username || user.Nombre_Usuario})
        </div>
    `).join('');
}

// Asegúrate de manejar errores en la petición
userSearch.addEventListener('input', debounce(function(e) {
    if(e.target.value.length > 2) {
        axios.get(`search_users.php?query=${e.target.value}`)
            .then(response => {
                showSearchResults(response.data);
            })
            .catch(error => {
                console.error('Error buscando usuarios:', error);
            });
    }
}, 300));

async function showUserDetails(userId) {
    try {
        const response = await axios.get(`get_user.php?id=${userId}`);
        const user = response.data;
        
        let actividadesHTML = '';
        
        if(user.Actividades && user.Actividades.length > 0) {
            actividadesHTML = `
                <div class="mt-4">
                    <h6 class="border-bottom pb-2">Actividades Registradas</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Actividad</th>
                                    <th>Fecha Registro</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${user.Actividades.map(act => `
                                    <tr>
                                        <td>${act.NOMBRE_ACTIVIDAD}</td>
                                        <td>${act.FECHA_REGISTRO}</td>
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
                    <h6 class="border-bottom pb-2">Actividades Registradas</h6>
                    <div class="alert alert-info">El usuario no está registrado en ninguna actividad</div>
                </div>
            `;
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
                    <div class="mt-2">
                        <span class="badge bg-info">Rol: ${user.ROL}</span>
                        <span class="badge bg-warning">Usuario: ${user.Nombre_Usuario}</span>
                    </div>
                    ${actividadesHTML}
                </div>
            </div>
        `;
    } catch (error) {
        console.error('Error cargando detalles:', error);
        document.getElementById('userDetails').innerHTML = `
            <div class="alert alert-danger">Error al cargar los detalles del usuario</div>
        `;
    }
}



