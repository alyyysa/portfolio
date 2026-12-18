@extends('layouts.portfolio')

@section('content')
<div class="container py-3">
    {{-- Tombol Kembali --}}
    <a href="{{ route('portfolio.projects') }}" class="btn btn-outline-secondary btn-sm mb-4">
        &larr; Kembali ke Daftar Portofolio
    </a>

    {{-- Detail Informasi Proyek --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <h1 class="fw-bold mb-2">{{ $project->title }}</h1>
            <p class="text-muted mb-3">
                <small>Dibuat pada: {{ $project->created_at->format('d M Y, H:i') }}</small>
                @if ($project->project_date)
                    <small class="ms-3">Tanggal Project: {{ \Carbon\Carbon::parse($project->project_date)->format('d M Y') }}</small>
                @endif
            </p>

            {{-- Thumbnail Utama --}}
            @if ($project->thumbnail)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $project->thumbnail) }}"
                         alt="{{ $project->title }}"
                         class="img-fluid rounded shadow-sm"
                         style="max-height: 400px; width: 100%; object-fit: cover;">
                </div>
            @endif

            {{-- Deskripsi Proyek --}}
            <h5 class="fw-semibold">Deskripsi:</h5>
            <p class="text-secondary leading-relaxed" style="white-space: pre-line;">{{ $project->description }}</p>
        </div>
    </div>

    {{-- Bagian Gallery Grid (Slide 27) --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h4 class="fw-bold mb-0">Galeri Foto Proyek</h4>
            <small class="text-muted">Kumpulan dokumentasi dan gambar terkait proyek ini</small>
        </div>
        <div class="card-body p-4">
            @if ($project->images->count() > 0)
                <div class="row g-3">
                    @foreach ($project->images as $img)
                        <div class="col-12 col-sm-6 col-md-4">
                            <div class="card h-100 shadow-sm border overflow-hidden">
                                <img src="{{ asset('storage/' . $img->image) }}"
                                     alt="{{ $img->caption ?? 'Dokumentasi Proyek' }}"
                                     class="card-img-top"
                                     style="height: 220px; width: 100%; object-fit: cover;">
                                @if ($img->caption)
                                    <div class="card-body p-2 bg-light text-center">
                                        <span class="text-dark fw-medium small">{{ $img->caption }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted fst-italic mb-0">Belum ada gambar di galeri proyek ini.</p>
            @endif
        </div>
    </div>
</div>
@endsection
