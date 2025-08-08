<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'fukushuu_test_id', 'fukushuu_test_question_id', 'answer', 'is_correct'];

    // Relasi ke FukushuuTest
    public function fukushuuTest()
    {
        return $this->belongsTo(FukushuuTest::class, 'fukushuu_test_id');
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke FukushuuTestQuestion
    public function question()
    {
        return $this->belongsTo(FukushuuTestQuestion::class, 'fukushuu_test_question_id');
    }
}
