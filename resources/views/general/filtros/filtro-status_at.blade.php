<div class="form-group">
    <label for="filtro-status_at"><strong>
            {{ $status_at == 'Usuarios' ? 'Estado del usuario' : '' }}
            {{ $status_at == 'Cuentas' ? 'Estado de la cuenta de usuario' : '' }}
            {{ $status_at == 'Roles' ? 'Estado del rol' : '' }}
            {{ $status_at == 'Permisos' ? 'Estado del permiso' : '' }}
            {{ $status_at == 'Configurar-Permiso' ? 'Estado del rol-permiso' : '' }}
            {{ $status_at == 'Areas' ? 'Estado del area' : '' }}
            {{ $status_at == 'Programas' ? 'Estado del programa' : '' }}
            {{ $status_at == 'Fichas-Academicas' ? 'Estado de la ficha' : '' }}
            {{ $status_at == 'Grupos' ? 'Estado del grupo' : '' }}
            {{ $status_at == 'Asistencias' ? 'Estado de la asistencia' : '' }}
            {{ $status_at == 'Novedades' ? 'Estado de la novedad' : '' }}
            {{ $status_at == 'Tipo-Novedad' ? 'Estado del tipo de novedad' : '' }}
            {{ $status_at == 'Documentos' ? 'Estado del documento' : '' }}
            {{ $status_at == 'Agendas' ? 'Estado de la agenda' : '' }}
            {{ $status_at == 'Comites' ? 'Estado del comité' : '' }}
            {{ $status_at == 'Ambientes' ? 'Estado del ambiente' : '' }}
            {{ $status_at == 'Practicas' ? 'Estado de la practica' : '' }}
            {{ $status_at == 'Solicitudes' ? 'Estado de la solicitud de comité' : '' }}
            {{ $status_at == 'Plan-mejoramientos' ? 'Estado del plan de mejoramiento' : '' }}
            {{ $status_at == 'Categorias' ? 'Estado de las categorías' : '' }}
            {{ $status_at == 'Inventarios' ? 'Estado del inventario' : '' }}
            {{ $status_at == 'Asignacion-ambientes' ? 'Estado de la asignación del ambiente' : '' }}
            {{ $status_at == 'Detalle-practicas' ? 'Estado del detalle de la práctica' : '' }}
        </strong></label>
    <select class="form-control" id="filtro-status_at" name="status_at">
        <option value="">Seleccione un estado</option>
        <option value="A" {{ isset($_GET['status_at']) && $_GET['status_at'] == 'A' ? 'selected' : '' }}>A (Activo)</option>
        <option value="B" {{ isset($_GET['status_at']) && $_GET['status_at'] == 'B' ? 'selected' : '' }}>B (Inactivo)</option>
    </select>
</div>
