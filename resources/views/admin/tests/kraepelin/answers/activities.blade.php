@extends('layouts.admin')

@section('title', 'Jawaban Kraepelin - Pilih Kegiatan')

@section('content')
<h1 style="margin-bottom: 24px;">Jawaban Kraepelin - Pilih Kegiatan</h1>

<div class="card">
    <div style="margin-bottom: 20px;">
        <h2>Daftar Kegiatan</h2>
        <p style="color: #6b7280; font-size: 0.875rem; margin-top: 4px;">
            Pilih kegiatan untuk melihat jawaban peserta tes Kraepelin
        </p>
    </div>

    @if($activities->isEmpty())
        <div style="text-align: center; padding: 60px 20px;">
            <div style="font-size: 4rem; margin-bottom: 16px;">📊</div>
            <h3 style="color: #6b7280; margin-bottom: 8px;">Belum Ada Hasil Tes</h3>
            <p style="color: #9ca3af;">Belum ada peserta yang mengerjakan tes Kraepelin.</p>
        </div>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px;">
            @foreach($activities as $activity)
            <a href="{{ route('admin.kraepelin.answers.activity', $activity) }}"
               style="text-decoration: none; color: inherit; display: block;">
                <div class="card" style="border: 2px solid #e5e7eb; transition: all 0.2s; cursor: pointer; height: 100%;"
                     onmouseover="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 4px 12px rgba(59,130,246,0.2)'; this.style.transform='translateY(-2px)';"
                     onmouseout="this.style.borderColor='#e5e7eb'; this.style.boxShadow=''; this.style.transform='';">

                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                        <h3 style="margin: 0; color: #1f2937; font-size: 1.1rem;">{{ $activity->name }}</h3>
                        <span class="badge badge-active">{{ $activity->results_count }} Hasil</span>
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