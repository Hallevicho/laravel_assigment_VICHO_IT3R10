<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::get('/status', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API is working'
    ], 200);
});
