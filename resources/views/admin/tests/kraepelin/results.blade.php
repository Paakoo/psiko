@extends('layouts.admin')

@section('title', 'Hasil Tes Kraepelin')

@section('content')
<h1 style="margin-bottom: 24px;">Hasil Tes Kraepelin</h1>

<div class="card">
    <div style="margin-bottom: 20px;">
        <h2>Daftar Hasil</h2>
        <p style="color: #6b7280; font-size: 0.875rem;">Total: {{ $results->total() }} hasil</p>
    </div>

    @if($results->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">
            Belum ada hasil tes Kraepelin.
        </p>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Peserta</th>
                    <th style="width: 120px;">Benar</th>
                    <th style="width: 120px;">Total Dikerjakan</th>
                    <th style="width: 100px;">Skor</th>
                    <th style="width: 150px;">Waktu</th>
                    <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($results as $index => $result)
                <tr>
                    <td>{{ ($results->currentPage() - 1) * $results->perPage() + $index + 1 }}</td>
                    <td>
                        <strong>{{ $result->user->name }}</strong>
                        <div style="font-size: 0.75rem; color: #6b7280;">{{ $result->user->email }}</div>
                    </td>
                    <td>
                        <span class="badge badge-active">{{ $result->correct_count }}</span>
                    </td>
                    <td>
                        <span class="badge" style="background: #dbeafe; color: #1e40af;">{{ $result->total_attempted }}</span>
                    </td>
                    <td>
                        <strong style="color: #059669;">{{ number_format($result->score, 1) }}</strong>
                    </td>
                    <td style="font-size: 0.875rem; color: #6b7280;">
                        {{ \Carbon\Carbon::parse($result->created_at)->format('d/m/Y H:i') }}
                    </td>
                    <td>
                        <a href="{{ route('admin.kraepelin.results.show', $result->id) }}" class="btn-icon" title="Lihat Detail">
                            Lihat
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 24px;">
            {{ $results->links() }}
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
</div>
@endsection
