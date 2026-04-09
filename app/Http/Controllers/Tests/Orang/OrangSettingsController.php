<?php

namespace App\Http\Controllers\Tests\Orang;

use App\Http\Controllers\Controller;
use App\Models\TestType;
use Illuminate\Http\Request;

class OrangSettingsController extends Controller
{
    /**
     * Tampilkan halaman pengaturan Orang (DAP)
     */
    public function index()
    {
        $testType = TestType::where('slug', 'orang')->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes Orang tidak ditemukan!');
        }
        
        // Dapatkan pengaturan dari sesi atau default
        $settings = session('test_settings_' . $testType->id, [
            'time_limit' => 20,
            'passing_score' => 70,
            'show_result' => false,
            'max_file_size' => 10, // MB
            'allowed_formats' => ['jpg', 'jpeg', 'png', 'pdf'],
            'max_attempts' => 1,
            'instructions' => $testType->description ?? 'Gambarlah seorang manusia dengan detail yang lengkap (kepala, badan, tangan, dan kaki).',
        ]);
        
        return view('admin.tests.orang.settings', compact('testType', 'settings'));
    }

    /**
     * Perbarui pengaturan Orang (DAP)
     */
    public function update(Request $request)
    {
        $testType = TestType::where('slug', 'orang')->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes Orang tidak ditemukan!');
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
        
        return redirect()->route('admin.orang.settings')
            ->with('success', 'Pengaturan tes Orang (DAP) berhasil disimpan!');
    }
}
