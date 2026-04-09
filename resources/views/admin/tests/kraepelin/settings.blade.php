@extends('layouts.admin')

@section('title', 'Pengaturan Tes Kraepelin')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Pengaturan Tes Kraepelin</h1>

    <div class="card">
        <form action="{{ route('admin.kraepelin.settings.update') }}" method="POST">
            @csrf

            <div style="background: #eff6ff; padding: 16px; border-radius: 6px; margin-bottom: 24px; border-left: 4px solid #0ea5e9;">
                <h3 style="margin-bottom: 8px; color: #1e40af;">Tentang Tes Kraepelin</h3>
                <p style="margin-bottom: 4px; line-height: 1.6;"><strong>{{ $testType->name }}</strong></p>
                <p style="line-height: 1.6; color: #475569;">Tes Kraepelin adalah tes kecepatan dan ketelitian dalam menjumlahkan angka-angka dalam kolom. Peserta diminta untuk menjumlahkan dua angka berurutan secara terus-menerus.</p>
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
                           placeholder="Contoh: 15">
                    <small style="color: #6b7280; display: block; margin-top: 4px;">
                        Durasi waktu untuk mengerjakan tes (biasanya 10-15 menit)
                    </small>
                    @error('time_limit')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="questions_count">Jumlah Soal <span style="color: #dc2626;">*</span></label>
                    <input type="number" 
                           id="questions_count" 
                           name="questions_count" 
                           value="{{ old('questions_count', $settings['questions_count'] ?? 40) }}" 
                           min="10" 
                           required
                           placeholder="Contoh: 40">
                    <small style="color: #6b7280; display: block; margin-top: 4px;">
                        Jumlah soal penjumlahan yang akan diberikan (standar: 40 soal, tanpa batas maksimal)
                    </small>
                    @error('questions_count')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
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
            <li>Standar tes Kraepelin menggunakan <strong>45 kolom</strong> dengan <strong>10 baris</strong> per kolom</li>
            <li>Waktu standar adalah <strong>10-15 menit</strong> untuk menyelesaikan tes</li>
            <li>Angka dalam setiap kolom adalah angka 0-9 yang dibangkitkan secara acak</li>
            <li>Peserta diminta menjumlahkan dua angka berurutan dan menulis hasil penjumlahannya</li>
            <li>Penilaian berdasarkan jumlah jawaban benar dan pola kerja peserta</li>
        </ul>
    </div>
</div>
@endsection
