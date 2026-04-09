@extends('layouts.app')

@section('title', $activityTest->testType->name)

@section('content')
<h1 style="margin-bottom: 24px;">{{ $activityTest->testType->name }}</h1>

<div class="card" style="margin-bottom: 20px;">
    <p><strong>Kegiatan:</strong> {{ $activity->name }}</p>
    @if($activityTest->duration_minutes)
        <p><strong>Durasi:</strong> {{ $activityTest->duration_minutes }} menit</p>
        <div id="timer" style="font-size: 1.5rem; font-weight: bold; margin-top: 12px; padding: 12px; background: #dbeafe; border-radius: 8px; text-align: center;">
            <span id="timer-display">{{ $activityTest->duration_minutes }}:00</span>
        </div>
    @endif
    @if($activityTest->instructions)
        @if($activityTest->instructions)
        <p style="margin-top: 12px;"><strong>Instruksi:</strong> {{ $activityTest->instructions }}</p>
        @endif
    @else
        <p style="margin-top: 12px;"><strong>Instruksi:</strong> Upload file gambar hasil tes {{ $activityTest->testType->name }} Anda. Format yang diterima: JPG, PNG, PDF (maksimal 10MB).</p>
    @endif
</div>

@if($existing)
    <div class="card" style="margin-bottom: 20px; background: #dcfce7; border: 2px solid #16a34a;">
        <p style="color: #166534;"><strong>✓ Anda sudah mengupload file untuk tes ini</strong></p>
        <p style="color: #166534;">Diupload pada: {{ $existing->created_at->format('d/m/Y H:i') }}</p>
        @if($existing->file_path)
            <a href="{{ \Storage::url($existing->file_path) }}" target="_blank" class="btn" style="margin-top: 12px; background: #16a34a;">Lihat File Yang Diupload</a>
        @endif
        <p style="margin-top: 16px; color: #166534;"><em>Anda bisa upload ulang file baru untuk mengganti yang lama.</em></p>
    </div>
@endif

<div class="card">
    <h2 style="margin-bottom: 16px;">Upload File</h2>
    
    <form action="{{ route('peserta.test.submit-drawing', [$activity, $activityTest->test_type_id]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="file">Pilih File (JPG, PNG, PDF - Max 10MB)</label>
            <input type="file" id="file" name="file" accept=".jpg,.jpeg,.png,.pdf" required style="padding: 8px;">
            @error('file')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div style="padding: 16px; background: #fef3c7; border-radius: 8px; margin-bottom: 20px;">
            <p style="color: #92400e;"><strong>Tips:</strong></p>
            <ul style="color: #92400e; margin-left: 20px; margin-top: 8px;">
                <li>Pastikan gambar jelas dan tidak blur</li>
                <li>Foto dalam pencahayaan yang cukup</li>
                <li>Pastikan seluruh gambar terlihat dalam frame</li>
                <li>Format landscape/portrait sesuai kebutuhan</li>
            </ul>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" id="submit-btn" class="btn btn-success" onclick="return confirmSubmit()">Upload</button>
            <a href="{{ route('peserta.activity.show', $activity) }}" class="btn" id="back-btn">Kembali</a>
        </div>
    </form>
</div>

<style>
    .timer-warning {
        background: #fef3c7 !important;
        color: #92400e !important;
    }
    
    .timer-danger {
        background: #fee2e2 !important;
        color: #991b1b !important;
        animation: pulse 1s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }
</style>

<script>
    let timeLeft = {{ $activityTest->duration_minutes * 60 ?? 0 }}; // Convert minutes to seconds
    let timerInterval;
    let hasSubmitted = false;
    let formModified = false;

    // Track if file has been selected
    @if($activityTest->duration_minutes)
    const fileInput = document.getElementById('file');
    if (fileInput) {
        fileInput.addEventListener('change', () => {
            formModified = true;
        });
    }
    @endif

    // Warn user before leaving if not submitted
    window.addEventListener('beforeunload', (e) => {
        if (formModified && !hasSubmitted && timeLeft > 0) {
            e.preventDefault();
            e.returnValue = 'Anda belum upload file! Yakin ingin meninggalkan halaman ini?';
            return e.returnValue;
        }
    });

    function confirmSubmit() {
        const fileInput = document.getElementById('file');
        if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
            alert('Silakan pilih file terlebih dahulu!');
            return false;
        }
        
        if (confirm('Yakin ingin upload file ini? Anda tidak bisa mengubah file setelah upload.')) {
            hasSubmitted = true;
            
            // Show loading state on button
            const submitBtn = document.getElementById('submit-btn');
            if (submitBtn) {
                submitBtn.textContent = 'Mengupload...';
            }
            
            // Let the form submit naturally
            return true;
        }
        return false;
    }

    function autoSubmit() {
        if (!hasSubmitted) {
            const fileInput = document.getElementById('file');
            if (fileInput && fileInput.files && fileInput.files.length > 0) {
                alert('Waktu telah habis! File Anda akan otomatis di-upload.');
                hasSubmitted = true;
                
                // Show loading state
                const submitBtn = document.getElementById('submit-btn');
                if (submitBtn) {
                    submitBtn.textContent = 'Mengupload...';
                    submitBtn.disabled = true;
                }
                
                // Disable file input
                fileInput.disabled = true;
                
                // Auto submit form
                const form = document.querySelector('form');
                if (form) {
                    form.submit();
                }
            } else {
                alert('Waktu telah habis! Anda belum memilih file untuk diupload.');
                clearInterval(timerInterval);
                window.location.href = "{{ route('peserta.activity.show', $activity) }}";
            }
        }
    }

    function updateTimer() {
        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            autoSubmit();
            return;
        }

        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        const display = `${minutes}:${seconds.toString().padStart(2, '0')}`;
        
        const timerDisplay = document.getElementById('timer-display');
        const timerBox = document.getElementById('timer');
        
        if (timerDisplay) {
            timerDisplay.textContent = display;
        }
        
        // Change color based on time left
        if (timerBox) {
            if (timeLeft <= 60) { // Less than 1 minute
                timerBox.classList.add('timer-danger');
                timerBox.classList.remove('timer-warning');
            } else if (timeLeft <= 300) { // Less than 5 minutes
                timerBox.classList.add('timer-warning');
                timerBox.classList.remove('timer-danger');
            }
        }

        timeLeft--;
    }

    // Start timer if duration is set
    @if($activityTest->duration_minutes)
    if (timeLeft > 0) {
        updateTimer(); // Initial display
        timerInterval = setInterval(updateTimer, 1000);
    }
    @endif
</script>
@endsection
