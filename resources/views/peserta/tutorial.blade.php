@extends('layouts.app')

@section('title', 'Tutorial - ' . $activityTest->testType->name)

@section('content')
<h1 style="margin-bottom: 24px;">Tutorial: {{ $activityTest->testType->name }}</h1>

<div class="card" style="margin-bottom: 20px;">
    <p style="margin-bottom: 12px;"><strong>Kegiatan:</strong> {{ $activity->name }}</p>
    @if($activityTest->duration_minutes)
        <p style="margin-bottom: 12px;"><strong>Durasi Tes:</strong> {{ $activityTest->duration_minutes }} menit</p>
    @endif
</div>

@if($activityTest->testType->tutorial)
<div class="card" style="margin-bottom: 20px; background: #eff6ff; border: 2px solid #3b82f6;">
    <h2 style="margin-bottom: 16px; color: #1e40af;">📚 Panduan & Tutorial</h2>
    <div class="tutorial-content" style="line-height: 1.8; color: #374151;">
        {!! $activityTest->testType->tutorial !!}
    </div>
    
    @if($activityTest->testType->tutorial_images && count($activityTest->testType->tutorial_images) > 0)
    <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid #bfdbfe;">
        <h3 style="margin-bottom: 16px; color: #1e40af; font-size: 1.1rem;">🖼️ Gambar Tutorial</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px;">
            @foreach($activityTest->testType->tutorial_images as $image)
            <div style="border: 1px solid #bfdbfe; border-radius: 8px; padding: 8px; background: white;">
                <img src="{{ asset('storage/' . $image) }}" 
                     alt="Tutorial Image" 
                     style="width: 100%; height: auto; border-radius: 4px; cursor: pointer;"
                     onclick="openImageModal(this.src)">
            </div>
            @endforeach
        </div>
        <p style="margin-top: 12px; font-size: 0.875rem; color: #1e40af; font-style: italic;">💡 Klik gambar untuk melihat lebih besar</p>
    </div>
    @endif
</div>
@endif

@if($activityTest->instructions)
<div class="card" style="margin-bottom: 20px; background: #fef3c7; border: 2px solid #f59e0b;">
    <h3 style="margin-bottom: 12px; color: #92400e;">⚠️ Instruksi Penting</h3>
    <p style="color: #92400e; margin: 0;">{{ $activityTest->instructions }}</p>
</div>
@endif

<div class="card">
    <h3 style="margin-bottom: 16px;">Informasi Penting</h3>
    <ul style="list-style: disc; margin-left: 20px; line-height: 1.8; color: #374151;">
        @if($activityTest->duration_minutes)
        <li>Tes berlangsung selama <strong>{{ $activityTest->duration_minutes }} menit</strong></li>
        <li>Timer akan dimulai saat Anda mengklik tombol "Mulai Tes"</li>
        <li>Jawaban akan otomatis ter-submit ketika waktu habis</li>
        @endif
        <li>Pastikan koneksi internet Anda stabil</li>
        <li><strong>Jawaban tidak dapat diubah setelah di-submit</strong></li>
        <li>Kerjakan dengan teliti dan cermat</li>
    </ul>

    <div style="margin-top: 24px; padding: 16px; background: #dcfce7; border-radius: 8px; border: 1px solid #16a34a;">
        <p style="color: #166534; margin: 0; font-weight: 500;">✓ Pastikan Anda sudah memahami tutorial dan siap untuk memulai tes.</p>
    </div>
</div>

<div style="display: flex; gap: 12px; margin-top: 24px;">
    <a href="{{ route('peserta.test.start', [$activity, $activityTest->testType->slug]) }}" class="btn btn-success" style="font-size: 1.1rem; padding: 14px 28px;">
        🚀 Mulai Tes Sekarang
    </a>
    <a href="{{ route('peserta.activity.show', $activity) }}" class="btn">
        Kembali
    </a>
</div>

<style>
    .card ul li {
        margin-bottom: 8px;
    }
    
    /* Tutorial Content Styling */
    .tutorial-content {
        font-size: 14px;
    }
    
    .tutorial-content p {
        margin-bottom: 12px;
    }
    
    .tutorial-content h1, .tutorial-content h2, .tutorial-content h3 {
        margin-top: 20px;
        margin-bottom: 12px;
    }
    
    .tutorial-content ul, .tutorial-content ol {
        margin-left: 24px;
        margin-bottom: 12px;
    }
    
    .tutorial-content li {
        margin-bottom: 6px;
    }
    
    .tutorial-content img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 12px 0;
    }
    
    .tutorial-content strong {
        font-weight: 600;
        color: #1e40af;
    }
    
    .tutorial-content blockquote {
        border-left: 4px solid #3b82f6;
        padding-left: 16px;
        margin: 12px 0;
        color: #6b7280;
        font-style: italic;
    }
    
    /* Image Modal */
    .image-modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        cursor: pointer;
    }
    
    .image-modal img {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        max-width: 90%;
        max-height: 90%;
        border-radius: 8px;
    }
    
    .image-modal-close {
        position: absolute;
        top: 20px;
        right: 30px;
        color: white;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
    }
</style>

<!-- Image Modal -->
<div id="imageModal" class="image-modal" onclick="closeImageModal()">
    <span class="image-modal-close">&times;</span>
    <img id="modalImage" src="" alt="Full size image">
</div>

<script>
function openImageModal(src) {
    document.getElementById('imageModal').style.display = 'block';
    document.getElementById('modalImage').src = src;
}

function closeImageModal() {
    document.getElementById('imageModal').style.display = 'none';
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeImageModal();
    }
});
</script>
@endsection
