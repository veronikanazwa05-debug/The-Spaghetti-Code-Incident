@extends('layouts.app')
@section('title', 'Pasang Proyek')
@section('content')
<div class="card">
    <h1>Pasang Proyek</h1>
    <form method="post" action="{{ route('projects.store') }}">
        @csrf
        @include('projects._form', ['project' => null])
        <p><button type="submit">Pasang proyek</button></p>
    </form>
</div>
@endsection
