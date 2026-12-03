@extends('layouts.portfolio')
@section('title', 'Experience')
@section('content')
    <h1>Pengalaman:</h1>
    <ul>
        @foreach ($experiences as $exp)
            <li>
                <strong>{{ $exp->title }}</strong>
                @if($exp->company) — {{ $exp->company }} @endif
                | {{ $exp->start_year }} – {{ $exp->end_year ?? 'Sekarang' }}
                @if($exp->description)
                    <p>{{ $exp->description }}</p>
                @endif
            </li>
        @endforeach
    </ul>
@endsection