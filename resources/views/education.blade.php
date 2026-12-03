@extends('layouts.portfolio')
@section('title', 'Education')
@section('content')
    <h1>Riwayat Pendidikan:</h1>
    <ul>
        @foreach ($educations as $edu)
            <li>
                <strong>{{ $edu->institution }}</strong>
                @if($edu->major) — {{ $edu->major }} @endif
                @if($edu->degree) ({{ $edu->degree }}) @endif
                | {{ $edu->start_year }} – {{ $edu->end_year ?? 'Sekarang' }}
            </li>
        @endforeach
    </ul>
@endsection