@extends('layouts.portfolio')

@section('content')
<div class="jumbotron jumbotron-fluid">
    <div class="container">
        <h1>Add Project</h1>
        <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">       
            @csrf
            <div class="form-group mb-3">
                <label for="title">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="form-group mb-3">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" rows="5" name="description" required></textarea>
            </div>
            <div class="mb-3">
                <label for="thumbnail" class="form-label">Thumbnail Project</label>
    
                @if ($projects->thumbnail)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $projects->thumbnail) }}" 
                            alt="Thumbnail saat ini"
                            style="max-height: 150px;" 
                            class="img-thumbnail">
                        <p class="text-muted small mt-1">Thumbnail saat ini</p>
                    </div>
                @endif

                <input type="file" 
                    name="thumbnail" 
                    id="thumbnail" 
                    class="form-control @error('thumbnail') is-invalid @enderror"
                    accept="image/*">
    
                @error('thumbnail')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-warning">Submit</button>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary ms-2">Kembali</a>
        </form>
    </div>
</div>
@endsection



