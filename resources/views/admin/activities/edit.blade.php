@extends('layouts.admin')

@section('title', 'Edit Kegiatan')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Edit Kegiatan</h1>

    <div class="card">
        <form action="{{ route('admin.activities.update', $activity) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Kegiatan</label>
                <input type="text" id="name" name="name" value="{{ old('name', $activity->name) }}" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="start_date">Tanggal Mulai</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $activity->start_date->format('Y-m-d')) }}" required>
                    @error('start_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="end_date">Tanggal Selesai</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $activity->end_date->format('Y-m-d')) }}" required>
                    @error('end_date')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="draft" {{ old('status', $activity->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="active" {{ old('status', $activity->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="completed" {{ old('status', $activity->status) === 'completed' ? 'selected' : '' }}>Selesai</option>
                </select>
                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-success">Update</button>
                <a href="{{ route('admin.activities.show', $activity) }}" class="btn">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
