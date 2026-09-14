<span class="filtros-view">
    <button type="button" data-toggle="modal" data-target="#Modal1" class="btn btn-circle btn-success float-right mr-2"
        title="Busqueda avanzada">
        <i class="fa fa-search" aria-hidden="true"></i>
    </button>
    <a href="{{ route(Route::currentRouteName()) }}" class="btn btn-circle btn-success float-right mr-2" title="Limpiar">
        <i class="fa fa-undo"></i>
    </a>

    <div class="modal fade" id="Modal1" tabindex="-1" aria-labelledby="userFilterModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="" class="row" method="HEAD">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="userFilterModalLabel">
                            @if ($filtro == 'Usuarios')
                                <strong>{{ __('FILTRO DE USUARIOS') }}</strong>
                            @elseif($filtro == 'Roles')
                                <strong>{{ __('FILTRO DE ROLES') }}</strong>
                            @elseif($filtro == 'Cuentas')
                                <strong>{{ __('FILTRO DE CUENTAS DE USUARIO') }}</strong>
                            @elseif($filtro == 'Permisos')
                                <strong>{{ __('FILTRO DE PERMISOS') }}</strong>
                            @elseif($filtro == 'Configurar-Permiso')
                                <strong>{{ __('FILTRO DE CONFIGURACIÓN PARA ROLES Y PERMISOS') }}</strong>
                            @elseif($filtro == 'Areas')
                                <strong>{{ __('FILTRO DE AREAS') }}</strong>
                            @elseif($filtro == 'Programas')
                                <strong>{{ __('FILTRO DE PROGRAMAS') }}</strong>
                            @elseif($filtro == 'Fichas-Academicas')
                                <strong>{{ __('FILTRO DE FICHAS ACADÉMICAS') }}</strong>
                            @elseif($filtro == 'Grupos')
                                <strong>{{ __('FILTRO DE GRUPOS') }}</strong>
                            @elseif($filtro == 'Asistencias')
                                <strong>{{ __('FILTRO DE ASISTENCIAS') }}</strong>
                            @elseif($filtro == 'Novedades')
                                <strong>{{ __('FILTRO DE NOVEDADES') }}</strong>
                            @elseif($filtro == 'Tipo-Novedad')
                                <strong>{{ __('FILTRO DE TIPO DE NOVEDAD') }}</strong>
                            @elseif($filtro == 'Documentos')
                                <strong>{{ __('FILTRO DE DOCUMENTOS') }}</strong>
                            @elseif($filtro == 'Agendas')
                                <strong>{{ __('FILTRO DE AGENDAS') }}</strong>
                            @elseif($filtro == 'Comites')
                                <strong>{{ __('FILTRO DE COMITÉS') }}</strong>
                            @elseif($filtro == 'Ambientes')
                                <strong>{{ __('FILTRO DE AMBIENTES') }}</strong>
                            @elseif($filtro == 'Practicas')
                                <strong>{{ __('FILTRO DE PRÁCTICAS Y GESTORES') }}</strong>
                            @elseif($filtro == 'Detalle-practicas')
                                <strong>{{ __('FILTRO DETALLE PRÁCTICAS') }}</strong>
                            @elseif($filtro == 'Solicitudes')
                                <strong>{{ __('FILTRO DE SOLICITUD DE COMITÉ') }}</strong>
                            @elseif($filtro == 'Plan-mejoramientos')
                                <strong>{{ __('FILTRO DE PLAN DE MEJORAMIENTO') }}</strong>
                            @elseif($filtro == 'Categorias')
                                <strong>{{ __('FILTRO DE CATEGORÍAS DE AMBIENTE') }}</strong>
                            @elseif($filtro == 'Inventarios')
                                <strong>{{ __('FILTRO DE INVENTARIOS') }}</strong>
                            @elseif($filtro == 'Asignacion-ambientes')
                                <strong>{{ __('FILTRO DE ASIGNACIÓN DE AMBIENTES') }}</strong>
                            @endif
                        </h5>
                        <button type="button" class="fa fa-close" data-placement="left" data-dismiss="modal"
                            title="Regresar"></a></button>
                    </div>

                    <div class="modal-body">
                        @if ($filtro == 'Usuarios')
                            @include('general.filtros.filtro-id_usuario')
                            @include('general.filtros.filtro-rol')
                            @include('general.filtros.filtro-nombre')
                            @include('general.filtros.filtro-apellido')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif ($filtro == 'Cuentas')
                            @include('general.filtros.filtro-id_usuario')
                            @include('general.filtros.filtro-name')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif ($filtro == 'Roles')
                            @include('general.filtros.filtro-rol')
                            @include('general.filtros.filtro-descripcion_rol')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Permisos')
                            @include('general.filtros.filtro-permiso')
                            @include('general.filtros.filtro-descripcion_permiso')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Configurar-Permiso')
                            @include('general.filtros.filtro-id_rol')
                            @include('general.filtros.filtro-id_permiso')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Areas')
                            @include('general.filtros.filtro-area')
                            @include('general.filtros.filtro-descripcion_area')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Programas')
                            @include('general.filtros.filtro-id_area')
                            @include('general.filtros.filtro-programa')
                            @include('general.filtros.filtro-descripcion_programa')
                            @include('general.filtros.filtro-coordinador')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Fichas-Academicas')
                            @include('general.filtros.filtro-ficha_academica')
                            @include('general.filtros.filtro-descripcion_ficha_academica')
                            @include('general.filtros.filtro-id_programa')
                            @include('general.filtros.filtro-finicio')
                            @include('general.filtros.filtro-ffin')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Grupos')
                            @include('general.filtros.filtro-ficha_academica')
                            @include('general.filtros.filtro-id_usuario_grupo')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Asistencias')
                            {{-- @include('general.filtros.filtro-id_asistencia') --}}
                            @include('general.filtros.filtro-ficha_academica')
                            @include('general.filtros.filtro-fecha_asistencia')
                            @include('general.filtros.filtro-hora_inicio_asistencia')
                            @include('general.filtros.filtro-hora_fin_asistencia')
                            @include('general.filtros.filtro-instructor_asistencia')
                            @include('general.filtros.filtro-ambientes')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Novedades')
                            {{-- @include('general.filtros.filtro-novedad') --}}
                            @include('general.filtros.filtro-id_tipo_novedad')
                            @include('general.filtros.filtro-categoria_novedad')
                            @include('general.filtros.filtro-ficha_academica_novedad')
                            @include('general.filtros.filtro-id_asistencia_novedad')
                            @include('general.filtros.filtro-id_usuario_novedad')
                            {{-- @include('general.filtros.filtro-justificacion_novedad') --}}
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Tipo-Novedad')
                            {{-- @include('general.filtros.filtro-id_tipo_novedad') --}}
                            @include('general.filtros.filtro-tipo_novedad')
                            @include('general.filtros.filtro-descripcion_tipo_novedad')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Documentos')
                            {{-- @include('general.filtros.filtro-id_tipo_novedad')
                            @include('general.filtros.filtro-tipo_novedad')
                            @include('general.filtros.filtro-descripcion_tipo_novedad') --}}
                            @include('general.filtros.filtro-id_documento')
                            @include('general.filtros.filtro-id_novedad')
                            @include('general.filtros.filtro-nombre_documento')
                            @include('general.filtros.filtro-url_documento')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Agendas')
                            @include('general.filtros.filtro-id_agenda')
                            @include('general.filtros.filtro-fecha_agenda')
                            @include('general.filtros.filtro-hora_agenda')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Comites')
                            @include('general.filtros.filtro-id_comite')
                            @include('general.filtros.filtro-finicio')
                            @include('general.filtros.filtro-hora_comite')
                            @include('general.filtros.filtro-id_estado_comite')
                            @include('general.filtros.filtro-descargos_comite')
                            @include('general.filtros.filtro-id_motivo_citacion_comite')
                            @include('general.filtros.filtro-id_tipo_decision')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Ambientes')
                            @include('general.filtros.filtro-nombre_ambiente')
                            @include('general.filtros.filtro-descripcion_ambiente')
                            @include('general.filtros.filtro-localizacion_ambiente')
                            @include('general.filtros.filtro-estado_ambiente')
                            @include('general.filtros.filtro-tipo_ambiente')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Categorias')
                            @include('general.filtros.filtro-categoria')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Inventarios')
                            @include('general.filtros.filtro-id_numero_placa_inventario')
                            @include('general.filtros.filtro-nombre_inventario')
                            @include('general.filtros.filtro-descripcion_inventario')
                            @include('general.filtros.filtro-categoria_inventario')
                            @include('general.filtros.filtro-ambientes')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Asignacion-ambientes')
                            @include('general.filtros.filtro-solicitante_ambiente')
                            @include('general.filtros.filtro-ambiente_asignacion')

                            {{-- @include('general.filtros.filtro-id_numero_placa_inventario')
                            @include('general.filtros.filtro-descripcion_inventario')
                            @include('general.filtros.filtro-categoria_inventario')
                            @include('general.filtros.filtro-ambientes') --}}
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Practicas')
                            @include('general.filtros.filtro-responsable_ficha')
                            @include('general.filtros.filtro-ficha_academica_novedad')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Solicitudes')
                            @include('general.filtros.filtro-id_motivo_citacion')
                            @include('general.filtros.filtro-falta_comite')
                            @include('general.filtros.filtro-prioridad_comite')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Plan-mejoramientos')
                            @include('general.filtros.filtro-id_comite_plan_mejoramiento')
                            @include('general.filtros.filtro-responsable_plan_mejoramiento')
                            @include('general.filtros.filtro-fecha_plan_mejoramiento')
                            @include('general.filtros.filtro-aprobado_plan_mejoramiento')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @elseif($filtro == 'Detalle-practicas')
                            @include('general.filtros.filtro-id_usuario_grupo')
                            @include('general.filtros.filtro-lider_detalle_practica')
                            @include('general.filtros.filtro-id_tipo_practica')
                            @include('general.filtros.filtro-empresa_detalle_practica')
                            @include('general.filtros.filtro-usermod_at')
                            @include('general.filtros.filtro-status_at')
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-info">Filtrar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</span>
