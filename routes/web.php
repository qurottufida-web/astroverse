<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlanetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\VideoController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/reels', [VideoController::class, 'index'])->name('reels.index');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/planets', [PlanetController::class, 'index'])->name('planets.index')->middleware('auth');
Route::get('/planets/{id}', [PlanetController::class, 'show'])->name('planets.show')->middleware('auth');

// ===== QUIZ ROUTES =====
// Halaman pilih tingkat (3 card)
Route::get('/quiz', [QuizController::class, 'levels'])->name('quiz.index')->middleware('auth');
// Halaman main kuis sesuai tingkat yang dipilih
Route::get('/quiz/play/{level}', [QuizController::class, 'play'])->name('quiz.play')->middleware('auth');
Route::post('/quiz/answer', [QuizController::class, 'answer'])->name('quiz.answer')->middleware('auth');
Route::post('/quiz/update-level', [QuizController::class, 'updateLevel'])->name('quiz.update-level')->middleware('auth');

// ===== VIDEOS ROUTE =====
Route::get('/videos', function () {
    $videos = [
        (object) ['id' => 1, 'title' => 'Apollo 11 - How NASA Landed the First Humans on the Moon', 'video_path' => 'media/Apollo 11 How NASA Landed.mp4', 'category' => 'moon', 'views' => 15200, 'duration' => '02:30'],
        (object) ['id' => 2, 'title' => 'How Long Is a Day on Every Planet?', 'video_path' => 'media/Solar System for Kids.mp4', 'category' => 'planet', 'views' => 8900, 'duration' => '03:15'],
        (object) ['id' => 3, 'title' => 'Mengenal Nama-Nama Planet Sambil Bernyanyi', 'video_path' => 'media/Mengenal nama-nama planet.mp4', 'category' => 'education', 'views' => 12400, 'duration' => '02:45'],
        (object) ['id' => 4, 'title' => 'Nice Astronaut Landing on the Moon', 'video_path' => 'media/Nice astronaut landing on the moon.gif', 'category' => 'moon', 'views' => 6700, 'duration' => '01:20'],
        (object) ['id' => 5, 'title' => 'Scary Sounds of Space! (Part 1)', 'video_path' => 'media/Scary Sounds Of Space.mp4', 'category' => 'space', 'views' => 21000, 'duration' => '03:40'],
        (object) ['id' => 6, 'title' => 'Solar System and Planets - Learn the Planets for Kids', 'video_path' => 'media/SOLAR SYSTEM AND PLANETS.mp4', 'category' => 'education', 'views' => 4500, 'duration' => '04:00'],
        (object) ['id' => 7, 'title' => 'Planet Names - Educational Video', 'video_path' => 'media/Planet Names.mp4', 'category' => 'education', 'views' => 3200, 'duration' => '02:15'],
    ];
    return view('videos.index', compact('videos'));
})->name('videos.index')->middleware('auth');