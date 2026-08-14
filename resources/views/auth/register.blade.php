@extends('layouts.app')

@section('title', 'Register')

@section('content')

    <!-- Registration page heading -->
    <h2>Create an Account</h2>

    <!-- Registration form -->
    <form method="POST" action="/register">

        @csrf

        <!-- Username -->
        <label for="username">Username:</label>

        <input
            type="text"
            id="username"
            name="username"
            value="{{ old('username') }}"
            required
        >

        <br><br>


        <!-- Email address -->
        <label for="email">Email:</label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
        >

        <br><br>


        <!-- Password -->
        <label for="password">Password:</label>

        <input
            type="password"
            id="password"
            name="password"
            required
        >

        <br><br>


        <!-- Password confirmation -->
        <label for="password_confirmation">
            Confirm password:
        </label>

        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            required
        >

        <br><br>


        <!-- Submit registration form -->
        <button type="submit">
            Register
        </button>

    </form>


    <!-- Link to login for existing users -->
    <p>
        Already have an account?
        <a href="{{ url('/login') }}">
            Log in
        </a>
    </p>

@endsection