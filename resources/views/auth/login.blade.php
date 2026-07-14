@extends('layouts.app')

@section('title', 'MyUni - Login')
@section('body_class', 'login-body')

@section('content')
<main class="login-page">
    <section class="login-card">
        <div class="app-brand">
            <div class="app-logo">MU</div>

            <div>
                <h1>MyUni</h1>
                <p>Coordinamento date d’esame</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('login.attempt') }}"
            class="form"
        >
            @csrf

            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                required
                autocomplete="email"
                value="{{ old('email') }}"
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                required
                autocomplete="current-password"
            >

            <button type="submit" class="btn btn-primary">
                Accedi
            </button>
        </form>

        <div class="demo-users">
            <p><strong>Utenti demo</strong></p>
            <p>Admin: admin@uni.it</p>
            <p>Docente: mario.rossi@uni.it</p>
            <p>Password: password</p>
        </div>
    </section>
</main>
@endsection
