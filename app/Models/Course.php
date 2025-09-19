<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['instructor_id', 'title', 'description', 'price'];

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    // One-to-Many
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    // Many-to-Many
    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments');
    }

    // Many-to-Many with Categories
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'course_category');
    }

    // One-to-Many
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Polymorphic One-to-Many (Comments)
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    // Polymorphic Many-to-Many (Tags)
    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
}
