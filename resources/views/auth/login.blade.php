@extends('layouts.app')

@section('title', 'Login - TIX ID')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <h2>Masuk ke TIX ID</h2>
        <p class="subtitle">Silakan masuk dengan akun yang telah terdaftar</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label Safe for="email">Alamat Email</label>
                <input id="email" class="form-control" type="email" name="email" :value="old('email')" required autofocus placeholder="contoh@email.com">
                @if($errors->has('email'))
                    <span class="error-text">{{ $errors->first('email') }}</span>
                @endif
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input id="password" class="form-control" type="password" name="password" required placeholder="Masukkan kata sandi Anda">
                @if($errors->has('password'))
                    <span class="error-text">{{ $errors->first('password') }}</span>
                @endif
            </div>

            <button type="submit" class="auth-btn">
                MASUK
            </button>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
        </div>
    </div>
</div>
@endsection