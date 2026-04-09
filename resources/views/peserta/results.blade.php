@extends('layouts.app')

@section('title', 'Hasil Tes')

@section('content')
<h1 style="margin-bottom: 24px;">Riwayat Jawaban</h1>

<div class="card">
    @if($answers->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">Anda belum mengerjakan tes apapun.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Soal</th>
                    <th>Jawaban Anda</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($answers as $index => $answer)
                <tr>
                    <td>{{ ($answers->currentPage() - 1) * $answers->perPage() + $index + 1 }}</td>
                    <td>{{ Str::limit($answer->question->question, 60) }}</td>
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
    <a href="{{ route('peserta.dashboard') }}" class="btn">Kembali ke Dashboard</a>
</div>
@endsection
