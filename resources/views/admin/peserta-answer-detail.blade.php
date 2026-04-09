@extends('layouts.admin')

@section('title', 'Detail Jawaban Peserta')

@section('content')
<h1 style="margin-bottom: 24px;">Detail Jawaban: {{ $user->name }}</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Soal Dijawab</h3>
        <div class="number">{{ $totalCount }}</div>
    </div>
    <div class="stat-card">
        <h3>Jawaban Benar</h3>
        <div class="number" style="color: #16a34a;">{{ $correctCount }}</div>
    </div>
    <div class="stat-card">
        <h3>Nilai</h3>
        <div class="number">{{ number_format($score, 1) }}%</div>
    </div>
</div>

<div class="card">
    @if($answers->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">Belum ada jawaban.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Soal</th>
                    <th>Jawaban Peserta</th>
                    <th>Jawaban Benar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($answers as $index => $answer)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ Str::limit($answer->question->question, 60) }}</td>
                    <td><strong>{{ $answer->answer }}</strong></td>
                    <td><strong>{{ $answer->question->correct_answer }}</strong></td>
                    <td>
                        @if($answer->is_correct)
                            <span style="color: #16a34a;">✓ Benar</span>
                        @else
                            <span style="color: #dc2626;">✗ Salah</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.answers-by-peserta') }}" class="btn">Kembali</a>
</div>
@endsection
