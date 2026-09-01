# 📘 Registro Consolidado de Incidencias y Correcciones - Despliegue Render

**Proyecto:** APLICA (`aplica-oszm.onrender.com`)  
**Entorno:** Docker (PHP 8.2-Apache) en Render + Base de Datos PostgreSQL en Supabase  
**Rama de despliegue:** `Despliegue_render`  
**Fecha:** 24 de Agosto de 2026  

---

## 🎯 Resumen Ejecutivo

Durante el proceso de despliegue y puesta en marcha del aplicativo en Render sobre arquitectura Docker y base de datos PostgreSQL, se identificaron y solucionaron una serie de errores críticos derivados de la migración de entorno (Apache/Docker en la nube), compatibilidad con **PHP 8.2**, diferencias de motor entre MySQL y **PostgreSQL**, y fallos en la capa de interfaz Blade y JavaScript.

A continuación se documenta el registro técnico detallado de cada fallo, su causa raíz y la solución implementada.

---

## 🛠️ Detalle de Incidencias y Soluciones Técnicas

### 1. Clases e Imports Inexistentes (Fatal Autoload Error)
* **Síntoma:** Error 500 al acceder al módulo de permisos y consultas del sistema.
* **Causa Raíz:**
  * `PermisoController.php` y `AsistenciaController.php` importaban `use App\Http\Repository\RepositorySql;`, una ruta y namespace inexistente.
  * `QueryFunctions.php` importaba `use App\Models\Rolpermiso;` y `use App\Models\Reglamento;`, modelos eliminados o no definidos.
* **Solución:** Se eliminaron las referencias inválidas y se unificó el acceso al modelo real `RepositorySql`.

---

### 2. Incompatibilidad de Comparación en PHP 8 (`stdClass` vs `int`)
* **Síntoma:** Error 500 generalizado al navegar por rutas protegidas por perfiles y módulos.
* **Causa Raíz:**
  * En PHP 8, la función `getPerfil_id()` retorna un objeto `stdClass`.
  * La instrucción `if ($id_rol == 0)` lanzaba la excepción crítica:
    ```text
    ErrorException: Object of class stdClass could not be converted to int
    ```
* **Solución:** Se actualizó la condición a `if ($id_rol === null)` de forma masiva en los **24 controladores** del aplicativo:
  * `AgendaController`, `AmbienteController`, `AreaController`, `AsignacionAmbienteController`, `AsistenciaController`, `CategoriaController`, `ComiteController`, `DetalleAsignacioneController`, `DocumentoController`, `FichaacademicaController`, `GrupoController`, `InventarioController`, `MotivocitacioneController`, `NovedadeController`, `PermisoController`, `PlanmejoramientoController`, `PracticaController`, `ProgramaController`, `RoleController`, `TipoNovAmbienteController`, `TiponovedadeController`, `UserController`, `UsuarioController` y `VisitaController`.

---

### 3. Error Tipográfico y Variables No Inicializadas en Asistencias
* **Síntoma:** Error 500 al ingresar al listado `/asistencias`.
* **Causa Raíz:**
  * En `AsistenciaController.php` se invocaba `FichaAcademica::all()` (con `A` mayúscula) en vez del nombre real de la clase `Fichaacademica`.
  * Si la consulta de perfiles retornaba vacía, las variables `$usermod_at` e `$instructor_asistencia` no quedaban inicializadas antes del filtrado.
* **Solución:**
  * Corregida la referencia a `Fichaacademica::all()`.
  * Inicializadas `$usermod_at` e `$instructor_asistencia` con valores por defecto del usuario autenticado antes del ciclo `foreach`.

---

### 4. Error 419 (Page Expired / CSRF Token Mismatch) en Login
* **Síntoma:** Imposibilidad de iniciar sesión, arrojando error 419 de token expirado tras enviar el formulario.
* **Causa Raíz:**
  * Render utiliza contenedores efímeros y proxy balanceador HTTPS. El controlador de sesión en disco (`SESSION_DRIVER=file`) perdía la persistencia de las sesiones entre peticiones concurrentes.
* **Solución:**
  * Configuración de variables de entorno en el panel de **Render Dashboard > Environment**:
    * `SESSION_DRIVER = cookie` (sesión serializada y firmada en el cliente).
    * `SESSION_SECURE_COOKIE = true / false`.
    * `SESSION_DOMAIN = aplica-oszm.onrender.com`.
    * `APP_URL = https://aplica-oszm.onrender.com` (resolviendo la duplicación de clave que impedía guardar).

---

### 5. Error 500 al Crear Asistencia (`POST /asistencias`)
* **Síntoma:** Al llenar y enviar el formulario de nueva asistencia en `/asistencias/create`, el servidor arrojaba error 500.
* **Causa Raíz:**
  * **Violación de restricción `NOT NULL` en PostgreSQL**: La tabla `asistencias` requiere obligatoriamente `usermod_at` y `status_at`. Al usar `Asistencia::create($request->all())`, estos valores no existían en el formulario y se enviaba `NULL`.
  * **Reglas de validación redundantes**: Se ejecutaba `request()->validate(Asistencia::$rules)` requiriendo campos que no formaban parte del formulario web.
  * **Fichas no cargadas**: `$fichasacademicasList` estaba inicializado como arreglo vacío `[]`.
* **Solución:**
  * En `store()` y `update()` de `AsistenciaController.php`, se inyectan automáticamente:
    * `$datosForm['usermod_at'] = Auth::user()->id_usuario;`
    * `$datosForm['status_at'] = 'A';`
    * `$datosForm['id_asistencia'] = $request->input('id_asistencia') ?: Sql::getMaxId('asistencias', 'id_asistencia');`
  * Validación ajustada exclusivamente a los campos enviados por el formulario.
  * Carga completa de fichas con `Fichaacademica::all()`.

---

### 6. Error de Sintaxis Blade y Claves Primarias en PostgreSQL
* **Síntoma:** Tras guardar una asistencia, la carga de la vista `asistencia.edit` fallaba con Error 500.
* **Causa Raíz:**
  * **Error de sintaxis en `form.blade.php`**: Línea 168 contenía un punto y coma dentro de una etiqueta de impresión `{{ count($data_group); }}`, generando un `ParseError` fatal al compilar la plantilla.
  * **Clave Primaria no estándar en PostgreSQL (Supabase)**: En Postgres, Eloquent ejecuta `INSERT ... RETURNING "id"`. Al no tener definido `$primaryKey` explícito en los modelos con IDs personalizados (`id_asistencia`, `id_rol`, `id_permiso`, etc.), PostgreSQL arrojaba `column "id" does not exist`.
* **Solución:**
  * Se corrigió la expresión Blade a `{{ count($data_group) }}`.
  * Se definieron explícitamente `protected $primaryKey` y `public $incrementing = false;` en los modelos:
    * `Asistencia.php` (`id_asistencia`)
    * `Role.php` (`id_rol`)
    * `Permiso.php` (`id_permiso`)
    * `Comite.php` (`id_comite`)

---

### 7. Prevención de Excepciones por Nombres de Usuario de Una Palabra
* **Síntoma:** Error `Undefined array key 1` al renderizar el menú lateral o el Home.
* **Causa Raíz:** Se realizaba `explode(' ', Auth::user()->name)` asumiendo la presencia obligatoria de nombre y apellido (`$row[0] . ' ' . $row[1]`). Para usuarios como "Admin" o con un solo nombre, el índice 1 no existía.
* **Solución:** Se simplificó la impresión en `layouts/app.blade.php` y se protegió la lectura en `home.blade.php`.

---

### 8. Fallo en la Inactivación / Eliminación de Registros desde las Tablas
* **Síntoma:** Al hacer clic en el ícono de la papelera en la tabla de asistencias (y otros listados), el registro no se eliminaba ni se actualizaba su estado a `'B'`.
* **Causa Raíz:**
  * El enlace en la vista tenía `<a href="" onClick="updateStatus(...)">`. Al hacer clic, el navegador lanzaba la petición AJAX y simultáneamente recargaba la página por `href=""`, **cancelando la petición HTTP antes de llegar al servidor**.
  * La función JavaScript `updateStatus` no prevenía el evento por defecto, no enviaba el token CSRF explícito y no recargaba la vista tras el éxito.
* **Solución:**
  * En `public/resources/js/function.js`:
    * Se añadió `window.event.preventDefault()`.
    * Se incluyó cuadro de confirmación para el usuario.
    * Se adjuntó el encabezado `X-CSRF-TOKEN`.
    * Se configuró `location.reload()` en la respuesta exitosa para refrescar la tabla.
  * En `resources/views/asistencia/index.blade.php`: se cambió el enlace a `href="javascript:void(0)"`.

---

## 📈 Historial de Commits Desplegados

| Commit | Hora | Descripción del Cambio |
|:---:|:---:|---|
| `ed165d5` | 14:18 | Corrección inicial de imports no existentes y operador nullsafe en vista de permisos |
| `480a0a3` | 14:32 | Fix masivo de compatibilidad PHP 8 (`stdClass` vs `int`) en los 24 controladores |
| `b0e9688` | 14:37 | Corrección en `AsistenciaController` (import roto, tipografía `Fichaacademica` y variables) |
| `2ad1f5f` | 15:31 | Corrección de inserción `NOT NULL`, validación y seguridad nullsafe en `AsistenciaController` y vistas |
| `bb16763` | 15:37 | Mejora en el renderizado de nombre de usuario en `layout` y `home` |
| `0b50fb7` | 15:56 | Fix error de sintaxis en `form.blade.php` y configuración de `$primaryKey` para PostgreSQL |
| `91e860f` | 16:23 | Fix en `function.js` y `index.blade.php` para inactivar registros vía AJAX |

---

## 🏁 Estado de la Aplicación
* **Autenticación y Sesiones:** Operativas bajo HTTPS en Render (`cookie driver`).
* **Módulos de Permisos y Asistencias:** Creación, edición, consulta e inactivación funcionando correctamente con PostgreSQL.
* **Seguridad y Robustez:** Plantillas protegidas contra relaciones nulas y cadenas incompletas.
