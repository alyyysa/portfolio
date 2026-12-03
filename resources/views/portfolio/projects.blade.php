@extends('layouts.portfolio')

@section('content')
<div class="container">
    <h2 class="mb-4">Daftar Portofolio Project</h2>

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Form Search, Filter & Sorting --}}
    <form method="GET" action="{{ route('portfolio.projects') }}" class="row g-2 mb-4">
        <div class="col-md-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Cari project...">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="technology" class="form-select">
                <option value="">Semua teknologi</option>
                @foreach ($technologies as $t)
                    <option value="{{ $t->slug }}" @selected(request('technology') === $t->slug)>
                        {{ $t->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="sort" class="form-select">
                <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru (Input)</option>
                <option value="terlama" @selected(request('sort') === 'terlama')>Terlama (Input)</option>
                <option value="tanggal_terbaru" @selected(request('sort') === 'tanggal_terbaru')>Tanggal Proyek Terbaru</option>
                <option value="tanggal_terlama" @selected(request('sort') === 'tanggal_terlama')>Tanggal Proyek Terlama</option>
                <option value="az" @selected(request('sort') === 'az')>Judul A-Z</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary w-100">Cari</button>
            @if (request()->hasAny(['search', 'category', 'technology', 'sort']))
                <a href="{{ route('portfolio.projects') }}" class="btn btn-outline-secondary" title="Reset Filter">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Info Hasil Ditemukan & Filter Aktif --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">
            Ditemukan <strong>{{ $projects->total() }}</strong> project
            @if (request('search'))
                dengan kata kunci <em>"{{ request('search') }}"</em>
            @endif
            (Halaman {{ $projects->currentPage() }} dari {{ $projects->lastPage() }})
        </p>
        @if (request()->hasAny(['search', 'category', 'technology', 'sort']))
            <a href="{{ route('portfolio.projects') }}" class="btn btn-sm btn-link text-decoration-none text-danger p-0">
                &times; Hapus semua filter
            </a>
        @endif
    </div>

    @forelse ($projects as $project)
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h3 class="fw-bold">
                            <a href="{{ route('portfolio.projects.show', $project) }}" class="text-decoration-none text-dark">
                                {{ $project->title }}
                            </a>
                        </h3>
                        <p class="text-muted small">Dibuat pada: {{ $project->created_at->format('d M Y') }}</p>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="d-flex gap-2">
                        <a href="{{ route('portfolio.projects.show', $project) }}" class="btn btn-primary btn-sm">
                            Lihat Detail & Galeri &rarr;
                        </a>
                        @auth
                        <form action="{{ route('projects.destroy', $project->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus project ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                        @endauth
                    </div>
                </div>

                <p class="text-secondary mt-2">{{ Str::limit($project->description, 150) }}</p>

                {{-- 1. Tampilkan Thumbnail (Slide 22) --}}
                @if ($project->thumbnail)
                    <div class="mb-3">
                        <a href="{{ route('portfolio.projects.show', $project) }}">
                            <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                 alt="{{ $project->title }}"
                                 class="img-fluid rounded"
                                 style="max-height: 250px; object-fit: cover;">
                        </a>
                    </div>
                @endif

                {{-- 2. Tampilkan Preview Gallery (Multiple Images) (Slide 22) --}}
                @if ($project->images->count() > 0)
                    <div class="mt-3">
                        <h6 class="fw-semibold text-muted">Preview Gallery:</h6>
                        <div class="row g-2">
                            @foreach ($project->images->take(4) as $img)
                                <div class="col-6 col-md-3">
                                    <a href="{{ route('portfolio.projects.show', $project) }}">
                                        <img src="{{ asset('storage/' . $img->image) }}"
                                             alt="{{ $img->caption ?? 'Gallery Image' }}"
                                             class="img-fluid rounded border"
                                             style="height: 140px; width: 100%; object-fit: cover;">
                                    </a>
                                    @if ($img->caption)
                                        <small class="text-muted d-block mt-1 text-center">{{ $img->caption }}</small>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        </div>
    @empty
        <p class="text-muted">Tidak ada project yang cocok.</p>
    @endforelse

    {{-- Link Pagination --}}
    <div class="mt-4">
        {{ $projects->links() }}
    </div>
</div>
@endsection
