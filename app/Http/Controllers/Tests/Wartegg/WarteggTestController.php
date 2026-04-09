<?php

namespace App\Http\Controllers\Tests\Wartegg;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\TestType;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;

class WarteggTestController extends Controller
{
    /**
     * Tampilkan daftar kegiatan dengan pengiriman Wartegg (Langkah 1)
     */
    public function answersActivities()
    {
        $testType = TestType::where('slug', 'wartegg')->first();

        // Dapatkan kegiatan yang dibuat oleh admin ini yang memiliki tes Wartegg dan pengiriman
        $activities = Activity::where('created_by', auth()->id())
            ->whereHas('activityTests', function($q) use ($testType) {
                $q->where('test_type_id', $testType->id);
            })
            ->whereHas('submissions', function($q) use ($testType) {
                $q->where('test_type_id', $testType->id)
                  ->whereNotNull('file_path');
            })
            ->withCount(['submissions as submissions_count' => function($q) use ($testType) {
                $q->where('test_type_id', $testType->id)
                  ->whereNotNull('file_path');
            }])
            ->latest()
            ->get();

        return view('admin.tests.wartegg.answers.activities', compact('activities', 'testType'));
    }

    /**
     * Tampilkan daftar peserta dalam kegiatan (Langkah 2)
     */
    public function answersParticipants(Activity $activity)
    {
        // Check if admin owns this activity
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.wartegg.answers')
                ->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        $testType = TestType::where('slug', 'wartegg')->first();

        // Dapatkan peserta dengan pengiriman Wartegg mereka
        $participants = User::whereHas('submissions', function($q) use ($activity, $testType) {
                $q->where('activity_id', $activity->id)
                  ->where('test_type_id', $testType->id)
                  ->whereNotNull('file_path');
            })
            ->with(['submissions' => function($q) use ($activity, $testType) {
                $q->where('activity_id', $activity->id)
                  ->where('test_type_id', $testType->id)
                  ->whereNotNull('file_path');
            }])
            ->get()
            ->map(function($user) use ($activity) {
                $submission = $user->submissions->where('activity_id', $activity->id)->first();
                $user->wartegg_submission = $submission;
                $user->has_score = $submission && $submission->score !== null;
                $user->score = $submission ? $submission->score : 0;
                return $user;
            });

        return view('admin.tests.wartegg.answers.participants', compact('activity', 'participants', 'testType'));
    }

    /**
     * Tampilkan detail pengiriman Wartegg untuk peserta tertentu (Langkah 3)
     */
    public function answersDetail(Activity $activity, User $user)
    {
        // Check if admin owns this activity
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.wartegg.answers')
                ->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        $testType = TestType::where('slug', 'wartegg')->first();

        // Dapatkan pengiriman Wartegg untuk peserta ini
        $submission = Submission::where('user_id', $user->id)
            ->where('activity_id', $activity->id)
            ->where('test_type_id', $testType->id)
            ->whereNotNull('file_path')
            ->first();

        if (!$submission) {
            return redirect()->route('admin.wartegg.answers.activity', $activity)
                ->with('error', 'Peserta ini belum mengirim gambar Wartegg!');
        }

        $participant = $user; // Ubah nama untuk konsistensi tampilan

        return view('admin.tests.wartegg.answers.detail', compact('activity', 'participant', 'submission', 'testType'));
    }

    /**
     * Tambah catatan ke pengiriman
     */
    public function addNotes(Request $request, Submission $submission)
    {
        if ($submission->activity->created_by !== auth()->id()) {
            return back()->with('error', 'Anda tidak memiliki akses ke submission ini!');
        }

        $validated = $request->validate([
            'notes' => 'required|string',
            'score' => 'nullable|numeric|min:0|max:100',
        ]);

        $submission->update($validated);

        return back()->with('success', 'Catatan berhasil ditambahkan!');
    }
}
