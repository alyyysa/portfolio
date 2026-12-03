@extends('layouts.portfolio')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Profil Saya</h2>

    <table class="table table-bordered w-50">
        <tr>
            <th>Nama</th>
            <td>{{ Auth::user()->name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ Auth::user()->email }}</td>
        </tr>
        <tr>
            <th>Terdaftar sejak</th>
            <td>{{ Auth::user()->created_at->format('d M Y') }}</td>
        </tr>
    </table>
</div>
@endsection