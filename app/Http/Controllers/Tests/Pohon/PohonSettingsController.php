<?php

namespace App\Http\Controllers\Tests\Pohon;

use App\Http\Controllers\Controller;
use App\Models\TestType;
use Illuminate\Http\Request;

class PohonSettingsController extends Controller
{
    /**
     * Tampilkan halaman pengaturan Pohon
     */
    public function index()
    {
        $testType = TestType::where('slug', 'pohon')->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes Pohon tidak ditemukan!');
        }
        
        // Dapatkan pengaturan dari sesi atau default
        $settings = session('test_settings_' . $testType->id, [
            'time_limit' => 20,
            'passing_score' => 70,
            'show_result' => false,
            'max_file_size' => 10, // MB
            'allowed_formats' => ['jpg', 'jpeg', 'png', 'pdf'],
            'max_attempts' => 1,
            'instructions' => $testType->description ?? 'Gambarlah sebuah pohon dengan detail yang lengkap (akar, batang, dahan, dan daun).',
        ]);
        
        return view('admin.tests.pohon.settings', compact('testType', 'settings'));
    }

    /**
     * Perbarui pengaturan Pohon
     */
    public function update(Request $request)
    {
        $testType = TestType::where('slug', 'pohon')->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes Pohon tidak ditemukan!');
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
        
        return redirect()->route('admin.pohon.settings')
            ->with('success', 'Pengaturan tes Pohon berhasil disimpan!');
    }
}
