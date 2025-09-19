<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Import all controllers
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\AddressController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| All routes here will be prefixed with /api/
| Example: http://127.0.0.1:8000/api/users
|--------------------------------------------------------------------------
*/

// Example protected route (you can enable auth later if needed)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Users & Profiles
Route::apiResource('users', UserController::class);
Route::apiResource('profiles', ProfileController::class);

// Courses, Lessons, Enrollments, Payments
Route::apiResource('courses', CourseController::class);
Route::apiResource('lessons', LessonController::class);
Route::apiResource('enrollments', EnrollmentController::class);
Route::apiResource('payments', PaymentController::class);

// Categories & Reviews
Route::apiResource('categories', CategoryController::class);
Route::apiResource('reviews', ReviewController::class);

// Tags & Comments
Route::apiResource('tags', TagController::class);
Route::apiResource('comments', CommentController::class);

// Countries, Cities & Addresses
Route::apiResource('countries', CountryController::class);
Route::apiResource('cities', CityController::class);
Route::apiResource('addresses', AddressController::class);
