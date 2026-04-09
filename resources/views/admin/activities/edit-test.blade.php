@extends('layouts.app')

@section('title', 'Edit Tes - ' . $activity->name)

@section('content')
<h1 style="margin-bottom: 24px;">Edit Tes: {{ $activityTest->testType->name }}</h1>

<div class="card" style="margin-bottom: 20px;">
    <p style="margin-bottom: 12px;"><strong>Kegiatan:</strong> {{ $activity->name }}</p>
    <p style="margin-bottom: 12px;"><strong>Jenis Tes:</strong> {{ $activityTest->testType->name }}</p>
</div>

<div class="card">
    <form action="{{ route('admin.activities.update-test', [$activity, $activityTest]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="duration_minutes">Durasi (menit)</label>
            <input type="number" id="duration_minutes" name="duration_minutes" value="{{ $activityTest->duration_minutes }}" min="1" placeholder="60">
            @error('duration_minutes')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 16px; padding: 16px; background: #eff6ff; border-radius: 8px; border: 1px solid #3b82f6;">
            <p style="color: #1e40af; margin: 0; font-size: 0.875rem;">
                ℹ️ <strong>Info:</strong> Tutorial untuk jenis tes ini diatur di <a href="{{ route('admin.test-types') }}" style="color: #1e40af; text-decoration: underline;">Pengaturan Tutorial Tes</a>
            </p>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 24px;">
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="{{ route('admin.activities.show', $activity) }}" class="btn">Batal</a>
        </div>
    </form>
</div>

<style>
    textarea {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
    }
    
    small {
        font-style: italic;
    }
</style>
@endsection
