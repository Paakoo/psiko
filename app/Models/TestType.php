<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'tutorial',
        'tutorial_images',
    ];

    protected $casts = [
        'tutorial_images' => 'array',
    ];

    /**
     * Dapatkan kunci rute untuk model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Dapatkan pertanyaan untuk tipe tes ini
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    /**
     * Dapatkan tes kegiatan
     */
    public function activityTests()
    {
        return $this->hasMany(ActivityTest::class);
    }

    /**
     * Dapatkan pengiriman untuk tipe tes ini
     */
    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}
