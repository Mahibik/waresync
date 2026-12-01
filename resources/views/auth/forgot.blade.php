@extends('layouts.auth')
@section('title', 'Forgot Password')
@section('content')
<h1>Forgot your password?</h1>
<p class="lead">Password resets are handled by your Waresync administrator. Ask them to set a new password from the Users page, then sign in again.</p>
<a class="btn" href="{{ route('login') }}">Back to Sign In</a>
@endsection
