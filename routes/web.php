<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::get('/', function(){ return redirect()->route('contacts.index'); });

Route::get('/contacts', [ContactController::class,'index'])->name('contacts.index');
Route::post('/contacts', [ContactController::class,'store'])->name('contacts.store');
Route::put('/contacts/{contact}', [ContactController::class,'update'])->name('contacts.update');
Route::get('/contacts/{contact}/edit', [ContactController::class,'edit'])->name('contacts.edit');
Route::delete('/contacts/{contact}', [ContactController::class,'destroy'])->name('contacts.destroy');

Route::get('/contacts/filter', [ContactController::class,'filter'])->name('contacts.filter');
Route::post('/contacts/merge', [ContactController::class,'merge'])->name('contacts.merge');
Route::post('/contacts/undo-merge', [ContactController::class,'undoMerge'])->name('contacts.undoMerge');

# optional: view merge logs
Route::get('/merge-logs', [ContactController::class,'mergeLogs'])->name('merge.logs');