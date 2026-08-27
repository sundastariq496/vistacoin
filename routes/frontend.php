<?php
use Illuminate\Support\Facades\Route;

Route::group(['namespace' => 'System\Front',], function () {

  Route::get('/', 'FrontendController@index')->name('front.home');
  Route::post('/subscribers', 'FrontendController@subscriberStore')->name('subscriber.store');
  Route::post('/contact', 'FrontendController@contactStore')->name('contact.store');  
 



  });

?>