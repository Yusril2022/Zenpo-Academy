<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FukushuuMaterial extends Model
{
    use HasFactory;

    protected $fillable = ['fukushuu_id', 'title', 'description', 'file_path'];

    public function fukushuu()
    {
        return $this->belongsTo(Fukushuu::class);
    }
}

