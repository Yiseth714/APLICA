<div class="form-group">
    <label for="filtro-ficha_academica" ><strong>Ficha académica</strong></label>
    <select class="form-control" id="filtro-ficha_academica" name="id_ficha_academica">
        <option value="">Seleccione una ficha</option>
        @foreach ($fichasAcademicasList as $item)
            <option value="{{ $item->id_ficha_academica }}" {{ isset($_GET['id_ficha_academica']) && $_GET['id_ficha_academica'] == $item->id_ficha_academica ? 'selected' : '' }}>
                 {{ $item->id_ficha_academica }}
            </option>
        @endforeach
    </select>
</div>