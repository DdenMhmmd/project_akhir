@extends('layouts.guest.guest-material')

@section('title', 'Login')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- Email -->
    <div class="input-field">
        <i class="material-icons prefix">email</i>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
        <label for="email">Email</label>
    </div>

    <!-- Password -->
    <div class="input-field">
        <i class="material-icons prefix">lock</i>
        <input type="password" name="password" id="password" required>
        <label for="password">Password</label>
    </div>

    <!-- Remember Me -->
    <p>
        <label>
            <input type="checkbox" name="remember" class="filled-in" />
            <span>Remember Me</span>
        </label>
    </p>

    <!-- Forgot Password Link & Submit -->
    <div class="row" style="margin-bottom:0;">
        <div class="col s12">
            <button type="submit" class="btn waves-effect waves-light btn-login">
                Login
                <i class="material-icons right">send</i>
            </button>
        </div>
        <div class="col s12 center-align" style="margin-top:15px;">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="grey-text">Lupa Password?</a>
            @endif
        </div>
    </div>
</form>
@endsection
