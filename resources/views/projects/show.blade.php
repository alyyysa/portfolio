@extends('layouts.portfolio')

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
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Kembali ke Daftar Proyek</a>
    </div>
</div>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <strong>Gallery Project</strong>
        </div>
        <div class="card-body">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('projects.gallery.store', $projects) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="mb-4">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Upload Gambar (maks. 10 file per project)</label>
                    <input type="file"
                           name="images[]"
                           class="form-control @error('images') is-invalid @enderror"
                           multiple
                           accept="image/*">

                    @error('images')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @error('images.*')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Upload Gambar</button>
            </form>

            @if ($projects->images->count() > 0)
                <div class="row g-3">
                    @foreach ($projects->images as $img)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card h-100 shadow-sm">
                                <div class="position-relative">
                                    <img src="{{ asset('storage/' . $img->image) }}"
                                         alt="{{ $img->caption ?? 'Gallery' }}"
                                         class="card-img-top"
                                         style="height: 150px; width: 100%; object-fit: cover;">

                                    <form action="{{ route('projects.gallery.destroy', [$projects, $img]) }}"
                                          method="POST"
                                          class="position-absolute top-0 end-0 m-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Hapus gambar ini?')">
                                            &times;
                                        </button>
                                    </form>
                                </div>
                                <div class="card-body p-2">
                                    {{-- Form Edit Caption (Route PUT - Slide 27) --}}
                                    <form action="{{ route('projects.gallery.update', [$projects, $img]) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="input-group input-group-sm">
                                            <input type="text"
                                                   name="caption"
                                                   class="form-control"
                                                   placeholder="Tulis caption..."
                                                   value="{{ old('caption', $img->caption) }}">
                                            <button class="btn btn-outline-primary" type="submit">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted">Belum ada gambar gallery.</p>
            @endif

        </div>
    </div>
</div>
@endsection
