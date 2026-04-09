@extends('layouts.admin')

@section('title', 'Edit Tutorial DAP (Gambar Orang)')

@section('content')
<!-- Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

<div style="max-width: 1200px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Edit Tutorial: {{ $testType->name }}</h1>
    <p style="margin-bottom: 24px; color: #6b7280;">Tutorial ini akan ditampilkan sebelum peserta mengerjakan tes {{ $testType->name }}</p>

    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 24px;">
        <div>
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

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Tutorial
                            </button>
                        </div>
                    </form>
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
        placeholder: 'Ketik tutorial DAP (Gambar Orang) di sini...',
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
</script>
@endsection
