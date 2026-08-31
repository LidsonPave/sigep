@extends('layouts.app')

@section('title', 'Editar Recluso')
@section('page-title', 'Editar Recluso')
@section('breadcrumb', 'Dashboard / Reclusos / Editar')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6">
    <form method="POST" action="{{ route('reclusos.update', $recluso) }}" enctype="multipart/form-data">
        @include('reclusos.partials.form')
    </form>
</div>
@endsection
