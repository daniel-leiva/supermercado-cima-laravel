# Supermercado CIMA Laravel

Aplicación web desarrollada con Laravel para la gestión de categorías, productos y consulta de bitácora de inventario del supermercado CIMA, con autenticación de usuarios.

## Vista previa

| Panel principal y listado de productos | Edición y detalle de producto | Vista previa de plantilla |
| :---: | :---: | :---: |
| ![Panel principal y listado de productos](docs/screenshots/Diapositiva28.JPG) | ![Edición y detalle de producto](docs/screenshots/Diapositiva29.JPG) | ![Vista previa de plantilla](docs/screenshots/Diapositiva30.JPG) |

## Características principales

- Autenticación de usuarios mediante Laravel UI (inicio de sesión, registro y restablecimiento de contraseña) con middleware `auth` en las rutas del sistema.
- Panel de bienvenida (`/home`) con presentación institucional y tarjetas de productos destacados.
- Gestión CRUD de **Categorías** (nombre y descripción).
- Gestión CRUD de **Productos** (nombre, descripción, cantidad, marca, precio, descuento y asociación a categoría mediante selector).
- Módulo de **Bitácora de Productos** en modo consulta (listado paginado y vista de detalle, con creación, edición y eliminación deshabilitadas en controlador y vistas).
- Paginación de registros, validación de formularios en servidor y protección CSRF.

## Tecnologías utilizadas

- **Backend:** PHP (`^8.0.2`), Laravel (`^9.19`), Laravel UI (`^4.1`), Laravel Sanctum (`^3.0`)
- **Frontend:** Blade, Bootstrap 5 (`^5.2.1`), Sass, Vite (`^3.0.0`), Axios
- **Base de datos:** MySQL (migraciones Eloquent con InnoDB y llaves foráneas)
- **Generación de código:** Ibex CRUD Generator (`ibex/crud-generator`)

## Contexto y estado del proyecto

Proyecto académico orientado a la implementación de un sistema de inventario con autenticación, relaciones entre tablas y vistas Blade en Laravel.

Limitaciones comprobadas en el repositorio actual:
- El módulo de bitácora (`BitacoraProductoController`) únicamente implementa lectura (`index` y `show`); el registro automático en `bitacora_productos` no está definido dentro del código PHP/migraciones del repositorio.
- La portada mostrada en la captura de plantilla (`Diapositiva30.JPG`) corresponde a una presentación previa y la ruta raíz (`/`) utiliza la vista base de Laravel con enlaces en español.
- Los métodos `down()` de las migraciones personalizadas están vacíos y el proyecto no incluye seeders con datos iniciales ni pruebas automatizadas personalizadas más allá de las plantillas base.

## Autor y colaboradores

- **Daniel Alejandro Arita Leiva** — Desarrollo del proyecto (único contribuyente registrado en el historial Git).
