<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FukushuuMeet extends Model
{
    use HasFactory;

    protected $fillable = ['fukushuu_id', 'title', 'meeting_link', 'scheduled_at', 'description'];

    public function fukushuu()
    {
        return $this->belongsTo(Fukushuu::class);
    }
}
