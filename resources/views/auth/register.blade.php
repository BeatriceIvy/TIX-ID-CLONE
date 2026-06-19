@extends('layouts.app')

@section('title', 'Daftar Akun - TIX ID')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <h2>Daftar TIX ID</h2>
        <p class="subtitle">Buat akun gratis Anda untuk mulai memesan tiket</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input id="name" class="form-control" type="text" name="name" :value="old('name')" required autofocus placeholder="Nama lengkap Anda">
                @if($errors->has('name'))
                    <span class="error-text">{{ $errors->first('name') }}</span>
                @endif
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input id="email" class="form-control" type="email" name="email" :value="old('email')" required placeholder="contoh@email.com">
                @if($errors->has('email'))
                    <span class="error-text">{{ $errors->first('email') }}</span>
                @endif
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input id="password" class="form-control" type="password" name="password" required placeholder="Minimal 8 karakter">
                @if($errors->has('password'))
                    <span class="error-text">{{ $errors->first('password') }}</span>
                @endif
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required placeholder="Ulangi kata sandi Anda">
            </div>

            <button type="submit" class="auth-btn">
                DAFTAR AKUN
            </button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>
</div>
@endsection