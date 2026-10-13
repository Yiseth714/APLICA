<?php

namespace App\Services;

use App\Models\Documento;
use App\Models\RepositorySql as Sql;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentoService
{
    /**
     * Guarda un archivo de forma permanente tanto en disco como en la base de datos (PostgreSQL BYTEA).
     * Esto garantiza que aunque el contenedor efímero se reinicie o redespliegue (Render / Vercel),
     * los documentos PDF e imágenes jamás se pierdan.
     *
     * @param UploadedFile $file
     * @param string|int $id_usuario
     * @param string $origen Código de 3 letras ('PRA', 'ASI', 'PLM', 'DOC', etc.)
     * @param string|null $nombreCustom
     * @param string $status_at
     * @return Documento
     */
    public static function guardarArchivo(UploadedFile $file, $id_usuario, string $origen, ?string $nombreCustom = null, string $status_at = 'A'): Documento
    {
        // 1. Calcular ID único de forma anti-colisión
        $id_documento = Sql::getMaxId('documentos', 'id_documento');
        while (Documento::where('id_documento', $id_documento)->exists()) {
            $id_documento++;
        }

        // 2. Extraer metadatos del archivo
        $extension = strtolower($file->getClientOriginalExtension() ?: 'pdf');
        $mimeType = $file->getClientMimeType() ?: ($extension === 'pdf' ? 'application/pdf' : 'application/octet-stream');
        $tamano = $file->getSize() ?: 0;
        $nombreOriginal = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

        $nombreDoc = $nombreCustom ?: ($id_usuario . '_File_' . date('Y-m-d_His') . '_' . Str::slug($nombreOriginal));
        if (!str_ends_with(strtolower($nombreDoc), '.' . $extension)) {
            $nombreDoc .= '.' . $extension;
        }

        // 3. Leer contenido binario
        $contenido = file_get_contents($file->getRealPath());

        // 4. Guardar en disco local/public (como caché rápido)
        $randomFilename = Str::random(40) . '.' . $extension;
        $urlRelativa = 'uploads/documentos/' . $randomFilename;
        try {
            Storage::disk('public')->put($urlRelativa, $contenido);
        } catch (\Throwable $e) {
            Log::warning("DocumentoService: No se pudo escribir en disco public ({$e->getMessage()}), continuando con persistencia en BD.");
        }

        // 5. Persistir metadatos en tabla 'documentos'
        $activeUser = Auth::check() ? Auth::user()->id_usuario : $id_usuario;
        $documento = new Documento();
        $documento->id_documento = $id_documento;
        $documento->id_usuario   = (string) $id_usuario;
        $documento->origen       = $origen;
        $documento->nombre       = $nombreDoc;
        $documento->url          = $urlRelativa;
        $documento->mime_type    = $mimeType;
        $documento->tamano       = $tamano;
        $documento->usermod_at   = (string) $activeUser;
        $documento->status_at    = $status_at ?: 'A';
        $documento->created_at   = Carbon::now();
        $documento->updated_at   = Carbon::now();
        $documento->save();

        // 6. Guardar contenido binario permanente usando decode hex de PostgreSQL
        if (!empty($contenido)) {
            $hex = bin2hex($contenido);
            DB::statement(
                "UPDATE documentos SET archivo = decode(?, 'hex') WHERE id_documento = ?",
                [$hex, $id_documento]
            );
        }

        return $documento;
    }

    /**
     * Actualiza el archivo o metadatos de un documento existente.
     *
     * @param int $id_documento
     * @param UploadedFile|null $file
     * @param string|int|null $id_usuario
     * @param string|null $nombreCustom
     * @param string $status_at
     * @return Documento
     */
    public static function actualizarArchivo(int $id_documento, ?UploadedFile $file, $id_usuario = null, ?string $nombreCustom = null, string $status_at = 'A'): Documento
    {
        $documento = Documento::findOrFail($id_documento);

        if ($id_usuario !== null) {
            $documento->id_usuario = (string) $id_usuario;
        }
        if ($nombreCustom !== null) {
            $documento->nombre = $nombreCustom;
        }
        $documento->status_at = $status_at;
        $documento->usermod_at = (string) (Auth::check() ? Auth::user()->id_usuario : $documento->usermod_at);
        $documento->updated_at = Carbon::now();
        $documento->save();

        if ($file && $file->isValid()) {
            $extension = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            $mimeType = $file->getClientMimeType() ?: ($extension === 'pdf' ? 'application/pdf' : 'application/octet-stream');
            $tamano = $file->getSize() ?: 0;
            $contenido = file_get_contents($file->getRealPath());

            // Actualizar en disco
            $randomFilename = Str::random(40) . '.' . $extension;
            $urlRelativa = 'uploads/documentos/' . $randomFilename;
            try {
                Storage::disk('public')->put($urlRelativa, $contenido);
            } catch (\Throwable $e) {
                Log::warning("DocumentoService: No se pudo escribir en disco public ({$e->getMessage()})");
            }

            $documento->url = $urlRelativa;
            $documento->mime_type = $mimeType;
            $documento->tamano = $tamano;
            $documento->save();

            // Actualizar binario en BD
            $hex = bin2hex($contenido);
            DB::statement(
                "UPDATE documentos SET archivo = decode(?, 'hex') WHERE id_documento = ?",
                [$hex, $id_documento]
            );
        }

        return $documento;
    }

    /**
     * Obtiene el contenido binario del documento, ya sea de disco o de la base de datos.
     * Si el disco local fue borrado por un redespliegue, rehidrata automáticamente el archivo en disco.
     *
     * @param Documento $documento
     * @return string|null
     */
    public static function obtenerContenido(Documento $documento): ?string
    {
        // 1. Intentar leer desde el disco local primero
        if (!empty($documento->url) && Storage::disk('public')->exists($documento->url)) {
            try {
                $contenido = Storage::disk('public')->get($documento->url);
                if (!empty($contenido)) {
                    return $contenido;
                }
            } catch (\Throwable $e) {
                Log::warning("DocumentoService: Error al leer disco local ({$e->getMessage()})");
            }
        }

        // 2. Si no está en disco, recuperar de PostgreSQL (BYTEA permanente)
        $raw = DB::table('documentos')->where('id_documento', $documento->id_documento)->value('archivo');
        if (!empty($raw)) {
            $contenido = is_resource($raw) ? stream_get_contents($raw) : $raw;
            if (!empty($contenido)) {
                // Rehidratar en disco para solicitudes posteriores
                if (!empty($documento->url)) {
                    try {
                        Storage::disk('public')->put($documento->url, $contenido);
                    } catch (\Throwable $e) {
                        // Ignorar fallo de escritura si el entorno es de solo lectura (como Lambda /tmp)
                    }
                }
                return $contenido;
            }
        }

        return null;
    }

    /**
     * Sirve el documento HTTP para previsualización (inline) o descarga (attachment).
     *
     * @param int $id_documento
     * @param bool $inline true = previsualizar en visor/pestaña, false = forzar descarga
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public static function servirDescarga(int $id_documento, bool $inline = true)
    {
        $documento = Documento::where('id_documento', $id_documento)->first();

        if (!$documento) {
            return back()->with('danger', 'El documento solicitado no existe en el sistema.');
        }

        $contenido = self::obtenerContenido($documento);

        if (empty($contenido)) {
            return back()->with('info', 'El archivo no está disponible en el servidor ni en la base de datos. Por favor vuelva a cargarlo.');
        }

        $nombre = $documento->nombre ?: basename($documento->url ?: 'documento.pdf');
        $extension = strtolower(pathinfo($nombre, PATHINFO_EXTENSION) ?: pathinfo($documento->url ?? '', PATHINFO_EXTENSION) ?: 'pdf');
        if (!str_contains($nombre, '.')) {
            $nombre .= '.' . $extension;
        }

        // Determinar MIME type
        $mimeType = $documento->mime_type;
        if (empty($mimeType)) {
            $mimes = [
                'pdf'  => 'application/pdf',
                'jpg'  => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png'  => 'image/png',
                'gif'  => 'image/gif',
                'webp' => 'image/webp',
                'doc'  => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'xls'  => 'application/vnd.ms-excel',
                'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ];
            $mimeType = $mimes[$extension] ?? 'application/octet-stream';
        }

        $disposition = $inline ? 'inline' : 'attachment';

        return response($contenido, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => "{$disposition}; filename=\"{$nombre}\"",
            'Content-Length'      => strlen($contenido),
            'Cache-Control'       => 'private, max-age=3600, must-revalidate',
        ]);
    }
}
