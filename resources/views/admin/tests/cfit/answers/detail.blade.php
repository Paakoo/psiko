@extends('layouts.admin')

@section('title', 'Detail Jawaban - ' . $participant->name)

@section('content')
<div style="margin-bottom: 24px;">
    <a href="{{ route('admin.cfit.answers.activity', $activity) }}" style="color: #3b82f6; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; margin-bottom: 12px;">
        ← Kembali ke Daftar Peserta
    </a>
    <h1 style="margin: 0;">Detail Jawaban - {{ $participant->name }}</h1>
</div>

<!-- Participant Summary Card -->
<div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin-bottom: 24px;">
    <div style="display: grid; grid-template-columns: auto 1fr auto; gap: 20px; align-items: center;">
        <div style="width: 64px; height: 64px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.75rem;">
            {{ strtoupper(substr($participant->name, 0, 1)) }}
        </div>
        
        <div>
            <h2 style="margin: 0 0 4px 0; color: white;">{{ $participant->name }}</h2>
            <p style="margin: 0; opacity: 0.9;">{{ $participant->email }}</p>
            <p style="margin: 8px 0 0 0; opacity: 0.9; font-size: 0.875rem;">{{ $activity->name }}</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
            <div style="text-align: center; background: rgba(255,255,255,0.2); padding: 12px 20px; border-radius: 8px;">
                <div style="font-size: 1.75rem; font-weight: bold;">{{ $submissions->count() }}</div>
                <div style="font-size: 0.875rem; opacity: 0.9;">Jawaban</div>
            </div>
            <div style="text-align: center; background: rgba(255,255,255,0.2); padding: 12px 20px; border-radius: 8px;">
                <div style="font-size: 1.75rem; font-weight: bold;">{{ $totalScore }}</div>
                <div style="font-size: 0.875rem; opacity: 0.9;">Total Skor</div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Card -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="card" style="background: #eff6ff;">
        <div style="color: #6b7280; font-size: 0.875rem; margin-bottom: 4px;">Total Soal Dijawab</div>
        <div style="font-size: 2rem; font-weight: bold; color: #1e3a8a;">{{ $submissions->count() }}</div>
    </div>
    
    <div class="card" style="background: #f0fdf4;">
        <div style="color: #6b7280; font-size: 0.875rem; margin-bottom: 4px;">Jawaban Benar</div>
        <div style="font-size: 2rem; font-weight: bold; color: #15803d;">{{ $correctAnswers }}</div>
    </div>
    
    <div class="card" style="background: #fef2f2;">
        <div style="color: #6b7280; font-size: 0.875rem; margin-bottom: 4px;">Jawaban Salah</div>
        <div style="font-size: 2rem; font-weight: bold; color: #b91c1c;">{{ $wrongAnswers }}</div>
    </div>
    
    <div class="card" style="background: #fef3c7;">
        <div style="color: #6b7280; font-size: 0.875rem; margin-bottom: 4px;">Akurasi</div>
        <div style="font-size: 2rem; font-weight: bold; color: #d97706;">{{ $accuracy }}%</div>
    </div>
</div>

<!-- Answers List -->
<div class="card">
    <h2 style="margin-bottom: 20px;">Detail Jawaban per Soal</h2>

    @if($submissions->isEmpty())
        <div style="text-align: center; padding: 60px 20px;">
            <div style="font-size: 4rem; margin-bottom: 16px;">DATA</div>
            <h3 style="color: #6b7280; margin-bottom: 8px;">Belum Ada Jawaban</h3>
            <p style="color: #9ca3af;">Peserta belum menjawab soal apapun.</p>
        </div>
    @else
        <div style="display: flex; flex-direction: column; gap: 12px;">
            @foreach($submissions as $index => $submission)
            <div class="card" style="padding: 12px;">
                <div style="display: grid; grid-template-columns: auto 1fr auto; gap: 12px; align-items: center;">
                    <!-- Number Badge -->
                    <div style="width: 32px; height: 32px; border-radius: 50%; background: {{ $submission->is_correct ? '#10b981' : '#ef4444' }}; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.9rem; flex-shrink: 0;">
                        {{ $index + 1 }}
                    </div>
                    
                    <!-- Question & Answer Info -->
                    <div style="display: grid; grid-template-columns: auto 1fr 1fr auto; gap: 12px; align-items: center;">
                        <!-- Question Image Thumbnail -->
                        @if($submission->question->question_image)
                            <img src="{{ Storage::url($submission->question->question_image) }}" 
                                 alt="Soal" 
                                 style="width: 80px; height: auto; border-radius: 4px; border: 1px solid #e5e7eb;">
                        @else
                            <div style="width: 80px; height: 60px; background: #f3f4f6; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; color: #9ca3af;">
                                No Image
                            </div>
                        @endif
                        
                        <!-- Answer Options Preview -->
                        <div style="display: flex; gap: 4px;">
                            @foreach(['a', 'b', 'c', 'd'] as $option)
                            @php
                                $imageKey = "option_{$option}_image";
                                $isCorrect = $submission->question->correct_answer === $option;
                                $isSelected = $submission->answer === $option;
                                
                                $borderColor = '#e5e7eb';
                                if ($isCorrect && $isSelected) {
                                    $borderColor = '#10b981';
                                } elseif ($isCorrect) {
                                    $borderColor = '#10b981';
                                } elseif ($isSelected) {
                                    $borderColor = '#ef4444';
                                }
                            @endphp
                            
                            <div style="position: relative; flex: 1;">
                                @if($submission->question->{$imageKey})
                                    <img src="{{ Storage::url($submission->question->{$imageKey}) }}" 
                                         alt="{{ strtoupper($option) }}" 
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 2px solid {{ $borderColor }};">
                                @else
                                    <div style="width: 50px; height: 50px; background: #f3f4f6; border-radius: 4px; border: 2px solid {{ $borderColor }}; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: bold; color: #6b7280;">
                                        {{ strtoupper($option) }}
                                    </div>
                                @endif
                                
                                @if($isSelected || $isCorrect)
                                    <div style="position: absolute; top: -4px; right: -4px; width: 16px; height: 16px; border-radius: 50%; background: {{ $isCorrect ? '#10b981' : '#ef4444' }}; border: 2px solid white; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; color: white;">
                                        @if($isCorrect)✓@else✗@endif
                                    </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        
                        <!-- Answer Info -->
                        <div style="font-size: 0.875rem; color: #6b7280;">
                            <div><strong>Jawab:</strong> <span style="color: {{ $submission->is_correct ? '#10b981' : '#ef4444' }}; font-weight: bold;">{{ strtoupper($submission->answer) }}</span></div>
                            <div><strong>Kunci:</strong> <span style="color: #10b981; font-weight: bold;">{{ strtoupper($submission->question->correct_answer) }}</span></div>
                        </div>
                        
                        <!-- Timestamp -->
                        <div style="font-size: 0.75rem; color: #9ca3af; text-align: right;">
                            {{ $submission->created_at->locale('id')->translatedFormat('d F Y H:i') }}
                        </div>
                    </div>
                    
                    <!-- Score Badge -->
                    <div style="text-align: center; flex-shrink: 0;">
                        @if($submission->is_correct)
                            <span style="background: #10b981; color: white; padding: 4px 12px; border-radius: 12px; font-size: 0.875rem; font-weight: 600; white-space: nowrap;">
                                +{{ $submission->score }}
                            </span>
                        @else
                            <span style="background: #ef4444; color: white; padding: 4px 12px; border-radius: 12px; font-size: 0.875rem; font-weight: 600; white-space: nowrap;">
                                {{ $submission->score }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<div style="margin-top: 24px; display: flex; gap: 12px;">
    <a href="{{ route('admin.cfit.answers.activity', $activity) }}" class="btn btn-secondary">← Kembali ke Daftar Peserta</a>
    <a href="{{ route('admin.cfit.answers') }}" class="btn">Semua Kegiatan</a>
</div>
@endsection
