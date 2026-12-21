// admin.js: panel donde el usuario conectado administra SU currículum (CRUD).

// 1. Proteger la página: sin token no se puede entrar al panel.
if (!estaConectado()) {
    window.location.href = 'login.html';
}

// Datos del usuario conectado (se llenan con GET /api/me)
let perfil = null;

// 2. Configuración de las 4 secciones del CRUD.
//    Cada sección indica: el recurso de la API, su título y los campos del formulario.
//    Así, el mismo código sirve para cursos, habilidades, experiencias y proyectos.
const SECCIONES = [
    {
        recurso: 'cursos',
        titulo: 'Cursos aprobados',
        campos: [
            { nombre: 'nombre', etiqueta: 'Nombre del curso', requerido: true },
            { nombre: 'institucion', etiqueta: 'Institución' },
            { nombre: 'anio', etiqueta: 'Año', tipo: 'number' }
        ],
        resumen: c => `<strong>${escapar(c.nombre)}</strong> · ${escapar(c.institucion)} ${escapar(c.anio)}`
    },
    {
        recurso: 'habilidades',
        titulo: 'Habilidades técnicas',
        campos: [
            { nombre: 'nombre', etiqueta: 'Habilidad', requerido: true },
            { nombre: 'nivel', etiqueta: 'Nivel', opciones: ['Básico', 'Intermedio', 'Avanzado'] }
        ],
        resumen: h => `<strong>${escapar(h.nombre)}</strong> · ${escapar(h.nivel)}`
    },
    {
        recurso: 'experiencias',
        titulo: 'Experiencia laboral',
        campos: [
            { nombre: 'cargo', etiqueta: 'Cargo', requerido: true },
            { nombre: 'empresa', etiqueta: 'Empresa', requerido: true },
            { nombre: 'periodo', etiqueta: 'Periodo (ej: 2024 - 2025)' },
            { nombre: 'descripcion', etiqueta: 'Descripción', tipo: 'textarea' }
        ],
        resumen: e => `<strong>${escapar(e.cargo)}</strong> en ${escapar(e.empresa)} · ${escapar(e.periodo)}`
    },
    {
        recurso: 'proyectos',
        titulo: 'Proyectos desarrollados',
        campos: [
            { nombre: 'nombre', etiqueta: 'Nombre del proyecto', requerido: true },
            { nombre: 'tecnologias', etiqueta: 'Tecnologías' },
            { nombre: 'url', etiqueta: 'URL (https://...)', tipo: 'url' },
            { nombre: 'descripcion', etiqueta: 'Descripción', tipo: 'textarea' }
        ],
        resumen: p => `<strong>${escapar(p.nombre)}</strong> · ${escapar(p.tecnologias)}`
    }
];

// 3. Cargar los datos del usuario conectado: GET /api/me
async function cargarPanel() {
    try {
        const usuario = await llamarApi('/me');
        perfil = usuario.perfil;

        document.getElementById('saludo').textContent = 'Hola, ' + usuario.name;
        document.getElementById('ver-mi-perfil').href = 'perfil.html?id=' + perfil.id;

        llenarFormularioPerfil();
        dibujarSecciones();
    } catch (error) {
        // 401 = token inválido o expirado -> volver a iniciar sesión
        if (error.status === 401) {
            borrarToken();
            window.location.href = 'login.html';
        } else {
            mostrarMensaje(error.message, true);
        }
    }
}

// ---------- Datos principales del perfil (PUT /api/perfiles/{id}) ----------

function llenarFormularioPerfil() {
    const form = document.getElementById('form-perfil');
    const campos = ['nombre_completo', 'titulo', 'foto', 'email_contacto', 'telefono', 'descripcion', 'formacion'];
    for (const campo of campos) {
        form.elements[campo].value = perfil[campo] || '';
    }
}

document.getElementById('form-perfil').addEventListener('submit', async function (evento) {
    evento.preventDefault();
    const datos = leerFormulario(this);

    try {
        await llamarApi('/perfiles/' + perfil.id, 'PUT', datos);
        mostrarMensaje('Perfil actualizado correctamente');
        cargarPanel();
    } catch (error) {
        mostrarMensaje(error.message, true);
    }
});

// ---------- Secciones CRUD ----------

// Dibuja las 4 secciones (lista de registros + formulario).
function dibujarSecciones() {
    let html = '';

    for (const seccion of SECCIONES) {
        const registros = perfil[seccion.recurso]; // ej: perfil.cursos

        // Lista de registros con botones Editar y Eliminar
        let filas = '';
        for (const registro of registros) {
            filas += `
                <li>
                    <span>${seccion.resumen(registro)}</span>
                    <span class="acciones">
                        <button class="boton chico" onclick="editar('${seccion.recurso}', ${registro.id})">Editar</button>
                        <button class="boton chico peligro" onclick="eliminar('${seccion.recurso}', ${registro.id})">Eliminar</button>
                    </span>
                </li>`;
        }
        if (registros.length === 0) {
            filas = '<li class="vacio">Sin registros todavía</li>';
        }

        html += `
            <section class="tarjeta-panel">
                <h2>${seccion.titulo}</h2>
                <ul class="lista-admin">${filas}</ul>

                <form id="form-${seccion.recurso}" class="formulario" onsubmit="guardar(event, '${seccion.recurso}')">
                    ${seccion.campos.map(crearCampo).join('')}
                    <div class="botones ancho">
                        <button type="submit" class="boton">Agregar</button>
                        <button type="button" class="boton secundario oculto" onclick="cancelarEdicion('${seccion.recurso}')">Cancelar</button>
                    </div>
                </form>
            </section>`;
    }

    document.getElementById('secciones').innerHTML = html;
}

// Crea el HTML de un campo del formulario (input, textarea o select).
function crearCampo(campo) {
    const requerido = campo.requerido ? 'required' : '';
    let control;

    if (campo.opciones) {
        control = `<select name="${campo.nombre}">
            ${campo.opciones.map(op => `<option value="${op}">${op}</option>`).join('')}
        </select>`;
    } else if (campo.tipo === 'textarea') {
        control = `<textarea name="${campo.nombre}" rows="2" ${requerido}></textarea>`;
    } else {
        control = `<input name="${campo.nombre}" type="${campo.tipo || 'text'}" ${requerido}>`;
    }

    const clase = campo.tipo === 'textarea' ? 'ancho' : '';
    return `<label class="${clase}">${campo.etiqueta} ${control}</label>`;
}

// CREAR (POST) o ACTUALIZAR (PUT), según si el formulario está en modo edición.
async function guardar(evento, recurso) {
    evento.preventDefault();
    const form = evento.target;
    const datos = leerFormulario(form);
    const idEditando = form.dataset.editando; // existe solo si estamos editando

    try {
        if (idEditando) {
            await llamarApi('/' + recurso + '/' + idEditando, 'PUT', datos);   // PUT /api/cursos/5
            mostrarMensaje('Registro actualizado');
        } else {
            await llamarApi('/' + recurso, 'POST', datos);                    // POST /api/cursos
            mostrarMensaje('Registro creado');
        }
        cargarPanel(); // volver a pedir los datos para ver los cambios
    } catch (error) {
        mostrarMensaje(error.message, true);
    }
}

// Pasa los datos de un registro al formulario para editarlo.
function editar(recurso, id) {
    const registro = perfil[recurso].find(r => r.id === id);
    const form = document.getElementById('form-' + recurso);

    for (const elemento of form.elements) {
        if (elemento.name) {
            elemento.value = registro[elemento.name] ?? '';
        }
    }

    form.dataset.editando = id;
    form.querySelector('button[type=submit]').textContent = 'Actualizar';
    form.querySelector('.secundario').classList.remove('oculto');
    form.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function cancelarEdicion(recurso) {
    const form = document.getElementById('form-' + recurso);
    form.reset();
    delete form.dataset.editando;
    form.querySelector('button[type=submit]').textContent = 'Agregar';
    form.querySelector('.secundario').classList.add('oculto');
}

// ELIMINAR (DELETE)
async function eliminar(recurso, id) {
    if (!confirm('¿Seguro que quieres eliminar este registro?')) return;

    try {
        await llamarApi('/' + recurso + '/' + id, 'DELETE');   // DELETE /api/cursos/5
        mostrarMensaje('Registro eliminado');
        cargarPanel();
    } catch (error) {
        mostrarMensaje(error.message, true);
    }
}

// ---------- Utilidades del panel ----------

// Convierte un formulario en un objeto { campo: valor }. Los campos vacíos se envían como null.
function leerFormulario(form) {
    const datos = {};
    for (const elemento of form.elements) {
        if (elemento.name) {
            datos[elemento.name] = elemento.value.trim() === '' ? null : elemento.value.trim();
        }
    }
    return datos;
}

function mostrarMensaje(texto, esError = false) {
    const mensaje = document.getElementById('mensaje-panel');
    mensaje.textContent = texto;
    mensaje.className = esError ? 'mensaje error' : 'mensaje exito';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

cargarPanel();
