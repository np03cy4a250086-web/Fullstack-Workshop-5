<article class="course-card">
    @if (!empty($course['Image']))
        @php
            $imgSrc = $course['Image'];
            if (strpos($imgSrc, 'http') !== 0) {
                $imgSrc = 'uploads/' . $imgSrc;
            }
        @endphp
        <img src="{{ $imgSrc }}" alt="{{ $course['AltText'] ?? '' }}">
    @endif
    <div class="card-info">
        <h3>{{ $course['Title'] }}</h3>
        <p>{{ $course['Description'] }}</p>
        <p>
            Category: {{ $course['CategoryName'] ?? 'None' }}<br>
            Level: {{ $course['Level'] ?? 'None' }}<br>
            Length: {{ formatDuration($course['Length']) }}
        </p>
        <a href="edit.php?id={{ (int) $course['CourseID'] }}">Edit</a> |
        <a href="delete.php?id={{ (int) $course['CourseID'] }}">Delete</a>
    </div>
</article>