@extends('layouts.app')

@section('title', 'Login Praktikum')

@section('content')

<h2>Login</h2>

@if($errors->any())
    <p>{{ $errors->first() }}</p>
@endif

<form action="/login" method="POST">
    @csrf

    <p>
        Email:
        <input type="email" name="email" required>
    </p>

    <p>
        Password:
        <input type="password" name="password" required>
    </p>

    <button type="submit">Masuk</button>
</form>

@endsection