@extends('layouts.admin')

@section('title', 'Upload Soal CFIT')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Upload Soal CFIT (Bulk Import)</h1>

    <div class="card" style="margin-bottom: 24px;">
        <h3 style="margin-bottom: 16px;">📋 Panduan Upload Soal Gambar</h3>
        
        <div style="background: #f3f4f6; padding: 16px; border-radius: 8px; margin-bottom: 16px;">
            <h4 style="margin-bottom: 12px;">Format Upload ZIP + CSV:</h4>
            <ol style="margin-left: 20px; line-height: 1.8;">
                <li><strong>Buat file ZIP</strong> yang berisi:
                    <ul style="margin-left: 20px; margin-top: 8px;">
                        <li>File <strong>questions.csv</strong> (daftar soal)</li>
                        <li>Folder <strong>images/</strong> berisi semua gambar</li>
                    </ul>
                </li>
                <li><strong>Format CSV:</strong> 6 kolom
                    <ul style="margin-left: 20px; margin-top: 8px;">
                        <li>Kolom 1: Nama file gambar soal (contoh: q1.png)</li>
                        <li>Kolom 2: Nama file gambar pilihan A (contoh: q1_a.png)</li>
                        <li>Kolom 3: Nama file gambar pilihan B (contoh: q1_b.png)</li>
                        <li>Kolom 4: Nama file gambar pilihan C (contoh: q1_c.png)</li>
                        <li>Kolom 5: Nama file gambar pilihan D (contoh: q1_d.png)</li>
                        <li>Kolom 6: <strong>Kunci Jawaban</strong> (A/B/C/D) - Jawaban benar = <strong>1 poin</strong></li>
                        <li>Kolom 7: Kategori (opsional)</li>
                    </ul>
                </li>
                <li><strong>Struktur ZIP:</strong>
                    <pre style="background: white; padding: 12px; border-radius: 4px; margin-top: 8px; font-size: 12px;">soal_cfit.zip
├── questions.csv
└── images/
    ├── q1.png (soal 1)
    ├── q1_a.png (pilihan A)
    ├── q1_b.png (pilihan B)
    ├── q1_c.png (pilihan C)
    ├── q1_d.png (pilihan D)
    ├── q2.png (soal 2)
    └── ...</pre>
                </li>
            </ol>
        </div>

        <div style="background: #dbeafe; padding: 16px; border-radius: 8px; border-left: 4px solid #3b82f6; margin-bottom: 16px;">
            <h4 style="margin-bottom: 8px; color: #1e40af;">💡 Contoh File CSV (questions.csv):</h4>
            <pre style="background: white; padding: 12px; border-radius: 4px; overflow-x: auto; font-size: 12px;">question_image,option_a_image,option_b_image,option_c_image,option_d_image,correct_answer,category
                    q1.png,q1_a.png,q1_b.png,q1_c.png,q1_d.png,A,Series
                    q2.png,q2_a.png,q2_b.png,q2_c.png,q2_d.png,C,Klasifikasi
                    q3.png,q3_a.png,q3_b.png,q3_c.png,q3_d.png,B,Matriks
                </pre>
        </div>

        <div style="background: #fef3c7; padding: 16px; border-radius: 8px; border-left: 4px solid #f59e0b;">
            <h4 style="margin-bottom: 8px; color: #92400e;">⚠️ Penting:</h4>
            <ul style="margin-left: 20px; line-height: 1.8;">
                <li>Semua file gambar harus ada di folder <strong>images/</strong></li>
                <li>Format gambar: JPG, JPEG, PNG</li>
                <li>Kunci jawaban harus huruf kapital (A, B, C, atau D)</li>
                <li>Sistem otomatis memberi <strong>1 poin</strong> untuk jawaban benar, <strong>0 poin</strong> untuk salah</li>
                <li>Maksimal ukuran ZIP: 50MB</li>
            </ul>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('admin.cfit.questions.import') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="file">File ZIP <span style="color: #dc2626;">*</span></label>
                <input type="file" id="file" name="file" accept=".zip" required>
                <small style="color: #6b7280; display: block; margin-top: 8px;">
                    Format: ZIP (.zip) | Maksimal: 50MB
                </small>
                @error('file')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; margin-top: 24px; padding-top: 24px; border-top: 1px solid #e5e7eb;">
                <button type="submit" class="btn btn-success">📤 Upload & Import Soal</button>
                <a href="{{ route('admin.cfit.questions.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

    <div class="card" style="margin-top: 24px; background: #f9fafb;">
        <h3 style="margin-bottom: 16px;">💡 Tips Membuat File ZIP:</h3>
        <ol style="margin-left: 20px; line-height: 1.8;">
            <li>Buat folder baru (contoh: "soal_cfit")</li>
            <li>Buat file <strong>questions.csv</strong> sesuai format di atas</li>
            <li>Buat folder <strong>images</strong> dan masukkan semua gambar soal & pilihan</li>
            <li>Compress/zip folder tersebut</li>
            <li>Upload file ZIP yang sudah dibuat</li>
        </ol>
    </div>
</div>
@endsection
