@extends('layouts.admin')

@section('title', 'Kelola Soal CFIT')

@section('content')
<h1 style="margin-bottom: 24px;">Kelola Soal CFIT</h1>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h2>Daftar Soal</h2>
            <p style="color: #6b7280; font-size: 0.875rem; margin-top: 4px;">
                Tes: <strong>{{ $testType->name }}</strong> | Total: {{ $questions->total() }} soal
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.cfit.questions.upload') }}" class="btn btn-primary">📤 Upload Soal</a>
            <a href="{{ route('admin.cfit.questions.create') }}" class="btn btn-success">➕ Tambah Soal</a>
        </div>
    </div>

    <!-- Filter Section -->
    @if($categories->isNotEmpty())
    <form method="GET" action="{{ route('admin.cfit.questions.index') }}" style="margin-bottom: 20px; padding: 16px; background: #f9fafb; border-radius: 6px;">
        <div style="display: grid; grid-template-columns: 1fr auto; gap: 12px; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label>Filter Kategori</label>
                <select name="category" class="form-control">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn">Filter</button>
                <a href="{{ route('admin.cfit.questions.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>
    @endif

    @if($questions->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">
            Belum ada soal CFIT. Silakan tambah soal baru.
        </p>
    @else
        <table>
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th style="width: 150px;">Preview</th>
                    <th>Soal</th>
                    <th style="width: 120px;">Kategori</th>
                    <th style="width: 80px;">Jawaban</th>
                    <th style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($questions as $index => $question)
                <tr>
                    <td>{{ ($questions->currentPage() - 1) * $questions->perPage() + $index + 1 }}</td>
                    <td>
                        @if($question->question_image)
                            <img src="{{ asset('storage/' . $question->question_image) }}" 
                                 alt="Preview" 
                                 style="max-width: 120px; max-height: 80px; border-radius: 6px; border: 2px solid #e5e7eb; padding: 4px; background: white;">
                        @else
                            <span style="color: #9ca3af; font-size: 0.75rem;">Tidak ada gambar</span>
                        @endif
                    </td>
                    <td>
                        @if($question->question)
                            {{ Str::limit($question->question, 60) }}
                        @elseif($question->question_image)
                            <em style="color: #6b7280;">Soal dengan gambar</em>
                        @else
                            <span style="color: #9ca3af;">-</span>
                        @endif
                    </td>
                    <td>
                        @if($question->category)
                            <span class="badge badge-admin">{{ $question->category }}</span>
                        @else
                            <span style="color: #9ca3af;">-</span>
                        @endif
                    </td>
                    <td style="text-align: center;"><strong style="color: #16a34a; font-size: 1.1rem;">{{ $question->correct_answer }}</strong></td>
                    <td>
                        <a href="{{ route('admin.cfit.questions.edit', $question) }}" class="btn" style="padding: 6px 12px; font-size: 0.875rem;">Edit</a>
                        <form action="{{ route('admin.cfit.questions.destroy', $question) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus soal ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.875rem;">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            {{ $questions->appends(request()->query())->links() }}
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
</div>
@endsection
