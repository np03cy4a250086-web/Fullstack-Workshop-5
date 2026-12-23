<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - LearnNest</title>

    <link rel="stylesheet" href="style.css">
    @yield('styles')
</head>

<body>

    @include('partials.header')

    @yield('content')

    @include('partials.footer')

</body>

</html>