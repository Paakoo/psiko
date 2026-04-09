@extends('layouts.admin')

@section('title', 'Hasil Peserta')

@section('content')
<h1 style="margin-bottom: 24px;">Hasil Peserta</h1>

<div class="card">
    @if($pesertaList->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">Belum ada peserta yang mengerjakan soal Anda.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peserta</th>
                    <th>Email</th>
                    <th>Jumlah Jawaban</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesertaList as $index => $peserta)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $peserta->name }}</td>
                    <td>{{ $peserta->email }}</td>
                    <td>{{ $peserta->answers_count }}</td>
                    <td>
                        <a href="{{ route('admin.peserta-answer-detail', $peserta) }}" class="btn" style="padding: 6px 12px; font-size: 0.875rem;">Lihat Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.dashboard') }}" class="btn">Kembali ke Dashboard</a>
</div>
@endsection
