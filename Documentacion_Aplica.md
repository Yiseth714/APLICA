# Documentación del Sistema - APLICA (SGPS)

Bienvenido a la documentación oficial y técnica del sistema **APLICA** (Sistema de Gestión y Procesos de Seguimiento). Este documento está diseñado para que cualquier programador nuevo que se incorpore al proyecto pueda comprender la arquitectura, el flujo de negocio, la base de datos, las particularidades técnicas y cómo poner en marcha o extender la aplicación.

---

## Tabla de Contenidos

1. [Visión General del Proyecto](#-visión-general-del-proyecto)
2. [Stack Tecnológico y Requisitos](#-stack-tecnológico-y-requisitos)
3. [Estructura del Proyecto](#-estructura-del-proyecto)
4. [Módulos Principales del Sistema](#-módulos-principales-del-sistema)
5. [Modelo de Datos y Diferencia Crítica: `User` vs `Usuario`](#-modelo-de-datos-y-diferencia-crítica-user-vs-usuario)
6. [Flujos de Negocio Clave](#-flujos-de-negocio-clave)
7. [Particularidades y Lecciones Aprendidas (PostgreSQL / Supabase)](#-particularidades-y-lecciones-aprendidas-postgresql--supabase)
8. [Configuración y Puesta en Marcha Local](#-configuración-y-puesta-en-marcha-local)
9. [Despliegue en Producción: Vercel + Supabase](#-despliegue-en-producción-vercel--supabase)
10. [Despliegue Alternativo (Render / Docker)](#-despliegue-alternativo-render--docker)
11. [Buenas Prácticas para Nuevos Desarrolladores](#-buenas-prácticas-para-nuevos-desarrolladores)

---

## Visión General del Proyecto

**APLICA** es una plataforma web desarrollada en **Laravel** orientada a la gestión académica, administrativa y disciplinaria de una institución educativa/de formación técnica (orientado al modelo SENA). 

El sistema centraliza:
- Registro y control de **Asistencias** (incluye soporte para lectura de código QR).
- Gestión de **Fichas Académicas**, Programas de Formación y Grupos.
- Notificación y trazabilidad de **Novedades** (inasistencias, permisos, etc.).
- Gestión de **Comités Académicos y Disciplinarios** (citaciones, motivos, agenda, actas y resoluciones).
- **Planes de Mejoramiento** asignados tras decisiones de comités.
- **Seguimiento a Etapa Productiva (Prácticas)**: asignación de empresas, instructores de seguimiento, bitácoras y visitas presenciales/virtuales.
- **Gestión de Ambientes de Formación**: asignación de horarios, control de inventarios e incidencias en ambientes físicos.

---

## Stack Tecnológico y Requisitos

### Backend
- **PHP**: ^8.1 / PHP 8.3
- **Framework**: Laravel 10.x
- **Librerías principales**:
  - `barryvdh/laravel-dompdf`: Generación de actas, constancias y reportes PDF (deserciones, comités, prácticas).
  - `maatwebsite/excel` & `phpoffice/phpspreadsheet`: Importación de archivos institucionales de fichas y aprendices (formato `df14`).
  - `resend/resend-laravel`: Integración para envío transaccional de correos electrónicos.
  - `laravel/sanctum`: Autenticación API y tokens.
  - `laravel/ui`: Autenticación web clásica con Bootstrap.

### Frontend
- **Blade Template Engine**: Vistas estructuradas con Bootstrap 5, FontAwesome y scripts jQuery/Vanilla JS.
- **Vite**: Empaquetador de activos (`vite.config.js`).
- **Select2**: Búsqueda asíncrona de usuarios, fichas y comités vía AJAX.
- **HTML5-QRCode**: Para lectura de códigos QR de carné estudiantil / asistencia.

### Base de Datos & Infraestructura
- **Base de Datos**: PostgreSQL (alojada en la nube con Supabase) / Compatible con MySQL o MariaDB en entornos locales.
- **Plataforma de Despliegue en Producción**: **Vercel Serverless Functions** (utilizando el runtime `vercel-php`).
- **Arquitectura de Despliegue**: Serverless (sin servidor persistente) con redirección a través de `api/index.php`. Alternativamente, el repositorio conserva configuraciones previas para Docker/Render (`render.yaml`).

---

## Estructura del Proyecto

A continuación se destacan las carpetas y archivos más representativos para entender el proyecto:

```
aplica/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Controladores principales por cada módulo
│   │   │   ├── AsistenciaController.php      # Toma de asistencia y QR
│   │   │   ├── ComiteController.php          # Comités, votaciones, decisiones
│   │   │   ├── DesercioneController.php      # Proceso y PDF de deserción
│   │   │   ├── DetallePracticaController.php # Seguimiento de prácticas de aprendices
│   │   │   ├── FichaacademicaController.php  # Fichas e importación masiva DF14
│   │   │   ├── NovedadeController.php        # Registro y notificación de novedades
│   │   │   ├── PlanmejoramientoController.php# Asignación y seguimiento de compromisos
│   │   │   ├── UserController.php            # Cuentas de acceso al sistema (Login)
│   │   │   ├── UsuarioController.php         # Registro maestro de personas/aprendices/instructores
│   │   │   └── VisitaController.php          # Visitas a centros de prácticas
│   │   └── Middleware/           # Middlewares de Laravel
│   └── Models/                   # Modelos Eloquent correspondientes a las tablas
│       ├── RepositorySql.php     # Consultas SQL personalizadas y reportes complejos
│       ├── User.php              # Modelo de autenticación (auth)
│       └── Usuario.php           # Maestro de aprendices / instructores (cédula como PK)
├── database/
│   ├── migrations/               # Migraciones de esquema
│   ├── supabase_schema_and_data.sql # Dump maestro SQL PostgreSQL
│   └── seeders/                  # Datos iniciales
├── docs/                         # Documentación funcional formal (PDFs de diseño, análisis y usuario)
├── lectorqr/                     # Scripts y componentes frontend de lectura de códigos QR
├── public/                       # Punto de entrada público (index.php, css, js)
├── resources/
│   └── views/                    # Plantillas Blade divididas por entidad/módulo
├── routes/
│   ├── web.php                   # Rutas web, autenticación y endpoints auxiliares AJAX
│   └── api.php                   # Rutas de API REST
├── Dockerfile                    # Definición de contenedor para despliegue en Render
└── render.yaml                   # Orquestación de despliegue en Render
```

---

## Módulos Principales del Sistema

### 1. Control de Asistencias y Lector QR
- **Controlador**: `AsistenciaController.php`
- **Funcionalidad**: Permite a los instructores registrar la asistencia diaria de una ficha de manera manual o a través del lector de código QR (`/lectorqr`).
- **Estados de Asistencia**: Asistió, Falla Justificada, Falla Injustificada, Retardo, etc.
- **Acciones Rápidas AJAX**: Rutas como `updateAsistence` y `updateNote` permiten actualizar estados en tiempo real sin recargar la página.

### 2. Gestión de Fichas e Importación DF14
- **Controlador**: `FichaacademicaController.php`
- **Funcionalidad**: 
  - Gestión del ciclo de vida de la ficha académica (código de ficha, programa asociado, fechas de inicio y fin de etapa lectiva/práctica).
  - **Importación DF14**: Procesa archivos de hojas de cálculo oficiales para poblar automáticamente los aprendices vinculados a una ficha y sus datos demográficos básicos.

### 3. Registro y Alerta de Novedades
- **Controlador**: `NovedadeController.php`
- **Funcionalidad**: Registra incidencias académicas o de conducta de un aprendiz. 
- **Notificaciones**: Posee integración para enviar correos de notificación automática al correo institucional o personal del aprendiz registrado. Si el correo no es válido o es un placeholder (`'correo institucional'`), el sistema lo gestiona en bloque defensivo (`try/catch`) sin abortar la transacción.

### 4. Comités Académicos / Disciplinarios y Deserciones
- **Controladores**: `ComiteController.php`, `AgendaController.php`, `MotivocitacioneController.php`, `DesercioneController.php`
- **Funcionalidad**:
  - Citación de aprendices por acumulación de faltas o bajo rendimiento.
  - Creación de agendas, asignación de partes (coordinador, instructor vocero, aprendiz, testigos).
  - Calificación de la falta (Leve, Grave, Gravísima) y toma de decisión (Llamado de atención, Condicionamiento de matrícula, Cancelación de matrícula).
  - **Planes de Mejoramiento**: Si el comité determina que el aprendiz debe subsanar falencias, se genera una orden con actividades y fechas de entrega en `PlanmejoramientoController.php`.
  - **Generación de PDFs**: Creación de actas y resoluciones con el formato institucional mediante DomPDF.

### 5. Etapa Práctica (Seguimiento a Aprendices en Empresa)
- **Controladores**: `PracticaController.php`, `DetallePracticaController.php`, `VisitaController.php`
- **Funcionalidad**:
  - Control de contratos de aprendizaje, pasantías o proyectos productivos.
  - Asignación de instructores de seguimiento a cada aprendiz.
  - Registro de bitácoras y agendamiento de **visitas de seguimiento** (diagnóstica, intermedia y final).
  - Carga y visualización de documentos soporte y formatos de evaluación (`DocumentoController.php`).

### 6. Ambientes de Formación e Inventario
- **Controladores**: `AmbienteController.php`, `AsignacionAmbienteController.php`, `InventarioController.php`
- **Funcionalidad**:
  - Catálogo de aulas y laboratorios.
  - Control de horarios y préstamo de ambientes a instructores.
  - Novedades y daños de elementos/equipos dentro de cada ambiente.

---

## Modelo de Datos y Diferencia Crítica: `User` vs `Usuario`

Una de las particularidades más importantes que todo desarrollador debe dominar al trabajar en este proyecto es la coexistencia de dos modelos de personas:

| Aspecto | `App\Models\User` | `App\Models\Usuario` |
| :--- | :--- | :--- |
| **Tabla DB** | `users` | `usuarios` |
| **Clave Primaria** | `id` (entero auto-incremental / serial) | `id_usuario` (Cédula/Documento de identidad, **tipo string/varchar o bigint sin auto-incrementar**) |
| **Propósito** | Credenciales de login al sistema web (`email`, `password`, `remember_token`). | Información demográfica completa de aprendices, instructores y administrativos (nombre, apellido, teléfono, rol institucional). |
| **Relación** | `User.id_usuario` apunta al documento en `usuarios.id_usuario`. | Una persona (`Usuario`) puede tener o no una cuenta de acceso al software (`User`). |

> [!IMPORTANT]
> **Al consultar o asociar datos:**
> - En asistencias, fichas, comités y prácticas, las relaciones foráneas casi siempre apuntan a `id_usuario` de la tabla `usuarios` (la cédula del aprendiz o instructor).
> - Cuando crees filtros o consultas, asegúrate de saber si requieres la cuenta de login (`users`) o la ficha de la persona (`usuarios`).

---

## Flujos de Negocio Clave

```mermaid
flowchart TD
    A["Importación Ficha (DF14) o Creación Manual"] --> B["Registro de Usuarios (Aprendices)"]
    B --> C["Toma de Asistencia Diaria / QR"]
    C -->|Acumula Faltas Injustificadas| D["Registro de Novedad"]
    D -->|Persiste el Incumplimiento| E["Citación a Comité"]
    E --> F["Reunión de Comité (Agenda / Partes)"]
    F -->|Decisión: Oportunidad de Superación| G["Plan de Mejoramiento"]
    F -->|Decisión: Deserción / Cancelación| H["Generación Acta / PDF Deserción"]
    B -->|Aprobación Etapa Lectiva| I["Módulo de Prácticas"]
    I --> J["Asignación Instructor de Seguimiento"]
    J --> K["Visitas Presenciales / Virtuales"]
```

---

## Particularidades y Lecciones Aprendidas (PostgreSQL / Supabase)

El proyecto fue migrado para operar con **PostgreSQL en Supabase**. Esto introdujo comportamientos estrictos que difieren de MySQL:

1. **Campos Vacíos vs Tipos Integer (`SQLSTATE[22P02]`):**
   - En formularios con filtros GET (`?id_comite=&id_motivo=`), si el campo va vacío (`""`), PostgreSQL genera error si se envía directo a un campo `integer`.
   - **Solución implementada:** Las columnas que representan cédulas, modificadores o solicitantes se tipificaron en `VARCHAR(20)`. En los controladores, valida o limpia el parámetro antes de incluirlo en el `where`.
2. **Middleware `ConvertEmptyStringsToNull`:**
   - Si un campo en la vista envía `""` y la base de datos tiene una restricción `NOT NULL`, Laravel convertirá el valor en `NULL`, disparando un error 23502.
   - Todo selector o input debe tener validación `required` en el controlador antes de persistir (`$request->validate(...)`).
3. **Manejo Defensivo en Notificaciones de Correo:**
   - En la tabla `usuarios`, existen registros históricos con texto `"correo institucional"` como correo.
   - Siempre que se envíen correos automatizados, se debe aplicar:
     ```php
     if (filter_var(trim($usuario->correo), FILTER_VALIDATE_EMAIL)) {
         try {
             // Envío de correo
         } catch (\Exception $e) {
             Log::error('Fallo envío correo: ' . $e->getMessage());
         }
     }
     ```
4. **Respaldos de Almacenamiento Simbólico (`/storage`):**
   - Para entornos PaaS efímeros donde `php artisan storage:link` pueda fallar o no persistir, existe una ruta en `routes/web.php` (`Route::get('/storage/{path}', ...)`) que sirve archivos de manera segura desde `storage/app/public/`.

---

## Configuración y Puesta en Marcha Local

### Prerrequisitos
- PHP 8.1 o PHP 8.3 instalado (extensiones recomendadas: `pdo_mysql`, `pdo_pgsql`, `gd`, `zip`, `mbstring`, `fileinfo`).
- Composer 2.x
- Node.js 18+ y npm
- Laragon, XAMPP o PostgreSQL local.

### Pasos de Instalación

1. **Clonar el repositorio:**
   ```bash
   git clone <URL_DEL_REPOSITORIO> aplica
   cd aplica
   ```

2. **Instalar dependencias de PHP y Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Configurar el entorno (`.env`):**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. **Configurar la base de datos en `.env`:**
   - Si utilizas PostgreSQL (Supabase o local):
     ```env
     DB_CONNECTION=pgsql
     DB_HOST=aws-0-xx.pooler.supabase.com
     DB_PORT=5432
     DB_DATABASE=postgres
     DB_USERNAME=postgres.xxxx
     DB_PASSWORD=tu_contraseña
     ```
   - Si utilizas MySQL (ej. Laragon):
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=aplica
     DB_USERNAME=root
     DB_PASSWORD=
     ```

5. **Restaurar esquema de base de datos:**
   - Puedes ejecutar las migraciones:
     ```bash
     php artisan migrate
     ```
   - O importar el respaldo maestro ubicado en `database/supabase_schema_and_data.sql` (PostgreSQL) o `database/Backup_ddbb_23042024.sql` (MySQL).

6. **Crear el enlace de almacenamiento:**
   ```bash
   php artisan storage:link
   ```

7. **Compilar activos frontend y levantar el servidor:**
   ```bash
   npm run build
   # En una terminal:
   php artisan serve
   ```
   La aplicación estará disponible en `http://127.0.0.1:8000`.

---

## Despliegue en Producción: Vercel + Supabase

El entorno principal donde se encuentra desplegado y funcionando este proyecto es **Vercel** bajo una arquitectura **Serverless** (`vercel-php`), conectado a una base de datos **PostgreSQL en Supabase**.

### 1. ¿Cómo funciona Laravel en Vercel (Serverless)?

Por diseño, el sistema de archivos de una función Serverless en Vercel es de **sólo lectura (read-only)**, a excepción del directorio temporal `/tmp`. Para que Laravel funcione correctamente sin un servidor tradicional persistente (Apache/Nginx), el proyecto implementa la siguiente solución:

#### A. Punto de Entrada Serverless (`api/index.php`)
Todas las peticiones web no estáticas son dirigidas a [`api/index.php`](file:///c:/laragon/www/aplica/api/index.php). Este script se encarga de:
1. Crear dinámicamente en tiempo de ejecución las carpetas requeridas dentro de `/tmp`:
   - `/tmp/storage/framework/views`
   - `/tmp/storage/framework/cache`
   - `/tmp/storage/framework/sessions`
   - `/tmp/storage/logs`
   - `/tmp/storage/bootstrap/cache`
2. Redirigir las rutas de caché y compilación de vistas hacia `/tmp` mediante variables de entorno (`putenv`):
   - `VIEW_COMPILED_PATH`
   - `APP_CONFIG_CACHE`
   - `APP_EVENTS_CACHE`
   - `APP_PACKAGES_CACHE`
   - `APP_ROUTES_CACHE`
   - `APP_SERVICES_CACHE`
3. Cargar y delegar la solicitud al [`public/index.php`](file:///c:/laragon/www/aplica/public/index.php) estándar de Laravel.

#### B. Archivo de Configuración (`vercel.json`)
Define el runtime serverless, enrutamiento y variables de entorno fijas:
```json
{
  "version": 2,
  "framework": null,
  "functions": {
    "api/index.php": {
      "runtime": "vercel-php@0.7.3",
      "maxDuration": 30
    }
  },
  "routes": [
    {
      "src": "/(assets/.*|resources/.*|storage/.*|build/.*|favicon\\.ico|robots\\.txt)",
      "dest": "/public/$1"
    },
    {
      "src": "/(.*)",
      "dest": "/api/index.php"
    }
  ],
  "env": {
    "APP_ENV": "production",
    "APP_DEBUG": "false",
    "APP_CONFIG_CACHE": "/tmp/storage/bootstrap/cache/config.php",
    "VIEW_COMPILED_PATH": "/tmp/storage/framework/views",
    "CACHE_DRIVER": "array",
    "LOG_CHANNEL": "stderr",
    "SESSION_DRIVER": "cookie"
  }
}
```

> [!IMPORTANT]
> **Configuraciones críticas para el entorno Serverless:**
> - `SESSION_DRIVER=cookie`: Al ser serverless e independiente entre invocaciones, las sesiones no pueden guardarse en disco local (`file`). Se mantienen cifradas en las cookies del cliente.
> - `CACHE_DRIVER=array`: Evita escrituras recurrentes de caché en el disco de la función.
> - `LOG_CHANNEL=stderr`: Dirige los logs de Laravel a la salida de errores estándar, visualizables en tiempo real en la consola de Vercel (**Vercel Dashboard > Logs / Runtime Logs**).

### 2. Variables de Entorno Requeridas en Vercel

En el panel de **Vercel (Project Settings > Environment Variables)** deben estar definidas las siguientes claves:

| Variable | Descripción / Ejemplo |
| :--- | :--- |
| `APP_NAME` | `APLICA` |
| `APP_ENV` | `production` |
| `APP_KEY` | Llave generada por `php artisan key:generate` |
| `APP_DEBUG` | `false` |
| `APP_URL` | Dominio en Vercel (ej. `https://aplica-xxx.vercel.app`) |
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | Host de Supabase (ej. `aws-0-xx.pooler.supabase.com`) |
| `DB_PORT` | `5432` o `6543` (Transaction Pooler) |
| `DB_DATABASE` | `postgres` |
| `DB_USERNAME` | Usuario de conexión a Supabase |
| `DB_PASSWORD` | Contraseña de la base de datos |
| `DB_SSLMODE` | `require` o `prefer` |
| `RESEND_API_KEY` | Llave API para envío de correos con Resend |
| `MAIL_MAILER` | `resend` |

### 3. Exclusiones y Despliegue (`.vercelignore`)
El archivo [`.vercelignore`](file:///c:/laragon/www/aplica/.vercelignore) previene subir archivos innecesarios al bundle serverless (`.git`, `.env`, tests, `Dockerfile`, `render.yaml`, documentación y `node_modules`).

---

## Despliegue Alternativo (Render / Docker)

Adicionalmente, el repositorio conserva [`Dockerfile`](file:///c:/laragon/www/aplica/Dockerfile) y [`render.yaml`](file:///c:/laragon/www/aplica/render.yaml) como soporte para despliegues contenerizados en Render o servidores dedicados convencionales (Nginx + PHP-FPM) en caso de requerirse fuera de la arquitectura serverless.

---

## Buenas Prácticas para Nuevos Desarrolladores

1. **Consistencia de Rutas y Permisos:**
   - Todas las rutas operativas deben estar bajo el middleware `auth`.
   - Revisa `PermisoController.php` si agregas una nueva vista para asegurarte de que el rol tenga privilegios en la tabla `permisos`.
2. **Validación de Datos en Backend:**
   - No confíes exclusivamente en las validaciones HTML5. Valida siempre en el método `store()` o `update()` del controlador para evitar excepciones en la base de datos.
3. **Manejo de Transacciones y Archivos:**
   - Al cargar documentos (`VisitaController`, `DocumentoController`), valida el tamaño y tipo MIME (`pdf`, `png`, `jpg`, `docx`).
   - Usa el disco `'public'` para que los archivos queden accesibles de acuerdo con las rutas de descarga autorizadas.
4. **Preservación de Cambios:**
   - Cada cambio estructural en la base de datos debe documentarse en una migración de Laravel o actualizarse en el archivo SQL correspondiente.

---
*Documento generado para el equipo de desarrollo de APLICA.*

