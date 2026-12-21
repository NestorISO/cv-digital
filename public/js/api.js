// =====================================================================
// api.js: funciones compartidas por todas las páginas.
// Aquí está la comunicación con la API REST (Fetch) y el manejo del token.
// =====================================================================

// Dirección base de la API. Como el Front-End y Laravel están en el mismo
// servidor, basta con "/api".
const API_URL = '/api';

// ---------- Manejo del token JWT en localStorage ----------

function guardarToken(token) {
    localStorage.setItem('token', token);
}

function obtenerToken() {
    return localStorage.getItem('token');
}

function borrarToken() {
    localStorage.removeItem('token');
}

function estaConectado() {
    return obtenerToken() !== null;
}

// ---------- Función principal para llamar a la API ----------
// ruta:   por ejemplo '/perfiles' o '/cursos/3'
// metodo: 'GET', 'POST', 'PUT' o 'DELETE'
// datos:  objeto que se envía como JSON (solo en POST y PUT)
async function llamarApi(ruta, metodo = 'GET', datos = null) {
    const opciones = {
        method: metodo,
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    };

    // Si hay token guardado, se envía en la cabecera Authorization: Bearer
    const token = obtenerToken();
    if (token) {
        opciones.headers['Authorization'] = 'Bearer ' + token;
    }

    // Convertimos el objeto de JavaScript a texto JSON
    if (datos) {
        opciones.body = JSON.stringify(datos);
    }

    const respuesta = await fetch(API_URL + ruta, opciones);

    // Leemos la respuesta como JSON (si viene vacía, usamos un objeto vacío)
    let json = {};
    try {
        json = await respuesta.json();
    } catch (e) {
        json = {};
    }

    // Si el servidor respondió con error (400, 401, 403, 404, 422, 500...)
    if (!respuesta.ok) {
        const error = new Error(json.mensaje || json.message || 'Ocurrió un error');
        error.status = respuesta.status;
        throw error;
    }

    return json;
}

// ---------- Utilidades ----------

// Evita que un texto con etiquetas HTML se ejecute al mostrarlo en la página.
function escapar(texto) {
    if (texto === null || texto === undefined) return '';
    return String(texto)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

// Muestra u oculta los enlaces del menú según si hay sesión iniciada.
function actualizarMenu() {
    const linkLogin = document.getElementById('link-login');
    const linkPanel = document.getElementById('link-panel');
    const linkSalir = document.getElementById('link-salir');
    if (!linkLogin) return;

    if (estaConectado()) {
        linkLogin.classList.add('oculto');
        linkPanel.classList.remove('oculto');
        linkSalir.classList.remove('oculto');
    } else {
        linkLogin.classList.remove('oculto');
        linkPanel.classList.add('oculto');
        linkSalir.classList.add('oculto');
    }

    linkSalir.onclick = function (evento) {
        evento.preventDefault();
        cerrarSesion();
    };
}

// Cierra la sesión: avisa al Back-End (invalida el token) y lo borra del navegador.
async function cerrarSesion() {
    try {
        await llamarApi('/logout', 'POST');
    } catch (error) {
        // Si el token ya había expirado, igual seguimos y lo borramos.
    }
    borrarToken();
    window.location.href = 'index.html';
}

// Se ejecuta en todas las páginas al cargar.
actualizarMenu();
