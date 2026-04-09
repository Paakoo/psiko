@extends('layouts.admin')

@section('title', 'Pengaturan Tes Orang (DAP)')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Pengaturan Tes Orang (DAP)</h1>

    <div class="card">
        <form action="{{ route('admin.orang.settings.update') }}" method="POST">
            @csrf

            <div style="background: #eff6ff; padding: 16px; border-radius: 6px; margin-bottom: 24px; border-left: 4px solid #0ea5e9;">
                <h3 style="margin-bottom: 8px; color: #1e40af;">Tentang Tes Orang (DAP)</h3>
                <p style="margin-bottom: 4px; line-height: 1.6;"><strong>{{ $testType->name }}</strong></p>
                <p style="line-height: 1.6; color: #475569;">Draw-A-Person Test adalah tes proyektif yang menganalisis kepribadian melalui gambar orang. Peserta diminta menggambar orang secara utuh dengan detail.</p>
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
                           placeholder="Contoh: 20">
                    <small style="color: #6b7280; display: block; margin-top: 4px;">
                        Durasi waktu untuk menggambar dan mengunggah hasil
                    </small>
                    @error('time_limit')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="max_file_size">Ukuran File Maksimal (MB) <span style="color: #dc2626;">*</span></label>
                    <input type="number" 
                           id="max_file_size" 
                           name="max_file_size" 
                           value="{{ old('max_file_size', $settings['max_file_size']) }}" 
                           min="1" 
                           max="50" 
                           required
                           placeholder="Contoh: 10">
                    <small style="color: #6b7280; display: block; margin-top: 4px;">
                        Batas ukuran file yang dapat diunggah
                    </small>
                    @error('max_file_size')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Format File yang Diizinkan</label>
                <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 8px;">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" 
                               name="allowed_formats[]" 
                               value="jpg" 
                               {{ in_array('jpg', old('allowed_formats', $settings['allowed_formats'])) ? 'checked' : '' }}
                               style="width: auto; margin-right: 6px;">
                        <span>JPG</span>
                    </label>
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" 
                               name="allowed_formats[]" 
                               value="jpeg" 
                               {{ in_array('jpeg', old('allowed_formats', $settings['allowed_formats'])) ? 'checked' : '' }}
                               style="width: auto; margin-right: 6px;">
                        <span>JPEG</span>
                    </label>
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" 
                               name="allowed_formats[]" 
                               value="png" 
                               {{ in_array('png', old('allowed_formats', $settings['allowed_formats'])) ? 'checked' : '' }}
                               style="width: auto; margin-right: 6px;">
                        <span>PNG</span>
                    </label>
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" 
                               name="allowed_formats[]" 
                               value="pdf" 
                               {{ in_array('pdf', old('allowed_formats', $settings['allowed_formats'])) ? 'checked' : '' }}
                               style="width: auto; margin-right: 6px;">
                        <span>PDF</span>
                    </label>
                </div>
                <small style="color: #6b7280; display: block; margin-top: 4px;">
                    Pilih format file yang dapat diunggah peserta
                </small>
            </div>



            <div style="display: flex; gap: 10px; margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                <button type="submit" class="btn btn-success">Simpan Pengaturan</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <div class="card" style="margin-top: 20px; background: #fef3c7; border-left: 4px solid #f59e0b;">
        <h3 style="margin-bottom: 12px; color: #92400e;">Catatan Penting</h3>
        <ul style="margin-left: 20px; color: #78350f; line-height: 1.8;">
            <li>Peserta diminta menggambar orang secara utuh (kepala, badan, tangan, kaki)</li>
            <li>Gambar harus dibuat dengan pensil/bolpoin di kertas putih polos</li>
            <li>Waktu standar adalah 15-20 menit untuk menyelesaikan gambar</li>
            <li>Hasil dapat diunggah dalam bentuk scan atau foto</li>
            <li>Tes ini mengukur konsep diri dan persepsi terhadap lingkungan</li>
        </ul>
    </div>
</div>
@endsection
