@extends('layouts.app')

@section('title', 'Kegiatan Saya')

@section('content')
<h1 style="margin-bottom: 24px;">Kegiatan Saya</h1>

<div class="card">
    @if($activities->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">Anda belum terdaftar di kegiatan apapun.</p>
    @else
        <div style="display: grid; gap: 20px;">
            @foreach($activities as $activity)
            <div style="padding: 20px; border: 2px solid #e5e7eb; border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                    <h3 style="margin: 0; font-size: 1.25rem;">{{ $activity->name }}</h3>
                    @if($activity->status === 'active')
                        <span class="badge" style="background: #dcfce7; color: #166534;">Aktif</span>
                    @elseif($activity->status === 'draft')
                        <span class="badge" style="background: #fef3c7; color: #92400e;">Draft</span>
                    @else
                        <span class="badge" style="background: #e5e7eb; color: #374151;">Selesai</span>
                    @endif
                </div>
                
                @if($activity->description)
                    <p style="color: #6b7280; margin-bottom: 12px;">{{ $activity->description }}</p>
                @endif
                <p style="margin-bottom: 12px;"><strong>Periode:</strong> {{ $activity->start_date->format('d/m/Y') }} - {{ $activity->end_date->format('d/m/Y') }}</p>
                <p style="margin-bottom: 16px;"><strong>Jumlah Tes:</strong> {{ $activity->activity_tests_count }}</p>
                
                <a href="{{ route('peserta.activity.show', $activity) }}" class="btn">Lihat Detail</a>
            </div>
            @endforeach
        </div>

        <div style="margin-top: 20px;">
            {{ $activities->links() }}
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('peserta.dashboard') }}" class="btn">Kembali ke Dashboard</a>
</div>
@endsection
