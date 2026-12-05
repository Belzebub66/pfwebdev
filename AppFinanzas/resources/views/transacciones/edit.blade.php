@extends('layouts.app')

@section('titulo', 'Editar transacción · FinanzApp')

@push('styles')
<style>
    .tx-page-header {
        background: linear-gradient(135deg, #072146 0%, #0d3b75 100%);
        color: #ffffff;
        border: none;
        border-radius: 18px;
        box-shadow: 0 10px 24px rgba(7, 33, 70, 0.16);
    }
</style>
@endpush

@section('contenido')
    <div class="tx-page-header p-4 mb-4">
        <div class="text-uppercase small fw-semibold mb-1" style="color: #93c5fd; letter-spacing: 0.06em;">
            Actualización de movimiento
        </div>
        <h1 class="h3 fw-bold mb-1 text-white">Editar transacción</h1>
        <div class="small" style="color: rgba(255, 255, 255, 0.78);">
            Modifica los detalles del movimiento seleccionado y guarda los cambios.
        </div>
    </div>

    <div class="bank-card">
        <div class="card-body p-4">
            @include('transacciones._form', ['accion' => route('transacciones.update', $transaccion), 'transaccion' => $transaccion])
        </div>
    </div>
@endsection