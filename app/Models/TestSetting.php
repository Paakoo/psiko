<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'test_slug',
        'settings',
    ];

    protected $casts = [
        'settings' => 'json',
    ];

    /**
     * Dapatkan pengaturan untuk tipe tes tertentu
     */
    public static function getSettings($testSlug, $defaults = [])
    {
        $setting = static::where('test_slug', $testSlug)->first();
        return $setting ? array_merge($defaults, $setting->settings) : $defaults;
    }

    /**
     * Perbarui pengaturan untuk tipe tes tertentu
     */
    public static function updateSettings($testSlug, $settings)
    {
        return static::updateOrCreate(
            ['test_slug' => $testSlug],
            ['settings' => $settings]
        );
    }
}
