<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\AdmissionController;
use App\Http\Controllers\api\HomeController;
use App\Http\Controllers\api\NotificationController;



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

Route::controller(AdmissionController::class)->group(function (){
    Route::post('/admission_add','admission_add')->name('admission_add');
    Route::post('/student_login','student_login')->name('student_login');
    Route::delete('/student_remove','student_remove')->name('student_remove');
});

Route::controller(HomeController::class)->group(function (){
    Route::get('/dashboard','dashboard')->name('dashboard');

    Route::get('/gallery','gallery')->name('gallery');
    Route::get('/separate_gallery_photos','separate_gallery_photos')->name('separate_gallery_photos');

    Route::get('/why_choose_vidhyaarash','why_choose_vidhyaarash')->name('why_choose_vidhyaarash');

    Route::get('/home_work','home_work')->name('home_work');

    Route::get('/news','news')->name('news');
    Route::get('/separate_news','separate_news')->name('separate_news');
    
    Route::get('/events','events')->name('events');
    Route::get('/separate_event_list','separate_event_list')->name('separate_event_list');

    Route::get('/circular','circular')->name('circular');
    Route::get('/separate_circular_list','separate_circular_list')->name('separate_circular_list');
    
    Route::get('/exam_plans','exam_plans')->name('exam_plans');

    Route::get('/time_tables','time_tables')->name('time_tables');

    Route::get('/fees_dues_and_details','fees_dues_and_details')->name('fees_dues_and_details');

    Route::post('/view_status_updated','view_status_updated')->name('view_status_updated');

    Route::get('/get_attendance','get_attendance')->name('get_attendance');

    Route::get('/get_holidays','get_holidays')->name('get_holidays');
    
    //  Route::delete('/delete_student','delete_student')->name('delete_student');

    

});
Route::controller(NotificationController::class)->group(function (){
    Route::get('/notification_list','notification_list')->name('notification_list');
    Route::post('/user_change_password','user_change_password')->name('user_change_password');
    Route::get('/user_profile','user_profile')->name('user_profile');
});




