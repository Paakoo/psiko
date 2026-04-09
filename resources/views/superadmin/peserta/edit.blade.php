@extends('layouts.admin')

@section('title', 'Edit Peserta')

@section('content')
<div style="margin-bottom: 24px;">
    <a href="{{ route('superadmin.peserta.index') }}" style="color: #3b82f6; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; margin-bottom: 12px;">
        ← Kembali ke Daftar Peserta
    </a>
    <h1 style="margin: 0;">✏️ Edit Peserta</h1>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('superadmin.peserta.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Nama Lengkap <span style="color: #ef4444;">*</span></label>
            <input type="text" 
                   id="name" 
                   name="name" 
                   class="form-control @error('name') is-invalid @enderror" 
                   value="{{ old('name', $user->name) }}" 
                   required 
                   placeholder="Masukkan nama lengkap peserta">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email <span style="color: #ef4444;">*</span></label>
            <input type="email" 
                   id="email" 
                   name="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   value="{{ old('email', $user->email) }}" 
                   required 
                   placeholder="contoh@email.com">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small style="color: #6b7280; font-size: 0.875rem; display: block; margin-top: 4px;">
                Email akan digunakan untuk login peserta
            </small>
        </div>

        <div style="background: #eff6ff; padding: 16px; border-radius: 8px; border-left: 4px solid #3b82f6; margin: 20px 0;">
            <h4 style="margin: 0 0 8px 0; color: #1e40af; font-size: 0.875rem;">🔒 Ganti Password</h4>
            <p style="margin: 0; color: #6b7280; font-size: 0.875rem;">Kosongkan jika tidak ingin mengubah password</p>
        </div>

        <div class="form-group">
            <label for="password">Password Baru</label>
            <input type="password" 
                   id="password" 
                   name="password" 
                   class="form-control @error('password') is-invalid @enderror" 
                   placeholder="Minimal 8 karakter (kosongkan jika tidak diubah)">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <input type="password" 
                   id="password_confirmation" 
                   name="password_confirmation" 
                   class="form-control" 
                   placeholder="Ulangi password baru">
        </div>

        <div style="display: flex; gap: 12px; margin-top: 24px;">
            <button type="submit" class="btn" style="background: #10b981; color: white;">
                💾 Update Peserta
            </button>
            <a href="{{ route('superadmin.peserta.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
