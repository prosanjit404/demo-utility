<?php

use Illuminate\Support\Facades\Route;
use Kafi\DemoUtility\DemoUtility;

Route::get('/demo-utility', function () {
    $utility = new DemoUtility();

    return view('demo-utility::hello', [
        'message' => $utility->hello('Kafi'),
        'slug' => $utility->slugify('Hello Laravel Package'),
    ]);
});