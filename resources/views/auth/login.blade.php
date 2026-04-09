@extends('layouts.app')

@section('title', 'Login - Aplikasi Psikotes')

@section('content')
<div style="max-width: 400px; margin: 100px auto;">
    <div class="card">
        <h2 style="margin-bottom: 24px; text-align: center; color: #2563eb;">Login Psikotes</h2>
        
        <form action="/login" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="remember" style="width: auto;">
                    <span>Ingat Saya</span>
                </label>
            </div>

            <button type="submit" class="btn" style="width: 100%;">Login</button>
        </form>
    </div>
</div>
@endsection
