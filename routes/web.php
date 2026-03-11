<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AuthenticateController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\AdmissionController;
use App\Http\Controllers\admin\SubjectController;
use App\Http\Controllers\admin\ClassController;
use App\Http\Controllers\admin\FeesController;
use App\Http\Controllers\admin\ExamPlanController;
use App\Http\Controllers\admin\GalleryController;
use App\Http\Controllers\admin\FrontendSettingController;
use App\Http\Controllers\admin\NewsController;
use App\Http\Controllers\admin\CircularController;
use App\Http\Controllers\admin\EventController;
use App\Http\Controllers\admin\HomeWorkController;
use App\Http\Controllers\admin\TimeTableController;
use App\Http\Controllers\admin\ExamPlanerController;
use App\Http\Controllers\admin\StudentController;
use App\Http\Controllers\admin\AttendanceController;
use App\Http\Controllers\admin\HolidayController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::controller(AuthenticateController::class)->group(function (){
    Route::get('/admin','admin_page')->name('admin');
    Route::post('/register','store')->name('store');
    Route::get('/forgot_password','forgot_password')->name('forgot_password');
    Route::post('/login','login')->name('login');
});

Route::middleware(['redirect.to.admin'])->group(function () {
    Route::controller(AuthenticateController::class)->group(function (){
        Route::get('/logout_admin','logout_admin')->name('logout_admin');
        Route::get('/change_password','change_password')->name('change_password');
        Route::post('/update_password','update_password')->name('update_password');
    });
    Route::controller(DashboardController::class)->group(function (){
        Route::get('/dashboard','dashboard')->name('dashboard');
        Route::get('/why_vidhyaarsh','why_vidhyaarsh')->name('why_vidhyaarsh');
        Route::put('/update_feed_vidhyaarsh/{id}','update_feed_vidhyaarsh')->name('update_feed_vidhyaarsh');
        Route::get('/clear_all_notification','clear_all_notification')->name('clear_all_notification');
        
    });

    Route::controller(CircularController::class)->group(function (){
        Route::get('/add_circular','add_circular')->name('add_circular');
        Route::post('/create_circular','create_circular')->name('create_circular');
        Route::get('/edit_circular/{id}','edit_circular')->name('edit_circular');
        Route::post('update_circular/{id}','update_circular')->name('update_circular');
        Route::get('/list_circular','list_circular')->name('list_circular');
        Route::get('/delete_circular/{id}','delete_circular')->name('delete_circular');
    });

    Route::controller(AdmissionController::class)->group(function (){
        Route::get('/admission_list','admission_list')->name('admission_list');
        Route::get('/admission_view/{id}','admission_view')->name('admission_view');
        Route::post('/update_status/{id}','update_status')->name('update_status');
        Route::get('/admission_delete/{id}','admission_delete')->name('admission_delete');
    });
    Route::controller(SubjectController::class)->group(function (){
        Route::get('/subject_list','subject_list')->name('subject_list');
        Route::get('/add_subject','add_subject')->name('add_subject');
        Route::get('/delete_subject/{id}','delete_subject')->name('delete_subject');
        Route::post('/save_subject','save_subject')->name('save_subject');
    });
    Route::controller(ClassController::class)->group(function (){
        Route::get('/class_list','class_list')->name('class_list');
        Route::get('/add_class','add_class')->name('add_class');
        Route::get('/delete_class/{id}','delete_class')->name('delete_class');
        Route::post('/save_class','save_class')->name('save_class');
    });
    Route::controller(FeesController::class)->group(function (){
        Route::get('/fees_list','fees_list')->name('fees_list');
        Route::get('/add_fees','add_fees')->name('add_fees');
        Route::get('/delete_fees/{id}','delete_fees')->name('delete_fees');
        Route::post('/save_fees','save_fees')->name('save_fees');

        Route::get('/fees_details','fees_details')->name('fees_details');
        Route::get('/search_student','search_student')->name('search_student');
        Route::post('/add_student_payment','add_student_payment')->name('add_student_payment');
        Route::get('/student_fees_paid_details','student_fees_paid_details')->name('student_fees_paid_details');
        Route::get('/search_fess_details','search_fess_details')->name('search_fess_details');
        Route::get('/student_details/{id}','student_details')->name('student_details');
        Route::get('/clear_all_payments/{id}','clear_all_payments')->name('clear_all_payments');
        
        Route::get('/filter_attendances_date/{id}','filter_attendances_date')->name('filter_attendances_date');
        
    });
    Route::controller(ExamPlanController::class)->group(function (){
        Route::get('/exam_plan_list','exam_plan_list')->name('exam_plan_list');
        Route::get('/add_exam_plan','add_exam_plan')->name('add_exam_plan');
        Route::get('/delete_exam_plan/{id}','delete_exam_plan')->name('delete_exam_plan');
        Route::post('/save_exam_plan','save_exam_plan')->name('save_exam_plan');
    });
    Route::controller(GalleryController::class)->group(function (){
        Route::get('/gallery_academic_list','gallery_academic_list')->name('gallery_academic_list');
        Route::get('/edit_gallery_academic/{id}','edit_gallery_academic')->name('edit_gallery_academic');
        Route::post('/update_gallery_academic/{id}','update_gallery_academic')->name('update_gallery_academic');

        Route::get('/gallery_list','gallery_list')->name('gallery_list');
        Route::get('/gallery_edit/{id}','gallery_edit')->name('gallery_edit');
        Route::get('/gallery_delete/{id}','gallery_delete')->name('gallery_delete');
        Route::post('/gallery_save','gallery_save')->name('gallery_save');
        Route::get('/gallery_add','gallery_add')->name('gallery_add');
        Route::post('/gallery_update/{id}','gallery_update')->name('gallery_update');
        Route::post('/gallery/remove-image','removeImage')->name('gallery.removeImage');
        Route::patch('/updateGalleryStatus/{id}','updateGalleryStatus')->name('updateGalleryStatus');
    });
    Route::controller(EventController::class)->group(function (){
        Route::get('/event_list','event_list')->name('event_list');
        Route::get('/event_edit/{id}','event_edit')->name('event_edit');
        Route::get('/event_delete/{id}','event_delete')->name('event_delete');
        Route::post('/create_event','create_event')->name('create_event');
        Route::get('/event_add','event_add')->name('event_add');
        Route::post('/update_event/{id}','update_event')->name('update_event');
        Route::post('/event/remove-image','removeeventImage')->name('event.removeImage');
        Route::patch('/updateEventStatus/{id}','updateEventStatus')->name('updateEventStatus');
    });
    Route::controller(FrontendSettingController::class)->group(function (){
        Route::get('/banner_list','banner_list')->name('banner_list');
        Route::get('/banner_add','banner_add')->name('banner_add');
        Route::get('/banner_delete/{id}','banner_delete')->name('banner_delete');
        Route::post('/save_banner','save_banner')->name('save_banner');
        Route::get('/video_edit/{id}','video_edit')->name('video_edit');
        Route::post('/update_video/{id}','update_video')->name('update_video');
    });
    Route::controller(NewsController::class)->group(function (){
        Route::get('/news_list','news_list')->name('news_list');
        Route::get('/news_add','news_add')->name('news_add');
        Route::get('/news_delete/{id}','news_delete')->name('news_delete');
        Route::post('/save_news','save_news')->name('save_news');
        Route::patch('/updateNewsStatus/{id}','updateNewsStatus')->name('updateNewsStatus');
        Route::get('/news_edit/{id}','news_edit')->name('news_edit');
        Route::post('/update_news/{id}','update_news')->name('update_news');
    });
    Route::controller(HomeWorkController::class)->group(function (){
        Route::get('/home_work_list','home_work_list')->name('home_work_list');
        Route::get('/home_work_edit/{id}','home_work_edit')->name('home_work_edit');
        Route::get('/home_work_delete/{id}','home_work_delete')->name('home_work_delete');
        Route::post('/create_home_work','create_home_work')->name('create_home_work');
        Route::get('/home_work_add','home_work_add')->name('home_work_add');
        Route::get('/home-work','listHomework')->name('home_work');
        Route::post('/update_home_work/{id}','update_home_work')->name('update_home_work');
    });
    Route::controller(TimeTableController::class)->group(function (){
        Route::get('/time_table_list','time_table_list')->name('time_table_list');
        Route::get('/time_table_edit/{id}','time_table_edit')->name('time_table_edit');
        Route::get('/time_table_delete/{id}','time_table_delete')->name('time_table_delete');
        Route::post('/create_time_table','create_time_table')->name('create_time_table');
        Route::get('/time_table_add','time_table_add')->name('time_table_add');
        Route::get('/time_table_view/{class}','time_table_view')->name('time_table_view');
        Route::get('/time-table','listTimeTable')->name('time_table');
        Route::post('/update_time_table/{id}','update_time_table')->name('update_time_table');
    });
    Route::controller(ExamPlanerController::class)->group(function (){
        Route::get('/exam_planer_list','exam_planer_list')->name('exam_planer_list');
        Route::get('/exam_planer_edit/{id}','exam_planer_edit')->name('exam_planer_edit');
        Route::get('/exam_planer_delete/{id}','exam_planer_delete')->name('exam_planer_delete');
        Route::post('/create_exam_planer','create_exam_planer')->name('create_exam_planer');
        Route::get('/exam_planer_add','exam_planer_add')->name('exam_planer_add');
        Route::get('/exam-planer','listExamPlanerTable')->name('exam_planer');
        Route::post('/update_exam_planer/{id}','update_exam_planer')->name('update_exam_planer');
        Route::get('/get_exam_date/{classId}','get_exam_date')->name('get_exam_date');
        Route::get('/exam_planer_view/{id}','exam_planer_view')->name('exam_planer_view');
    });
    Route::controller(StudentController::class)->group(function (){
        Route::get('/preview_class','preview_class')->name('preview_class');
        Route::get('/student_add','student_add')->name('student_add');
        Route::get('/student_list/{id}','student_list')->name('student_list');
        Route::get('/old_student_list','old_student_list')->name('old_student_list');
        
        Route::get('/filter_class','filter_class')->name('filter_class');
        Route::post('/updateloginStatus','updateloginStatus')->name('updateloginStatus');
        Route::get('/student_delete/{id}','student_delete')->name('student_delete');
        Route::get('/student_delete_temporarily/{id}','student_delete_temporarily')->name('student_delete_temporarily');
        Route::get('/student_view/{id}','student_view')->name('student_view');
        Route::get('/student_edit/{id}','student_edit')->name('student_edit');
        Route::post('/update_student/{id}','update_student')->name('update_student');
        Route::post('/create_student','create_student')->name('create_student');
        
        Route::patch('/promote_student_class','promote_student_class')->name('promote_student_class');
        
    });
    Route::controller(AttendanceController::class)->group(function (){
        Route::get('/preview_attendance','preview_attendance')->name('preview_attendance');
        Route::get('/add_attendance/{id}','add_attendance')->name('add_attendance');
        Route::get('/filter_student','filter_student')->name('filter_student');
        Route::post('/save_attendance','save_attendance')->name('save_attendance');
        Route::get('/student_attendance_details','student_attendance_details')->name('student_attendance_details');
        Route::get('/search_attendance_details','search_attendance_details')->name('search_attendance_details');
        Route::get('/delete_attendance/{id}','delete_attendance')->name('delete_attendance');
        Route::get('/clear_all_attendances/{request_class}','clear_all_attendances')->name('clear_all_attendances');
        
         Route::patch('/updateattendancestatus/{id}','updateattendancestatus')->name('updateattendancestatus');
    });
    Route::controller(HolidayController::class)->group(function (){
        Route::get('/holiday','holiday')->name('holiday');
        Route::post('/add_holiday','add_holiday')->name('add_holiday');
        Route::get('/view_holiday','view_holiday')->name('view_holiday');
        Route::post('/update_holiday','update_holiday')->name('update_holiday');
        Route::get('/delete-holiday/{id}','destroy')->name('delete-holiday');

    });
   
});

// Redirect to /admin for any unauthorized access
Route::fallback(function () {
    return redirect('/admin');
});
Route::get('clearcache', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    return "All Cache Cleared!";
});
