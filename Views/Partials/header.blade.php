<header>
    <div class="logo">LearnNest</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="add.php">Add Course</a>

        @if ($username)
            <span style="font-size: 14px; color: #21856b; font-weight: bold;">Hi, {{ $username }}</span>
            <a href="logout.php">Logout</a>
        @else
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        @endif
    </nav>
</header>