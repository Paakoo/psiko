<?php

namespace App\Http\Controllers\Tests\Wartegg;

use App\Http\Controllers\Controller;
use App\Models\TestType;
use Illuminate\Http\Request;

class WarteggSettingsController extends Controller
{
    /**
     * Tampilkan halaman pengaturan Wartegg
     */
    public function index()
    {
        $testType = TestType::where('slug', 'wartegg')->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes Wartegg tidak ditemukan!');
        }
        
        // Dapatkan pengaturan dari sesi atau default
        $settings = session('test_settings_' . $testType->id, [
            'time_limit' => 30,
            'passing_score' => 70,
            'show_result' => false,
            'max_file_size' => 10, // MB
            'allowed_formats' => ['jpg', 'jpeg', 'png', 'pdf'],
            'max_attempts' => 1,
            'instructions' => $testType->description ?? 'Lengkapi gambar pada setiap kotak sesuai dengan imajinasi Anda.',
        ]);
        
        return view('admin.tests.wartegg.settings', compact('testType', 'settings'));
    }

    /**
     * Perbarui pengaturan Wartegg
     */
    public function update(Request $request)
    {
        $testType = TestType::where('slug', 'wartegg')->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes Wartegg tidak ditemukan!');
        }
        
        $validated = $request->validate([
            'time_limit' => 'required|integer|min:1',
            'passing_score' => 'required|integer|min:0|max:100',
            'show_result' => 'boolean',
            'max_file_size' => 'required|integer|min:1|max:50',
            'max_attempts' => 'required|integer|min:1',
            'instructions' => 'nullable|string',
        ]);
        
        $validated['allowed_formats'] = ['jpg', 'jpeg', 'png', 'pdf'];
        
        // Simpan di sesi
        session(['test_settings_' . $testType->id => $validated]);
        
        return redirect()->route('admin.wartegg.settings')
            ->with('success', 'Pengaturan tes Wartegg berhasil disimpan!');
    }
}
