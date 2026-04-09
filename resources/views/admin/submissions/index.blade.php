@extends('layouts.admin')

@section('title', 'Hasil ' . $testType->name)

@section('content')
<h1 style="margin-bottom: 24px;">Hasil {{ $testType->name }}</h1>

<div class="card">
    <div style="margin-bottom: 20px;">
        <h2>Daftar File Upload</h2>
        <p style="color: #6b7280; font-size: 0.875rem;">Total: {{ $submissions->total() }} file</p>
    </div>

    @if($submissions->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">
            Belum ada file upload untuk tes {{ $testType->name }}.
        </p>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
            @foreach($submissions as $submission)
            <div style="border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; background: white;">
                <!-- Image Preview -->
                <div style="aspect-ratio: 4/3; background: #f3f4f6; position: relative; overflow: hidden;">
                    @if(Str::endsWith($submission->file_path, ['.jpg', '.jpeg', '.png', '.gif']))
                        <img src="{{ asset('storage/' . $submission->file_path) }}" 
                             alt="Preview" 
                             style="width: 100%; height: 100%; object-fit: cover;">
                    @elseif(Str::endsWith($submission->file_path, '.pdf'))
                        <div style="display: flex; align-items: center; justify-content: center; height: 100%; flex-direction: column; color: #6b7280;">
                            <div style="font-size: 3rem;">PDF</div>
                            <div style="margin-top: 8px; font-size: 0.875rem;">File PDF</div>
                        </div>
                    @else
                        <div style="display: flex; align-items: center; justify-content: center; height: 100%; flex-direction: column; color: #6b7280;">
                            <div style="font-size: 3rem;">�</div>
                            <div style="margin-top: 8px; font-size: 0.875rem;">File</div>
                        </div>
                    @endif
                </div>

                <!-- Info -->
                <div style="padding: 12px;">
                    <div style="margin-bottom: 8px;">
                        <strong style="font-size: 0.875rem;">{{ $submission->user->name }}</strong>
                        <div style="font-size: 0.75rem; color: #6b7280;">{{ $submission->user->email }}</div>
                    </div>
                    
                    <div style="margin-bottom: 8px; font-size: 0.875rem; color: #6b7280;">
                        <div>{{ $submission->activity->name }}</div>
                        <div>{{ \Carbon\Carbon::parse($submission->created_at)->format('d/m/Y H:i') }}</div>
                    </div>

                    @if($submission->notes)
                    <div style="margin-bottom: 8px; padding: 8px; background: #fef3c7; border-radius: 4px; font-size: 0.875rem;">
                        <strong>Catatan:</strong> {{ $submission->notes }}
                    </div>
                    @endif

                    <!-- Actions -->
                    <div style="display: flex; gap: 8px; margin-top: 12px;">
                        <a href="{{ asset('storage/' . $submission->file_path) }}" 
                           target="_blank"
                           class="btn" 
                           style="flex: 1; padding: 8px 12px; font-size: 0.875rem; text-align: center;">
                            Lihat
                        </a>
                        <a href="{{ asset('storage/' . $submission->file_path) }}" 
                           download
                           class="btn btn-success" 
                           style="flex: 1; padding: 8px 12px; font-size: 0.875rem; text-align: center;">
                            Download
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div style="margin-top: 24px;">
            {{ $submissions->links() }}
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
</div>
@endsection
