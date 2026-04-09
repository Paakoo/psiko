@extends('layouts.admin')

@section('title', 'Detail Kegiatan')

@section('content')
<h1 style="margin-bottom: 24px;">{{ $activity->name }}</h1>

<div class="card" style="margin-bottom: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: start;">
        <div>
            <p style="margin-bottom: 12px;"><strong>Deskripsi:</strong> {{ $activity->description ?? '-' }}</p>
            <p style="margin-bottom: 12px;"><strong>Periode:</strong> {{ $activity->start_date->format('d/m/Y') }} - {{ $activity->end_date->format('d/m/Y') }}</p>
            <p style="margin-bottom: 12px;"><strong>Status:</strong> 
                @if($activity->status === 'active')
                    <span class="badge" style="background: #dcfce7; color: #166534;">Aktif</span>
                @elseif($activity->status === 'draft')
                    <span class="badge" style="background: #fef3c7; color: #92400e;">Draft</span>
                @else
                    <span class="badge" style="background: #e5e7eb; color: #374151;">Selesai</span>
                @endif
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.activities.edit', $activity) }}" class="btn">Edit</a>
            <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>
</div>

<!-- Tes dalam Kegiatan -->
<div class="card" style="margin-bottom: 20px;">
    <h2 style="margin-bottom: 16px;">Tes dalam Kegiatan</h2>
    
    <form action="{{ route('admin.activities.add-test', $activity) }}" method="POST" style="margin-bottom: 24px; padding: 16px; background: #f9fafb; border-radius: 8px;">
        @csrf
        <h3 style="margin-bottom: 12px; font-size: 1rem;">Tambah Tes</h3>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 12px; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="test_type_id">Jenis Tes</label>
                <select id="test_type_id" name="test_type_id" required>
                    <option value="">-- Pilih Tes --</option>
                    @foreach($testTypes as $testType)
                        <option value="{{ $testType->id }}">{{ $testType->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label for="duration_minutes">Durasi (menit)</label>
                <input type="number" id="duration_minutes" name="duration_minutes" min="1" placeholder="60">
            </div>
            <div></div>
            <button type="submit" class="btn btn-success" style="padding: 12px 24px; font-size: 0.8rem; white-space: nowrap;">Tambah</button>
        </div>
        <div style="margin-top: 12px; padding: 12px; background: #eff6ff; border-radius: 8px;">
            <p style="color: #1e40af; margin: 0; font-size: 0.875rem;">
                ℹ️ Tutorial untuk setiap jenis tes diatur di <a href="{{ route('admin.test-types') }}" style="color: #1e40af; text-decoration: underline;">Pengaturan Tutorial Tes</a>
            </p>
        </div>
    </form>

    @if($activity->activityTests->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 20px;">Belum ada tes. Tambahkan tes di atas.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Jenis Tes</th>
                    <th>Tipe</th>
                    <th>Durasi</th>
                    <th>Tutorial</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($activity->activityTests as $activityTest)
                <tr>
                    <td><strong>{{ $activityTest->testType->name }}</strong></td>
                    <td>
                        @if($activityTest->testType->type === 'multiple_choice')
                            Pilihan Ganda
                        @elseif($activityTest->testType->type === 'arithmetic')
                            Aritmatika
                        @else
                            Gambar/Upload
                        @endif
                    </td>
                    <td>{{ $activityTest->duration_minutes ?? '-' }} menit</td>
                    <td>
                        @if($activityTest->testType->tutorial)
                            <span class="badge" style="background: #dcfce7; color: #166534;">✓ Ada</span>
                        @else
                            <span class="badge" style="background: #e5e7eb; color: #6b7280;">Belum</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.activities.edit-test', [$activity, $activityTest]) }}" class="btn" style="padding: 6px 12px; font-size: 0.875rem;">Edit</a>
                            <form action="{{ route('admin.activities.remove-test', [$activity, $activityTest]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tes ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.875rem;">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<!-- Peserta -->
<div class="card">
    <h2 style="margin-bottom: 16px;">Peserta ({{ $activity->participants->count() }})</h2>
    
    <form action="{{ route('admin.activities.add-participant', $activity) }}" method="POST" style="margin-bottom: 24px; padding: 16px; background: #f9fafb; border-radius: 8px;">
        @csrf
        <h3 style="margin-bottom: 12px; font-size: 1rem;">Tambah Peserta</h3>
        <div style="display: flex; gap: 12px; align-items: end;">
            <div class="form-group" style="margin-bottom: 0; flex: 1;">
                <label for="user_id">Pilih Peserta</label>
                <select id="user_id" name="user_id" required>
                    <option value="">-- Pilih Peserta --</option>
                    @foreach($availableParticipants as $participant)
                        <option value="{{ $participant->id }}">{{ $participant->name }} ({{ $participant->email }})</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-success;">Tambah</button>
        </div>
    </form>

    @if($activity->participants->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 20px;">Belum ada peserta. Tambahkan peserta di atas.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($activity->participants as $index => $participant)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $participant->name }}</td>
                    <td>{{ $participant->email }}</td>
                    <td>{{ \Carbon\Carbon::parse($participant->pivot->registered_at)->format('d/m/Y H:i') }}</td>
                    <td>
                        <form action="{{ route('admin.activities.remove-participant', [$activity, $participant]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">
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

<div style="margin-top: 20px;">
    <a href="{{ route('admin.activities') }}" class="btn">Kembali</a>
</div>
@endsection
