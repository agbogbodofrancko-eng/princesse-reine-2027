<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Princesse extends Model
{
    protected $fillable = ['name', 'age', 'school', 'photo'];

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}