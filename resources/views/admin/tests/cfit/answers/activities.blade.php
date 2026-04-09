@extends('layouts.admin')

@section('title', 'Jawaban CFIT - Pilih Kegiatan')

@section('content')
<h1 style="margin-bottom: 24px;">Jawaban CFIT - Pilih Kegiatan</h1>

<div class="card">
    <div style="margin-bottom: 20px;">
        <h2>Daftar Kegiatan</h2>
        <p style="color: #6b7280; font-size: 0.875rem; margin-top: 4px;">
            Pilih kegiatan untuk melihat jawaban peserta
        </p>
    </div>

    @if($activities->isEmpty())
        <div style="text-align: center; padding: 60px 20px;">
            <div style="font-size: 4rem; margin-bottom: 16px;">DATA</div>
            <h3 style="color: #6b7280; margin-bottom: 8px;">Belum Ada Jawaban</h3>
            <p style="color: #9ca3af;">Belum ada peserta yang mengerjakan tes CFIT.</p>
        </div>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px;">
            @foreach($activities as $activity)
            <a href="{{ route('admin.cfit.answers.activity', $activity) }}" 
               style="text-decoration: none; color: inherit; display: block;">
                <div class="card" style="border: 2px solid #e5e7eb; transition: all 0.2s; cursor: pointer; height: 100%;"
                     onmouseover="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 4px 12px rgba(59,130,246,0.2)'; this.style.transform='translateY(-2px)';"
                     onmouseout="this.style.borderColor='#e5e7eb'; this.style.boxShadow=''; this.style.transform='';">
                    
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                        <h3 style="margin: 0; color: #1f2937; font-size: 1.1rem;">{{ $activity->name }}</h3>
                        <span class="badge badge-active">{{ $activity->submissions_count }} Jawaban</span>
                    </div>

                    @if($activity->description)
                        <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 16px; line-height: 1.6;">
                            {{ Str::limit($activity->description, 100) }}
                        </p>
                    @endif

                    <div style="background: #f9fafb; padding: 12px; border-radius: 6px; margin-bottom: 12px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span style="color: #6b7280; font-size: 0.875rem;">Periode:</span>
                            <span style="font-weight: 600; color: #374151; font-size: 0.875rem;">
                                {{ $activity->start_date->format('d M') }} - {{ $activity->end_date->format('d M Y') }}
                            </span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="color: #6b7280; font-size: 0.875rem;">Status:</span>
                            @if($activity->isActive())
                                <span class="badge badge-active">Aktif</span>
                            @else
                                <span class="badge" style="background: #fee2e2; color: #991b1b;">Selesai</span>
                            @endif
                        </div>
                    </div>

                    <div style="padding-top: 12px; border-top: 1px solid #e5e7eb;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <span style="color: #3b82f6; font-weight: 600; font-size: 0.875rem;">
                                Lihat Peserta →
                            </span>
                            <span style="background: #eff6ff; color: #1e40af; padding: 4px 12px; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">
                                {{ $activity->submissions_count }} Jawaban
                            </span>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.cfit.questions.index') }}" class="btn">Kelola Soal</a>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>
</div>
@endsection
