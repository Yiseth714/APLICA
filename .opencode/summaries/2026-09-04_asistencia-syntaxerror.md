# OBJETIVO
Corregir el módulo de asistencia (POSTGRESQL/Supabase + Render, rama main): al abrir "crear nueva asistencia" la lista de aprendices no aparecía y la consola mostraba `Uncaught SyntaxError: Invalid or unexpected token`.
Luego: corregir error `SQLSTATE[23502] Not null violation` en `novedades` (id_tipo_novedad null) al crear novedad en https://aplica-oszm.onrender.com/novedades.

# DETALLES IMPORTANTES
- Deploy: Render → https://aplica-oszm.onrender.com ; BD: Supabase PostgreSQL; rama `main` (push = despliegue).
- .env (NO versionado) es la fuente real de credenciales: pg_connect ok con host=aws-0-us-west-2.pooler.supabase.com, user=postgres.ydfrjscwutsbtusedgbt, db=postgres, password=`Sen@_2026_CAI` (NO inventar password).
- PHP disponible: `C:\laragon\bin\php\php-8.3.16-Win32-vs16-x64\php.exe` (pdo_pgsql conecta). Los scripts temporales van en `C:\Users\yis20\AppData\Local\Temp\opencode\`.
- Node v20.19.4 disponible para `node --check` de JS.
- Regla del usuario: commits separados por módulo/fix; confirmar push con el usuario antes. En el último batch pidió explícitamente "en diferentes commit" (uno para asistencia, otro para comité) y el push fue aprobado.
- **Middleware de Laravel activos en app/Http/Kernel.php:22-23:** `TrimStrings` + `ConvertEmptyStringsToNull` → un campo enviado como `''` en un form llega al controlador como `NULL`. Causa raíz de errores "NOT NULL violation" en PostgreSQL cuando el usuario deja un select vacío.
- Seguridad pendiente: `.env.local` versionado contiene token Vercel OIDC (recomendado: rotar/quitar del repo).

# ESTADO DEL TRABAJO
## Completado (sesión asistencia SyntaxError, 2 commits PUSHEADOS a origin/main)
- Commit `2606b83` (asistencia) + `49d772d` (comite): JS inválido corregido en `asistencia/form.blade.php:525` y `comite/form.blade.php:345` (sobras `';`, llaves/comas faltantes, `#tuFormularioID` inexistente) + `id` en los 4 formularios (create/edit). `node --check` OK (bloques: `%TEMP%\opencode\asistencia_block.js`, `comite_block.js`).
- Verificado en Supabase: `Sql::getGroup` (lista de aprendices) FUNCIONA (30 filas p/ ficha 2932015/2024-07-08/15961591). Columnas: asistencias.id_asistencia integer, id_ficha_academica integer, fecha date, instructor varchar; grupos.id_usuario varchar; asistencias_read.id_usuario varchar.
- Aclarado: la lista de aprendices en "crear" es vacía POR DISEÑO (`create()` → AsistenciaController.php:131 `$data_group=[]`); la lista solo aparece tras guardar (store() línea 312 llama Sql::getGroup y renderiza view edit; también edit() 369, show() 340).

## Completado (sesión novedades NOT NULL, SIN commit aún)
- Diagnóstico: `sqlstate[23502] null value in column id_tipo_novedad` = el usuario dejó el select "Tipo Novedad" sin elegir → el navegador manda `id_tipo_novedad=''` → `ConvertEmptyStringsToNull` lo convierte a `null` → PostgreSQL rechaza (columna `novedades.id_tipo_novedad` = integer NOT NULL). Datos verificados: `tiponovedades` SÍ tiene 3 filas (112 Enfermedad, 113 Calamidad Domestica, 114 Permiso Laboral); `novedades.categoria` character NOT NULL, `id_documento` integer nullable.
- Fix aplicado (sin commit):
  1. `app/Http/Controllers/NovedadeController.php` → `use Validator;` + validación en `store()` (required: id_tipo_novedad, categoria, id_usuario, justificacion, id_ficha_academica, fechadia → redirect back con errors) y en `update()` (required: id_tipo_novedad, categoria, id_usuario, justificacion). `php -l` OK.
  2. `resources/views/novedade/form.blade.php` → placeholder legible en selects `id_tipo_novedad` ("Seleccione un tipo de novedad") y `categoria` ("Seleccione una categoría").

## Pendiente / Bloqueado
- Los cambios de novedades NO están commiteados/pusheados (falta aprobación).
- No probado end-to-end en Render el flujo novedad (validación + mensaje de error en el form ya hay `$errors->first` en las líneas del form).

# SIGUIENTES PASOS
1. Confirmar commit de novedades (un commit) y push.
2. Probar en Render el formulario de novedades dejando campos vacíos → debe mostrar errores (no 500) y con todo lleno debe guardar.
3. Si el usuario desea ver la lista de aprendices ANTES de guardar (pantalla de crear asistencia): feature nuevo (endpoint AJAX + JS); no existe hoy.
4. Vigilar misma clase de bug (select vacío → null → NOT NULL) en otros create/store: deserciones, partes (comite), etc. Patrón: agregar validación server-side en store()/update().

# ARCHIVOS RELEVANTES
- `app/Http/Controllers/NovedadeController.php`: store() (validación nueva al inicio, insert línea ~161), update() (validación nueva).
- `resources/views/novedade/form.blade.php`: selects id_tipo_novedad (24) y categoria (31) con placeholder; campo id_usuario es Select2 (67).
- `app/Models/Novedade.php`: `$rules` (modelo) no se usaban; `$fillable` incluye id_tipo_novedad; incrementing=false.
- `app/Http/Kernel.php:22-23`: TrimStrings + ConvertEmptyStringsToNull (clave del NULL).
- `resources/views/asistencia/form.blade.php` y `comite/form.blade.php`: script JS reparado (virtualmente idénticos).
- `app/Http/Controllers/AsistenciaController.php`: create (data_group=[]), store (getGroup + vista edit), edit (getGroup), show (getGroup).
- `app/Models/RepositorySql.php`: getGroup (310), getGroupObs (341), getGroupFal (361), getGroupDes (385), createAsistence (437), updateAsistence (442), deleteAsistence (450); getvalidarDobleAsistencia en `app/Helpers/QueryFunctions.php:128`.
- `public/resources/js/function.js`: `validarCheck` (25), `validarCheckAssign` (148) — no tocar.
- Scripts temporales: `%TEMP%\opencode\check_asistencia.php`, `check_novedades.php`, `asistencia_block.js`, `comite_block.js`.