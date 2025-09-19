<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'bio', 'avatar', 'social_links'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // One-to-One (Profile -> Address)
    public function address()
    {
        return $this->hasOne(Address::class, 'user_id', 'user_id');
    }
}
