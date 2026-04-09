@extends('layouts.admin')

@section('title', 'Submisi Tes Pohon (BAUM)')

@section('content')
<h1 style="margin-bottom: 24px;">Submisi Tes Pohon (BAUM)</h1>

<div class="card">
    <div style="margin-bottom: 20px;">
        <h2>Daftar Submisi</h2>
        <p style="color: #6b7280; font-size: 0.875rem;">Total: {{ $submissions->total() }} submisi</p>
    </div>

    @if($submissions->isEmpty())
        <p style="text-align: center; color: #6b7280; padding: 40px;">
            Belum ada submisi untuk tes Pohon (BAUM).
        </p>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
            @foreach($submissions as $submission)
            <div style="border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; transition: transform 0.2s;">
                <div style="height: 200px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    @if($submission->file_path && Str::endsWith($submission->file_path, ['.jpg', '.jpeg', '.png', '.gif']))
                        <img src="{{ asset('storage/' . $submission->file_path) }}" 
                             alt="Tree Drawing" 
                             style="max-width: 100%; max-height: 100%; object-fit: contain;">
                    @else
                        <div style="text-align: center; color: #9ca3af;">
                            <div style="font-size: 3rem;">BAUM</div>
                            <div style="font-size: 0.875rem;">File: {{ basename($submission->file_path ?? 'N/A') }}</div>
                        </div>
                    @endif
                </div>
                
                <div style="padding: 16px;">
                    <div style="margin-bottom: 12px;">
                        <strong>{{ $submission->user->name }}</strong>
                        <div style="font-size: 0.75rem; color: #6b7280;">{{ $submission->user->email }}</div>
                    </div>

                    <div style="font-size: 0.875rem; margin-bottom: 8px;">
                        <span style="color: #6b7280;">Kegiatan:</span>
                        <strong>{{ $submission->activity->name ?? '-' }}</strong>
                    </div>

                    <div style="font-size: 0.875rem; margin-bottom: 12px; color: #6b7280;">
                        {{ \Carbon\Carbon::parse($submission->created_at)->format('d/m/Y H:i') }}
                    </div>

                    @if($submission->score)
                    <div style="background: #dcfce7; padding: 8px; border-radius: 4px; text-align: center; margin-bottom: 12px;">
                        <strong style="color: #166534; font-size: 1.25rem;">⭐ {{ number_format($submission->score, 1) }}</strong>
                    </div>
                    @endif

                    @if($submission->notes)
                    <div style="background: #fef3c7; padding: 8px; border-radius: 4px; margin-bottom: 12px; font-size: 0.875rem;">
                        <div style="font-weight: 600; color: #92400e; margin-bottom: 4px;">Catatan:</div>
                        <div style="color: #78350f;">{{ Str::limit($submission->notes, 100) }}</div>
                    </div>
                    @endif

                    <div style="display: flex; gap: 8px;">
                        @if($submission->file_path)
                        <a href="{{ asset('storage/' . $submission->file_path) }}" 
                           target="_blank" 
                           class="btn btn-success" 
                           style="flex: 1; padding: 8px; font-size: 0.875rem; text-align: center;">
                            Lihat
                        </a>
                        @endif
                        <button onclick="showNotesModal({{ $submission->id }}, '{{ $submission->user->name }}', {{ $submission->score ?? 0 }}, '{{ addslashes($submission->notes ?? '') }}')" 
                                class="btn btn-primary" 
                                style="flex: 1; padding: 8px; font-size: 0.875rem;">
                            Nilai
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div style="margin-top: 24px;">
            {{ $submissions->links() }}
        </div>
    @endif
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
</div>

<!-- Modal untuk Penilaian -->
<div id="notesModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div style="background: white; padding: 24px; border-radius: 8px; max-width: 500px; width: 90%; max-height: 80vh; overflow-y: auto;">
        <h2 style="margin-bottom: 16px;">Penilaian & Catatan</h2>
        
        <form id="notesForm" method="POST">
            @csrf
            <div style="background: #f3f4f6; padding: 12px; border-radius: 4px; margin-bottom: 16px;">
                <strong id="modalUserName"></strong>
            </div>

            <div class="form-group">
                <label for="modalScore">Skor</label>
                <input type="number" 
                       id="modalScore" 
                       name="score" 
                       step="0.1" 
                       min="0" 
                       max="100" 
                       placeholder="Contoh: 85.5">
            </div>

            <div class="form-group">
                <label for="modalNotes">Catatan</label>
                <textarea id="modalNotes" 
                          name="notes" 
                          rows="6" 
                          placeholder="Masukkan catatan atau evaluasi untuk peserta..."></textarea>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-success">Simpan</button>
                <button type="button" onclick="closeNotesModal()" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
function showNotesModal(submissionId, userName, score, notes) {
    document.getElementById('notesModal').style.display = 'flex';
    document.getElementById('modalUserName').textContent = userName;
    document.getElementById('modalScore').value = score || '';
    document.getElementById('modalNotes').value = notes || '';
    document.getElementById('notesForm').action = `/admin/pohon/submissions/${submissionId}/notes`;
}

function closeNotesModal() {
    document.getElementById('notesModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('notesModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeNotesModal();
    }
});
</script>
@endsection
