<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::post('/locale', function (Request $request) {
    $request->validate(['locale' => 'required|in:ar,en']);

    session(['locale' => $request->locale]);

    if ($request->user()) {
        $request->user()->update(['preferred_locale' => $request->locale]);
    }

    return back();
})->name('locale.switch');

Route::post('/theme-preference', function (Request $request) {
    $request->validate(['theme' => 'required|in:light,dark']);

    session(['theme' => $request->theme]);

    if ($request->user()) {
        $request->user()->update(['preferred_theme' => $request->theme]);
    }

    return response()->noContent();
})->name('theme.update');

require __DIR__.'/auth.php';
require __DIR__.'/super_admin.php';
require __DIR__.'/company.php';
