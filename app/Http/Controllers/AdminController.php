<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Answer;
use App\Models\User;
use App\Models\Activity;
use App\Models\TestType;
use App\Models\Submission;
use App\Models\KraepelinTest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Tampilkan dasbor
     */
    public function dashboard()
    {
        $todayActiveActivities = Activity::where('created_by', auth()->id())
            ->where('status', 'active')
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->count();
        $totalAnswers = Answer::whereHas('question', function($q) {
            $q->where('created_by', auth()->id());
        })->count();
        $totalActivities = Activity::where('created_by', auth()->id())->count();
        $activeActivitiesList = Activity::where('created_by', auth()->id())
            ->where('status', 'active')
            ->withCount(['participants', 'activityTests'])
            ->orderBy('start_date', 'desc')
            ->get();
        
        return view('admin.dashboard', compact('todayActiveActivities', 'totalAnswers', 'totalActivities', 'activeActivitiesList'));
    }

    /**
     * Tampilkan semua jawaban untuk pertanyaan admin
     */
    public function answers()
    {
        $answers = Answer::with(['user', 'question'])
            ->whereHas('question', function($q) {
                $q->where('created_by', auth()->id());
            })
            ->latest()
            ->paginate(20);

        return view('admin.answers', compact('answers'));
    }

    /**
     * Tampilkan jawaban berdasarkan peserta
     */
    public function answersByPeserta()
    {
        $pesertaList = User::where('role', 'peserta')
            ->whereHas('answers.question', function($q) {
                $q->where('created_by', auth()->id());
            })
            ->withCount(['answers' => function($q) {
                $q->whereHas('question', function($query) {
                    $query->where('created_by', auth()->id());
                });
            }])
            ->get();

        return view('admin.answers-by-peserta', compact('pesertaList'));
    }

    /**
     * Tampilkan detail jawaban peserta
     */
    public function pesertaAnswerDetail(User $user)
    {
        if ($user->role !== 'peserta') {
            return redirect()->route('admin.answers')
                ->with('error', 'User ini bukan peserta!');
        }

        $answers = Answer::with('question')
            ->where('user_id', $user->id)
            ->whereHas('question', function($q) {
                $q->where('created_by', auth()->id());
            })
            ->latest()
            ->get();

        $correctCount = $answers->where('is_correct', true)->count();
        $totalCount = $answers->count();
        $score = $totalCount > 0 ? ($correctCount / $totalCount) * 100 : 0;

        return view('admin.peserta-answer-detail', compact('user', 'answers', 'correctCount', 'totalCount', 'score'));
    }

    /**
     * Tampilkan pengiriman Wartegg
     */
    public function submissionsWartegg()
    {
        $testType = TestType::where('slug', 'wartegg')->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes Wartegg tidak ditemukan!');
        }
        
        $submissions = Submission::with(['user', 'activity'])
            ->where('test_type_id', $testType->id)
            ->whereNotNull('file_path')
            ->whereHas('activity', function($q) {
                $q->where('created_by', auth()->id());
            })
            ->latest()
            ->paginate(15);
        
        return view('admin.submissions.index', compact('submissions', 'testType'));
    }

    /**
     * Tampilkan pengiriman Pohon
     */
    public function submissionsPohon()
    {
        $testType = TestType::where('slug', 'pohon')->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes Pohon tidak ditemukan!');
        }
        
        $submissions = Submission::with(['user', 'activity'])
            ->where('test_type_id', $testType->id)
            ->whereNotNull('file_path')
            ->whereHas('activity', function($q) {
                $q->where('created_by', auth()->id());
            })
            ->latest()
            ->paginate(15);
        
        return view('admin.submissions.index', compact('submissions', 'testType'));
    }

    /**
     * Tampilkan pengiriman Orang (DAP)
     */
    public function submissionsOrang()
    {
        $testType = TestType::where('slug', 'orang')->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes Orang tidak ditemukan!');
        }
        
        $submissions = Submission::with(['user', 'activity'])
            ->where('test_type_id', $testType->id)
            ->whereNotNull('file_path')
            ->whereHas('activity', function($q) {
                $q->where('created_by', auth()->id());
            })
            ->latest()
            ->paginate(15);
        
        return view('admin.submissions.index', compact('submissions', 'testType'));
    }

    /**
     * Tampilkan hasil tes Kraepelin
     */
    public function kraepelinResults()
    {
        $results = KraepelinTest::with(['user', 'activity'])
            ->whereHas('activity', function($q) {
                $q->where('created_by', auth()->id());
            })
            ->latest()
            ->paginate(15);
        
        return view('admin.kraepelin.results', compact('results'));
    }

    /**
     * Tampilkan halaman pengaturan tes
     */
    public function testSettings($testTypeSlug)
    {
        $testType = TestType::where('slug', $testTypeSlug)->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes tidak ditemukan!');
        }
        
        // Dapatkan pengaturan dari sesi atau default
        $settings = session('test_settings_' . $testType->id, [
            'time_limit' => 60,
            'passing_score' => 70,
            'show_result' => true,
            'shuffle_questions' => false,
            'max_attempts' => 1,
            'instructions' => $testType->description ?? '',
        ]);
        
        return view('admin.test-settings', compact('testType', 'settings'));
    }

    /**
     * Perbarui pengaturan tes
     */
    public function updateTestSettings(Request $request, $testTypeSlug)
    {
        $testType = TestType::where('slug', $testTypeSlug)->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes tidak ditemukan!');
        }
        
        $validated = $request->validate([
            'time_limit' => 'required|integer|min:1',
            'passing_score' => 'required|integer|min:0|max:100',
            'show_result' => 'boolean',
            'shuffle_questions' => 'boolean',
            'max_attempts' => 'required|integer|min:1',
            'instructions' => 'nullable|string',
        ]);
        
        // Simpan di sesi (dalam produksi, ini harus di database)
        session(['test_settings_' . $testType->id => $validated]);
        
        return redirect()->route('admin.test-settings', $testTypeSlug)
            ->with('success', 'Pengaturan tes berhasil disimpan!');
    }

    /**
     * Tampilkan daftar peserta
     */
    public function pesertaIndex()
    {
        $peserta = User::where('role', 'peserta')->latest()->get();
        
        return view('admin.peserta.index', compact('peserta'));
    }

    /**
     * Tampilkan formulir untuk membuat peserta
     */
    public function pesertaCreate()
    {
        return view('admin.peserta.create');
    }

    /**
     * Simpan peserta baru
     */
    public function pesertaStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'peserta',
        ]);

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Peserta berhasil ditambahkan!');
    }

    /**
     * Tampilkan formulir edit peserta
     */
    public function pesertaEdit(User $user)
    {
        if ($user->role !== 'peserta') {
            return redirect()->route('admin.peserta.index')
                ->with('error', 'User ini bukan peserta!');
        }

        return view('admin.peserta.edit', compact('user'));
    }

    /**
     * Perbarui peserta
     */
    public function pesertaUpdate(Request $request, User $user)
    {
        if ($user->role !== 'peserta') {
            return redirect()->route('admin.peserta.index')
                ->with('error', 'User ini bukan peserta!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Peserta berhasil diupdate!');
    }

    /**
     * Hapus peserta
     */
    public function pesertaDelete(User $user)
    {
        if ($user->role !== 'peserta') {
            return redirect()->route('admin.peserta.index')
                ->with('error', 'User ini bukan peserta!');
        }

        $user->delete();

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Peserta berhasil dihapus!');
    }

    /**
     * Tampilkan semua tipe tes
     */
    public function testTypes()
    {
        $testTypes = TestType::all();
        return view('admin.test-types.index', compact('testTypes'));
    }

    /**
     * Tampilkan formulir untuk mengedit tipe tes (termasuk tutorial)
     */
    public function editTestType(TestType $testType)
    {
        // Arahkan ke tampilan tertentu berdasarkan slug tipe tes
        $viewMap = [
            'cfit' => 'admin.test-types.cfit.edit',
            'kraepelin' => 'admin.test-types.kraepelin.edit',
            'wartegg' => 'admin.test-types.wartegg.edit',
            'pohon' => 'admin.test-types.pohon.edit',
            'orang' => 'admin.test-types.orang.edit',
        ];

        $view = $viewMap[$testType->slug] ?? 'admin.test-types.edit';
        
        return view($view, compact('testType'));
    }

    /**
     * Perbarui tipe tes (termasuk tutorial)
     */
    public function updateTestType(Request $request, TestType $testType)
    {
        $request->validate([
            'tutorial' => 'nullable|string',
            'tutorial_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'remove_images' => 'nullable|array',
        ]);

        // Tangani pembaruan teks tutorial
        $testType->tutorial = $request->tutorial;

        // Tangani unggahan gambar
        $existingImages = $testType->tutorial_images ?? [];
        
        // Hapus gambar jika diminta
        if ($request->has('remove_images')) {
            foreach ($request->remove_images as $imageToRemove) {
                if (($key = array_search($imageToRemove, $existingImages)) !== false) {
                    // Hapus file dari penyimpanan
                    \Storage::disk('public')->delete($imageToRemove);
                    unset($existingImages[$key]);
                }
            }
            $existingImages = array_values($existingImages); // Urutkan ulang array
        }

        // Tambahkan gambar baru
        if ($request->hasFile('tutorial_images')) {
            foreach ($request->file('tutorial_images') as $image) {
                $path = $image->store('tutorial-images', 'public');
                $existingImages[] = $path;
            }
        }

        $testType->tutorial_images = $existingImages;
        $testType->save();

        return redirect()->route('admin.test-types')
            ->with('success', 'Tutorial berhasil diupdate!');
    }

    /**
     * Unggah gambar dari editor TinyMCE
     */
    public function uploadEditorImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('tutorial-editor', 'public');
            return response()->json([
                'location' => asset('storage/' . $path)
            ]);
        }

        return response()->json(['error' => 'Upload failed'], 400);
    }
}
