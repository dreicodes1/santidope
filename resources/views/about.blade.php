@extends('app')

@section('contents')
    <h1>Welcome to the About Page</h1>
    @foreach ($names as $name)
        <p>{{ $name }}</p>
    @endforeach
@endsection
