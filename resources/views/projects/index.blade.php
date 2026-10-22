@extends('layouts.app') 

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Projects</h2>

    <form action="{{ route('projects.index') }}" method="GET" class="row g-3 mb-4 align-items-center">
        <div class="col-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari project..." class="form-control">
        </div>
        <input type="hidden" name="perPage" value="{{ request('perPage', 10) }}">
        
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if(request('search') || request('perPage'))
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
                <th>No</th>
                <th>Judul Project</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($projects as $index => $project)
                <tr>
                    <td class="text-center" style="width: 50px;">{{ $projects->firstItem() + $index }}</td>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->status ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-4">
        {{ $projects->links() }}
    </div>
</div>
@endsection