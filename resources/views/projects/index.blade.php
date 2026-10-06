@extends('layouts.app')

@section('content')
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="jumbotron jumbotron-fluid">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Projects</h1>
            <a href="{{ route('projects.trash') }}">Trash ({{ \App\Models\Project::onlyTrashed()->count() }})</a>
            <a href="{{ route('projects.create') }}" class="btn btn-warning">Add Project</a>
        </div>

        @if(count($projects) > 0)
            @foreach ($projects as $project)
                <div class="well p-3 mb-3 border rounded">
                    <h3>
                        <a href="{{ route('projects.show', $project->id) }}">{{ $project->title }}</a>
                    </h3>
                    <small>Tanggal: {{ $project->created_at }}</small>
                </div>
            @endforeach
        @else
            <h3>Tidak ada data.</h3>
        @endif
    </div>
</div>
@endsection


