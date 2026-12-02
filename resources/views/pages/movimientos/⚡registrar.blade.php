<?php

use Livewire\Component;

new class extends Component
{
};
?>

@extends('layouts.app')

@section('titulo', 'Movimientos')

@section('menu')
    @include('layouts.menu')
@endsection

@section('contenido')
    @livewire('producto-kardex')
@endsection

@section('formulario')
    @can('registrar-movimiento')
        @livewire('movimiento-registrar')
    @endcan
@endsection