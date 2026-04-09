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
    @endif
</div>

@if($questions->isEmpty())
    <div class="card">
        <p style="text-align: center; color: #6b7280; padding: 40px;">Belum ada soal untuk tes ini.</p>
    </div>
@else
    <div class="card">
        <form action="{{ route('peserta.test.submit-multiple-choice', [$activity, $activityTest->test_type_id]) }}" method="POST">
            @csrf

            @foreach($questions as $index => $question)
            <div style="margin-bottom: 32px; padding: 20px; background: #f9fafb; border-radius: 8px;">
                <h3 style="margin-bottom: 16px;">Soal {{ $index + 1 }}</h3>
                
                {{-- Display question image if exists --}}
                @if($question->question_image)
                    <div style="text-align: center; margin-bottom: 20px; padding: 16px; background: white; border-radius: 8px;">
                        <img src="{{ asset('storage/' . $question->question_image) }}" 
                             alt="Soal {{ $index + 1 }}" 
                             style="max-width: 100%; max-height: 400px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    </div>
                @endif
                
                {{-- Display question text if exists --}}
                @if($question->question)
                    <p style="font-size: 1.1rem; margin-bottom: 20px;">{{ $question->question }}</p>
                @endif

                @if($question->category)
                    <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 16px;">Kategori: {{ $question->category }}</p>
                @endif

                {{-- Options with images --}}
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                    @foreach(['A' => ['option_a', 'option_a_image'], 'B' => ['option_b', 'option_b_image'], 'C' => ['option_c', 'option_c_image'], 'D' => ['option_d', 'option_d_image']] as $optionKey => $optionFields)
                        <label class="option-card" style="display: block; cursor: pointer; padding: 16px; background: white; border-radius: 8px; border: 3px solid #e5e7eb; transition: all 0.2s;">
                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $optionKey }}" required style="display: none;">
                            
                            <div style="font-weight: bold; margin-bottom: 12px; color: #374151; font-size: 18px;">{{ $optionKey }}.</div>
                            
                            {{-- Display option image if exists --}}
                            @if($question->{$optionFields[1]})
                                <div style="text-align: center; margin-bottom: 8px;">
                                    <img src="{{ asset('storage/' . $question->{$optionFields[1]}) }}" 
                                         alt="Pilihan {{ $optionKey }}" 
                                         style="max-width: 100%; max-height: 150px; border-radius: 6px;">
                                </div>
                            @endif
                            
                            {{-- Display option text if exists --}}
                            @if($question->{$optionFields[0]})
                                <div style="color: #374151;">{{ $question->{$optionFields[0]} }}</div>
                            @endif
                        </label>
                    @endforeach
                </div>
            </div>
            @endforeach

            <div style="display: flex; gap: 10px; margin-top: 32px;">
                <button type="submit" id="submit-btn" class="btn btn-success" onclick="return confirmSubmit()">Submit Jawaban</button>
                <a href="{{ route('peserta.activity.show', $activity) }}" class="btn" id="back-btn">Kembali</a>
            </div>
        </form>
    </div>
@endif

<style>
    .option-card:hover {
        border-color: #93c5fd !important;
        background: #f0f9ff !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .option-card:has(input[type="radio"]:checked) {
        border-color: #2563eb !important;
        background: #eff6ff !important;
        box-shadow: 0 4px 12px rgba(37,99,235,0.2);
    }
    
    .option-card:has(input[type="radio"]:checked) div:first-of-type {
        color: #2563eb !important;
    }
    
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

    // Track if form has been modified
    @if($activityTest->duration_minutes)
    document.querySelectorAll('input[type="radio"]').forEach(input => {
        input.addEventListener('change', () => {
            formModified = true;
        });
    });
    @endif

    // Warn user before leaving if not submitted
    window.addEventListener('beforeunload', (e) => {
        if (formModified && !hasSubmitted && timeLeft > 0) {
            e.preventDefault();
            e.returnValue = 'Anda belum submit jawaban! Yakin ingin meninggalkan halaman ini?';
            return e.returnValue;
        }
    });

    function confirmSubmit() {
        if (confirm('Yakin ingin submit jawaban? Anda tidak bisa mengubah jawaban setelah submit.')) {
            hasSubmitted = true;
            
            // Show loading state on button
            const submitBtn = document.getElementById('submit-btn');
            if (submitBtn) {
                submitBtn.textContent = 'Mengirim...';
            }
            
            // Let the form submit naturally
            return true;
        }
        return false;
    }

    function autoSubmit() {
        if (!hasSubmitted) {
            alert('Waktu telah habis! Jawaban Anda akan otomatis di-submit.');
            hasSubmitted = true;
            
            // Show loading state
            const submitBtn = document.getElementById('submit-btn');
            if (submitBtn) {
                submitBtn.textContent = 'Mengirim...';
                submitBtn.disabled = true;
            }
            
            // Disable all inputs
            document.querySelectorAll('input[type="radio"]').forEach(input => {
                input.disabled = true;
            });
            
            // Auto submit form
            const form = document.querySelector('form');
            if (form) {
                form.submit();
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
