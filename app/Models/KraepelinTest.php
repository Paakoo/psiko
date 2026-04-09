<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KraepelinTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'user_id',
        'answers',
        'correct_count',
        'total_attempted',
        'score',
    ];

    protected $casts = [
        'answers' => 'array',
        'score' => 'decimal:2',
    ];

    /**
     * Dapatkan pengguna
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Dapatkan kegiatan
     */
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
