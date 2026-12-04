@extends('layouts.app')

@section('titulo', 'Editar transacción · FinanzApp')

@section('contenido')
    <h1 class="h3 mb-4">Editar transacción</h1>
    <div class="card"><div class="card-body">
        @include('transacciones._form', ['accion' => route('transacciones.update', $transaccion), 'transaccion' => $transaccion])
    </div></div>
@endsection
