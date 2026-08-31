@extends('layouts.app')

@section('title', 'Novo Recluso')
@section('page-title', 'Novo Recluso')
@section('breadcrumb', 'Dashboard / Reclusos / Novo')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 p-4 sm:p-6">
    <form method="POST" action="{{ route('reclusos.store') }}" enctype="multipart/form-data">
        @include('reclusos.partials.form')
    </form>
</div>
@endsection
