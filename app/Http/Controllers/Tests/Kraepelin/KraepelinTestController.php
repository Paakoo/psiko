<?php

namespace App\Http\Controllers\Tests\Kraepelin;

use App\Http\Controllers\Controller;
use App\Models\KraepelinTest;
use App\Models\TestType;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;

class KraepelinTestController extends Controller
{
    /**
     * Tampilkan daftar kegiatan dengan hasil Kraepelin (Langkah 1)
     */
    public function answersActivities()
    {
        $testType = TestType::where('slug', 'kraepelin')->first();

        // Dapatkan kegiatan yang dibuat oleh admin ini yang memiliki hasil tes Kraepelin
        $activities = Activity::where('created_by', auth()->id())
            ->whereHas('activityTests', function($q) use ($testType) {
                $q->where('test_type_id', $testType->id);
            })
            ->withCount(['kraepelinTests as results_count'])
            ->latest()
            ->get();

        return view('admin.tests.kraepelin.answers.activities', compact('activities', 'testType'));
    }

    /**
     * Tampilkan daftar peserta dalam kegiatan (Langkah 2)
     */
    public function answersParticipants(Activity $activity)
    {
        // Check if admin owns this activity
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.kraepelin.answers')
                ->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        $testType = TestType::where('slug', 'kraepelin')->first();

        // Dapatkan peserta dengan hasil tes Kraepelin mereka
        $participants = User::whereHas('kraepelinTests', function($q) use ($activity) {
                $q->where('activity_id', $activity->id);
            })
            ->with(['kraepelinTests' => function($q) use ($activity) {
                $q->where('activity_id', $activity->id);
            }])
            ->get()
            ->map(function($user) use ($activity) {
                $submission = $user->kraepelinTests->where('activity_id', $activity->id)->first();
                $user->kraepelin_result = $submission;
                $user->total_attempted = $submission ? ($submission->total_attempted ?? 0) : 0;
                $user->correct_count = $submission ? ($submission->correct_count ?? 0) : 0;
                $user->score = $submission ? ($submission->score ?? 0) : 0;
                $user->accuracy = $submission && $user->total_attempted > 0
                    ? round(($user->correct_count / $user->total_attempted) * 100, 1)
                    : 0;
                return $user;
            });

        return view('admin.tests.kraepelin.answers.participants', compact('activity', 'participants', 'testType'));
    }

    /**
     * Tampilkan detail hasil Kraepelin untuk peserta tertentu (Langkah 3)
     */
    public function answersDetail(Activity $activity, User $user)
    {
        // Check if admin owns this activity
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.kraepelin.answers')
                ->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        $testType = TestType::where('slug', 'kraepelin')->first();

        // Dapatkan hasil tes Kraepelin untuk peserta ini
        $submission = KraepelinTest::where('user_id', $user->id)
            ->where('activity_id', $activity->id)
            ->first();

        if (!$submission) {
            return redirect()->route('admin.kraepelin.answers.activity', $activity)
                ->with('error', 'Peserta ini belum mengerjakan tes Kraepelin!');
        }

        $participant = $user; // Ubah nama untuk konsistensi tampilan

        return view('admin.tests.kraepelin.answers.detail', compact('activity', 'participant', 'submission', 'testType'));
    }
}