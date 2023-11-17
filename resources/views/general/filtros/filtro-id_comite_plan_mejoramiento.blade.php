<div class="form-group">
    <label for="filtro-id_comite_plan_mejoramiento"><strong>Comité y Aprendiz vinculado</strong></label>
    <select class="form-control" id="filtro-id_comite_plan_mejoramiento" name="id_comite">
        <option value="">Seleccione un usuario</option>
        @foreach ($comitesList as $idPlanMejoramiento => $idPlanMejoramientoAprendiz)
                <option value="{{ $idPlanMejoramiento }}"
                    {{ isset($_GET['id_comite']) && $_GET['id_comite'] == $idPlanMejoramiento ? 'selected' : '' }}>
                    {{ $idPlanMejoramientoAprendiz }}
                </option>
        @endforeach
    </select>
</div>