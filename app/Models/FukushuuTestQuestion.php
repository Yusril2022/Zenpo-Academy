<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FukushuuTestQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'fukushuu_test_id',
        'question',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer',
    ];
    

    protected $casts = [
        'options' => 'array', // biar JSON langsung jadi array
    ];

    public function test()
    {
        return $this->belongsTo(FukushuuTest::class, 'fukushuu_test_id');
    }
}
