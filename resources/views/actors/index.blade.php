@extends('layout')

@section('content')
    <h2>Past Submissions</h2>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>First Name</th>
            <th>Address</th>
            <th>Gender</th>
            <th>Height</th>
        </tr>
        </thead>
        <tbody>
        @foreach($actors as $actor)
            <tr>
                <td>{{ $actor->first_name }}</td>
                <td>{{ $actor->address }}</td>
                <td>{{ $actor->gender ?? 'N/A' }}</td>
                <td>{{ $actor->height ?? 'N/A' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
