@extends('layouts.app')

@section('title', 'Login')

@section('content')

    <!-- Login page heading -->
    <h2>Login</h2>

    <!-- Login form -->
    <form method="POST" action="/login">

        @csrf

        <!-- User email -->
        <label for="email">Email:</label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
        >

        <br><br>


        <!-- User password -->
        <label for="password">Password:</label>

        <input
            type="password"
            id="password"
            name="password"
            required
        >

        <br><br>


        <!-- Submit login form -->
        <button type="submit">
            Login
        </button>

    </form>


    <!-- Link to registration -->
    <p>
        Don't have an account?
        <a href="/register">Register</a>
    </p>


    <!-- Allow users to browse projects without logging in -->
    <p>
        <a href="{{ url('/projects') }}">
            View projects
        </a>
    </p>

@endsection