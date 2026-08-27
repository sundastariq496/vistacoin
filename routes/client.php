<?php
use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'System\Client',], function () {

    
    Route::get('/home', 'HomeController@home')->name('home');
    Route::get('/profile', 'ProfileController@index')->name('profile.index');
	Route::get('/profile/edit', 'ProfileController@edit')->name('profile.edit');
    Route::put('/profile/update', 'ProfileController@update')->name('profile.update');
	Route::post('profile/image/upload', 'ProfileController@uploadProfileImage');
    Route::put('profile/id_card', 'ProfileController@storeIDCard')->name('id_card.store');
    // Route::get('/profile', 'HomeController@profile')->name('profile.index'); 
    // Route::get('/profile', 'HomeController@profile')->name('profile.edit'); 
    
    });

?>