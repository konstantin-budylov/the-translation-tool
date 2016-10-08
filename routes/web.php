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

Route::group(['prefix'=>'/'], function(){
    Route::get('', 'MainController@index');
    Route::get('dictionaries', 'MainController@dictionaries');
    Route::get('words', 'MainController@words');
    Route::get('translations', 'MainController@translations');
    Route::get('editor', 'MainController@editor');
});