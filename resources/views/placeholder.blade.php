@extends('layouts.app')

@section('title', $title)

@section('content')
<main class="container">
    <h1>{{ $title }}</h1>

    <section class="panel">
        <div class="alert alert-info">
            {{ $message }}
        </div>

        <a class="btn btn-secondary" href="{{ route('home') }}">
            Torna alla dashboard
        </a>
    </section>
</main>
@endsection
