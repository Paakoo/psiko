@extends('layouts.admin')

@section('title', 'Hasil Peserta')

@section('content')
<h1 style="margin-bottom: 24px;">Hasil: {{ $user->name }}</h1>

<div class="card" style="margin-bottom: 20px;">
    <p><strong>Kegiatan:</strong> {{ $activity->name }}</p>
    <p><strong>Peserta:</strong> {{ $user->name }} ({{ $user->email }})</p>
</div>

@if($submissions->isEmpty())
    <div class="card">
        <p style="text-align: center; color: #6b7280; padding: 40px;">Peserta belum mengerjakan tes apapun.</p>
    </div>
@else
    @foreach($submissions as $testTypeId => $testSubmissions)
        @php
            $testType = $testSubmissions->first()->testType;
            $totalQuestions = $testSubmissions->count();
            $correctAnswers = $testSubmissions->where('is_correct', true)->count();
            $score = $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * 100 : 0;
        @endphp

        <div class="card" style="margin-bottom: 20px;">
            <h2 style="margin-bottom: 16px;">{{ $testType->name }}</h2>
            
            @if($testType->type === 'drawing')
                <!-- Display uploaded files -->
                @foreach($testSubmissions as $submission)
                    @if($submission->file_path)
                        <div style="margin-bottom: 16px;">
                            <p><strong>File diupload:</strong> {{ $submission->created_at->format('d/m/Y H:i') }}</p>
                            <a href="{{ Storage::url($submission->file_path) }}" target="_blank" class="btn" style="font-size: 0.875rem;">Lihat File</a>
                        </div>
                    @endif
                @endforeach
            @elseif($testType->type === 'arithmetic')
                <p><strong>Jumlah soal dikerjakan:</strong> {{ $totalQuestions }}</p>
                <p><strong>Jawaban benar:</strong> {{ $correctAnswers }}</p>
                <p><strong>Nilai:</strong> {{ number_format($score, 1) }}%</p>
            @else
                <!-- Multiple choice -->
                <div style="margin-bottom: 16px;">
                    <p><strong>Total soal:</strong> {{ $totalQuestions }}</p>
                    <p><strong>Jawaban benar:</strong> {{ $correctAnswers }}</p>
                    <p><strong>Nilai:</strong> {{ number_format($score, 1) }}%</p>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Soal</th>
                            <th>Jawaban</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($testSubmissions as $index => $submission)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ Str::limit($submission->question->question ?? '-', 60) }}</td>
                            <td><strong>{{ $submission->answer }}</strong></td>
                            <td>
                                @if($submission->is_correct)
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
    @endforeach
@endif

<div style="margin-top: 20px;">
    <a href="{{ route('admin.activities.results', $activity) }}" class="btn">Kembali</a>
</div>
@endsection
