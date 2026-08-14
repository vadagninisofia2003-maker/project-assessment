<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Project Manager')</title>

    <!-- Link the shared CSS file -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>

    <!-- Website header and navigation -->
    <header>

        <div class="container">

            <h1>Project Manager</h1>

            <nav>

                <a href="/projects">All Projects</a>

                @if (auth()->check())

                    <a href="/projects/create">Add Project</a>

                    <!-- Logout uses POST for security -->
                    <form method="POST" action="/logout">

                        @csrf

                        <button type="submit">Logout</button>

                    </form>

                @else

                    <a href="/login">Login</a>

                    <a href="/register">Register</a>

                @endif

            </nav>

        </div>

    </header>


    <!-- Main page content -->
    <main>

        <div class="container">

            <!-- Display a success message after actions such as
                 creating or updating a project -->
            @if (session('success'))

                <div class="success">

                    {{ session('success') }}

                </div>

            @endif


            <!-- Display validation errors -->
            @if ($errors->any())

                <div class="error">

                    <strong>Please correct the following errors:</strong>

                    <ul>

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            <!-- Individual pages insert their content here -->
            @yield('content')

        </div>

    </main>

</body>

</html>