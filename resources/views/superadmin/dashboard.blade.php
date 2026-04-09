@extends('layouts.app')

@section('title', 'Dashboard Super Admin')

@section('content')
<h1 style="margin-bottom: 24px;">Dashboard Super Admin</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Admin</h3>
        <div class="number">{{ $totalAdmins }}</div>
    </div>
    <div class="stat-card">
        <h3>Total Peserta</h3>
        <div class="number">{{ $totalPeserta }}</div>
    </div>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Daftar Admin</h2>
        <a href="{{ route('superadmin.create-admin') }}" class="btn btn-success">Tambah Admin</a>
    </div>

    @if($admins->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">Belum ada admin.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($admins as $index => $admin)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $admin->name }}</td>
                    <td>{{ $admin->email }}</td>
                    <td>{{ $admin->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('superadmin.edit-admin', $admin) }}" class="btn" style="padding: 6px 12px; font-size: 0.875rem;">Edit</a>
                        <form action="{{ route('superadmin.delete-admin', $admin) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus admin ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.875rem;">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
