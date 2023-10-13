<div class="form-group">
    <label for="filtro-instructor_asistencia"><strong>Instructores</strong></label>
    <select class="form-control" id="filtro-instructor_asistencia" name="instructor">
        <option value="">Seleccione un instructor</option>
        @foreach ($instructoresList as $item)
            <option value="{{ $item->instructor }}"
                {{ isset($_GET['instructor']) && $_GET['instructor'] == $item->instructor ? 'selected' : '' }}>
                {{ $item->instructor }} - {{ $item->nombre_completo }}
            </option>
        @endforeach
    </select>
</div>