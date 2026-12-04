@extends('layouts.app')

@section('titulo', 'Nueva transacción · FinanzApp')

@section('contenido')
    <h1 class="h3 mb-4">Nueva transacción</h1>
    <div class="card"><div class="card-body">
        @include('transacciones._form', ['accion' => route('transacciones.store'), 'transaccion' => null])
    </div></div>
@endsection
