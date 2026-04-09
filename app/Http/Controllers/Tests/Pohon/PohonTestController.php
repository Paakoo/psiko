<?php

namespace App\Http\Controllers\Tests\Pohon;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\TestType;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;

class PohonTestController extends Controller
{
    /**
     * Tampilkan daftar kegiatan dengan pengiriman Pohon (Langkah 1)
     */
    public function answersActivities()
    {
        $testType = TestType::where('slug', 'pohon')->first();

        // Dapatkan kegiatan yang dibuat oleh admin ini yang memiliki tes Pohon dan pengiriman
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

        return view('admin.tests.pohon.answers.activities', compact('activities', 'testType'));
    }

    /**
     * Tampilkan daftar peserta dalam kegiatan (Langkah 2)
     */
    public function answersParticipants(Activity $activity)
    {
        // Check if admin owns this activity
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.pohon.answers')
                ->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        $testType = TestType::where('slug', 'pohon')->first();

        // Dapatkan peserta dengan pengiriman Pohon mereka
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
                $user->pohon_submission = $submission;
                $user->has_score = $submission && $submission->score !== null;
                $user->score = $submission ? $submission->score : 0;
                return $user;
            });

        return view('admin.tests.pohon.answers.participants', compact('activity', 'participants', 'testType'));
    }

    /**
     * Tampilkan detail pengiriman Pohon untuk peserta tertentu (Langkah 3)
     */
    public function answersDetail(Activity $activity, User $user)
    {
        // Check if admin owns this activity
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.pohon.answers')
                ->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        $testType = TestType::where('slug', 'pohon')->first();

        // Dapatkan pengiriman Pohon untuk peserta ini
        $submission = Submission::where('user_id', $user->id)
            ->where('activity_id', $activity->id)
            ->where('test_type_id', $testType->id)
            ->whereNotNull('file_path')
            ->first();

        if (!$submission) {
            return redirect()->route('admin.pohon.answers.activity', $activity)
                ->with('error', 'Peserta ini belum mengirim gambar Pohon!');
        }

        $participant = $user; // Rename for view consistency

        return view('admin.tests.pohon.answers.detail', compact('activity', 'participant', 'submission', 'testType'));
    }

    /**
     * Add notes to a submission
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
