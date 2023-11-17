<div class="form-group">
    <label for="filtro-responsable_plan_mejoramiento"><strong>Responsable del plan de mejoramiento</strong></label>
    <select class="form-control" id="filtro-responsable_plan_mejoramiento" name="responsable">
        <option value="">Seleccione un usuario</option>
        @foreach ($responsablesList as $responsablePlanMejoramiento => $responsablePlanMejoramientoComite)
                <option value="{{ $responsablePlanMejoramiento }}"
                    {{ isset($_GET['responsable']) && $_GET['responsable'] == $responsablePlanMejoramiento ? 'selected' : '' }}>
                    {{ $responsablePlanMejoramientoComite }}
                </option>
        @endforeach
    </select>
</div>