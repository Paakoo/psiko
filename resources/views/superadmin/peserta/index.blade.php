@extends('layouts.admin')

@section('title', 'Daftar Peserta')

@section('content')
<div style="margin-bottom: 24px;">
    <h1 style="margin: 0;">👥 Daftar Peserta</h1>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h2 style="margin: 0 0 8px 0;">Semua Peserta</h2>
            <p style="color: #6b7280; font-size: 0.875rem; margin: 0;">Total: {{ $peserta->count() }} peserta</p>
        </div>
        <a href="{{ route('superadmin.peserta.create') }}" class="btn" style="background: #10b981; color: white;">
            ➕ Tambah Peserta
        </a>
    </div>

    @if($peserta->isEmpty())
        <div style="text-align: center; padding: 60px 20px;">
            <div style="font-size: 4rem; margin-bottom: 16px;">👤</div>
            <h3 style="color: #6b7280; margin-bottom: 8px;">Belum Ada Peserta</h3>
            <p style="color: #9ca3af; margin-bottom: 20px;">Belum ada peserta yang terdaftar dalam sistem.</p>
            <a href="{{ route('superadmin.peserta.create') }}" class="btn" style="background: #10b981; color: white;">
                ➕ Tambah Peserta Pertama
            </a>
        </div>
    @else
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f9fafb; border-bottom: 2px solid #e5e7eb;">
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #374151;">No</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #374151;">Nama</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #374151;">Email</th>
                        <th style="padding: 12px; text-align: left; font-weight: 600; color: #374151;">Terdaftar</th>
                        <th style="padding: 12px; text-align: center; font-weight: 600; color: #374151;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peserta as $index => $p)
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="padding: 12px; color: #6b7280;">{{ $index + 1 }}</td>
                        <td style="padding: 12px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.875rem;">
                                    {{ strtoupper(substr($p->name, 0, 1)) }}
                                </div>
                                <span style="font-weight: 500; color: #1f2937;">{{ $p->name }}</span>
                            </div>
                        </td>
                        <td style="padding: 12px; color: #6b7280;">{{ $p->email }}</td>
                        <td style="padding: 12px; color: #6b7280; font-size: 0.875rem;">{{ $p->created_at->format('d M Y') }}</td>
                        <td style="padding: 12px;">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="{{ route('superadmin.peserta.edit', $p) }}" class="btn" style="padding: 6px 12px; font-size: 0.875rem; background: #3b82f6; color: white;">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('superadmin.peserta.delete', $p) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus peserta {{ $p->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn" style="padding: 6px 12px; font-size: 0.875rem; background: #ef4444; color: white;">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary">🏠 Kembali ke Dashboard</a>
</div>
@endsection
