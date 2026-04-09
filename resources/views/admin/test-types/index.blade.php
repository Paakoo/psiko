@extends('layouts.admin')

@section('title', 'Kelola Tutorial Tes')

@section('content')
<h1 style="margin-bottom: 24px;">Kelola Tutorial Tes</h1>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Daftar Jenis Tes</h2>
    </div>

    @if($testTypes->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">Belum ada jenis tes.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nama Tes</th>
                    <th>Slug</th>
                    <th>Tipe</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($testTypes as $testType)
                <tr>
                    <td><strong>{{ $testType->name }}</strong></td>
                    <td>{{ $testType->slug }}</td>
                    <td>{{ $testType->type }}</td>
                    <td>{{ $testType->description ? \Illuminate\Support\Str::limit($testType->description, 70) : '-' }}</td>
                    <td>
                        <a href="{{ route('admin.test-types.edit', $testType) }}" class="btn" style="padding: 6px 12px; font-size: 0.875rem;">Edit Tutorial</a>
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
