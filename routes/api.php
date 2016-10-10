<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

//API version 1
Route::group(array('prefix' => 'v1'), function(){

    //search words bu unicode string match
    Route::get('words/search/unicode/{tibetan}', 'WordsController@searchUnicode');

    //search words bu wylie string match
    Route::get('words/search/wylie/{wylie}', 'WordsController@searchWylie');

    Route::resource('words', 'WordsController');
    //translations for the words
    Route::resource('words.translations', 'WordTranslationsController');

    //search term in the specified dictionary
    Route::get('dictionaries/{dictionary}/search/{term}', 'DictionaryWordsController@search');

    Route::resource('dictionaries', 'DictionariesController');
    Route::resource('dictionaries.words', 'DictionaryWordsController');

    Route::resource('dictionaries.translations', 'DictionaryTranslationsController');

    Route::resource('translations', 'TranslationsController');


    Route::post('utils/thl/search', 'UtilsController@searchThl');
    Route::get('utils/converter/wylie2uni/{wylie}','UtilsController@wylie2uni');
    Route::get('utils/converter/uni2wylie/{unicode}','UtilsController@uni2wylie');

});



