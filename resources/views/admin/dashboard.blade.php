@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<h1 style="margin-bottom: 24px;">Dashboard Admin</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Kegiatan Aktif Hari Ini</h3>
        <div class="number" style="color: #16a34a;">{{ $todayActiveActivities }}</div>
    </div>
    <div class="stat-card">
        <h3>Total Jawaban</h3>
        <div class="number">{{ $totalAnswers }}</div>
    </div>
    <div class="stat-card">
        <h3>Total Kegiatan</h3>
        <div class="number">{{ $totalActivities }}</div>
    </div>
</div>

<!-- Active Activities List -->
<div class="card" style="margin-bottom: 24px;">
    <h2 style="margin-bottom: 16px;">Kegiatan Aktif</h2>
    
    @if($activeActivitiesList->isEmpty())
        <div style="text-align: center; padding: 40px 20px;">
            <div style="font-size: 3rem; margin-bottom: 12px; opacity: 0.5;">�</div>
            <p style="color: #6b7280; margin: 0;">Tidak ada kegiatan aktif saat ini</p>
        </div>
    @else
        <div style="display: flex; flex-direction: column; gap: 12px;">
            @foreach($activeActivitiesList as $activity)
            <a href="{{ route('admin.activities.show', $activity) }}" style="text-decoration: none; color: inherit;">
                <div style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 16px; transition: all 0.2s; cursor: pointer;"
                     onmouseover="this.style.borderColor='#10b981'; this.style.boxShadow='0 4px 12px rgba(16,185,129,0.2)'"
                     onmouseout="this.style.borderColor='#e5e7eb'; this.style.boxShadow=''">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div style="flex: 1;">
                            <h3 style="margin: 0 0 8px 0; color: #1f2937; font-size: 1.1rem;">{{ $activity->name }}</h3>
                            @if($activity->description)
                                <p style="margin: 0 0 12px 0; color: #6b7280; font-size: 0.875rem; line-height: 1.5;">{{ Str::limit($activity->description, 100) }}</p>
                            @endif
                            <div style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
                                <span style="color: #6b7280; font-size: 0.875rem;">
                                    {{ $activity->start_date->format('d M Y') }} - {{ $activity->end_date->format('d M Y') }}
                                </span>
                                <span style="color: #6b7280; font-size: 0.875rem;">
                                    {{ $activity->participants_count }} peserta
                                </span>
                                <span style="color: #6b7280; font-size: 0.875rem;">
                                    {{ $activity->activity_tests_count }} tes
                                </span>
                            </div>
                        </div>
                        <span class="badge" style="background: #dcfce7; color: #166534; padding: 4px 12px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; white-space: nowrap;">
                            ✓ Aktif
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    @endif
</div>

<div class="card">
    <h2 style="margin-bottom: 20px;">Menu Pengaturan</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
        <a href="{{ route('admin.activities') }}" class="btn btn-success" style="text-align: center; padding: 20px;">
            Kelola Kegiatan
        </a>
        <a href="{{ route('admin.test-types') }}" class="btn btn-primary" style="text-align: center; padding: 20px;">
            Tutorial Tes
        </a>
        <a href="{{ route('admin.peserta.index') }}" class="btn" style="text-align: center; padding: 20px;">
            Kelola Peserta
        </a>
    </div>
</div>
@endsection
