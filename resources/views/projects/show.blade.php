@extends('layouts.app')

@section('content')
<div class="jumbotron jumbotron-fluid">
    <div class="container">
        <h1>{{ $projects->title }}</h1>
        <small>Tanggal: {{ $projects->created_at }}</small>
        <p class="mt-3">{{ $projects->description }}</p>
        <hr>
        <a href="{{ route('projects.edit', $projects->id) }}" class="btn btn-primary">Edit</a>

        <form action="{{ route('projects.destroy', $projects->id) }}" method="POST" style="display:inline" 
        onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
        </form>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Kembali ke Daftar Proyek</a>
    </div>
</div>
@endsection


