<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Dish;
use App\Models\Review;
use App\Models\Order;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/admin');
    }

    return redirect()->route('login');
});

Route::get('/login', function () {
    if (auth()->check()) {
        return redirect('/admin');
    }

    return view('home');
})->name('login');

Route::get('/cardapios', function () {
    return view('cardapios', ['dishes' => Dish::with('reviews')->latest()->get()]);
})->name('cardapios');

Route::get('/participantes', function () {
    return view('participantes');
})->name('participantes');

Route::middleware('auth')->get('/admin', function () {
    return view('admin');
});

Route::middleware('auth')->post('/cardapios/reviews', function () {
    $validated = request()->validate([
        'dish_id' => ['required', 'exists:dishes,id'],
        'rating' => ['required', 'integer', 'min:1', 'max:5'],
        'comment' => ['nullable', 'string', 'max:1000'],
    ]);

    abort_if(auth()->user()->role === 'admin', 403);

    Review::updateOrCreate(
        ['user_id' => auth()->id(), 'dish_id' => $validated['dish_id']],
        ['rating' => $validated['rating'], 'comment' => $validated['comment'] ?? null]
    );

    return redirect()->route('cardapios')->with('success', 'Avaliação enviada!');
});

Route::middleware('auth')->post('/cardapios/orders', function () {
    $validated = request()->validate([
        'dish_id' => ['required', 'exists:dishes,id'],
        'quantity' => ['required', 'integer', 'min:1', 'max:20'],
    ]);

    abort_if(auth()->user()->role === 'admin', 403);

    Order::create([
        'user_id' => auth()->id(),
        'dish_id' => $validated['dish_id'],
        'quantity' => $validated['quantity'],
    ]);

    return redirect()->route('cardapios')->with('success', 'Pedido realizado!');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');
