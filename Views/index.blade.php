@extends('layout')

@section('title', 'LearnNest - Online Learning Platform')

@section('styles')
<style>
    .search-bar { margin-bottom: 20px; display: flex; gap: 10px; align-items: center; }
    .search-bar input, .search-bar select { padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
    .search-bar button { padding: 8px 15px; background: #21856b; color: white; border: none; border-radius: 5px; cursor: pointer; }
    .pagination { margin-top: 30px; text-align: center; }
    .pagination a { display: inline-block; padding: 8px 12px; margin: 0 5px; background: white; border: 1px solid #e2ebe6; border-radius: 5px; text-decoration: none; color: #263b35; font-weight: bold; }
    .pagination a.active { background: #21856b; color: white; border-color: #21856b; }
    .pagination a:hover { background: #dcefe8; }
</style>
@endsection

@section('content')
<div class="page-container">
    <main>
        <section class="section" id="courses">
            <h2>Explore Our Courses</h2>

            <form method="get" action="index.php" class="search-bar">
                <input type="search" name="q" placeholder="Search courses..." value="{{ $search }}">
                <select name="filter">
                    <option value="">All Categories</option>
                    @foreach ($allCategories as $cat)
                        <option value="{{ $cat['CategoryID'] }}" @if ($filter == $cat['CategoryID']) selected @endif>
                            {{ $cat['CategoryName'] }}
                        </option>
                    @endforeach
                </select>
                <button type="submit">Search</button>
                <a href="index.php" style="font-size: 14px; color: #21856b; margin-left: 10px;">Reset</a>
            </form>

            <div class="course-container">
                @forelse ($featuredCourses as $course)
                    @include('partials.course-card', ['course' => $course])
                @empty
                    <p>No resources match your search.</p>
                @endforelse
            </div>

            @if ($totalPages > 1)
                <div class="pagination">
                    @for ($i = 1; $i <= $totalPages; $i++)
                        @php
                            $linkParams = ['page' => $i];
                            if ($search !== '') $linkParams['q'] = $search;
                            if ($filter !== '') $linkParams['filter'] = $filter;
                            $url = 'index.php?' . http_build_query($linkParams);
                        @endphp
                        <a href="{{ $url }}" class="{{ $i === $page ? 'active' : '' }}">{{ $i }}</a>
                    @endfor
                </div>
            @endif
        </section>

        <section class="section">
            <h2>Course at a Glance</h2>
            <p class="description">A quick list of all available courses.</p>
            <div class="resource-card">
                <ul>
                    @foreach ($courseSummaries as $summary)
                        <li>{{ $summary }}</li>
                    @endforeach
                </ul>
                <p><strong>Total study time: {{ $totalWeeks }} weeks</strong></p>
            </div>
        </section>

        <section class="section" id="resources">
            <h2>Study Resources</h2>
            <p class="description">Find useful materials to make learning easier.</p>

            <div class="resource-container">
                <article class="resource-card">
                    <h3>📘 Study Materials</h3>
                    <p>Find helpful notes and learning materials for different subjects.</p>
                    <a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">View Materials →</a>
                </article>
                <article class="resource-card">
                    <h3>📚 Digital Library</h3>
                    <p>Explore free online textbooks and educational reading materials.</p>
                    <a href="https://openstax.org/" target="_blank" rel="noopener noreferrer">Visit Library →</a>
                </article>
                <article class="resource-card">
                    <h3>💻 Coding Practice</h3>
                    <p>Improve your programming skills through practical coding exercises.</p>
                    <a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">Start Learning →</a>
                </article>
                <article class="resource-card">
                    <h3>📝 Exam Preparation</h3>
                    <p>Use revision guides and practice materials to prepare for examinations.</p>
                    <a href="https://www.bbc.co.uk/bitesize" target="_blank" rel="noopener noreferrer">Explore Guides →</a>
                </article>
            </div>
        </section>
    </main>

    <aside>
        <section class="side-card">
            <h3>📣 Latest Updates</h3>
            <article>
                <h4>Welcome to LearnNest</h4>
                <p>Start exploring our courses and learning materials.</p>
            </article>
            <article>
                <h4>New Resources Added</h4>
                <p>Check out the latest study resources available.</p>
            </article>
        </section>

        <section class="side-card">
            <h3>⭐ Learning Tips</h3>
            <ul>
                <li>Create a study timetable.</li>
                <li>Set achievable goals.</li>
                <li>Take short breaks.</li>
                <li>Review your notes.</li>
                <li>Practise every day.</li>
            </ul>
        </section>

        <section class="side-card">
            <h3>Helpful Websites</h3>
            <ul>
                <li><a href="https://www.coursera.org/" target="_blank" rel="noopener noreferrer">Coursera</a></li>
                <li><a href="https://www.edx.org/" target="_blank" rel="noopener noreferrer">edX</a></li>
                <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">W3Schools</a></li>
                <li><a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">Khan Academy</a></li>
            </ul>
        </section>

        <figure class="side-image">
            <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=500" alt="Books and study materials on a desk">
            <figcaption>Make time for learning every day.</figcaption>
        </figure>
    </aside>
</div>
@endsection