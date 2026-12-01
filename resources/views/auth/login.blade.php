@extends('layouts.auth')
@section('title', 'Sign In')
@section('content')
<h1>Welcome Back</h1>
<p class="lead">Sign in to your Waresync account to manage your operations.</p>

<form method="POST" action="{{ route('login.store') }}">
    @csrf
    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
               @class(['invalid' => $errors->has('email')]) @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-err" @endif>
        @error('email')<p class="msg" id="email-err" role="alert">{{ $message }}</p>@enderror
    </div>

    <x-password-field name="password" label="Password"/>

    <div class="row">
        <label class="check"><input type="checkbox" name="remember" value="1" @checked(old('remember'))><span>Remember me</span></label>
        <a href="{{ route('password.request') }}">Forgot password?</a>
    </div>

    <button class="btn" type="submit">Sign In</button>
</form>

@if (config('waresync.registration'))
    <p class="alt">Don't have an account? <a href="{{ route('register') }}">Sign up</a></p>
@endif
@endsection
