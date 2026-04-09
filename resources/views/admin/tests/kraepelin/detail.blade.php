@extends('layouts.admin')

@section('title', 'Detail Hasil Kraepelin')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Detail Hasil Kraepelin</h1>

    <div class="card">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 24px; border-radius: 6px; color: white; margin-bottom: 24px;">
            <h2 style="margin-bottom: 16px; color: white;">{{ $result->user->name }}</h2>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
                <div>
                    <div style="font-size: 0.875rem; opacity: 0.9;">Email</div>
                    <div style="font-size: 1.125rem; font-weight: 600;">{{ $result->user->email }}</div>
                </div>
                <div>
                    <div style="font-size: 0.875rem; opacity: 0.9;">Waktu Pengerjaan</div>
                    <div style="font-size: 1.125rem; font-weight: 600;">
                        {{ \Carbon\Carbon::parse($result->created_at)->format('d/m/Y H:i') }}
                    </div>
                </div>
                <div>
                    <div style="font-size: 0.875rem; opacity: 0.9;">Kegiatan</div>
                    <div style="font-size: 1.125rem; font-weight: 600;">
                        @if($result->activity)
                            {{ $result->activity->name }}
                        @else
                            -
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px;">
            <div style="background: #dcfce7; padding: 20px; border-radius: 6px; text-align: center; border: 2px solid #86efac;">
                <div style="font-size: 2.5rem; font-weight: 700; color: #166534; margin-bottom: 8px;">
                    {{ $result->correct_count }}
                </div>
                <div style="color: #166534; font-weight: 600;">✓ Jawaban Benar</div>
            </div>

            <div style="background: #dbeafe; padding: 20px; border-radius: 6px; text-align: center; border: 2px solid #93c5fd;">
                <div style="font-size: 2.5rem; font-weight: 700; color: #1e40af; margin-bottom: 8px;">
                    {{ $result->total_attempted }}
                </div>
                <div style="color: #1e40af; font-weight: 600;">Total Dikerjakan</div>
            </div>

            <div style="background: #fef3c7; padding: 20px; border-radius: 6px; text-align: center; border: 2px solid #fde047;">
                <div style="font-size: 2.5rem; font-weight: 700; color: #92400e; margin-bottom: 8px;">
                    {{ number_format($result->score, 1) }}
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
                        @if($result->total_attempted > 0)
                            {{ number_format(($result->correct_count / $result->total_attempted) * 100, 1) }}%
                        @else
                            0%
                        @endif
                    </strong>
                </div>
                <div>
                    <span style="color: #64748b;">Jawaban Salah:</span>
                    <strong style="color: #dc2626; margin-left: 8px;">
                        {{ $result->total_attempted - $result->correct_count }}
                    </strong>
                </div>
            </div>
        </div>

        @if($result->answers_data)
        <div style="margin-top: 24px;">
            <h3 style="margin-bottom: 16px;">Detail Jawaban</h3>
            <div style="background: #f9fafb; padding: 16px; border-radius: 6px; max-height: 400px; overflow-y: auto;">
                <pre style="white-space: pre-wrap; word-wrap: break-word; font-family: 'Courier New', monospace; font-size: 0.875rem;">{{ json_encode(json_decode($result->answers_data), JSON_PRETTY_PRINT) }}</pre>
            </div>
        </div>
        @endif
    </div>

    <div style="margin-top: 24px; display: flex; gap: 10px;">
        <a href="{{ route('admin.kraepelin.results.index') }}" class="btn btn-secondary">Kembali ke Daftar Hasil</a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>
    </div>
</div>
@endsection
