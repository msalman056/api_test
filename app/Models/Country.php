<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Country extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function cities()
    {
        return $this->hasMany(City::class);
    }

    // HasManyThrough (Country -> Users through Cities)
    public function users()
    {
        return $this->hasManyThrough(User::class, City::class, 'country_id', 'id', 'id', 'id');
    }
}

