@php($t = $transaccion ?? null)
<form action="{{ $accion }}" method="POST" novalidate>
    @csrf
    @if ($t)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-4">
            <label for="tipo" class="form-label">Tipo</label>
            <select id="tipo" name="tipo" class="form-select" required>
                @foreach (\App\Models\Transaccion::TIPOS as $tipo)
                    <option value="{{ $tipo }}" {{ old('tipo', $t?->tipo ?? 'gasto') === $tipo ? 'selected' : '' }}>{{ ucfirst($tipo) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label for="categoria_id" class="form-label">Categoría</label>
            <select id="categoria_id" name="categoria_id" class="form-select">
                <option value="">Sin categoría</option>
                @foreach ($categorias as $cat)
                    <option value="{{ $cat->id }}" data-tipo="{{ $cat->tipo }}"
                        {{ (string) old('categoria_id', $t?->categoria_id) === (string) $cat->id ? 'selected' : '' }}>{{ $cat->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label for="monto" class="form-label">Monto</label>
            <input type="number" id="monto" name="monto" step="0.01" min="0.01"
                   value="{{ old('monto', $t?->monto) }}" class="form-control" required>
        </div>
        <div class="col-md-5">
            <label for="fecha_hora" class="form-label">Fecha y hora</label>
            <input type="datetime-local" id="fecha_hora" name="fecha_hora"
                   value="{{ old('fecha_hora', ($t?->fecha_hora ?? now())->format('Y-m-d\TH:i')) }}"
                   class="form-control" required>
        </div>
        <div class="col-md-7">
            <label for="descripcion" class="form-label">Descripción</label>
            <input type="text" id="descripcion" name="descripcion" maxlength="255"
                   value="{{ old('descripcion', $t?->descripcion) }}" class="form-control"
                   placeholder="Ej. Despensa de la semana">
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">{{ $t ? 'Guardar cambios' : 'Registrar movimiento' }}</button>
        <a href="{{ route('transacciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>

@push('scripts')
    <script>
        (function () {
            const tipo = document.getElementById('tipo');
            const categoria = document.getElementById('categoria_id');
            function filtrar() {
                Array.from(categoria.options).forEach(function (op) {
                    if (!op.value) { return; }
                    const ok = op.dataset.tipo === tipo.value;
                    op.hidden = !ok;
                    op.disabled = !ok;
                    if (!ok && op.selected) { categoria.value = ''; }
                });
            }
            tipo.addEventListener('change', filtrar);
            filtrar();
        })();
    </script>
@endpush
