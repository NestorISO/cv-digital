// login.js: envía el correo y la contraseña a la API y guarda el token.

// Si ya hay sesión, vamos directo al panel.
if (estaConectado()) {
    window.location.href = 'admin.html';
}

const formulario = document.getElementById('form-login');
const mensaje = document.getElementById('mensaje-login');

formulario.addEventListener('submit', async function (evento) {
    evento.preventDefault(); // evita que la página se recargue

    const datos = {
        email: document.getElementById('email').value,
        password: document.getElementById('password').value
    };

    try {
        // POST /api/login -> devuelve { token, tipo, expira_en_segundos, usuario }
        const respuesta = await llamarApi('/login', 'POST', datos);

        // Guardamos SOLO el token (nunca la contraseña) en localStorage
        guardarToken(respuesta.token);

        window.location.href = 'admin.html';
    } catch (error) {
        mensaje.textContent = error.message;
        mensaje.className = 'mensaje error';
    }
});
