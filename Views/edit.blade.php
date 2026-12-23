@extends('layout')

@section('title', 'Edit Course')

@section('styles')
<style>
    .form-container { max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 11px; border: 1px solid #e2ebe6; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; }
    .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-family: inherit; }
    .errors { background: #ffebee; color: #c62828; padding: 15px; border-radius: 5px; margin-bottom: 20px; list-style-position: inside; }
    .back-link { display: inline-block; margin-bottom: 20px; color: #21856b; font-weight: bold; }
    .current-image { display: block; max-width: 150px; margin-top: 10px; border-radius: 5px; }
</style>
@endsection

@section('content')
<div class="form-container">
    <a href="index.php" class="back-link">← Back to Courses</a>
    <h2>Edit Course</h2>

    @if ($errors)
        <ul class="errors">
            @foreach ($errors as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Course Title</label>
            <input type="text" id="title" name="title" value="{{ $title }}" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4">{{ $description }}</textarea>
        </div>

        <div class="form-group">
            <label for="categoryid">Category</label>
            <select id="categoryid" name="categoryid" required>
                <option value="">-- Select Category --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat['CategoryID'] }}" @if ($categoryid == $cat['CategoryID']) selected @endif>
                        {{ $cat['CategoryName'] }} ({{ $cat['Level'] }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="length">Length (in weeks)</label>
            <input type="number" id="length" name="length" value="{{ $length }}" required>
        </div>

        <div class="form-group">
            <label for="alttext">Image Alt Text</label>
            <input type="text" id="alttext" name="alttext" value="{{ $alttext }}">
        </div>

        <div class="form-group">
            <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
            <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
            @if (!empty($record['Image']))
                <img src="uploads/{{ $record['Image'] }}" alt="Current Image" class="current-image">
            @endif
        </div>

        <button type="submit" class="main-button">Save Changes</button>
    </form>
</div>
@endsection