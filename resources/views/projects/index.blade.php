@extends('layouts.portfolio')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Latihan Project</h2>

    <form action="{{ route('projects.index') }}" method="GET" class="row g-3 mb-4 align-items-center">
        @auth
            <div class="mb-3">
                <a href="{{ route('projects.create') }}" class="btn btn-primary">    
                    + Tambah Project
                </a>
            </div>
        @endauth
        <div class="col-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul project..." class="form-control">
        </div>

        <div class="col-auto">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
        </div>
        
        <input type="hidden" name="perPage" value="{{ request('perPage', 10) }}">
        
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request('search') || request('status') || request('perPage'))
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>

        <div class="col-auto ms-auto d-flex align-items-center gap-2">
            <label for="perPage" class="col-form-label">Tampilkan:</label>
            <select name="perPage" id="perPage" onchange="this.form.submit()" class="form-select w-auto">
                <option value="5" {{ request('perPage') == 5 ? 'selected' : '' }}>5</option>
                <option value="10" {{ request('perPage') == 10 || !request('perPage') ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('perPage') == 25 ? 'selected' : '' }}>25</option>
            </select>
            <span>data</span>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th style="width: 70px;" class="text-center">No</th>
                <th>Judul Project</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Thumbnail</th>
            @auth
                <th>Aksi</th>
            @endauth
            </tr>
        </thead>
        <tbody>
            @forelse ($projects as $index => $project)
                <tr>
                    {{-- Indikator Berhasil: Nomor urut berkelanjutan antar halaman (tidak reset ke 1) --}}
                    <td class="text-center">{{ $projects->firstItem() + $index }}</td>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->description }}</td>
                    <td>{{ $project->status }}</td>

                    <td>
                        @if ($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                alt="{{ $project->title }}"
                                style="max-height: 60px;"
                                class="img-thumbnail">
                        @else
                            <span class="text-muted">-</span>
                         @endif
                    </td>
                    @auth
                    <td>
                        <a href="{{ route('projects.show', $project->id) }}"
                            class="btn btn-sm btn-info text-white">Detail</a>
                        <a href="{{ route('projects.edit', $project->id) }}"
                            class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('projects.destroy', $project->id) }}"
                            method="POST" style="display:inline"
                            onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                    @endauth
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Data project tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-4">
        {{ $projects->links() }}
    </div>
</div>
@endsection