@extends('layouts.admin')

@section('title', 'Lihat Jawaban')

@section('content')
<h1 style="margin-bottom: 24px;">Semua Jawaban Peserta</h1>

<div class="card">
    @if($answers->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">Belum ada jawaban dari peserta.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peserta</th>
                    <th>Soal</th>
                    <th>Jawaban</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($answers as $index => $answer)
                <tr>
                    <td>{{ ($answers->currentPage() - 1) * $answers->perPage() + $index + 1 }}</td>
                    <td>{{ $answer->user->name }}</td>
                    <td>{{ Str::limit($answer->question->question, 50) }}</td>
                    <td><strong>{{ $answer->answer }}</strong></td>
                    <td>
                        @if($answer->is_correct)
                            <span style="color: #16a34a;">✓ Benar</span>
                        @else
                            <span style="color: #dc2626;">✗ Salah</span>
                        @endif
                    </td>
                    <td>{{ $answer->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            {{ $answers->links() }}
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.dashboard') }}" class="btn">Kembali ke Dashboard</a>
</div>
@endsection
