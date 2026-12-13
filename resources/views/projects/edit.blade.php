@extends('layouts.app')
@section('title', 'Edit Proyek')
@section('content')
<div class="card">
    <h1>Edit Proyek</h1>
    <form method="post" action="{{ route('projects.update', $project) }}">
        @csrf
        @method('PUT')
        @include('projects._form', ['project' => $project])
        <p>
            <button type="submit">Simpan perubahan</button>
            <a class="btn sec" href="{{ route('projects.show', $project) }}">Batal</a>
        </p>
    </form>
</div>
@endsection
