<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Meet extends Model
{
    use HasFactory;

    protected $fillable = ['fukushuu_id', 'title', 'link', 'schedule'];

    public function fukushuu()
    {
        return $this->belongsTo(Fukushuu::class);
    }
}

