<h1>Trash Project</h1>

<a href="{{ route('projects.index') }}">&larr; Kembali ke daftar</a>

@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Dihapus pada</th>
        <th>Aksi</th>
    </tr>
    @forelse ($projects as $project)
        <tr>
            <td>{{ $project->id }}</td>
            <td>{{ $project->title }}</td>
            <td>{{ $project->deleted_at }}</td>
            <td>
                <form action="{{ route('projects.restore', $project->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Restore</button>
                </form>

                <form action="{{ route('projects.forceDelete', $project->id) }}" method="POST" style="display:inline;"
                      onsubmit="return confirm('Hapus permanen? Data tidak bisa dikembalikan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete Permanent</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4">Trash kosong.</td>
        </tr>
    @endforelse
</table>