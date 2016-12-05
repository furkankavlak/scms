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

Route::get('/', 'HomeController@index');
Route::get('etkinlikler', 'HomeController@events');
Route::get('etkinlik/{id}', 'HomeController@event');
Route::get('galeriler', 'HomeController@galleries');
Route::get('galeri/{id}', 'HomeController@gallery');
Route::get('duyurular', 'HomeController@announcements');
Route::get('duyuru/{id}', 'HomeController@announcement');

Route::group(['middleware' => ['auth', 'admin']], function () {
    Route::get('management', 'AdminController@home');

    Route::get('management/member/list', 'UserController@all');
    Route::get('management/member/applications', 'UserController@applications');
    Route::get('management/member/show/{id}', 'UserController@show');
    Route::get('management/member/edit/{id}', 'UserController@edit');
    Route::post('management/member/edit/{id}', 'UserController@update');
    Route::get('management/member/confirm/{id}', 'UserController@confirm');
    Route::get('management/member/reject/{id}', 'UserController@reject');
    Route::get('management/member/delete/{id}', 'UserController@delete');

    Route::get('management/team/list', 'TeamController@all');
    Route::get('management/team/add', 'TeamController@add');
    Route::post('management/team/add', 'TeamController@store');
    Route::get('management/team/edit/{id}', 'TeamController@edit');
    Route::post('management/team/edit/{id}', 'TeamController@update');
    Route::get('management/team/delete/{id}', 'TeamController@delete');

    Route::get('management/department/list', 'DepartmentController@all');
    Route::get('management/department/add', 'DepartmentController@add');
    Route::post('management/department/add', 'DepartmentController@store');
    Route::get('management/department/edit/{id}', 'DepartmentController@edit');
    Route::post('management/department/edit/{id}', 'DepartmentController@update');
    Route::get('management/department/delete/{id}', 'DepartmentController@delete');

    Route::get('management/event/list', 'EventController@all');
    Route::get('management/event/show/{id}', 'EventController@show');
    Route::get('management/event/add', 'EventController@add');
    Route::post('management/event/add', 'EventController@store');
    Route::get('management/event/edit/{id}', 'EventController@edit');
    Route::post('management/event/edit/{id}', 'EventController@update');
    Route::get('management/event/delete/{id}', 'EventController@delete');
    Route::get('management/event/application/delete/{id}', 'EventController@deleteApplication');

    Route::get('management/gallery/list', 'GalleryController@all');
    Route::get('management/gallery/show/{id}', 'GalleryController@show');
    Route::get('management/gallery/add', 'GalleryController@add');
    Route::post('management/gallery/add', 'GalleryController@store');
    Route::get('management/gallery/edit/{id}', 'GalleryController@edit');
    Route::post('management/gallery/edit/{id}', 'GalleryController@update');
    Route::get('management/gallery/delete/{id}', 'GalleryController@delete');

    Route::post('management/gallery/photo/add/{id}', 'GalleryController@addPhoto');
    Route::get('management/gallery/photo/delete/{id}', 'GalleryController@deletePhoto');

    Route::get('management/announcement/list', 'AnnouncementController@all');
    Route::get('management/announcement/show/{id}', 'AnnouncementController@show');
    Route::get('management/announcement/add', 'AnnouncementController@add');
    Route::post('management/announcement/add', 'AnnouncementController@store');
    Route::get('management/announcement/edit/{id}', 'AnnouncementController@edit');
    Route::post('management/announcement/edit/{id}', 'AnnouncementController@update');
    Route::get('management/announcement/delete/{id}', 'AnnouncementController@delete');

    Route::get('management/meeting/list', 'MeetingController@all');
    Route::get('management/meeting/close/{id}', 'MeetingController@finishMeeting');
    Route::post('management/meeting/close/{id}', 'MeetingController@closeMeeting');
    Route::get('management/meeting/add', 'MeetingController@add');
    Route::post('management/meeting/add', 'MeetingController@store');
    Route::get('management/meeting/edit/{id}', 'MeetingController@edit');
    Route::post('management/meeting/edit/{id}', 'MeetingController@update');
    Route::get('management/meeting/delete/{id}', 'MeetingController@delete');

    Route::get('management/settings', 'SettingController@all');
    Route::get('management/setting/edit/{id}', 'SettingController@edit');
    Route::post('management/setting/edit/{id}', 'SettingController@update');

    Route::get('management/slide/list', 'SlideController@all');
    Route::get('management/slide/add', 'SlideController@add');
    Route::post('management/slide/add', 'SlideController@store');
    Route::get('management/slide/edit/{id}', 'SlideController@edit');
    Route::post('management/slide/edit/{id}', 'SlideController@update');
    Route::get('management/slide/delete/{id}', 'SlideController@delete');



});


Route::group(['middleware' => ['auth', 'member']], function () {
});

Auth::routes();
