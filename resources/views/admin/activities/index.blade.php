@extends('layouts.admin')

@section('title', 'Kelola Kegiatan')

@section('content')
<h1 style="margin-bottom: 24px;">Kelola Kegiatan</h1>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Daftar Kegiatan</h2>
        <a href="{{ route('admin.activities.create') }}" class="btn btn-success">Buat Kegiatan Baru</a>
    </div>

    @if($activities->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">Belum ada kegiatan. Silakan buat kegiatan baru.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nama Kegiatan</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th>Peserta</th>
                    <th>Tes</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($activities as $activity)
                <tr>
                    <td><strong>{{ $activity->name }}</strong></td>
                    <td>{{ $activity->start_date->format('d/m/Y') }} - {{ $activity->end_date->format('d/m/Y') }}</td>
                    <td>
                        @if($activity->status === 'active')
                            <span class="badge" style="background: #dcfce7; color: #166534;">Aktif</span>
                        @elseif($activity->status === 'draft')
                            <span class="badge" style="background: #fef3c7; color: #92400e;">Draft</span>
                        @else
                            <span class="badge" style="background: #e5e7eb; color: #374151;">Selesai</span>
                        @endif
                    </td>
                    <td>{{ $activity->participants_count }}</td>
                    <td>{{ $activity->activity_tests_count ?? 0 }} tes</td>
                    <td>
                        <a href="{{ route('admin.activities.show', $activity) }}" class="btn" style="padding: 6px 12px; font-size: 0.875rem;">Detail</a>
                        <a href="{{ route('admin.activities.results', $activity) }}" class="btn" style="padding: 6px 12px; font-size: 0.875rem;">Hasil</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            {{ $activities->links() }}
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.dashboard') }}" class="btn">Kembali ke Dashboard</a>
</div>
@endsection
