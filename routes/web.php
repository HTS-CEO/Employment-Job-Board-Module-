<?php

use Illuminate\Support\Facades\Route;
use Botble\JobBoard\Http\Controllers\JobController;
use Botble\JobBoard\Http\Controllers\ApplicationController;
use Botble\Base\Facades\AdminHelper;

// Wrap your job routes inside AdminHelper
Route::group(['namespace' => 'Botble\JobBoard\Http\Controllers'], function (): void {

AdminHelper::registerRoutes(function (): void {


            Route::group(['prefix' => 'jobs', 'as' => 'job.'], function (): void {
                Route::resource('', 'JobController')->parameters(['' => 'job']);
            });


        Route::group(['prefix' => 'applications', 'as' => 'application.'], function () {
            Route::resource('', 'ApplicationController')->parameters(['' => 'application']);
            Route::get('{id}/print', 'ApplicationController@print')->name('print');
        });
    });
});

// Public routes
Route::group(['namespace' => 'Botble\JobBoard\Http\Controllers'], function () {
    Route::get('/jobs', 'JobController@listings')->name('jobs.listings');
    Route::get('/jobs/{id}', 'JobController@show')->name('jobs.show');
    Route::get('/jobs/{id}/apply', 'ApplicationController@apply')->name('applications.apply');
    Route::post('/jobs/{id}/apply', 'ApplicationController@storePublic')->name('applications.store');
});