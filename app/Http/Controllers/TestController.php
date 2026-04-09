<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Submission;
use App\Models\Question;
use App\Models\KraepelinTest;
use App\Models\TestType;
use App\Models\TestSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestController extends Controller
{
    /**
     * Tampilkan tutorial atau arahkan ke permulaan tes
     */
    public function show(Activity $activity, $testTypeSlug)
    {
        if (!$activity->hasParticipant(auth()->id())) {
            return redirect()->route('peserta.activities')
                ->with('error', 'Anda bukan peserta kegiatan ini!');
        }

        if (!$activity->isActive()) {
            return back()->with('error', 'Kegiatan ini belum/sudah tidak aktif!');
        }

        $activityTest = $activity->activityTests()
            ->whereHas('testType', function($q) use ($testTypeSlug) {
                $q->where('slug', $testTypeSlug);
            })
            ->with('testType')
            ->first();

        if (!$activityTest) {
            return back()->with('error', 'Tes tidak ditemukan!');
        }

        // Jika tutorial ada di tipe tes, tampilkan halaman tutorial
        if ($activityTest->testType->tutorial) {
            return view('peserta.tutorial', compact('activity', 'activityTest'));
        }

        // Jika tidak ada tutorial, mulai tes langsung
        return $this->start($activity, $testTypeSlug);
    }

    /**
     * Mulai tes (setelah tutorial atau langsung)
     */
    public function start(Activity $activity, $testTypeSlug)
    {
        if (!$activity->hasParticipant(auth()->id())) {
            return redirect()->route('peserta.activities')
                ->with('error', 'Anda bukan peserta kegiatan ini!');
        }

        if (!$activity->isActive()) {
            return back()->with('error', 'Kegiatan ini belum/sudah tidak aktif!');
        }

        $activityTest = $activity->activityTests()
            ->whereHas('testType', function($q) use ($testTypeSlug) {
                $q->where('slug', $testTypeSlug);
            })
            ->with('testType')
            ->first();

        if (!$activityTest) {
            return back()->with('error', 'Tes tidak ditemukan!');
        }

        $testType = $activityTest->testType;

        // Arahkan ke tampilan tes yang sesuai berdasarkan tipe
        switch ($testType->type) {
            case 'multiple_choice':
                return $this->showMultipleChoiceTest($activity, $activityTest);
            case 'arithmetic':
                return $this->showKraepelinTest($activity, $activityTest);
            case 'drawing':
                return $this->showDrawingTest($activity, $activityTest);
            default:
                return back()->with('error', 'Tipe tes tidak valid!');
        }
    }

    /**
     * Tampilkan tes pilihan ganda (CFIT)
     */
    protected function showMultipleChoiceTest($activity, $activityTest)
    {
        // Periksa apakah pengguna sudah menyelesaikan tes ini
        $hasCompleted = Submission::where('user_id', auth()->id())
            ->where('activity_id', $activity->id)
            ->where('test_type_id', $activityTest->test_type_id)
            ->exists();

        if ($hasCompleted) {
            return redirect()->route('peserta.activity.show', $activity)
                ->with('info', 'Tes ini sudah selesai dikerjakan. Jawaban tidak dapat diubah.');
        }

        $questions = Question::where('test_type_id', $activityTest->test_type_id)
            ->inRandomOrder()
            ->limit(40)
            ->get();

        // Periksa sudah dijawab (seharusnya kosong karena sudah dicek di atas)
        $answeredQuestionIds = collect([]);

        return view('peserta.tests.multiple-choice', compact('activity', 'activityTest', 'questions', 'answeredQuestionIds'));
    }

    /**
     * Kirim tes pilihan ganda
     */
    public function submitMultipleChoice(Request $request, Activity $activity, $testTypeId)
    {
        try {
            $answers = $request->input('answers', []);

            if (empty($answers)) {
                return back()->with('error', 'Tidak ada jawaban yang dikirim!');
            }

            $savedCount = 0;
            $errors = [];

            foreach ($answers as $questionId => $answer) {
                try {
                    $question = Question::find($questionId);
                    
                    if (!$question || $question->test_type_id != $testTypeId) {
                        $errors[] = "Soal ID {$questionId} tidak valid";
                        continue;
                    }

                    // Periksa apakah sudah dijawab
                    $existing = Submission::where('user_id', auth()->id())
                        ->where('activity_id', $activity->id)
                        ->where('question_id', $questionId)
                        ->first();

                    if ($existing) {
                        continue; // Lewati jika sudah dijawab
                    }

                    $isCorrect = strtoupper($answer) === strtoupper($question->correct_answer);

                    Submission::create([
                        'user_id' => auth()->id(),
                        'activity_id' => $activity->id,
                        'test_type_id' => $testTypeId,
                        'question_id' => $questionId,
                        'answer' => strtoupper($answer),
                        'is_correct' => $isCorrect,
                        'score' => $isCorrect ? 1 : 0,
                    ]);

                    $savedCount++;
                } catch (\Exception $e) {
                    $errors[] = "Error pada soal {$questionId}: " . $e->getMessage();
                }
            }

            if ($savedCount > 0) {
                $message = "Berhasil menyimpan {$savedCount} jawaban!";
                if (!empty($errors)) {
                    $message .= " (Dengan beberapa error: " . implode(', ', $errors) . ")";
                }
                return redirect()->route('peserta.activity.show', $activity)
                    ->with('success', $message);
            } else {
                return back()->with('error', 'Tidak ada jawaban yang berhasil disimpan. ' . implode(', ', $errors));
            }
        } catch (\Exception $e) {
            \Log::error('Error submitting multiple choice: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'activity_id' => $activity->id,
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan tes Kraepelin
     */
    protected function showKraepelinTest($activity, $activityTest)
    {
        // Periksa apakah sudah selesai
        $existing = KraepelinTest::where('user_id', auth()->id())
            ->where('activity_id', $activity->id)
            ->first();

        if ($existing) {
            return back()->with('info', 'Anda sudah menyelesaikan tes Kraepelin!');
        }

        // Dapatkan pengaturan dari database atau default
        $defaultSettings = [
            'time_limit' => 30,
            'questions_count' => 40,
        ];
        
        $settings = TestSetting::getSettings('kraepelin', $defaultSettings);

        $questionsCount = $settings['questions_count'] ?? 40;

        return view('peserta.tests.kraepelin', compact('activity', 'activityTest', 'questionsCount'));
    }

    /**
     * Kirim tes Kraepelin
     */
    public function submitKraepelin(Request $request, Activity $activity)
    {
        $rawAnswers = $request->input('answers', []);
        $answers = $this->normalizeKraepelinAnswers($rawAnswers);

        if (empty($answers)) {
            return back()->with('error', 'Tidak ada jawaban Kraepelin yang valid!');
        }

        $correctCount = 0;
        $normalizedAnswers = [];

        foreach ($answers as $answer) {
            $expected = ($answer['top_number'] + $answer['bottom_number']) % 10;
            $isCorrect = (int) $answer['user_answer'] === $expected;

            if ($isCorrect) {
                $correctCount++;
            }

            $normalizedAnswers[] = [
                'top_number' => $answer['top_number'],
                'bottom_number' => $answer['bottom_number'],
                'user_answer' => $answer['user_answer'],
                'correct_answer' => $expected,
                'is_correct' => $isCorrect,
            ];
        }

        $totalAttempted = count($normalizedAnswers);

        KraepelinTest::create([
            'user_id' => auth()->id(),
            'activity_id' => $activity->id,
            'answers' => $normalizedAnswers,
            'correct_count' => $correctCount,
            'total_attempted' => $totalAttempted,
            'score' => $totalAttempted > 0 ? ($correctCount / $totalAttempted) * 100 : 0,
        ]);

        return redirect()->route('peserta.activity.show', $activity)
            ->with('success', 'Tes Kraepelin berhasil diselesaikan!');
    }

    /**
     * Normalkan jawaban Kraepelin dari array atau kamus JSON.
     */
    protected function normalizeKraepelinAnswers($rawAnswers): array
    {
        if (is_string($rawAnswers)) {
            $decoded = json_decode($rawAnswers, true);
            $rawAnswers = is_array($decoded) ? $decoded : [];
        }

        if (!is_array($rawAnswers)) {
            return [];
        }

        $normalized = [];

        foreach ($rawAnswers as $key => $value) {
            $parsed = $this->extractKraepelinAnswer($key, $value);

            if (!$parsed) {
                continue;
            }

            $normalized[] = $parsed;
        }

        return $normalized;
    }

    /**
     * Ekstrak satu jawaban Kraepelin dalam format yang fleksibel.
     */
    protected function extractKraepelinAnswer($key, $value): ?array
    {
        $topNumber = null;
        $bottomNumber = null;
        $userAnswer = null;

        if (is_array($value)) {
            $topNumber = $value['top_number'] ?? $value['top'] ?? $value['a'] ?? null;
            $bottomNumber = $value['bottom_number'] ?? $value['bottom'] ?? $value['b'] ?? null;
            $userAnswer = $value['user_answer'] ?? $value['answer'] ?? $value['value'] ?? null;
        }

        if (($topNumber === null || $bottomNumber === null)
            && is_string($key)
            && preg_match('/(\d+)\D+(\d+)/', $key, $matches)
        ) {
            $topNumber = $topNumber ?? $matches[1];
            $bottomNumber = $bottomNumber ?? $matches[2];
        }

        if ($userAnswer === null && !is_array($value)) {
            $userAnswer = $value;
        }

        if (!is_numeric($topNumber) || !is_numeric($bottomNumber) || !is_numeric($userAnswer)) {
            return null;
        }

        return [
            'top_number' => (int) $topNumber,
            'bottom_number' => (int) $bottomNumber,
            'user_answer' => (int) $userAnswer,
        ];
    }

    /**
     * Tampilkan tes menggambar (Wartegg, Pohon, Orang)
     */
    protected function showDrawingTest($activity, $activityTest)
    {
        // Periksa apakah sudah dikirim
        $existing = Submission::where('user_id', auth()->id())
            ->where('activity_id', $activity->id)
            ->where('test_type_id', $activityTest->test_type_id)
            ->first();

        if ($existing) {
            return redirect()->route('peserta.activity.show', $activity)
                ->with('info', 'Tes ini sudah selesai dikerjakan. File tidak dapat diubah.');
        }

        return view('peserta.tests.drawing', compact('activity', 'activityTest', 'existing'));
    }

    /**
     * Kirim tes menggambar
     */
    public function submitDrawing(Request $request, Activity $activity, $testTypeId)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240', // 10MB max
        ]);

        // Periksa apakah sudah dikirim
        $existing = Submission::where('user_id', auth()->id())
            ->where('activity_id', $activity->id)
            ->where('test_type_id', $testTypeId)
            ->first();

        if ($existing) {
            // Hapus file lama
            if ($existing->file_path) {
                Storage::disk('public')->delete($existing->file_path);
            }
        }

        // Simpan file
        $path = $request->file('file')->store('submissions', 'public');

        if ($existing) {
            $existing->update([
                'file_path' => $path,
            ]);
        } else {
            Submission::create([
                'user_id' => auth()->id(),
                'activity_id' => $activity->id,
                'test_type_id' => $testTypeId,
                'file_path' => $path,
            ]);
        }

        return redirect()->route('peserta.activity.show', $activity)
            ->with('success', 'File berhasil diupload!');
    }
}
