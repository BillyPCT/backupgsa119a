@extends('layouts.navbar')

@section('title','Login')

@section('content')

<div class="container">

<div class="left">
<h1>MyShop</h1>
<p>Login untuk mulai belanja produk terbaik dengan harga murah.</p>
</div>

<div class="right">

<h2>Login</h2>

<form action="/login" method="POST">
@csrf

<div class="input-group">
<input type="text" name="name" required>
<label>Username</label>
</div>

<div class="input-group">
<input type="password" name="password" required>
<label>Password</label>
</div>

<button class="btn">Login</button>

<p class="link">
Belum punya akun?
<a href="/register">Register</a>
</p>

</form>

</div>

</div>

@endsection