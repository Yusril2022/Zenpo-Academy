<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FukushuuTest extends Model
{
    use HasFactory;

    protected $fillable = ['fukushuu_id', 'title', 'description'];

    public function fukushuu()
    {
        return $this->belongsTo(Fukushuu::class);
    }

    public function questions()
    {
        return $this->hasMany(FukushuuTestQuestion::class);
    }

    public function answers()
    {
        return $this->hasMany(UserTestAnswer::class, 'fukushuu_test_id');
    }
    
}

