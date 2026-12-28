@extends('layouts.app')

@section('content')
<div class="dashboard">
    <div class="card">
        <h1>Bine ai venit, {{ auth()->user()->name }}</h1>
        <p>Ești autentificat cu emailul <strong>{{ auth()->user()->email }}</strong>.</p>
        <form action="{{ route('logout') }}" method="POST" style="margin-top: 20px; display: inline-block;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</div>
@endsection
