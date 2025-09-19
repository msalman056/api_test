<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory;
      protected $fillable = [
        'name', 'email', 'password', 'role'
    ];
    // One-to-One
    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    // One-to-Many (Instructor -> Courses)
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    // Many-to-Many (Students -> Courses via Enrollment)
    public function enrolledCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }

    // One-to-Many (User -> Payments)
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    // One-to-Many (User -> Reviews)
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // One-to-Many Polymorphic (User -> Comments)
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // HasOneThrough (User -> Profile -> Address)
    public function address()
    {
        return $this->hasOneThrough(Address::class, Profile::class, 'user_id', 'user_id', 'id', 'user_id');
    }
}
