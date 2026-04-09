@extends('layouts.app')

@section('head')
<!-- Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('admin.test-types') }}" class="btn btn-secondary mb-3">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <h2>Edit Tutorial: {{ $testType->name }}</h2>
            <p class="text-muted">Tutorial ini akan ditampilkan sebelum peserta mengerjakan tes {{ $testType->name }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.test-types.update', $testType) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="tutorial" class="form-label">Isi Tutorial</label>
                            <textarea 
                                name="tutorial" 
                                id="tutorial" 
                                class="form-control @error('tutorial') is-invalid @enderror">{{ old('tutorial', $testType->tutorial) }}</textarea>
                            @error('tutorial')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Existing Images -->
                        @if($testType->tutorial_images && count($testType->tutorial_images) > 0)
                        <div class="mb-3">
                            <label class="form-label">Gambar Tutorial Saat Ini</label>
                            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin-top: 12px;">
                                @foreach($testType->tutorial_images as $image)
                                <div style="position: relative; border: 2px solid #e5e7eb; border-radius: 8px; padding: 8px;">
                                    <img src="{{ asset('storage/' . $image) }}" 
                                         alt="Tutorial Image" 
                                         style="width: 100%; height: 150px; object-fit: cover; border-radius: 4px; margin-bottom: 8px;">
                                    <label style="display: flex; align-items: center; font-size: 0.875rem; cursor: pointer;">
                                        <input type="checkbox" name="remove_images[]" value="{{ $image }}" style="margin-right: 6px;">
                                        <span style="color: #dc2626;">Hapus gambar ini</span>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Upload New Images -->
                        <div class="mb-3">
                            <label for="tutorial_images" class="form-label">Tambah Gambar Tutorial</label>
                            <input 
                                type="file" 
                                name="tutorial_images[]" 
                                id="tutorial_images" 
                                class="form-control @error('tutorial_images.*') is-invalid @enderror"
                                accept="image/*"
                                multiple
                                onchange="previewImages(event)">
                            @error('tutorial_images.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Pilih satu atau lebih gambar (JPEG, PNG, JPG, GIF). Maksimal 5MB per gambar.</small>
                            
                            <!-- Preview New Images -->
                            <div id="preview-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin-top: 12px;"></div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.test-types') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Tutorial
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <strong>Tips Menulis Tutorial</strong>
                </div>
                <div class="card-body">
                    <ul class="small">
                        <li>Jelaskan tujuan tes secara singkat</li>
                        <li>Berikan instruksi yang jelas dan mudah dipahami</li>
                        <li>Sebutkan berapa lama waktu yang tersedia</li>
                        <li><strong>Tambahkan gambar</strong> untuk memperjelas instruksi</li>
                        <li>Berikan contoh soal jika perlu</li>
                        <li>Tekankan hal-hal penting yang perlu diperhatikan</li>
                    </ul>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <strong>Informasi Tes</strong>
                </div>
                <div class="card-body">
                    <p><strong>Nama:</strong> {{ $testType->name }}</p>
                    <p><strong>Slug:</strong> {{ $testType->slug }}</p>
                    <p><strong>Tipe:</strong> {{ $testType->type }}</p>
                    <p class="mb-0"><strong>Deskripsi:</strong> {{ $testType->description ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery (required for Summernote) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Summernote JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
$(document).ready(function() {
    $('#tutorial').summernote({
        height: 400,
        placeholder: 'Ketik tutorial di sini...',
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']],
            ['table', ['table']],
            ['insert', ['link', 'picture']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onImageUpload: function(files) {
                uploadImage(files[0]);
            }
        }
    });
});

function uploadImage(file) {
    let data = new FormData();
    data.append("image", file);
    data.append("_token", "{{ csrf_token() }}");
    
    $.ajax({
        url: "{{ route('admin.upload-editor-image') }}",
        method: "POST",
        data: data,
        processData: false,
        contentType: false,
        success: function(response) {
            $('#tutorial').summernote('insertImage', response.location);
        },
        error: function() {
            alert('Upload gambar gagal!');
        }
    });
}

function previewImages(event) {
    const previewContainer = document.getElementById('preview-container');
    previewContainer.innerHTML = ''; // Clear previous previews
    
    const files = event.target.files;
    
    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.style.cssText = 'position: relative; border: 2px solid #3b82f6; border-radius: 8px; padding: 8px; background: #eff6ff;';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.cssText = 'width: 100%; height: 150px; object-fit: cover; border-radius: 4px;';
                
                const label = document.createElement('div');
                label.textContent = file.name;
                label.style.cssText = 'margin-top: 8px; font-size: 0.75rem; color: #1e40af; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;';
                
                div.appendChild(img);
                div.appendChild(label);
                previewContainer.appendChild(div);
            };
            
            reader.readAsDataURL(file);
        }
    }
}
</script>
@endsection
