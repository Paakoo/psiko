@extends('layouts.admin')

@section('title', 'Pengaturan Tes ' . $testType->name)

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Pengaturan Tes {{ $testType->name }}</h1>

    <div class="card">
        <form action="{{ route('admin.test-settings.update', $testType->slug) }}" method="POST">
            @csrf

            <div style="background: #eff6ff; padding: 16px; border-radius: 6px; margin-bottom: 24px; border-left: 4px solid #0ea5e9;">
                <h3 style="margin-bottom: 8px; color: #1e40af;">ℹ️ Informasi Tes</h3>
                <p style="margin-bottom: 4px;"><strong>Jenis:</strong> {{ $testType->name }}</p>
                <p style="margin-bottom: 4px;"><strong>Tipe:</strong> 
                    @if($testType->type == 'multiple_choice')
                        Pilihan Ganda
                    @elseif($testType->type == 'arithmetic')
                        Aritmatika
                    @elseif($testType->type == 'drawing')
                        Upload Gambar
                    @endif
                </p>
                <p><strong>Slug:</strong> {{ $testType->slug }}</p>
            </div>

            <div class="form-group">
                <label for="time_limit">Batas Waktu (Menit)</label>
                <input type="number" 
                       id="time_limit" 
                       name="time_limit" 
                       value="{{ old('time_limit', $settings['time_limit']) }}" 
                       min="1" 
                       required
                       placeholder="Contoh: 60">
                <small style="color: #6b7280; display: block; margin-top: 4px;">
                    Durasi waktu yang diberikan kepada peserta untuk mengerjakan tes ini
                </small>
                @error('time_limit')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="passing_score">Nilai Kelulusan (%)</label>
                <input type="number" 
                       id="passing_score" 
                       name="passing_score" 
                       value="{{ old('passing_score', $settings['passing_score']) }}" 
                       min="0" 
                       max="100" 
                       required
                       placeholder="Contoh: 70">
                <small style="color: #6b7280; display: block; margin-top: 4px;">
                    Nilai minimum untuk dinyatakan lulus (0-100)
                </small>
                @error('passing_score')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="max_attempts">Maksimal Percobaan</label>
                <input type="number" 
                       id="max_attempts" 
                       name="max_attempts" 
                       value="{{ old('max_attempts', $settings['max_attempts']) }}" 
                       min="1" 
                       required
                       placeholder="Contoh: 1">
                <small style="color: #6b7280; display: block; margin-top: 4px;">
                    Jumlah maksimal peserta dapat mengulang tes
                </small>
                @error('max_attempts')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            @if($testType->type == 'multiple_choice')
            <div class="form-group">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" 
                           name="shuffle_questions" 
                           value="1" 
                           {{ old('shuffle_questions', $settings['shuffle_questions']) ? 'checked' : '' }}
                           style="width: auto; margin-right: 10px;">
                    <span>Acak Urutan Soal</span>
                </label>
                <small style="color: #6b7280; display: block; margin-top: 4px;">
                    Soal akan ditampilkan dengan urutan acak untuk setiap peserta
                </small>
            </div>
            @endif



            <div style="display: flex; gap: 10px; margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                <button type="submit" class="btn btn-success">Simpan Pengaturan</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <div class="card" style="margin-top: 20px; background: #fef3c7; border-left: 4px solid #f59e0b;">
        <h3 style="margin-bottom: 12px; color: #92400e;">⚠️ Catatan Penting</h3>
        <ul style="margin-left: 20px; color: #78350f; line-height: 1.8;">
            <li>Pengaturan ini berlaku untuk semua kegiatan yang menggunakan tes {{ $testType->name }}</li>
            <li>Perubahan tidak akan mempengaruhi tes yang sedang berlangsung</li>
            <li>Pastikan untuk menguji pengaturan sebelum menggunakannya dalam kegiatan resmi</li>
        </ul>
    </div>
</div>
@endsection
