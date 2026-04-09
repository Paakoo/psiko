@extends('layouts.admin')

@section('title', 'Detail Gambar Wartegg - ' . $participant->name)

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('admin.wartegg.answers.activity', $activity) }}" style="color: #3b82f6; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; margin-bottom: 12px;">
            ← Kembali ke Daftar Peserta
        </a>
        <h1 style="margin: 0;">🎨 Detail Gambar Wartegg</h1>
    </div>

    <div class="card">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 24px; border-radius: 6px; color: white; margin-bottom: 24px;">
            <h2 style="margin-bottom: 16px; color: white;">{{ $participant->name }}</h2>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
                <div>
                    <div style="font-size: 0.875rem; opacity: 0.9;">Email</div>
                    <div style="font-size: 1.125rem; font-weight: 600;">{{ $participant->email }}</div>
                </div>
                <div>
                    <div style="font-size: 0.875rem; opacity: 0.9;">Waktu Pengiriman</div>
                    <div style="font-size: 1.125rem; font-weight: 600;">
                        {{ $submission->created_at->locale('id')->translatedFormat('d F Y H:i') }}
                    </div>
                </div>
                <div>
                    <div style="font-size: 0.875rem; opacity: 0.9;">Kegiatan</div>
                    <div style="font-size: 1.125rem; font-weight: 600;">{{ $activity->name }}</div>
                </div>
            </div>
        </div>

        <!-- Gambar Wartegg -->
        <div style="text-align: center; margin-bottom: 24px;">
            @if($submission->file_path && Str::endsWith($submission->file_path, ['.jpg', '.jpeg', '.png', '.gif']))
                <div style="background: #f9fafb; padding: 20px; border-radius: 8px; border: 2px solid #e5e7eb;">
                    <img src="{{ asset('storage/' . $submission->file_path) }}"
                         alt="Wartegg Drawing by {{ $participant->name }}"
                         style="max-width: 100%; max-height: 600px; object-fit: contain; border-radius: 4px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                </div>
                <div style="margin-top: 16px;">
                    <a href="{{ asset('storage/' . $submission->file_path) }}"
                       target="_blank"
                       class="btn btn-primary">
                        🔍 Lihat Gambar Penuh
                    </a>
                </div>
            @else
                <div style="background: #f9fafb; padding: 60px 20px; border-radius: 8px; border: 2px solid #e5e7eb;">
                    <div style="font-size: 4rem; margin-bottom: 16px;">📄</div>
                    <h3 style="color: #6b7280; margin-bottom: 8px;">File Tersimpan</h3>
                    <p style="color: #9ca3af;">{{ basename($submission->file_path ?? 'N/A') }}</p>
                    @if($submission->file_path)
                        <a href="{{ asset('storage/' . $submission->file_path) }}"
                           target="_blank"
                           class="btn btn-primary" style="margin-top: 16px;">
                            📥 Download File
                        </a>
                    @endif
                </div>
            @endif
        </div>


    </div>

    <div style="margin-top: 24px; display: flex; gap: 10px;">
        <a href="{{ route('admin.wartegg.answers.activity', $activity) }}" class="btn btn-secondary">Kembali ke Daftar Peserta</a>
        <a href="{{ route('admin.wartegg.answers') }}" class="btn btn-secondary">Kembali ke Daftar Kegiatan</a>
        <a href="{{ route('admin.dashboard') }}" class="btn">Dashboard</a>
    </div>
</div>
@endsection