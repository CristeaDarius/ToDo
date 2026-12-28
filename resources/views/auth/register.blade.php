@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <h2>Înregistrare</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label for="name">Nume</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Parolă</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirmă parola</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required>
            </div>
            <button type="submit">Creează contul</button>
        </form>
        <div class="link">
            Ai deja cont? <a href="{{ route('login') }}">Autentifică-te</a>
        </div>
    </div>
</div>
@endsection
