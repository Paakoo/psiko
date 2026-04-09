@extends('layouts.admin')

@section('title', 'Pengaturan Tes CFIT')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Pengaturan Tes CFIT</h1>

    <div class="card">
        <form action="{{ route('admin.cfit.settings.update') }}" method="POST">
            @csrf

            <div style="background: #eff6ff; padding: 16px; border-radius: 6px; margin-bottom: 24px; border-left: 4px solid #0ea5e9;">
                <h3 style="margin-bottom: 8px; color: #1e40af;">Tentang Tes CFIT</h3>
                <p style="margin-bottom: 4px; line-height: 1.6;"><strong>{{ $testType->name }}</strong></p>
                <p style="line-height: 1.6; color: #475569;">Culture Fair Intelligence Test - Tes kemampuan intelektual yang bebas pengaruh budaya dengan soal pilihan ganda.</p>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="time_limit">Batas Waktu (Menit) <span style="color: #dc2626;">*</span></label>
                    <input type="number" 
                           id="time_limit" 
                           name="time_limit" 
                           value="{{ old('time_limit', $settings['time_limit']) }}" 
                           min="1" 
                           required
                           placeholder="Contoh: 60">
                    <small style="color: #6b7280; display: block; margin-top: 4px;">
                        Durasi waktu yang diberikan untuk mengerjakan tes
                    </small>
                    @error('time_limit')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="passing_score">Nilai Kelulusan (%) <span style="color: #dc2626;">*</span></label>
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
            </div>

            <div class="form-group">
                <label for="max_attempts">Maksimal Percobaan <span style="color: #dc2626;">*</span></label>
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

            <div style="background: #f9fafb; padding: 16px; border-radius: 6px; margin-bottom: 16px;">
                <div class="form-group" style="margin-bottom: 12px;">
                    <label style="display: flex; align-items: center; cursor: pointer; font-weight: 600;">
                        <input type="checkbox" 
                               name="shuffle_questions" 
                               value="1" 
                               {{ old('shuffle_questions', $settings['shuffle_questions']) ? 'checked' : '' }}
                               style="width: auto; margin-right: 10px; transform: scale(1.2);">
                        <span>Acak Urutan Soal</span>
                    </label>
                    <small style="color: #6b7280; displayblock; margin-left: 30px;">
                        Soal akan ditampilkan dengan urutan acak untuk setiap peserta
                    </small>
                </div>

            </div>

            <div style="display: flex; gap: 10px; margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                <button type="submit" class="btn btn-success">Simpan Pengaturan</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <div class="card" style="margin-top: 20px; background: #fef3c7; border-left: 4px solid #f59e0b;">
        <h3 style="margin-bottom: 12px; color: #92400e;">Informasi Penting</h3>
        <ul style="margin-left: 20px; color: #78350f; line-height: 1.8;">
            <li>Pengaturan ini berlaku untuk semua kegiatan yang menggunakan tes CFIT</li>
            <li>Perubahan tidak akan mempengaruhi tes yang sedang berlangsung</li>
            <li>Pastikan untuk menguji pengaturan sebelum menggunakannya dalam kegiatan resmi</li>
            <li>Batas waktu dan nilai kelulusan dapat disesuaikan dengan kebutuhan</li>
        </ul>
    </div>
</div>
@endsection
