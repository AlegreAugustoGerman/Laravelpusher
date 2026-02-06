<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Events\TestEvent;

use App\Events\NuevoComentario;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/probar-viva', function () {
    broadcast(new TestEvent('¡Hola desde Laravel y Pusher!'));
    return "Evento enviado";
});






Route::get('/form', function () {
    return view('comentarios');
});


Route::post('/enviar-comentario', function (Request $request) {
    $texto = $request->input('texto');

    // Disparamos el evento pasando la variable $texto
    broadcast(new NuevoComentario($texto));

    return response()->json(['status' => 'Enviado']);
});



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
