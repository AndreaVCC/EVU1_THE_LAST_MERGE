# Tech Solutions - Gestión de Proyectos

Sistema web para la gestión de proyectos de la empresa Tech Solutions, desarrollado para Desarrollo de Software Web I.

- **Unidad 1:** listar, crear, ver, editar y eliminar proyectos, además de mostrar el valor simulado de la UF del día mediante un componente reutilizable.
- **Unidad 2:** registro e inicio de sesión de usuarios (con cifrado de la clave), acceso a `/proyectos` protegido mediante middleware, y persistencia real en base de datos MySQL a través de Eloquent ORM. Además, validaciones en el CRUD de proyectos y autorización por propietario (solo quien creó un proyecto puede editarlo o eliminarlo).
- **Unidad 3:** API REST del CRUD de proyectos (`/api/proyectos`), que expone las mismas operaciones en formato JSON con los códigos de respuesta HTTP correspondientes (201, 200, 404, 204).

## Integrantes (Grupo: The Last Merge)

- Mixiu Pérez
- Andrea Carreño
- Sofía Benavente

## Tecnologías utilizadas

- PHP 8
- Laravel 11
- Blade (motor de plantillas)
- Bootstrap 5 + Bootstrap Icons
- MySQL (persistencia vía Eloquent ORM)
- SweetAlert2 (notificaciones y confirmaciones)

## Cómo levantar el proyecto

1. Clonar el repositorio:
   ```bash
   git clone https://github.com/AndreaVCC/EVU1_THE_LAST_MERGE.git
   cd EVU1_THE_LAST_MERGE
   ```

2. Instalar dependencias de PHP:
   ```bash
   composer install
   ```

3. Configurar el archivo `.env` (usar `.env.example` como base) con los datos de conexión a MySQL:
   ```
   DB_DATABASE=desarrollo_software_1
   DB_USERNAME=root
   DB_PASSWORD=desarrollo_software_1
   ```
   Crear la base de datos en MySQL si no existe:
   ```sql
   CREATE DATABASE IF NOT EXISTS desarrollo_software_1;
   ```

4. Ejecutar las migraciones (crea las tablas `usuarios`, `proyectos`, `sessions`, etc.):
   ```bash
   php artisan migrate
   ```

5. Levantar el servidor de desarrollo:
   ```bash
   php artisan serve
   ```

6. Abrir en el navegador:
   ```
   http://127.0.0.1:8000/registro
   ```
   Regístrate para crear tu primer usuario y luego inicia sesión para acceder al listado de proyectos.

## Rutas principales

| Acción | Ruta | Acceso |
|---|---|---|
| Registro de usuario | `GET/POST /registro` | Público |
| Inicio de sesión | `GET/POST /login` | Público |
| Cerrar sesión | `POST /logout` | Autenticado |
| Listar proyectos | `GET /proyectos` | Autenticado |
| Crear proyecto | `GET/POST /proyectos/crear` | Autenticado |
| Ver proyecto | `GET /proyectos/{id}` | Autenticado |
| Editar proyecto | `GET/POST /proyectos/{id}/editar` | Autenticado |
| Eliminar proyecto | `GET/POST /proyectos/{id}/eliminar` | Autenticado |

Las rutas de `/proyectos` están protegidas por el middleware `usuario.autenticado`, que redirige a `/login` si no hay sesión activa.

## API REST de Proyectos (Unidad 3)

Además del CRUD web, el proyecto expone una API REST bajo el prefijo `/api/proyectos` (`routes/api.php`, controlador `App\Http\Controllers\Api\ProyectoApiController`). Responde en JSON, sin sesión ni vistas, con los siguientes endpoints:

| Método | Ruta | Descripción | Código de éxito | Código si no existe |
|---|---|---|---|---|
| GET | `/api/proyectos` | Lista todos los proyectos (`[]` si no hay registros) | 200 | — |
| POST | `/api/proyectos` | Crea un proyecto (todos los campos son requeridos) | 201 | — |
| GET | `/api/proyectos/{id}` | Busca un proyecto por ID | 200 | 404 |
| PUT / PATCH | `/api/proyectos/{id}` | Actualiza un proyecto por ID (devuelve todos los campos actualizados) | 201 | 404 |
| DELETE | `/api/proyectos/{id}` | Elimina un proyecto por ID (respuesta vacía) | 204 | 404 |

Campos esperados en el body (JSON) para crear/actualizar: `nombre`, `fecha_inicio` (formato `YYYY-MM-DD`), `estado`, `responsable`, `monto`. Si algún campo requerido falta o está vacío, la API responde `422` con el detalle del error de validación.

## Modelos

- **Usuario**: `id`, `nombre`, `correo` (único), `clave` (cifrada con `Hash::make`).
- **Proyecto**: `id`, `nombre`, `fecha_inicio`, `estado`, `responsable`, `monto`, `created_by` (referencia al usuario que lo creó).

## Vistas
![alt text](image.png)

![alt text](image-1.png)