<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'test_type_id',
        'question',
        'question_image',
        'option_a',
        'option_a_image',
        'option_b',
        'option_b_image',
        'option_c',
        'option_c_image',
        'option_d',
        'option_d_image',
        'correct_answer',
        'category',
        'created_by',
    ];

    /**
     * Dapatkan tipe tes
     */
    public function testType()
    {
        return $this->belongsTo(TestType::class);
    }

    /**
     * Dapatkan admin yang membuat pertanyaan ini
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Dapatkan semua jawaban untuk pertanyaan ini
     */
    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
