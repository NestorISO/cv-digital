# CV Digital – Plataforma Web de Currículum Vitae Centralizado

Proyecto Final de Programación Web (Bachiller, 2026).

## 1. Descripción general

Es una plataforma web que reúne los currículums de los tres integrantes del equipo.

- **Página de inicio:** presenta al equipo con una tarjeta por integrante.
- **Perfil individual:** muestra el currículum de cada integrante, con su formación, cursos, habilidades, experiencia y proyectos.
- **Login:** cada integrante entra con su propia cuenta.
- **Panel de administración:** desde aquí cada integrante crea, edita y elimina **solo** la información de su propio currículum.

La aplicación usa una arquitectura **cliente-servidor**:

```
Navegador (HTML + CSS + JavaScript)
        │  fetch() + JSON + "Authorization: Bearer <token>"
        ▼
Laravel (API REST, patrón MVC, autenticación JWT)   ← contenedor "app"
        │  Eloquent (modelos)
        ▼
MySQL 8 (datos guardados en un volumen Docker)       ← contenedor "db"
```

## 2. Tecnologías utilizadas

| Capa | Tecnología |
|---|---|
| Front-End | HTML5, CSS3 y JavaScript puro (Fetch API, localStorage) |
| Back-End | PHP 8.3 y Laravel 13 con el patrón MVC |
| Autenticación | JWT con el paquete `php-open-source-saver/jwt-auth` |
| Base de datos | MySQL 8.0 |
| Servidor web | Apache, dentro de la imagen `php:8.3-apache` |
| Contenedores | Docker y Docker Compose |

## 3. Estructura del proyecto

```
cv-digital/
├── app/
│   ├── Http/Controllers/     ← Controladores (lógica): Auth, Perfil, Curso, Habilidad, Experiencia, Proyecto
│   └── Models/               ← Modelos (tablas): User, Perfil, Curso, Habilidad, Experiencia, Proyecto
├── bootstrap/app.php         ← registra las rutas web y api
├── config/
│   ├── auth.php              ← guard "api" con driver "jwt"
│   └── jwt.php               ← configuración de JWT (expiración, blacklist)
├── database/
│   ├── migrations/           ← estructura de las tablas
│   └── seeders/              ← los 3 usuarios iniciales y datos de prueba
├── routes/
│   ├── api.php               ← endpoints de la API REST
│   └── web.php               ← redirige "/" a index.html
├── public/                   ← FRONT-END
│   ├── index.html            ← página principal (equipo)
│   ├── perfil.html           ← currículum individual
│   ├── login.html            ← inicio de sesión
│   ├── admin.html            ← panel de administración
│   ├── css/estilos.css
│   ├── js/api.js             ← fetch, token, funciones comunes
│   ├── js/inicio.js, perfil.js, login.js, admin.js
│   └── img/                  ← fotografías
├── docker/
│   ├── apache.conf           ← configuración de Apache
│   └── entrypoint.sh         ← script de arranque (migraciones y seeders)
├── Dockerfile
├── docker-compose.yml
└── .env.example
```

## 4. Base de datos seleccionada

Usamos **MySQL 8.0**, que corre en su propio contenedor (`db`). Lo elegimos por estas razones:

- Es una base de datos relacional muy usada y Laravel la soporta de forma nativa.
- Funciona como un servicio separado de la aplicación, igual que en un entorno real.
- Sus datos se guardan en el volumen `datos_mysql`, por lo que **no se pierden** al reiniciar o recrear los contenedores.

Modelo relacional:

```
users (1) ──── (1) perfiles (1) ──┬── (N) cursos
                                  ├── (N) habilidades
                                  ├── (N) experiencias
                                  └── (N) proyectos
```

## 5. Cómo construir y ejecutar con Docker

Solo necesitas **Docker Desktop**. No hace falta instalar PHP, Composer ni Laravel.

```bash
# 1. Clonar el repositorio
git clone https://github.com/NestorISO/cv-digital.git
cd cv-digital

# 2. Construir las imágenes y levantar los contenedores
docker compose up -d --build

# 3. Ver el progreso (esperar el mensaje "apache2 -D FOREGROUND")
docker compose logs -f app
```

Luego abre **http://localhost:8000** en el navegador.

Cuando el contenedor arranca, hace esto automáticamente (ver `docker/entrypoint.sh`):

1. Crea el archivo `.env` a partir de `.env.example`.
2. Genera `APP_KEY` y `JWT_SECRET`.
3. Ejecuta las migraciones (espera a que MySQL esté listo).
4. Ejecuta el seeder. Si los usuarios ya existen, no los duplica.

Comandos útiles:

```bash
docker compose ps                 # ver los contenedores
docker compose restart            # reiniciar (los datos se mantienen)
docker compose down               # detener y eliminar contenedores (los datos se mantienen)
docker compose down -v            # ¡borra también el volumen y los datos!
docker compose exec app php artisan route:list --path=api   # ver los endpoints
```

## 6. Credenciales de los usuarios de prueba

| Integrante | Correo | Contraseña |
|---|---|---|
| Néstor Aliaga | nestor.aliaga@alumnos.upla.cl | Nes2026! |
| Camila Rojas | camila@alumnos.upla.cl | Camila2026! |
| Diego Fuentes | diego@alumnos.upla.cl | Diego2026! |

Son cuentas de prueba creadas por `database/seeders/DatabaseSeeder.php`. Las contraseñas se guardan cifradas con bcrypt.

## 7. Endpoints principales de la API REST

Todas las rutas comienzan con `/api`. 🔒 = requiere token JWT.

| Método | Endpoint | Descripción |
|---|---|---|
| POST | /api/login | Autenticar y obtener el token JWT |
| POST | /api/logout 🔒 | Cerrar sesión e invalidar el token |
| GET | /api/me 🔒 | Datos del usuario conectado y su perfil completo |
| GET | /api/perfiles | Lista de perfiles públicos |
| GET | /api/perfiles/{id} | Un perfil con su currículum completo |
| PUT | /api/perfiles/{id} 🔒 | Actualizar el perfil propio |
| GET | /api/cursos | Listar cursos (filtro opcional `?perfil_id=1`) |
| GET | /api/cursos/{id} | Ver un curso |
| POST | /api/cursos 🔒 | Crear un curso en el perfil propio |
| PUT | /api/cursos/{id} 🔒 | Actualizar un curso propio |
| DELETE | /api/cursos/{id} 🔒 | Eliminar un curso propio |

Las mismas 5 rutas existen para `/api/habilidades`, `/api/experiencias` y `/api/proyectos`.

Respuestas de error:

- `401`: sin token, o con un token inválido o expirado.
- `403`: el recurso pertenece a otro integrante.
- `404`: el registro no existe.
- `422`: los datos no pasaron la validación.

## 8. Cómo probar la autenticación JWT

Puedes usar **Thunder Client** (extensión de VS Code), **Postman** o `curl` desde Git Bash.

```bash
# 1. Login -> copiar el "token" de la respuesta
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"email":"nestor.aliaga@alumnos.upla.cl","password":"Nes2026!"}'

# 2. Ruta protegida SIN token -> 401
curl -H "Accept: application/json" http://localhost:8000/api/me

# 3. Ruta protegida CON token -> 200
curl -H "Accept: application/json" -H "Authorization: Bearer TOKEN" http://localhost:8000/api/me

# 4. Crear un curso propio -> 201
curl -X POST http://localhost:8000/api/cursos \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -H "Authorization: Bearer TOKEN" \
  -d '{"nombre":"Curso de Docker","institucion":"Online","anio":2026}'

# 5. Intentar modificar un curso de OTRO integrante -> 403
#    (los cursos de Camila tienen otro perfil_id; ver GET /api/cursos?perfil_id=2)
curl -X PUT http://localhost:8000/api/cursos/ID_DE_CAMILA \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -H "Authorization: Bearer TOKEN" -d '{"nombre":"Hackeado"}'

# 6. Logout -> el token queda en la lista negra
curl -X POST -H "Accept: application/json" -H "Authorization: Bearer TOKEN" http://localhost:8000/api/logout

# 7. Usar el mismo token otra vez -> 401
curl -H "Accept: application/json" -H "Authorization: Bearer TOKEN" http://localhost:8000/api/me
```

El token dura **60 minutos** (`JWT_TTL=60`). Pasado ese tiempo, la API responde `401`.

## 9. Uso de herramientas de Inteligencia Artificial

En este proyecto usé **Claude (Anthropic)** como apoyo para:

- Planificar la arquitectura y el modelo de datos.
- Generar una primera versión de los modelos, controladores, rutas, migraciones y seeders.
- Generar el HTML, el CSS y el JavaScript del Front-End.
- Escribir la configuración de Docker (Dockerfile, docker-compose y entrypoint).
- Redactar esta documentación.

Revisé, probé y estudié todo el código generado, y puedo explicar cómo funciona cada parte.
