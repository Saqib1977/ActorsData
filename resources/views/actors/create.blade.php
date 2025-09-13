@extends('layout')

@section('content')
    <h2>Submit Actor Information</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('actors.store') }}">
        @csrf
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required>{{ old('description') }}</textarea>
            <div class="form-text">Please enter your first name and last name, and also provide your address.</div>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection
