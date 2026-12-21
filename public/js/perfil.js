// perfil.js: muestra el currículum completo de un integrante.
// El id viene en la dirección: perfil.html?id=1

async function cargarPerfil() {
    const contenedor = document.getElementById('perfil');

    // Leer el parámetro "id" de la URL
    const parametros = new URLSearchParams(window.location.search);
    const id = parametros.get('id');

    try {
        // GET /api/perfiles/{id} (ruta pública)
        const p = await llamarApi('/perfiles/' + id);

        // Formación: un elemento por cada línea del texto
        const formacion = (p.formacion || '').split('\n').filter(linea => linea.trim() !== '');

        contenedor.innerHTML = `
            <section class="cabecera-perfil">
                <img src="${escapar(p.foto || 'img/sin-foto.svg')}" alt="Foto de ${escapar(p.nombre_completo)}">
                <div>
                    <h1>${escapar(p.nombre_completo)}</h1>
                    <p class="titulo">${escapar(p.titulo)}</p>
                    <p>${escapar(p.descripcion)}</p>
                    <p class="contacto">${escapar(p.email_contacto)} ${p.telefono ? '· ' + escapar(p.telefono) : ''}</p>
                </div>
            </section>

            <div class="grilla-cv">
                <section class="bloque">
                    <h2>Formación académica</h2>
                    ${lista(formacion, texto => escapar(texto))}
                </section>

                <section class="bloque">
                    <h2>Habilidades técnicas</h2>
                    <div class="etiquetas">
                        ${p.habilidades.map(h => `<span class="etiqueta">${escapar(h.nombre)} <small>${escapar(h.nivel)}</small></span>`).join('') || '<p class="vacio">Sin registros</p>'}
                    </div>
                </section>

                <section class="bloque">
                    <h2>Cursos aprobados</h2>
                    ${lista(p.cursos, c => `<strong>${escapar(c.nombre)}</strong><br><small>${escapar(c.institucion)} ${escapar(c.anio)}</small>`)}
                </section>

                <section class="bloque">
                    <h2>Experiencia laboral</h2>
                    ${lista(p.experiencias, e => `<strong>${escapar(e.cargo)}</strong> en ${escapar(e.empresa)}<br><small>${escapar(e.periodo)}</small><p>${escapar(e.descripcion)}</p>`)}
                </section>

                <section class="bloque ancho">
                    <h2>Proyectos desarrollados</h2>
                    ${lista(p.proyectos, pr => `
                        <strong>${escapar(pr.nombre)}</strong>
                        <p>${escapar(pr.descripcion)}</p>
                        <small>${escapar(pr.tecnologias)}</small>
                        ${pr.url ? `<br><a href="${escapar(pr.url)}" target="_blank">Ver proyecto</a>` : ''}`)}
                </section>
            </div>
        `;
        document.title = p.nombre_completo + ' | CV Digital';
    } catch (error) {
        contenedor.innerHTML = '<p class="mensaje error">No se encontró el perfil solicitado.</p>';
    }
}

// Crea una lista <ul> a partir de un arreglo. "formato" decide cómo se ve cada elemento.
function lista(elementos, formato) {
    if (!elementos || elementos.length === 0) {
        return '<p class="vacio">Sin registros</p>';
    }
    return '<ul class="lista">' + elementos.map(el => '<li>' + formato(el) + '</li>').join('') + '</ul>';
}

cargarPerfil();
