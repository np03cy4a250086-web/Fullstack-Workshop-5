@extends('layout')

@section('title', 'Delete Course')

@section('styles')
<style>
    .confirm-container { max-width: 500px; margin: 80px auto; background: white; padding: 40px; border-radius: 11px; border: 1px solid #e2ebe6; text-align: center; }
    .confirm-container h2 { margin-bottom: 20px; color: #c62828; }
    .confirm-container p { margin-bottom: 25px; font-size: 16px; }
    .error { background: #ffebee; color: #c62828; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
    .btn-group { display: flex; justify-content: center; gap: 15px; }
    .btn-delete { background-color: #c62828; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; }
    .btn-delete:hover { background-color: #b71c1c; }
    .btn-cancel { background-color: #e2ebe6; color: #263b35; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; }
    .btn-cancel:hover { background-color: #d1deda; }
</style>
@endsection

@section('content')
<div class="confirm-container">
    <h2>⚠️ Confirm Deletion</h2>

    @if ($error)
        <p class="error">{{ $error }}</p>
    @endif

    <p>Are you sure you want to permanently delete <strong>{{ $record['Title'] }}</strong>?</p>

    <form method="post" class="btn-group">
        <button type="submit" class="btn-delete">Yes, delete it</button>
        <a href="index.php" class="btn-cancel">Cancel</a>
    </form>
</div>
@endsection