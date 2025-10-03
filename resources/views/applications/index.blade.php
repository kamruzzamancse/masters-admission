@extends('layouts.app')

@section('content')
    <h1>Your Applications</h1>

    <a href="{{ route('application.create') }}">➕ Create New Application</a>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <ul>
        @forelse($applications as $app)
            <li>
                <strong>{{ $app->program }}</strong> — Status: {{ $app->status }}
                <a href="{{ route('application.show', $app) }}">View</a>
            </li>
        @empty
            <li>No applications yet.</li>
        @endforelse
    </ul>
@endsection
