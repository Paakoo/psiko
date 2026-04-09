@extends('layouts.admin')

@section('title', 'Jawaban Orang (DAP) - Pilih Kegiatan')

@section('content')
<h1 style="margin-bottom: 24px;">Jawaban Orang (DAP) - Pilih Kegiatan</h1>

<div class="card">
    <div style="margin-bottom: 20px;">
        <h2>Daftar Kegiatan</h2>
        <p style="color: #6b7280; font-size: 0.875rem; margin-top: 4px;">
            Pilih kegiatan untuk melihat gambar Orang (DAP) peserta
        </p>
    </div>

    @if($activities->isEmpty())
        <div style="text-align: center; padding: 60px 20px;"> >
            <h3 style="color: #6b7280; margin-bottom: 8px;">Belum Ada Submission</h3>
            <p style="color: #9ca3af;">Belum ada peserta yang mengirim gambar Orang (DAP).</p>
        </div>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px;">
            @foreach($activities as $activity)
            <a href="{{ route('admin.orang.answers.activity', $activity) }}"
               style="text-decoration: none; color: inherit; display: block;">
                <div class="card" style="border: 2px solid #e5e7eb; transition: all 0.2s; cursor: pointer; height: 100%;"
                     onmouseover="this.style.borderColor='#f97316'; this.style.boxShadow='0 4px 12px rgba(249,115,22,0.2)'; this.style.transform='translateY(-2px)';"
                     onmouseout="this.style.borderColor='#e5e7eb'; this.style.boxShadow=''; this.style.transform='';">

                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                        <h3 style="margin: 0; color: #1f2937; font-size: 1.1rem;">{{ $activity->name }}</h3>
                        <span class="badge badge-active">{{ $activity->submissions_count }} Gambar</span>
                    </div>

                    @if($activity->description)
                        <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 16px; line-height: 1.6;">
                            {{ Str::limit($activity->description, 100) }}
                        </p>
                    @endif

                    <div style="margin-top: auto;">
                        <div style="display: flex; align-items: center; gap: 8px; color: #6b7280; font-size: 0.875rem;">
                            <span>📅</span>
                            <span>{{ $activity->start_date->locale('id')->translatedFormat('d F Y') }} - {{ $activity->end_date->locale('id')->translatedFormat('d F Y') }}</span>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.dashboard') }}" class="btn">Kembali ke Dashboard</a>
</div>
@endsection