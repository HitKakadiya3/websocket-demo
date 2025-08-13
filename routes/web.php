<?php

use App\Events\TestMessage;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/', function () {
//     return view('chat');
// });

Route::get('/sender', [ChatController::class, 'sender']);
Route::get('/receiver', [ChatController::class, 'receiver']);
Route::post('/send-message', [ChatController::class, 'sendMessage']);

Route::get('/send-test', function () {
    broadcast(new TestMessage('Hello from Laravel WebSockets!'));
    return 'Message Sent';
});
