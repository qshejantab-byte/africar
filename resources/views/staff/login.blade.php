@extends('staff.frame')
@section('title', 'Sign in')
@section('page')
    <div class="desk-login">
        <h1>Booking desk</h1>
        <form class="book-fields" method="post">
            @csrf
            <x-text-field name="email" label="Email" type="email" required autofocus autocomplete="username" />
            <x-text-field name="password" label="Password" type="password" required autocomplete="current-password" />
            <button class="button">Sign in</button>
        </form>
    </div>
@endsection
