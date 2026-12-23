@extends('layout')

@section('title', 'Register')

@section('styles')
<style>
    .form-container { max-width: 420px; margin: 60px auto; background: white; padding: 30px; border-radius: 11px; border: 1px solid #e2ebe6; }
    .form-group { margin-bottom: 15px; }
    .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-family: inherit; }
    .error { background: #ffebee; color: #c62828; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
    .main-button { width: 100%; border: none; cursor: pointer; font-size: 15px; }
    .switch-link { display: block; text-align: center; margin-top: 15px; font-size: 13px; color: #21856b; font-weight: bold; }
</style>
@endsection

@section('content')
<div class="form-container">
    <h2>Register</h2>
    @if ($error)
        <p class="error">{{ $error }}</p>
    @endif
    <form method="post">
        <div class="form-group">
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit" class="main-button">Register</button>
    </form>
    <a href="login.php" class="switch-link">Already have an account? Login</a>
</div>
@endsection