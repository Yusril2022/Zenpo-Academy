<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTestAnswer extends Model
{
    protected $fillable = [
        'user_id',
        'fukushuu_test_id',
        'fukushuu_test_question_id',
        'answer',
        'is_correct',
    ];

    public function userAnswers()
    {
        return $this->hasMany(UserTestAnswer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fukushuuTest()
    {
        return $this->belongsTo(FukushuuTest::class, 'fukushuu_test_id');
    }

    public function question()
    {
        return $this->belongsTo(FukushuuTestQuestion::class, 'fukushuu_test_question_id');
    }
}
