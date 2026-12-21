// inicio.js: muestra las tarjetas de los integrantes en la página principal.

async function cargarIntegrantes() {
    const contenedor = document.getElementById('tarjetas');

    try {
        // GET /api/perfiles (ruta pública)
        const perfiles = await llamarApi('/perfiles');

        let html = '';
        for (const perfil of perfiles) {
            html += `
                <article class="tarjeta">
                    <img src="${escapar(perfil.foto || 'img/sin-foto.svg')}" alt="Foto de ${escapar(perfil.nombre_completo)}">
                    <h3>${escapar(perfil.nombre_completo)}</h3>
                    <p class="titulo">${escapar(perfil.titulo)}</p>
                    <p>${escapar(perfil.descripcion)}</p>
                    <a class="boton" href="perfil.html?id=${perfil.id}">Ver currículum</a>
                </article>
            `;
        }
        contenedor.innerHTML = html;
    } catch (error) {
        contenedor.innerHTML = '<p class="mensaje error">No se pudieron cargar los integrantes.</p>';
    }
}

cargarIntegrantes();
