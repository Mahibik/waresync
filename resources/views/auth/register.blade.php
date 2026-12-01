@extends('layouts.auth')
@section('title', 'Create Account')
@section('content')
<h1>Create Your Account</h1>
<p class="lead">Join Waresync and simplify your warehouse operations.</p>

<form method="POST" action="{{ route('register.store') }}">
    @csrf
    <div class="field">
        <label for="name">Full name</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
               @class(['invalid' => $errors->has('name')]) @if ($errors->has('name')) aria-invalid="true" aria-describedby="name-err" @endif>
        @error('name')<p class="msg" id="name-err" role="alert">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
               @class(['invalid' => $errors->has('email')]) @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-err" @endif>
        @error('email')<p class="msg" id="email-err" role="alert">{{ $message }}</p>@enderror
    </div>

    <x-password-field name="password" label="Password" autocomplete="new-password"/>
    <x-password-field name="password_confirmation" label="Confirm password" autocomplete="new-password"/>

    <div class="field">
        <label class="check"><input type="checkbox" name="terms" value="1" required @checked(old('terms'))><span>I agree to the Terms of Service</span></label>
        @error('terms')<p class="msg" role="alert">{{ $message }}</p>@enderror
    </div>

    <button class="btn" type="submit">Create Account</button>
</form>
<p class="alt">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
