<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/{fname}/{lname}', function($firstName, $lastName) {
//     $fullName = $firstName ." ".$lastName;
//     echo $fullName;
// });

Route::get("/posts", [PostController::class, "index"]);

Route::get('customers', [CustomerController::class, "index"]);
Route::get('customer/{id}', [CustomerController::class, "getCustomer"]);