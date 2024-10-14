<?php

use Illuminate\Support\Facades\Route;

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
Route::get('/clear-cache', function () {
	// Artisan::call('route:cache');
	// Artisan::call('config:clear');
    // Artisan::call('migrate');
	Artisan::call('view:clear');
	Artisan::call('route:clear');
	// Artisan::call('optimize');
	Artisan::call('config:cache');
	Artisan::call('cache:clear');
	return "cleared successfully";
 });

 Route::get('/migrate', function () {
    Artisan::call('migrate');
    return "Migrate successfully";
 });
 Route::get('/queue', function () {
      echo "Queue Work successfully";
     return Artisan::call('queue:work');
  });
