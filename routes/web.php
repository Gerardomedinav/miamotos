<?php

use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Cache::remember(
        'catalog:categories',
        3600,
        fn () => Category::active()->get(['id', 'name', 'slug', 'icon', 'description'])->toArray()
    );

    return view('home', compact('categories'));
})->name('home');
