# Documento técnico – CV Digital

**Proyecto Final de Programación Web · Néstor Aliaga · Diciembre 2026**

## 1. Arquitectura

CV Digital usa una arquitectura **cliente-servidor**, con el Front-End y el Back-End separados. Los dos se comunican mediante una **API REST** que intercambia datos en formato JSON.

- **Cliente (Front-End):** cuatro páginas en HTML5 y CSS3 con JavaScript puro: `index`, `perfil`, `login` y `admin`. Los datos se piden con `fetch()` y se dibujan en la página de forma dinámica.
- **Servidor (Back-End):** Laravel 13 aplicando el patrón **MVC**.
  - Los **Modelos** (Eloquent) representan las tablas.
  - Los **Controladores** contienen la lógica: validaciones, permisos y respuestas JSON.
  - Las **Rutas** (`routes/api.php`) definen los endpoints.
  - La "Vista" es la respuesta JSON que el Front-End convierte en HTML.
- **Infraestructura:** dos contenedores Docker. El contenedor `app` corre PHP 8.3 con Apache, Laravel y los archivos del Front-End. El contenedor `db` corre MySQL 8.0 con el volumen persistente `datos_mysql`.

## 2. Modelo de datos

| Tabla | Campos principales | Relación |
|---|---|---|
| users | id, name, email, password (hash bcrypt) | 1 a 1 con perfiles |
| perfiles | id, user_id (único), nombre_completo, titulo, descripcion, foto, formacion, email_contacto, telefono | pertenece a users; 1 a N con las cuatro tablas siguientes |
| cursos | id, perfil_id, nombre, institucion, anio | pertenece a perfiles |
| habilidades | id, perfil_id, nombre, nivel | pertenece a perfiles |
| experiencias | id, perfil_id, cargo, empresa, periodo, descripcion | pertenece a perfiles |
| proyectos | id, perfil_id, nombre, descripcion, tecnologias, url | pertenece a perfiles |

Las llaves foráneas usan `ON DELETE CASCADE`: si se elimina un perfil, se eliminan también todos sus registros. Las tablas se crean con **migraciones**, y los tres usuarios iniciales se cargan con un **seeder**.

## 3. Endpoints principales

- **Públicos:** `GET /api/perfiles`, `GET /api/perfiles/{id}`, y `GET` de cursos, habilidades, experiencias y proyectos. También `POST /api/login`.
- **Protegidos con JWT:**
  - Sesión y datos propios: `POST /api/logout`, `GET /api/me` y `PUT /api/perfiles/{id}`.
  - CRUD: `POST`, `PUT /{id}` y `DELETE /{id}` sobre `/api/cursos`, `/api/habilidades`, `/api/experiencias` y `/api/proyectos`.

## 4. Autenticación y seguridad

1. `POST /api/login` valida el correo y la contraseña. `auth('api')->attempt()` compara la contraseña con su hash y, si coincide, entrega un **token JWT** firmado con `JWT_SECRET` (algoritmo HS256). El token expira a los 60 minutos.
2. El Front-End guarda **solo el token** en `localStorage`, nunca la contraseña, y lo envía en cada petición protegida con la cabecera `Authorization: Bearer <token>`.
3. El middleware `auth:api` revisa el token antes de entrar al controlador. Si falta, es inválido o está expirado, responde `401`.
4. **Propiedad de los recursos:**
   - Al crear un registro, el controlador lo asocia siempre al perfil del usuario que viene en el token.
   - Al actualizar o eliminar, el controlador compara el `perfil_id` del registro con el perfil del usuario. Si no coinciden, responde `403`.
   - Esta validación ocurre en el Back-End, así que no depende de lo que muestre el Front-End.
5. **Logout:** `auth('api')->logout()` agrega el token a una *blacklist*, guardada en la tabla `cache`. Desde ese momento el token ya no sirve, aunque todavía no haya expirado.

## 5. Ejecución con Docker

```bash
docker compose up -d --build     # construye y levanta db + app
# abrir http://localhost:8000
```

Al iniciar, `docker/entrypoint.sh` hace lo siguiente:

1. Genera `APP_KEY` y `JWT_SECRET`.
2. Espera a que MySQL esté disponible.
3. Ejecuta las migraciones y el seeder. El seeder no duplica datos si los usuarios ya existen.

Como los datos están en el volumen `datos_mysql`, se mantienen después de `docker compose restart` o de `docker compose down` seguido de `up`.
