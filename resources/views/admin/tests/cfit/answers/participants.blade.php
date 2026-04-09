@extends('layouts.admin')

@section('title', 'Peserta - ' . $activity->name)

@section('content')
<div style="margin-bottom: 24px;">
    <a href="{{ route('admin.cfit.answers') }}" style="color: #3b82f6; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; margin-bottom: 12px;">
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
            Klik peserta untuk melihat detail jawaban mereka
        </p>
    </div>

    @if($participants->isEmpty())
        <div style="text-align: center; padding: 60px 20px;">
            <div style="font-size: 4rem; margin-bottom: 16px;">👤</div>
            <h3 style="color: #6b7280; margin-bottom: 8px;">Belum Ada Peserta</h3>
            <p style="color: #9ca3af;">Belum ada peserta yang mengerjakan tes ini.</p>
        </div>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px;">
            @foreach($participants as $participant)
            <a href="{{ route('admin.cfit.answers.participant', [$activity, $participant]) }}" 
               style="text-decoration: none; color: inherit; display: block;">
                <div class="card" style="border: 2px solid #e5e7eb; transition: all 0.2s; cursor: pointer;"
                     onmouseover="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 4px 12px rgba(59,130,246,0.2)'; this.style.transform='translateY(-2px)';"
                     onmouseout="this.style.borderColor='#e5e7eb'; this.style.boxShadow=''; this.style.transform='';">
                    
                    <div style="display: flex; align-items: start; gap: 12px; margin-bottom: 16px;">
                        <div style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.25rem; flex-shrink: 0;">
                            {{ strtoupper(substr($participant->name, 0, 1)) }}
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <h3 style="margin: 0 0 4px 0; color: #1f2937; font-size: 1rem;">{{ $participant->name }}</h3>
                            <p style="margin: 0; color: #6b7280; font-size: 0.875rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $participant->email }}
                            </p>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 12px;">
                        <div style="text-align: center; padding: 12px; background: #f9fafb; border-radius: 6px;">
                            <div style="font-size: 1.5rem; font-weight: bold; color: #3b82f6;">{{ $participant->total_answers }}</div>
                            <div style="font-size: 0.75rem; color: #6b7280; margin-top: 4px;">Jawaban</div>
                        </div>
                        <div style="text-align: center; padding: 12px; background: #f0fdf4; border-radius: 6px;">
                            <div style="font-size: 1.5rem; font-weight: bold; color: #16a34a;">{{ $participant->correct_answers }}</div>
                            <div style="font-size: 0.75rem; color: #6b7280; margin-top: 4px;">Benar</div>
                        </div>
                        <div style="text-align: center; padding: 12px; background: #fef3c7; border-radius: 6px;">
                            <div style="font-size: 1.5rem; font-weight: bold; color: #d97706;">{{ $participant->accuracy }}%</div>
                            <div style="font-size: 0.75rem; color: #6b7280; margin-top: 4px;">Akurasi</div>
                        </div>
                    </div>

                    <div style="padding-top: 12px; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: #3b82f6; font-weight: 600; font-size: 0.875rem;">
                            📊 Lihat Detail →
                        </span>
                        <span style="background: #eff6ff; color: #1e40af; padding: 4px 12px; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">
                            Skor: {{ $participant->total_score ?? 0 }}
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.cfit.answers') }}" class="btn btn-secondary">← Kembali ke Daftar Kegiatan</a>
</div>
@endsection
