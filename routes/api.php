<?php

use Illuminate\Support\Facades\Route;
use Plugins\JobBoard\Http\Controllers\JobController;

Route::get('api/jobs', [JobController::class, 'apiIndex']);
