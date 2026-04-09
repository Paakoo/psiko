@extends('layouts.admin')

@section('title', 'Hasil Tes Kraepelin')

@section('content')
<h1 style="margin-bottom: 24px;">Hasil Tes Kraepelin</h1>

<div class="card">
    <div style="margin-bottom: 20px;">
        <h2>Daftar Hasil Tes</h2>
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
                    <th>No</th>
                    <th>Peserta</th>
                    <th>Kegiatan</th>
                    <th>Benar</th>
                    <th>Total Dikerjakan</th>
                    <th>Skor</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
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
                    <td>{{ $result->activity->name }}</td>
                    <td><span class="badge badge-active">{{ $result->correct_count }}</span></td>
                    <td>{{ $result->total_attempted }}</td>
                    <td>
                        @if($result->score >= 70)
                            <span class="badge badge-active">{{ number_format($result->score, 1) }}</span>
                        @else
                            <span class="badge" style="background: #fee2e2; color: #991b1b;">{{ number_format($result->score, 1) }}</span>
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($result->created_at)->format('d/m/Y H:i') }}</td>
                    <td>
                        <button onclick="viewDetail({{ $result->id }})" class="btn" style="padding: 6px 12px; font-size: 0.875rem;">
                            Detail
                        </button>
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

<script>
function viewDetail(id) {
    alert('Detail hasil tes akan ditampilkan untuk ID: ' + id);
    // Implementasi detail bisa ditambahkan nanti
}
</script>
@endsection
