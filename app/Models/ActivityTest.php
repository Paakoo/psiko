<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'test_type_id',
        'duration_minutes',
    ];

    /**
     * Dapatkan kegiatan
     */
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    /**
     * Dapatkan tipe tes
     */
    public function testType()
    {
        return $this->belongsTo(TestType::class);
    }
}
