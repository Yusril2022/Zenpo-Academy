<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Fukushuu extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'fukushuu_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function instructors()
    {
        return $this->belongsToMany(User::class, 'fukushuu_user')->wherePivot('role', 'instructor');
    }
    
    public function students()
    {
        return $this->belongsToMany(User::class, 'fukushuu_user')->wherePivot('role', 'student');
    }
    

    public function admin()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function meets()
    {
        return $this->hasMany(FukushuuMeet::class);
    }

    public function materials()
    {
        return $this->hasMany(FukushuuMaterial::class);
    }

    public function tests()
    {
        return $this->hasMany(FukushuuTest::class);
    }
}
