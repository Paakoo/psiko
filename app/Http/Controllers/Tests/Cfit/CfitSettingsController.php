<?php

namespace App\Http\Controllers\Tests\Cfit;

use App\Http\Controllers\Controller;
use App\Models\TestType;
use Illuminate\Http\Request;

class CfitSettingsController extends Controller
{
    /**
     * Tampilkan halaman pengaturan CFIT
     */
    public function index()
    {
        $testType = TestType::where('slug', 'cfit')->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes CFIT tidak ditemukan!');
        }
        
        // Dapatkan pengaturan dari sesi atau default
        $settings = session('test_settings_' . $testType->id, [
            'time_limit' => 60,
            'passing_score' => 70,
            'show_result' => true,
            'shuffle_questions' => false,
            'max_attempts' => 1,
            'instructions' => $testType->description ?? 'Jawablah pertanyaan berikut dengan memilih salah satu jawaban yang paling tepat.',
        ]);
        
        return view('admin.tests.cfit.settings', compact('testType', 'settings'));
    }

    /**
     * Perbarui pengaturan CFIT
     */
    public function update(Request $request)
    {
        $testType = TestType::where('slug', 'cfit')->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes CFIT tidak ditemukan!');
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
        
        return redirect()->route('admin.cfit.settings')
            ->with('success', 'Pengaturan tes CFIT berhasil disimpan!');
    }
}
