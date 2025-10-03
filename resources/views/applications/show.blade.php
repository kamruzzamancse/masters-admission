@extends('layouts.app')

@section('content')
    <h1>Application #{{ $application->id }}</h1>

    <p><strong>Program:</strong> {{ $application->program }}</p>
    <p><strong>Status:</strong> {{ $application->status }}</p>
    <p><strong>Transaction ID:</strong> {{ $application->transaction_id ?? 'Not provided' }}</p>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    {{-- যদি draft অবস্থায় থাকে, তাহলে submit form দেখাবে --}}
    @if($application->status === 'draft')
        <form method="POST" action="{{ route('application.submit', $application) }}">
            @csrf
            <label>Transaction ID:</label>
            <input type="text" name="transaction_id" required>
            <button type="submit">Submit Application</button>
        </form>
    @endif
@endsection
