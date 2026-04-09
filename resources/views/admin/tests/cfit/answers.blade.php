@extends('layouts.admin')

@section('title', 'Jawaban CFIT')

@section('content')
<h1 style="margin-bottom: 24px;">✅ Jawaban Peserta - CFIT</h1>

<!-- Statistics Card -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="card" style="text-align: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <div style="font-size: 2rem; font-weight: bold; margin-bottom: 8px;">{{ $totalSubmissions }}</div>
        <div style="opacity: 0.9;">Total Jawaban</div>
    </div>
    <div class="card" style="text-align: center; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
        <div style="font-size: 2rem; font-weight: bold; margin-bottom: 8px;">{{ $correctAnswers }}</div>
        <div style="opacity: 0.9;">Jawaban Benar</div>
    </div>
    <div class="card" style="text-align: center; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
        <div style="font-size: 2rem; font-weight: bold; margin-bottom: 8px;">{{ $accuracy }}%</div>
        <div style="opacity: 0.9;">Akurasi</div>
    </div>
</div>

<div class="card">
    <div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h2>Daftar Jawaban</h2>
            <p style="color: #6b7280; font-size: 0.875rem; margin-top: 4px;">
                Total: {{ $submissions->total() }} jawaban
            </p>
        </div>
    </div>

    <!-- Filter Section -->
    <form method="GET" action="{{ route('admin.cfit.answers') }}" style="margin-bottom: 24px; padding: 16px; background: #f9fafb; border-radius: 6px;">
        <div style="display: grid; grid-template-columns: 1fr auto; gap: 12px; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="activity_id">Filter per Kegiatan</label>
                <select name="activity_id" id="activity_id" class="form-control">
                    <option value="">Semua Kegiatan</option>
                    @foreach($activities as $activity)
                        <option value="{{ $activity->id }}" {{ request('activity_id') == $activity->id ? 'selected' : '' }}>
                            {{ $activity->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn">Filter</button>
                <a href="{{ route('admin.cfit.answers') }}" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    @if($submissions->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">
            @if(request('activity_id'))
                Belum ada jawaban untuk kegiatan yang dipilih.
            @else
                Belum ada jawaban untuk soal CFIT.
            @endif
        </p>
    @else
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="min-width: 180px;">Peserta</th>
                        <th style="min-width: 180px;">Kegiatan</th>
                        <th style="min-width: 200px;">Soal</th>
                        <th style="width: 100px;">Jawaban</th>
                        <th style="width: 100px;">Status</th>
                        <th style="width: 80px;">Skor</th>
                        <th style="width: 150px;">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($submissions as $index => $submission)
                    <tr>
                        <td>{{ ($submissions->currentPage() - 1) * $submissions->perPage() + $index + 1 }}</td>
                        <td>
                            <strong>{{ $submission->user->name }}</strong>
                            <div style="font-size: 0.75rem; color: #6b7280;">{{ $submission->user->email }}</div>
                        </td>
                        <td>
                            <span class="badge badge-admin">{{ $submission->activity->name }}</span>
                        </td>
                        <td>
                            @if($submission->question)
                                @if($submission->question->question_image)
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <img src="{{ asset('storage/' . $submission->question->question_image) }}"
                                             alt="Soal"
                                             style="max-width: 60px; max-height: 40px; border-radius: 4px; border: 1px solid #e5e7eb;">
                                        <span style="color: #6b7280; font-size: 0.875rem;">Soal dengan gambar</span>
                                    </div>
                                @elseif($submission->question->question)
                                    {{ Str::limit($submission->question->question, 60) }}
                                @else
                                    <span style="color: #9ca3af;">-</span>
                                @endif
                            @else
                                <span style="color: #9ca3af;">-</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <span style="font-weight: bold; font-size: 1.1rem; color: {{ $submission->is_correct ? '#059669' : '#dc2626' }};">
                                {{ $submission->answer }}
                            </span>
                            @if($submission->question)
                                <div style="font-size: 0.75rem; color: #6b7280;">
                                    Kunci: {{ $submission->question->correct_answer }}
                                </div>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if($submission->is_correct)
                                <span class="badge badge-active">✓ Benar</span>
                            @else
                                <span class="badge" style="background: #fee2e2; color: #991b1b;">✗ Salah</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <strong style="color: {{ $submission->is_correct ? '#059669' : '#dc2626' }};">
                                {{ $submission->score ?? 0 }}
                            </strong>
                        </td>
                        <td style="font-size: 0.875rem; color: #6b7280;">
                            {{ \Carbon\Carbon::parse($submission->created_at)->format('d/m/Y H:i') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 24px;">
            {{ $submissions->appends(request()->query())->links() }}
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.cfit.questions.index') }}" class="btn">Kelola Soal</a>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
</div>
@endsection
