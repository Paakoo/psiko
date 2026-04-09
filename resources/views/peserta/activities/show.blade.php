@extends('layouts.app')

@section('title', $activity->name)

@section('content')
<h1 style="margin-bottom: 24px;">{{ $activity->name }}</h1>

<div class="card" style="margin-bottom: 20px;">
    <p style="margin-bottom: 12px;"><strong>Deskripsi:</strong> {{ $activity->description ?? '-' }}</p>
    <p style="margin-bottom: 12px;"><strong>Periode:</strong> {{ $activity->start_date->format('d/m/Y') }} - {{ $activity->end_date->format('d/m/Y') }}</p>
    <p style="margin-bottom: 12px;"><strong>Status:</strong> 
        @if($activity->isActive())
            <span class="badge" style="background: #dcfce7; color: #166534;">Aktif</span>
        @else
            <span class="badge" style="background: #e5e7eb; color: #374151;">Tidak Aktif</span>
        @endif
    </p>
</div>

<div class="card">
    <h2 style="margin-bottom: 16px;">Daftar Tes</h2>

    @if($activity->activityTests->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">Belum ada tes dalam kegiatan ini.</p>
    @else
        <div style="display: grid; gap: 16px;">
            @foreach($activity->activityTests as $activityTest)
            <div style="padding: 20px; border: 2px solid #e5e7eb; border-radius: 8px; position: relative;">
                @if($completedTests->contains($activityTest->test_type_id))
                    <span style="position: absolute; top: 12px; right: 12px; background: #dcfce7; color: #166534; padding: 4px 12px; border-radius: 12px; font-size: 0.875rem;">✓ Selesai</span>
                @endif

                <h3 style="margin-bottom: 12px;">{{ $activityTest->testType->name }}</h3>
                <p style="color: #6b7280; margin-bottom: 8px;">
                    <strong>Tipe:</strong> 
                    @if($activityTest->testType->type === 'multiple_choice')
                        Pilihan Ganda
                    @elseif($activityTest->testType->type === 'arithmetic')
                        Aritmatika (Kraepelin)
                    @else
                        Upload Gambar
                    @endif
                </p>
                
                @if($activityTest->duration_minutes)
                    <p style="color: #6b7280; margin-bottom: 8px;"><strong>Durasi:</strong> {{ $activityTest->duration_minutes }} menit</p>
                @endif
                
                @if($activityTest->instructions)
                @if($activityTest->instructions)
                    <p style="color: #6b7280; margin-bottom: 16px;"><strong>Instruksi:</strong> {{ $activityTest->instructions }}</p>
                @endif
                @endif

                @if($activity->isActive())
                    @if($completedTests->contains($activityTest->test_type_id))
                        <div style="padding: 12px; background: #dcfce7; border-radius: 8px; border: 1px solid #16a34a;">
                            <p style="color: #166534; margin: 0; font-weight: 500;">✓ Tes sudah selesai dikerjakan. Jawaban tidak dapat diubah.</p>
                        </div>
                    @else
                        <a href="{{ route('peserta.test.show', [$activity, $activityTest->testType->slug]) }}" class="btn btn-success">
                            Mulai Tes
                        </a>
                    @endif
                @else
                    <button class="btn" disabled style="background: #9ca3af; cursor: not-allowed;">Kegiatan Tidak Aktif</button>
                @endif
            </div>
            @endforeach
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('peserta.activities') }}" class="btn">Kembali</a>
</div>
@endsection
