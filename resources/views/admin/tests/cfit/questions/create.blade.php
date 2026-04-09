@extends('layouts.admin')

@section('title', 'Tambah Soal CFIT')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Tambah Soal CFIT (Gambar)</h1>

    <div class="card" style="background: #dbeafe; margin-bottom: 24px; padding: 16px; border-left: 4px solid #3b82f6;">
        <h3 style="margin-bottom: 8px;">ℹ️ Panduan:</h3>
        <ul style="margin-left: 20px; line-height: 1.8;">
            <li>Upload gambar untuk soal dan setiap pilihan jawaban (A, B, C, D)</li>
            <li>Format gambar: JPG, JPEG, PNG</li>
            <li>Maksimal ukuran per gambar: 2MB</li>
            <li>Pilih kunci jawaban yang benar (A/B/C/D)</li>
            <li>Jawaban benar akan otomatis diberi nilai <strong>1 poin</strong></li>
        </ul>
    </div>

    <div class="card">
        <form action="{{ route('admin.cfit.questions.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Question Image -->
            <div class="form-group">
                <label for="question_image">Gambar Soal <span style="color: #dc2626;">*</span></label>
                <input type="file" id="question_image" name="question_image" accept="image/jpeg,image/jpg,image/png" required>
                <small style="color: #6b7280; display: block; margin-top: 8px;">
                    Upload gambar soal (JPG/PNG, max 2MB)
                </small>
                @error('question_image')
                    <div class="error">{{ $message }}</div>
                @enderror
                <div id="preview_question" style="margin-top: 12px;"></div>
            </div>

            <!-- Text Question (Optional) -->
            <div class="form-group">
                <label for="question">Teks Soal (Opsional)</label>
                <textarea id="question" name="question" rows="2" placeholder="Tambahkan teks deskripsi jika diperlukan...">{{ old('question') }}</textarea>
                @error('question')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <hr style="margin: 24px 0; border: none; border-top: 2px solid #e5e7eb;">

            <h3 style="margin-bottom: 20px;">Pilihan Jawaban</h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <!-- Option A -->
                <div class="form-group">
                    <label for="option_a_image">Gambar Pilihan A <span style="color: #dc2626;">*</span></label>
                    <input type="file" id="option_a_image" name="option_a_image" accept="image/jpeg,image/jpg,image/png" required>
                    @error('option_a_image')
                        <div class="error">{{ $message }}</div>
                    @enderror
                    <div id="preview_option_a" style="margin-top: 12px;"></div>
                </div>

                <!-- Option B -->
                <div class="form-group">
                    <label for="option_b_image">Gambar Pilihan B <span style="color: #dc2626;">*</span></label>
                    <input type="file" id="option_b_image" name="option_b_image" accept="image/jpeg,image/jpg,image/png" required>
                    @error('option_b_image')
                        <div class="error">{{ $message }}</div>
                    @enderror
                    <div id="preview_option_b" style="margin-top: 12px;"></div>
                </div>

                <!-- Option C -->
                <div class="form-group">
                    <label for="option_c_image">Gambar Pilihan C <span style="color: #dc2626;">*</span></label>
                    <input type="file" id="option_c_image" name="option_c_image" accept="image/jpeg,image/jpg,image/png" required>
                    @error('option_c_image')
                        <div class="error">{{ $message }}</div>
                    @enderror
                    <div id="preview_option_c" style="margin-top: 12px;"></div>
                </div>

                <!-- Option D -->
                <div class="form-group">
                    <label for="option_d_image">Gambar Pilihan D <span style="color: #dc2626;">*</span></label>
                    <input type="file" id="option_d_image" name="option_d_image" accept="image/jpeg,image/jpg,image/png" required>
                    @error('option_d_image')
                        <div class="error">{{ $message }}</div>
                    @enderror
                    <div id="preview_option_d" style="margin-top: 12px;"></div>
                </div>
            </div>

            <hr style="margin: 24px 0; border: none; border-top: 2px solid #e5e7eb;">

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="correct_answer">Kunci Jawaban Benar <span style="color: #dc2626;">*</span></label>
                    <select id="correct_answer" name="correct_answer" required style="font-size: 16px; font-weight: bold;">
                        <option value="">-- Pilih Jawaban Benar --</option>
                        <option value="A" {{ old('correct_answer') == 'A' ? 'selected' : '' }}>A</option>
                        <option value="B" {{ old('correct_answer') == 'B' ? 'selected' : '' }}>B</option>
                        <option value="C" {{ old('correct_answer') == 'C' ? 'selected' : '' }}>C</option>
                        <option value="D" {{ old('correct_answer') == 'D' ? 'selected' : '' }}>D</option>
                    </select>
                    <small style="color: #059669; display: block; margin-top: 8px;">
                        ✓ Jawaban benar akan diberi nilai 1 poin
                    </small>
                    @error('correct_answer')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="category">Kategori (Opsional)</label>
                    <input type="text" id="category" name="category" value="{{ old('category') }}" placeholder="Contoh: Series, Klasifikasi, Matriks">
                    @error('category')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                <button type="submit" class="btn btn-success">💾 Simpan Soal</button>
                <a href="{{ route('admin.cfit.questions.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
// Image preview functionality
function setupImagePreview(inputId, previewId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    
    input.addEventListener('change', function() {
        preview.innerHTML = '';
        
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.maxWidth = '200px';
                img.style.maxHeight = '200px';
                img.style.border = '2px solid #e5e7eb';
                img.style.borderRadius = '8px';
                img.style.padding = '8px';
                img.style.backgroundColor = '#f9fafb';
                preview.appendChild(img);
            }
            
            reader.readAsDataURL(this.files[0]);
        }
    });
}

// Setup preview for all image inputs
setupImagePreview('question_image', 'preview_question');
setupImagePreview('option_a_image', 'preview_option_a');
setupImagePreview('option_b_image', 'preview_option_b');
setupImagePreview('option_c_image', 'preview_option_c');
setupImagePreview('option_d_image', 'preview_option_d');
</script>
@endsection
