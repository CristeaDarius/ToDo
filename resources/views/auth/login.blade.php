@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <h2>Autentificare</h2>
        @if ($errors->any())
            <div class="error">{{ $errors->first('email') }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Parolă</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit">Autentificare</button>
        </form>
        <div class="link">
            Nu ai cont? <a href="{{ route('register') }}">Creează-un cont</a>
        </div>
    </div>
</div>
@endsection
