<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IncomingController;
use App\Http\Controllers\ReceivedController;
use App\Http\Controllers\OutgoingController;
use App\Http\Controllers\RejectedController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\DocumentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard → Incoming
Route::get('/dashboard', function () {
    return redirect()->route('incoming.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Authenticated pages
Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Document Pages (Your Existing Controllers)
    |--------------------------------------------------------------------------
    */
    Route::get('/incoming', [IncomingController::class, 'index'])->name('incoming.index');
    Route::get('/received', [ReceivedController::class, 'index'])->name('received.index');
    Route::get('/outgoing', [OutgoingController::class, 'index'])->name('outgoing.index');
    Route::get('/rejected', [RejectedController::class, 'index'])->name('rejected.index');
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/track', [TrackController::class, 'index'])->name('track.index');

    /*
    |--------------------------------------------------------------------------
    | Document Management Routes
    |--------------------------------------------------------------------------
    */

Route::post('/documents/{id}/forward', [DocumentController::class, 'forward'])->name('documents.forward');


    // Get next document number (AJAX) - for auto-increment
    Route::get('/documents/next-number', [DocumentController::class, 'getNextDocumentNumber'])
        ->name('documents.next-number');
    
    // Document CRUD operations
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{id}/view', [DocumentController::class, 'view'])->name('documents.view');
    Route::get('/documents/{id}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::post('/documents/{id}/receive', [DocumentController::class, 'receive'])->name('documents.receive');
    Route::post('/documents/{id}/reject', [DocumentController::class, 'reject'])->name('documents.reject');

});

require __DIR__.'/auth.php';