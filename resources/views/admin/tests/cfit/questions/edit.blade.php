@extends('layouts.admin')

@section('title', 'Edit Soal CFIT')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Edit Soal CFIT (Gambar)</h1>

    <div class="card" style="background: #fef3c7; margin-bottom: 24px; padding: 16px; border-left: 4px solid #f59e0b;">
        <h3 style="margin-bottom: 8px;">ℹ️ Panduan:</h3>
        <ul style="margin-left: 20px; line-height: 1.8;">
            <li>Upload gambar baru untuk mengganti gambar yang ada</li>
            <li>Jika tidak ingin mengganti gambar, biarkan kosong</li>
            <li>Format gambar: JPG, JPEG, PNG</li>
            <li>Maksimal ukuran per gambar: 2MB</li>
        </ul>
    </div>

    <div class="card">
        <form action="{{ route('admin.cfit.questions.update', $question) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Question Image -->
            <div class="form-group">
                <label for="question_image">Gambar Soal</label>
                @if($question->question_image)
                    <div style="margin-bottom: 12px; padding: 12px; background: #f9fafb; border-radius: 8px;">
                        <p style="font-weight: bold; margin-bottom: 8px;">Gambar Saat Ini:</p>
                        <img src="{{ asset('storage/' . $question->question_image) }}" alt="Question" style="max-width: 300px; max-height: 200px; border: 2px solid #e5e7eb; border-radius: 8px; padding: 8px; background: white;">
                    </div>
                @endif
                <input type="file" id="question_image" name="question_image" accept="image/jpeg,image/jpg,image/png">
                <small style="color: #6b7280; display: block; margin-top: 8px;">
                    Upload gambar baru untuk mengganti (JPG/PNG, max 2MB)
                </small>
                @error('question_image')
                    <div class="error">{{ $message }}</div>
                @enderror
                <div id="preview_question" style="margin-top: 12px;"></div>
            </div>

            <!-- Text Question (Optional) -->
            <div class="form-group">
                <label for="question">Teks Soal (Opsional)</label>
                <textarea id="question" name="question" rows="2" placeholder="Tambahkan teks deskripsi jika diperlukan...">{{ old('question', $question->question) }}</textarea>
                @error('question')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <hr style="margin: 24px 0; border: none; border-top: 2px solid #e5e7eb;">

            <h3 style="margin-bottom: 20px;">Pilihan Jawaban</h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <!-- Option A -->
                <div class="form-group">
                    <label for="option_a_image">Gambar Pilihan A</label>
                    @if($question->option_a_image)
                        <div style="margin-bottom: 12px; padding: 8px; background: #f9fafb; border-radius: 8px;">
                            <p style="font-weight: bold; margin-bottom: 8px; font-size: 14px;">Saat Ini:</p>
                            <img src="{{ asset('storage/' . $question->option_a_image) }}" alt="Option A" style="max-width: 150px; max-height: 150px; border: 2px solid #e5e7eb; border-radius: 8px; padding: 4px;">
                        </div>
                    @endif
                    <input type="file" id="option_a_image" name="option_a_image" accept="image/jpeg,image/jpg,image/png">
                    @error('option_a_image')
                        <div class="error">{{ $message }}</div>
                    @enderror
                    <div id="preview_option_a" style="margin-top: 12px;"></div>
                </div>

                <!-- Option B -->
                <div class="form-group">
                    <label for="option_b_image">Gambar Pilihan B</label>
                    @if($question->option_b_image)
                        <div style="margin-bottom: 12px; padding: 8px; background: #f9fafb; border-radius: 8px;">
                            <p style="font-weight: bold; margin-bottom: 8px; font-size: 14px;">Saat Ini:</p>
                            <img src="{{ asset('storage/' . $question->option_b_image) }}" alt="Option B" style="max-width: 150px; max-height: 150px; border: 2px solid #e5e7eb; border-radius: 8px; padding: 4px;">
                        </div>
                    @endif
                    <input type="file" id="option_b_image" name="option_b_image" accept="image/jpeg,image/jpg,image/png">
                    @error('option_b_image')
                        <div class="error">{{ $message }}</div>
                    @enderror
                    <div id="preview_option_b" style="margin-top: 12px;"></div>
                </div>

                <!-- Option C -->
                <div class="form-group">
                    <label for="option_c_image">Gambar Pilihan C</label>
                    @if($question->option_c_image)
                        <div style="margin-bottom: 12px; padding: 8px; background: #f9fafb; border-radius: 8px;">
                            <p style="font-weight: bold; margin-bottom: 8px; font-size: 14px;">Saat Ini:</p>
                            <img src="{{ asset('storage/' . $question->option_c_image) }}" alt="Option C" style="max-width: 150px; max-height: 150px; border: 2px solid #e5e7eb; border-radius: 8px; padding: 4px;">
                        </div>
                    @endif
                    <input type="file" id="option_c_image" name="option_c_image" accept="image/jpeg,image/jpg,image/png">
                    @error('option_c_image')
                        <div class="error">{{ $message }}</div>
                    @enderror
                    <div id="preview_option_c" style="margin-top: 12px;"></div>
                </div>

                <!-- Option D -->
                <div class="form-group">
                    <label for="option_d_image">Gambar Pilihan D</label>
                    @if($question->option_d_image)
                        <div style="margin-bottom: 12px; padding: 8px; background: #f9fafb; border-radius: 8px;">
                            <p style="font-weight: bold; margin-bottom: 8px; font-size: 14px;">Saat Ini:</p>
                            <img src="{{ asset('storage/' . $question->option_d_image) }}" alt="Option D" style="max-width: 150px; max-height: 150px; border: 2px solid #e5e7eb; border-radius: 8px; padding: 4px;">
                        </div>
                    @endif
                    <input type="file" id="option_d_image" name="option_d_image" accept="image/jpeg,image/jpg,image/png">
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
                        <option value="A" {{ old('correct_answer', $question->correct_answer) == 'A' ? 'selected' : '' }}>A</option>
                        <option value="B" {{ old('correct_answer', $question->correct_answer) == 'B' ? 'selected' : '' }}>B</option>
                        <option value="C" {{ old('correct_answer', $question->correct_answer) == 'C' ? 'selected' : '' }}>C</option>
                        <option value="D" {{ old('correct_answer', $question->correct_answer) == 'D' ? 'selected' : '' }}>D</option>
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
                    <input type="text" id="category" name="category" value="{{ old('category', $question->category) }}" placeholder="Contoh: Series, Klasifikasi, Matriks">
                    @error('category')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                <button type="submit" class="btn btn-success">💾 Update Soal</button>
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
                img.style.border = '2px solid #3b82f6';
                img.style.borderRadius = '8px';
                img.style.padding = '8px';
                img.style.backgroundColor = '#f9fafb';
                
                const label = document.createElement('p');
                label.textContent = 'Preview Gambar Baru:';
                label.style.fontWeight = 'bold';
                label.style.marginBottom = '8px';
                label.style.color = '#1e40af';
                
                preview.appendChild(label);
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