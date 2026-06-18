@extends('layouts.app')

@section('title', 'HOME')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">
@endpush



@section('content')
    @include('components.hero')
        <div class="container">
            <h1 class="title-content">NOW SHOWING IN CINEMAS</h1>
            <div class="movies-grid">
                @foreach ($movies as $movie)
                    @include('components.card-2', [
                        'id' => $movie->id,
                        'title' => $movie->title,
                        'poster' => $movie->poster,
                    ])
                @endforeach
                </div>
            </div>
@endsection