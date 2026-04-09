@extends('layouts.admin')

@section('title', 'Hasil Kegiatan')

@section('content')
<h1 style="margin-bottom: 24px;">Hasil: {{ $activity->name }}</h1>

<div class="card">
    <h2 style="margin-bottom: 16px;">Daftar Peserta</h2>

    @if($participants->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">Belum ada peserta dalam kegiatan ini.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peserta</th>
                    <th>Email</th>
                    <th>Total Submisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($participants as $index => $participant)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $participant->name }}</td>
                    <td>{{ $participant->email }}</td>
                    <td>{{ $participant->submissions_count }}</td>
                    <td>
                        <a href="{{ route('admin.activities.participant-results', [$activity, $participant]) }}" class="btn" style="padding: 6px 12px; font-size: 0.875rem;">Lihat Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.activities.show', $activity) }}" class="btn">Kembali</a>
</div>
@endsection
