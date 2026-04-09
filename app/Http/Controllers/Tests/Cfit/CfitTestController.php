<?php

namespace App\Http\Controllers\Tests\Cfit;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Submission;
use App\Models\Activity;
use App\Models\TestType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CfitTestController extends Controller
{
    /**
     * Tampilkan semua soal CFIT
     */
    public function index(Request $request)
    {
        $testType = TestType::where('slug', 'cfit')->first();
        
        $query = Question::where('created_by', auth()->id())
            ->where('test_type_id', $testType->id);
        
        // Filter berdasarkan kategori
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }
        
        $questions = $query->latest()->paginate(10);
        $categories = Question::where('created_by', auth()->id())
            ->where('test_type_id', $testType->id)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');
        
        return view('admin.tests.cfit.questions.index', compact('questions', 'testType', 'categories'));
    }

    /**
     * Tampilkan formulir untuk membuat soal CFIT
     */
    public function create()
    {
        $testType = TestType::where('slug', 'cfit')->first();
        return view('admin.tests.cfit.questions.create', compact('testType'));
    }

    /**
     * Simpan soal CFIT baru
     */
    public function store(Request $request)
    {
        $testType = TestType::where('slug', 'cfit')->first();
        
        $validated = $request->validate([
            'question' => 'nullable|string',
            'question_image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'option_a_image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'option_b_image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'option_c_image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'option_d_image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'correct_answer' => 'required|in:A,B,C,D',
            'category' => 'nullable|string|max:255',
        ]);

        // Unggah gambar
        $questionImagePath = $request->file('question_image')->store('cfit/questions', 'public');
        $optionAImagePath = $request->file('option_a_image')->store('cfit/options', 'public');
        $optionBImagePath = $request->file('option_b_image')->store('cfit/options', 'public');
        $optionCImagePath = $request->file('option_c_image')->store('cfit/options', 'public');
        $optionDImagePath = $request->file('option_d_image')->store('cfit/options', 'public');

        Question::create([
            'test_type_id' => $testType->id,
            'question' => $validated['question'],
            'question_image' => $questionImagePath,
            'option_a' => null,
            'option_a_image' => $optionAImagePath,
            'option_b' => null,
            'option_b_image' => $optionBImagePath,
            'option_c' => null,
            'option_c_image' => $optionCImagePath,
            'option_d' => null,
            'option_d_image' => $optionDImagePath,
            'correct_answer' => $validated['correct_answer'],
            'category' => $validated['category'],
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.cfit.questions.index')
            ->with('success', 'Soal CFIT berhasil ditambahkan!');
    }

    /**
     * Tampilkan formulir edit soal
     */
    public function edit(Question $question)
    {
        if ($question->created_by !== auth()->id()) {
            return redirect()->route('admin.cfit.questions.index')
                ->with('error', 'Anda tidak memiliki akses ke soal ini!');
        }

        $testType = TestType::where('slug', 'cfit')->first();
        return view('admin.tests.cfit.questions.edit', compact('question', 'testType'));
    }

    /**
     * Perbarui soal
     */
    public function update(Request $request, Question $question)
    {
        if ($question->created_by !== auth()->id()) {
            return redirect()->route('admin.cfit.questions.index')
                ->with('error', 'Anda tidak memiliki akses ke soal ini!');
        }

        $validated = $request->validate([
            'question' => 'nullable|string',
            'question_image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'option_a_image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'option_b_image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'option_c_image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'option_d_image' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'correct_answer' => 'required|in:A,B,C,D',
            'category' => 'nullable|string|max:255',
        ]);

        $updateData = [
            'question' => $validated['question'],
            'correct_answer' => $validated['correct_answer'],
            'category' => $validated['category'],
        ];

        // Tangani unggahan gambar pertanyaan
        if ($request->hasFile('question_image')) {
            if ($question->question_image) {
                Storage::disk('public')->delete($question->question_image);
            }
            $updateData['question_image'] = $request->file('question_image')->store('cfit/questions', 'public');
        }

        // Tangani unggahan gambar opsi
        foreach (['a', 'b', 'c', 'd'] as $option) {
            $fieldName = "option_{$option}_image";
            if ($request->hasFile($fieldName)) {
                $dbField = "option_{$option}_image";
                if ($question->$dbField) {
                    Storage::disk('public')->delete($question->$dbField);
                }
                $updateData[$dbField] = $request->file($fieldName)->store('cfit/options', 'public');
            }
        }

        $question->update($updateData);

        return redirect()->route('admin.cfit.questions.index')
            ->with('success', 'Soal CFIT berhasil diupdate!');
    }

    /**
     * Delete question
     */
    public function destroy(Question $question)
    {
        if ($question->created_by !== auth()->id()) {
            return redirect()->route('admin.cfit.questions.index')
                ->with('error', 'Anda tidak memiliki akses ke soal ini!');
        }

        // Delete image files
        if ($question->question_image) {
            Storage::disk('public')->delete($question->question_image);
        }
        if ($question->option_a_image) {
            Storage::disk('public')->delete($question->option_a_image);
        }
        if ($question->option_b_image) {
            Storage::disk('public')->delete($question->option_b_image);
        }
        if ($question->option_c_image) {
            Storage::disk('public')->delete($question->option_c_image);
        }
        if ($question->option_d_image) {
            Storage::disk('public')->delete($question->option_d_image);
        }

        $question->delete();

        return redirect()->route('admin.cfit.questions.index')
            ->with('success', 'Soal CFIT berhasil dihapus!');
    }

    /**
     * Show list of activities with CFIT answers (Step 1)
     */
    public function answersActivities()
    {
        $testType = TestType::where('slug', 'cfit')->first();
        
        // Get activities created by this admin that have CFIT test and submissions
        $activities = Activity::where('created_by', auth()->id())
            ->whereHas('activityTests', function($q) use ($testType) {
                $q->where('test_type_id', $testType->id);
            })
            ->whereHas('submissions', function($q) use ($testType) {
                $q->where('test_type_id', $testType->id)
                  ->whereNotNull('question_id');
            })
            ->withCount(['submissions' => function($q) use ($testType) {
                $q->where('test_type_id', $testType->id)
                  ->whereNotNull('question_id');
            }])
            ->latest()
            ->get();

        return view('admin.tests.cfit.answers.activities', compact('activities', 'testType'));
    }

    /**
     * Show list of participants in an activity (Step 2)
     */
    public function answersParticipants(Activity $activity)
    {
        // Check if admin owns this activity
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.cfit.answers')
                ->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        $testType = TestType::where('slug', 'cfit')->first();

        // Get participants with their statistics
        $participants = User::whereHas('submissions', function($q) use ($activity, $testType) {
                $q->where('activity_id', $activity->id)
                  ->where('test_type_id', $testType->id)
                  ->whereNotNull('question_id');
            })
            ->withCount(['submissions as total_answers' => function($q) use ($activity, $testType) {
                $q->where('activity_id', $activity->id)
                  ->where('test_type_id', $testType->id)
                  ->whereNotNull('question_id');
            }])
            ->withCount(['submissions as correct_answers' => function($q) use ($activity, $testType) {
                $q->where('activity_id', $activity->id)
                  ->where('test_type_id', $testType->id)
                  ->whereNotNull('question_id')
                  ->where('is_correct', true);
            }])
            ->withSum(['submissions as total_score' => function($q) use ($activity, $testType) {
                $q->where('activity_id', $activity->id)
                  ->where('test_type_id', $testType->id)
                  ->whereNotNull('question_id');
            }], 'score')
            ->get()
            ->map(function($user) {
                $user->accuracy = $user->total_answers > 0
                    ? round(($user->correct_answers / $user->total_answers) * 100, 1)
                    : 0;
                return $user;
            });

        return view('admin.tests.cfit.answers.participants', compact('activity', 'participants', 'testType'));
    }

    /**
     * Tampilkan jawaban detail untuk peserta tertentu (Langkah 3)
     */
    public function answersDetail(Activity $activity, User $user)
    {
        // Check if admin owns this activity
        if ($activity->created_by !== auth()->id()) {
            return redirect()->route('admin.cfit.answers')
                ->with('error', 'Anda tidak memiliki akses ke kegiatan ini!');
        }

        $testType = TestType::where('slug', 'cfit')->first();

        // Dapatkan semua pengiriman untuk peserta ini
        $submissions = Submission::with(['question'])
            ->where('user_id', $user->id)
            ->where('activity_id', $activity->id)
            ->where('test_type_id', $testType->id)
            ->whereNotNull('question_id')
            ->orderBy('created_at', 'asc')
            ->get();

        // Hitung statistik
        $correctAnswers = $submissions->where('is_correct', true)->count();
        $wrongAnswers = $submissions->where('is_correct', false)->count();
        $totalScore = $submissions->sum('score');
        $accuracy = $submissions->count() > 0 ? round(($correctAnswers / $submissions->count()) * 100, 1) : 0;

        $participant = $user; // Ubah nama untuk konsistensi tampilan

        return view('admin.tests.cfit.answers.detail', compact('activity', 'participant', 'submissions', 'testType', 'correctAnswers', 'wrongAnswers', 'totalScore', 'accuracy'));
    }

    /**
     * Tampilkan semua jawaban CFIT (LAMA - disimpan untuk kompatibilitas ke belakang)
     */
    public function answers(Request $request)
    {
        // Arahkan ke struktur baru
        return redirect()->route('admin.cfit.answers');
    }

    /**
     * Tampilkan formulir unggah untuk impor massal
     */
    public function uploadForm()
    {
        $testType = TestType::where('slug', 'cfit')->first();
        return view('admin.tests.cfit.questions.upload', compact('testType'));
    }

    /**
     * Import pertanyaan dari file ZIP yang berisi CSV dan gambar
     * Struktur ZIP: questions.csv dan folder images/
     * Format CSV: question_image,option_a_image,option_b_image,option_c_image,option_d_image,correct_answer,category
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:zip|max:51200', // 50MB max
        ]);

        $testType = TestType::where('slug', 'cfit')->first();
        
        $zipFile = $request->file('file');
        $extractPath = storage_path('app/temp/cfit_import_' . time());
        
        // Extract ZIP file
        $zip = new \ZipArchive;
        if ($zip->open($zipFile->getRealPath()) === true) {
            $zip->extractTo($extractPath);
            $zip->close();
        } else {
            return redirect()->route('admin.cfit.questions.index')
                ->with('error', 'Gagal membuka file ZIP!');
        }
        
        // Find CSV file
        $csvPath = $extractPath . '/questions.csv';
        if (!file_exists($csvPath)) {
            Storage::deleteDirectory('temp/cfit_import_' . basename($extractPath));
            return redirect()->route('admin.cfit.questions.index')
                ->with('error', 'File questions.csv tidak ditemukan dalam ZIP!');
        }
        
        // Find images folder
        $imagesPath = $extractPath . '/images';
        if (!is_dir($imagesPath)) {
            Storage::deleteDirectory('temp/cfit_import_' . basename($extractPath));
            return redirect()->route('admin.cfit.questions.index')
                ->with('error', 'Folder images/ tidak ditemukan dalam ZIP!');
        }
        
        // Read CSV file
        $csvData = array_map('str_getcsv', file($csvPath));
        
        // Remove header row if exists
        array_shift($csvData);
        
        $imported = 0;
        $errors = [];
        
        foreach ($csvData as $index => $row) {
            $lineNumber = $index + 2;
            
            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }
            
            // Validate row has at least 6 columns
            if (count($row) < 6) {
                $errors[] = "Baris {$lineNumber}: Data tidak lengkap (minimal 6 kolom diperlukan)";
                continue;
            }
            
            $questionImageName = trim($row[0]);
            $optionAImageName = trim($row[1]);
            $optionBImageName = trim($row[2]);
            $optionCImageName = trim($row[3]);
            $optionDImageName = trim($row[4]);
            $correctAnswer = strtoupper(trim($row[5]));
            $category = isset($row[6]) ? trim($row[6]) : null;
            
            // Validate correct answer
            if (!in_array($correctAnswer, ['A', 'B', 'C', 'D'])) {
                $errors[] = "Baris {$lineNumber}: Kunci jawaban harus A, B, C, atau D (ditemukan: {$correctAnswer})";
                continue;
            }
            
            // Check if image files exist
            $imageFiles = [
                'question' => $imagesPath . '/' . $questionImageName,
                'option_a' => $imagesPath . '/' . $optionAImageName,
                'option_b' => $imagesPath . '/' . $optionBImageName,
                'option_c' => $imagesPath . '/' . $optionCImageName,
                'option_d' => $imagesPath . '/' . $optionDImageName,
            ];
            
            $missingFiles = [];
            foreach ($imageFiles as $key => $filePath) {
                if (!file_exists($filePath)) {
                    $missingFiles[] = basename($filePath);
                }
            }
            
            if (!empty($missingFiles)) {
                $errors[] = "Baris {$lineNumber}: File tidak ditemukan: " . implode(', ', $missingFiles);
                continue;
            }
            
            // Copy images to storage
            try {
                $storedPaths = [];
                
                // Store question image
                $questionExt = pathinfo($questionImageName, PATHINFO_EXTENSION);
                $questionNewName = 'question_' . uniqid() . '.' . $questionExt;
                $questionStorePath = 'cfit/questions/' . $questionNewName;
                Storage::disk('public')->put($questionStorePath, file_get_contents($imageFiles['question']));
                $storedPaths['question'] = $questionStorePath;
                
                // Store option images
                foreach (['a', 'b', 'c', 'd'] as $option) {
                    $optionFile = $imageFiles["option_{$option}"];
                    $optionExt = pathinfo($optionFile, PATHINFO_EXTENSION);
                    $optionNewName = 'option_' . uniqid() . '.' . $optionExt;
                    $optionStorePath = 'cfit/options/' . $optionNewName;
                    Storage::disk('public')->put($optionStorePath, file_get_contents($optionFile));
                    $storedPaths["option_{$option}"] = $optionStorePath;
                }
                
                // Create question
                Question::create([
                    'test_type_id' => $testType->id,
                    'question' => null,
                    'question_image' => $storedPaths['question'],
                    'option_a' => null,
                    'option_a_image' => $storedPaths['option_a'],
                    'option_b' => null,
                    'option_b_image' => $storedPaths['option_b'],
                    'option_c' => null,
                    'option_c_image' => $storedPaths['option_c'],
                    'option_d' => null,
                    'option_d_image' => $storedPaths['option_d'],
                    'correct_answer' => $correctAnswer,
                    'category' => $category,
                    'created_by' => auth()->id(),
                ]);
                
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Baris {$lineNumber}: Gagal menyimpan - " . $e->getMessage();
            }
        }
        
        // Clean up temporary files
        $this->deleteDirectory($extractPath);
        
        $message = "Berhasil mengimport {$imported} soal";
        
        if (!empty($errors)) {
            $errorSummary = implode('; ', array_slice($errors, 0, 5));
            if (count($errors) > 5) {
                $errorSummary .= ' dan ' . (count($errors) - 5) . ' error lainnya';
            }
            $message .= ". Error: {$errorSummary}";
        }
        
        return redirect()->route('admin.cfit.questions.index')
            ->with($imported > 0 ? 'success' : 'error', $message);
    }
    
    /**
     * Hapus direktori secara rekursif
     */
    private function deleteDirectory($dir)
    {
        if (!file_exists($dir)) {
            return true;
        }
        
        if (!is_dir($dir)) {
            return unlink($dir);
        }
        
        foreach (scandir($dir) as $item) {
            if ($item == '.' || $item == '..') {
                continue;
            }
            
            if (!$this->deleteDirectory($dir . DIRECTORY_SEPARATOR . $item)) {
                return false;
            }
        }
        
        return rmdir($dir);
    }
}
