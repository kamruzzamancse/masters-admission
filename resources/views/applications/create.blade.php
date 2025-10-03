@extends('layouts.app')

@section('content')
    <h1>Create Application</h1>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('application.store') }}">
        @csrf
        <div>
            <label>Program:</label>
            <input type="text" name="program" value="{{ old('program') }}" required>
        </div>

        <div>
            <label>Additional Info:</label>
            <textarea name="additional_info">{{ old('additional_info') }}</textarea>
        </div>

        <button type="submit">Save</button>
    </form>
@endsection
