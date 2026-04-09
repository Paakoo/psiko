<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'activity_id',
        'test_type_id',
        'question_id',
        'answer',
        'file_path',
        'score',
        'is_correct',
        'notes',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    /**
     * Dapatkan pengguna yang membuat pengiriman ini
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

    /**
     * Dapatkan tipe tes
     */
    public function testType()
    {
        return $this->belongsTo(TestType::class);
    }

    /**
     * Dapatkan pertanyaan (untuk pilihan ganda)
     */
    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
