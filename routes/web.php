<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of the routes that are handled
| by your application. Just tell Laravel the URIs it should respond
| to using a Closure or controller method. Build something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () { return view('home'); });

Route::group(['middleware' => ['auth', 'admin']], function () {
    Route::get('management', 'AdminController@home');
    Route::get('management/member/list', 'UserController@all');
    Route::get('management/member/applications', 'UserController@applications');
    Route::get('management/member/show/{id}', 'UserController@show');
    Route::get('management/member/confirm/{id}', 'UserController@confirm');
    Route::get('management/member/reject/{id}', 'UserController@reject');
    Route::get('management/member/delete/{id}', 'UserController@delete');
});


Route::group(['middleware' => ['auth', 'member']], function () {
});

Auth::routes();
