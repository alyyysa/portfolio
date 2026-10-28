@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Latihan Project</h2>

    {{-- Form Pencarian & Dropdown Jumlah Data per Halaman (5, 10, 25) --}}
    <form action="{{ route('projects.index') }}" method="GET" class="row g-3 mb-4 align-items-center">
        <div class="col-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul project..." class="form-control">
        </div>
        
        {{-- Simpan nilai perPage agar tidak hilang saat mencari --}}
        <input type="hidden" name="perPage" value="{{ request('perPage', 10) }}">
        
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request('search') || request('perPage'))
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>

        {{-- Pilihan Jumlah Data per Halaman --}}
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

    {{-- Tabel Data --}}
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th style="width: 70px;" class="text-center">No</th>
                <th>Judul Project</th>
                <th>Deskripsi</th>
                <th>Status</th>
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
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Data project tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Navigasi Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $projects->links() }}
    </div>
</div>
@endsection