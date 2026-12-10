# TechLeads · CRM de leads en PHP

Mini CRM para gestionar las solicitudes de presupuesto (*leads*) que llegan desde un formulario web público. Proyecto de **Desarrollo Web en Entorno Servidor (DWES)**, unidad 4, del CFGS de Desarrollo de Aplicaciones Web.

> La interfaz está en valenciano/catalán, como en el resto del módulo.

## Capturas

| Formulario público | Login |
|---|---|
| ![Formulario público](docs/formulari.png) | ![Login](docs/login.png) |

| Listado de leads | Detalle con notas |
|---|---|
| ![Listado de leads](docs/leads.png) | ![Detalle con notas](docs/lead.png) |

## Funcionalidades

**Parte pública**
- Formulario de solicitud con validación en el servidor y recuperación de los datos si hay errores.
- Subida opcional de un documento (PDF, JPG o PNG, máximo 2 MB). El tipo se comprueba leyendo el archivo, no fiándose de su extensión.

**Panel interno** (`/dashboard`)
- Login con contraseñas cifradas (`password_hash` / `password_verify`) y opción para recordar el usuario.
- Listado de leads con estadísticas, filtro por estado y filtro de archivados / no archivados / todos.
- Acciones: avanzar estado (nou → contactat → tancat), archivar y desarchivar, eliminar y, solo para el administrador, marcar como importante.
- Detalle y edición de cada lead, con la opción de sustituir el documento.
- Notas de seguimiento por lead. Solo puede borrar una nota su autor o el administrador.

## Tecnologías

- **PHP 8.5** con Apache, PDO y consultas preparadas
- **MySQL 8.4** y **phpMyAdmin**
- **Docker Compose**
- **Composer**, para el autoload PSR-4
- **Tailwind CSS** por CDN
- **Xdebug**, para depurar desde VS Code

## Estructura

```
config/          bootstrap.php (autoload, sesión, DAOs) y database.php
databases/       base-de-dades.sql (tablas y datos de prueba)
public/          raíz web: formulario público y processar_lead.php
  dashboard/     panel: login, leads, lead, editar, notas
  pujades/       documentos subidos (ignorados por git)
src/
  DAO/           IDbAccess + LeadDAO, UsuariDAO, NotaDAO
  Model/         Lead, Usuari, Nota
  Database/      DBConnection (PDO, se crea una sola vez)
  helpers.php    e(), validaciones, subida de archivos…
vistes/          head, cabeceras y pies comunes
```

Sigue el **patrón DAO**: las páginas no escriben SQL, sino que piden objetos (`Lead`, `Nota`…) a su DAO.

## Cómo arrancarlo

Requisitos: Docker Desktop (o Docker Engine con Compose).

1. Crea el archivo de configuración con las contraseñas y cámbialas si quieres:
   ```bash
   cp .env.example .env
   ```
2. Levanta los contenedores:
   ```bash
   docker compose up -d
   ```
   La primera vez, MySQL importa solo `databases/base-de-dades.sql`.
3. Instala las dependencias de Composer, que generan `vendor/`:
   ```bash
   docker compose exec web composer install
   ```
4. Abre:
   - Formulario público: <http://localhost:8080>
   - Panel: <http://localhost:8080/dashboard/login.php>
   - phpMyAdmin: <http://localhost:8081>

Para volver a cargar la base de datos desde cero (**borra todos los datos**):

```bash
docker compose down -v
```

```bash
docker compose up -d
```

## Usuarios de prueba

| Usuario | Contraseña | Rol |
|---|---|---|
| `ana` | `Comercial2026!` | comercial |
| `marc` | `Admin2026!` | administrador |

Son usuarios de demostración que solo existen en la base de datos local.

## Seguridad aplicada

- Consultas preparadas con PDO en todos los DAO.
- Toda la salida pasa por `e()`, que usa `htmlspecialchars` con `ENT_QUOTES`.
- Los filtros de la URL solo aceptan valores conocidos (lista blanca).
- `session_regenerate_id()` al iniciar sesión.
- La cookie "Recorda'm" solo rellena el nombre de usuario y nunca inicia sesión por sí sola.
- Las credenciales están en `.env`, que no se sube al repositorio.

## Autor

Josu · 2º DAW
