@extends('layouts.navbar')

@section('title','Register')

@section('content')

<div class="auth-container">

<h2>Register</h2>
<form action="/register" method="POST">
@csrf

<div class="input-group">
<input type="text" name="name" required>
<label>Nama</label>
</div>

<div class="input-group">
<input type="email" name="email" required>
<label>Email</label>
</div>

<div class="input-group">
<input type="password" name="password" required>
<label>Password</label>
</div>

<button class="btn">Register</button>

<p class="link">
Sudah punya akun?
<a href="/login">Login</a>
</p>

</form>

</div>

@endsection