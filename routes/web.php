<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentPostController;

Route::redirect('/','/index');


Route::get('/index',[StudentPostController::class,"show"]);

Route::get("/home",[StudentPostController::class,'show']);
