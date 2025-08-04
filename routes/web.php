<?php

use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // データを準備
    $notes = [
        ['title' => 'Laravelメモ', 'created_at' => '2024-01-15'],
        ['title' => '買い物リスト', 'created_at' => '2024-01-14'],
        ['title' => 'アイデアノート', 'created_at' => '2024-01-13'],
    ];
    // ビューに渡す
    return view('welcome', [
        'notes' => $notes,
        'userName' => '太郎',
        'noteCount' => count($notes)
    ]);
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/notes', [NoteController::class, 'index']);
Route::get('/notes/{id}', [NoteController::class, 'show']);




Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
