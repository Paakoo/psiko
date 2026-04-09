<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Answer;
use App\Models\Activity;
use App\Models\KraepelinTest;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    /**
     * Tampilkan dasbord
     */
    public function dashboard()
    {
        $totalQuestions = Question::count();
        $answeredQuestions = Answer::where('user_id', auth()->id())->count();
        $correctAnswers = Answer::where('user_id', auth()->id())
            ->where('is_correct', true)
            ->count();
        
        $score = $answeredQuestions > 0 ? ($correctAnswers / $answeredQuestions) * 100 : 0;

        // Dapatkan kegiatan aktif pengguna untuk hari ini
        $today = now()->toDateString();
        $activeActivities = auth()->user()->participatingActivities()
            ->where('status', 'active')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->withCount('activityTests')
            ->latest()
            ->get();

        return view('peserta.dashboard', compact('totalQuestions', 'answeredQuestions', 'correctAnswers', 'score', 'activeActivities'));
    }

    /**
     * Tampilkan semua kegiatan untuk peserta
     */
    public function activities()
    {
        $activities = auth()->user()->participatingActivities()
            ->withCount('activityTests')
            ->latest()
            ->paginate(10);

        return view('peserta.activities.index', compact('activities'));
    }

    /**
     * Tampilkan detail kegiatan
     */
    public function showActivity(Activity $activity)
    {
        if (!$activity->hasParticipant(auth()->id())) {
            return redirect()->route('peserta.activities')
                ->with('error', 'Anda bukan peserta kegiatan ini!');
        }

        $activity->load('activityTests.testType');

        // Dapatkan tes yang diselesaikan dari Pengiriman (pilihan ganda)
        $submittedTests = auth()->user()->submissions()
            ->where('activity_id', $activity->id)
            ->pluck('test_type_id')
            ->unique()
            ->toArray();

        // Dapatkan tes yang diselesaikan dari KraepelinTest (aritmatika)
        $completedKraepelin = KraepelinTest::where('user_id', auth()->id())
            ->where('activity_id', $activity->id)
            ->first();

        $completedTests = collect($submittedTests);

        if ($completedKraepelin) {
            // Temukan test_type_id untuk tes aritmatika
            $kraepelinTestType = $activity->activityTests()
                ->whereHas('testType', function($q) {
                    $q->where('type', 'arithmetic');
                })
                ->first();

            if ($kraepelinTestType) {
                $completedTests->push($kraepelinTestType->test_type_id);
            }
        }

        $completedTests = $completedTests->unique();

        return view('peserta.activities.show', compact('activity', 'completedTests'));
    }

    /**
     * Tampilkan halaman tes
     */
    public function test()
    {
        // Dapatkan pertanyaan yang belum dijawab oleh pengguna ini
        $answeredQuestionIds = Answer::where('user_id', auth()->id())
            ->pluck('question_id');
        
        $questions = Question::whereNotIn('id', $answeredQuestionIds)
            ->inRandomOrder()
            ->get();

        if ($questions->isEmpty()) {
            return redirect()->route('peserta.dashboard')
                ->with('info', 'Anda sudah menjawab semua soal yang tersedia!');
        }

        return view('peserta.test', compact('questions'));
    }

    /**
     * Kirim jawaban tes
     */
    public function submitTest(Request $request)
    {
        $answers = $request->input('answers', []);
        
        if (empty($answers)) {
            return back()->with('error', 'Tidak ada jawaban yang dikirim!');
        }

        $savedCount = 0;

        foreach ($answers as $questionId => $answer) {
            $question = Question::find($questionId);
            
            if (!$question) {
                continue;
            }

            // Periksa apakah sudah dijawab
            $existingAnswer = Answer::where('user_id', auth()->id())
                ->where('question_id', $questionId)
                ->first();

            if ($existingAnswer) {
                continue; // Lewati jika sudah dijawab
            }

            $isCorrect = strtoupper($answer) === $question->correct_answer;

            Answer::create([
                'user_id' => auth()->id(),
                'question_id' => $questionId,
                'answer' => strtoupper($answer),
                'is_correct' => $isCorrect,
            ]);

            $savedCount++;
        }

        return redirect()->route('peserta.dashboard')
            ->with('success', "Berhasil menyimpan {$savedCount} jawaban!");
    }

    /**
     * Tampilkan hasil/riwayat
     */
    public function results()
    {
        $answers = Answer::with('question')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return view('peserta.results', compact('answers'));
    }
}
