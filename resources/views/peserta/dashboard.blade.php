@extends('layouts.app')

@section('title', 'Dashboard Peserta')

@section('content')
<h1 style="margin-bottom: 24px;">Dashboard Peserta</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Soal Tersedia</h3>
        <div class="number">{{ $totalQuestions }}</div>
    </div>
    <div class="stat-card">
        <h3>Soal Terjawab</h3>
        <div class="number">{{ $answeredQuestions }}</div>
    </div>
    <div class="stat-card">
        <h3>Jawaban Benar</h3>
        <div class="number" style="color: #16a34a;">{{ $correctAnswers }}</div>
    </div>
    <div class="stat-card">
        <h3>Kegiatan Aktif Hari Ini</h3>
        <div class="number" style="color: #2563eb;">{{ $activeActivities->count() }}</div>
    </div>
</div>

<!-- Kegiatan Aktif Hari Ini -->
@if($activeActivities->count() > 0)
<div class="card" style="margin-top: 24px;">
    <h2 style="margin-bottom: 20px;">Kegiatan Aktif Hari Ini</h2>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Kegiatan</th>
                    <th>Deskripsi</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Jumlah Tes</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($activeActivities as $activity)
                <tr>
                    <td><strong>{{ $activity->name }}</strong></td>
                    <td>{{ $activity->description ? Str::limit($activity->description, 50) : '-' }}</td>
                    <td>{{ $activity->start_date->format('d/m/Y') }}</td>
                    <td>{{ $activity->end_date->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge" style="background-color: #3b82f6;">
                            {{ $activity->activity_tests_count }} Tes
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('peserta.activity.show', $activity) }}" class="btn btn-success btn-sm">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div class="card" style="margin-top: 24px;">
    <div style="text-align: center; padding: 40px;">
        <p style="color: #6b7280; font-size: 16px;">Tidak ada kegiatan aktif hari ini</p>
        <a href="{{ route('peserta.activities') }}" class="btn" style="margin-top: 16px;">
            Lihat Semua Kegiatan
        </a>
    </div>
</div>
@endif
@endsection
