@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Visão geral')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg border border-gray-200 p-4">
            <p class="text-xs text-gray-500">Total de reclusos</p>
            <p class="text-2xl font-semibold text-gray-800 mt-1">--</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4">
            <p class="text-xs text-gray-500">Em prisão preventiva</p>
            <p class="text-2xl font-semibold text-brand-600 mt-1">--</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4">
            <p class="text-xs text-gray-500">Condenados</p>
            <p class="text-2xl font-semibold text-gray-800 mt-1">--</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4">
            <p class="text-xs text-gray-500">Alertas ativos</p>
            <p class="text-2xl font-semibold text-red-600 mt-1">--</p>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 p-4">
        <p class="text-sm font-medium text-gray-700 mb-2">Estrutura em construção</p>
        <p class="text-sm text-gray-500">Layout de referência (sidebar, cabeçalho, cartões) para validar a responsividade antes da implementação dos módulos funcionais.</p>
    </div>
</div>
@endsection
