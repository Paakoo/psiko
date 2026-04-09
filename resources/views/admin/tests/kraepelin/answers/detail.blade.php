@extends('layouts.admin')

@section('title', 'Detail Hasil Kraepelin - ' . $participant->name)

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('admin.kraepelin.answers.activity', $activity) }}" style="color: #3b82f6; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; margin-bottom: 12px;">
            ← Kembali ke Daftar Peserta
        </a>
        <h1 style="margin: 0;">📊 Detail Hasil Kraepelin</h1>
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
                    <div style="font-size: 0.875rem; opacity: 0.9;">Waktu Pengerjaan</div>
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

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px;">
            <div style="background: #dcfce7; padding: 20px; border-radius: 6px; text-align: center; border: 2px solid #86efac;">
                <div style="font-size: 2.5rem; font-weight: 700; color: #166534; margin-bottom: 8px;">
                    {{ $submission->correct_count }}
                </div>
                <div style="color: #166534; font-weight: 600;">✓ Jawaban Benar</div>
            </div>

            <div style="background: #dbeafe; padding: 20px; border-radius: 6px; text-align: center; border: 2px solid #93c5fd;">
                <div style="font-size: 2.5rem; font-weight: 700; color: #1e40af; margin-bottom: 8px;">
                    {{ $submission->total_attempted }}
                </div>
                <div style="color: #1e40af; font-weight: 600;">Total Dikerjakan</div>
            </div>

            <div style="background: #fef3c7; padding: 20px; border-radius: 6px; text-align: center; border: 2px solid #fde047;">
                <div style="font-size: 2.5rem; font-weight: 700; color: #92400e; margin-bottom: 8px;">
                    {{ number_format($submission->score, 1) }}
                </div>
                <div style="color: #92400e; font-weight: 600;">⭐ Skor Akhir</div>
            </div>
        </div>

        <div style="background: #f9fafb; padding: 20px; border-radius: 6px; border-left: 4px solid #6366f1;">
            <h3 style="margin-bottom: 12px; color: #1e293b;">Statistik</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div>
                    <span style="color: #64748b;">Persentase Kebenaran:</span>
                    <strong style="color: #0f172a; margin-left: 8px;">
                        @if($submission->total_attempted > 0)
                            {{ number_format(($submission->correct_count / $submission->total_attempted) * 100, 1) }}%
                        @else
                            0%
                        @endif
                    </strong>
                </div>
                <div>
                    <span style="color: #64748b;">Jawaban Salah:</span>
                    <strong style="color: #dc2626; margin-left: 8px;">
                        {{ $submission->total_attempted - $submission->correct_count }}
                    </strong>
                </div>
            </div>
        </div>

        @if($submission->answers)
        <div style="margin-top: 24px;">
            <h3 style="margin-bottom: 16px;">Detail Jawaban</h3>
            <div style="background: #f9fafb; padding: 16px; border-radius: 6px; max-height: 400px; overflow-y: auto;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 12px;">
                    @foreach($submission->answers as $index => $answer)
                    <div style="background: white; padding: 12px; border-radius: 6px; border: 1px solid #e5e7eb; text-align: center;">
                        <div style="font-size: 1.25rem; font-weight: 600; margin-bottom: 4px;">
                            {{ $answer['top_number'] }} + {{ $answer['bottom_number'] }}
                        </div>
                        <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 8px;">= {{ $answer['top_number'] + $answer['bottom_number'] }}</div>
                        <div style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <span style="font-weight: 600; color: {{ $answer['is_correct'] ? '#166534' : '#dc2626' }};">
                                {{ $answer['user_answer'] }}
                            </span>
                            @if($answer['is_correct'])
                                <span style="color: #16a34a;">✓</span>
                            @else
                                <span style="color: #dc2626;">✗</span>
                                <span style="font-size: 0.75rem; color: #6b7280;">({{ $answer['correct_answer'] }})</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <div style="margin-top: 24px; display: flex; gap: 10px;">
        <a href="{{ route('admin.kraepelin.answers.activity', $activity) }}" class="btn btn-secondary">Kembali ke Daftar Peserta</a>
        <a href="{{ route('admin.kraepelin.answers') }}" class="btn btn-secondary">Kembali ke Daftar Kegiatan</a>
        <a href="{{ route('admin.dashboard') }}" class="btn">Dashboard</a>
    </div>
</div>
@endsection