# Tech Solutions - Gestión de Proyectos

Sistema web para la gestión de proyectos de la empresa Tech Solutions, desarrollado como evaluación de la unidad 1 de Desarrollo de Software Web I. Permite listar, crear, ver, editar y eliminar proyectos, además de mostrar el valor simulado de la UF del día mediante un componente reutilizable.

## Integrantes (Grupo: The Last Merge)

- Mixiu Pérez
- Andrea Carreño
- Sofía Benavente

## Tecnologías utilizadas

- PHP 8
- Laravel 11
- Blade (motor de plantillas)
- Bootstrap 5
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

3. Levantar el servidor de desarrollo:
   ```bash
   php artisan serve
   ```

4. Abrir en el navegador:
   ```
   http://127.0.0.1:8000/proyectos
   ```

## Rutas principales

| Acción | Ruta |
|---|---|
| Listar proyectos | `GET /proyectos` |
| Crear proyecto | `GET/POST /proyectos/crear` |
| Ver proyecto | `GET /proyectos/{id}` |
| Editar proyecto | `GET/POST /proyectos/{id}/editar` |
| Eliminar proyecto | `GET/POST /proyectos/{id}/eliminar` |