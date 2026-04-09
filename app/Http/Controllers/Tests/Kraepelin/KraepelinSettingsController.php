<?php

namespace App\Http\Controllers\Tests\Kraepelin;

use App\Http\Controllers\Controller;
use App\Models\TestType;
use App\Models\TestSetting;
use Illuminate\Http\Request;

class KraepelinSettingsController extends Controller
{
    /**
     * Tampilkan halaman pengaturan Kraepelin
     */
    public function index()
    {
        $testType = TestType::where('slug', 'kraepelin')->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes Kraepelin tidak ditemukan!');
        }
        
        // Hanya dapatkan field yang benar-benar ada dalam formulir
        $defaultSettings = [
            'time_limit' => 30,
            'questions_count' => 40,
        ];
        
        $settings = TestSetting::getSettings('kraepelin', $defaultSettings);
        
        return view('admin.tests.kraepelin.settings', compact('testType', 'settings'));
    }

    /**
     * Perbarui pengaturan Kraepelin
     */
    public function update(Request $request)
    {
        $testType = TestType::where('slug', 'kraepelin')->first();
        
        if (!$testType) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Jenis tes Kraepelin tidak ditemukan!');
        }
        
        $validated = $request->validate([
            'time_limit' => 'required|integer|min:1',
            'questions_count' => 'required|integer|min:10',
        ]);
        
        // Simpan di database
        TestSetting::updateSettings('kraepelin', $validated);
        
        return redirect()->route('admin.kraepelin.settings')
            ->with('success', 'Pengaturan tes Kraepelin berhasil disimpan!');
    }
}
