<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'question_id',
        'answer',
        'is_correct',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    /**
     * Dapatkan pengguna yang menyerahkan jawaban ini
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Dapatkan pertanyaan untuk jawaban ini
     */
    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
