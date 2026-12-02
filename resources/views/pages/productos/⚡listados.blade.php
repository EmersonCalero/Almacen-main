<?php

use Livewire\Component;

new class extends Component
{
};
?>

@extends('layouts.app')

@section('titulo', 'Registro de Productos')

@section('menu')
    @include('layouts.menu')
@endsection

@section('contenido')
    @livewire('productos-index')
@endsection

@section('formulario')
    @can('editar-productos')
        @livewire('productos-form')
    @endcan
@endsection