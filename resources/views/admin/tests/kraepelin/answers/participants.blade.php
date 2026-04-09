@extends('layouts.admin')

@section('title', 'Peserta - ' . $activity->name)

@section('content')
<div style="margin-bottom: 24px;">
    <a href="{{ route('admin.kraepelin.answers') }}" style="color: #3b82f6; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; margin-bottom: 12px;">
        ← Kembali ke Daftar Kegiatan
    </a>
    <h1 style="margin: 0;">👥 Peserta - {{ $activity->name }}</h1>
</div>

<!-- Activity Info Card -->
<div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin-bottom: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: start;">
        <div>
            <h2 style="margin: 0 0 8px 0; color: white;">{{ $activity->name }}</h2>
            @if($activity->description)
                <p style="margin: 0; opacity: 0.9; line-height: 1.6;">{{ $activity->description }}</p>
            @endif
        </div>
        <div style="text-align: right;">
            <div style="background: rgba(255,255,255,0.2); padding: 8px 16px; border-radius: 8px;">
                <div style="font-size: 1.5rem; font-weight: bold;">{{ $participants->count() }}</div>
                <div style="font-size: 0.875rem; opacity: 0.9;">Peserta</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div style="margin-bottom: 20px;">
        <h2>Daftar Peserta</h2>
        <p style="color: #6b7280; font-size: 0.875rem; margin-top: 4px;">
            Klik peserta untuk melihat detail hasil tes Kraepelin mereka
        </p>
    </div>

    @if($participants->isEmpty())
        <div style="text-align: center; padding: 60px 20px;">
            <div style="font-size: 4rem; margin-bottom: 16px;">👤</div>
            <h3 style="color: #6b7280; margin-bottom: 8px;">Belum Ada Peserta</h3>
            <p style="color: #9ca3af;">Belum ada peserta yang mengerjakan tes Kraepelin di kegiatan ini.</p>
        </div>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px;">
            @foreach($participants as $participant)
            <a href="{{ route('admin.kraepelin.answers.participant', [$activity, $participant]) }}"
               style="text-decoration: none; color: inherit; display: block;">
                <div class="card" style="border: 2px solid #e5e7eb; transition: all 0.2s; cursor: pointer;"
                     onmouseover="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 4px 12px rgba(59,130,246,0.2)'; this.style.transform='translateY(-2px)';"
                     onmouseout="this.style.borderColor='#e5e7eb'; this.style.boxShadow=''; this.style.transform='';">

                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                        <div>
                            <h3 style="margin: 0 0 4px 0; color: #1f2937;">{{ $participant->name }}</h3>
                            <p style="margin: 0; color: #6b7280; font-size: 0.875rem;">{{ $participant->email }}</p>
                        </div>
                        <div style="text-align: right;">
                            <div style="background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 12px; font-size: 0.75rem; font-weight: 500;">
                                {{ $participant->accuracy }}% Akurasi
                            </div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 16px;">
                        <div style="text-align: center; padding: 8px; background: #f8fafc; border-radius: 6px;">
                            <div style="font-size: 1.25rem; font-weight: bold; color: #1f2937;">{{ $participant->correct_count }}</div>
                            <div style="font-size: 0.75rem; color: #6b7280;">Benar</div>
                        </div>
                        <div style="text-align: center; padding: 8px; background: #f8fafc; border-radius: 6px;">
                            <div style="font-size: 1.25rem; font-weight: bold; color: #1f2937;">{{ $participant->total_attempted }}</div>
                            <div style="font-size: 0.75rem; color: #6b7280;">Total</div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <div style="font-size: 0.875rem; color: #6b7280;">
                            Skor: <strong>{{ number_format($participant->score, 1) }}%</strong>
                        </div>
                        <div style="font-size: 0.875rem; color: #3b82f6;">
                            Lihat Detail →
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.kraepelin.answers') }}" class="btn">Kembali ke Daftar Kegiatan</a>
</div>
@endsection