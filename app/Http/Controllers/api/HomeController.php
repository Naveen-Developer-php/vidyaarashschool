<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentDetails;
use App\Models\Banner;
use App\Models\HomeVideo;
use App\Models\PaymentDetails;
use App\Models\Gallery;
use App\Models\Event;
use App\Models\News;
use App\Models\WhyVidhyaarsh;
use App\Models\HomeWork;
use App\Models\Circular;
use App\Models\TimeTable;
use App\Models\ExamPlan;
use App\Models\StudentClass;
use App\Models\Fees;
use App\Models\Attendance;
use App\Models\Holiday;
use Carbon\Carbon;
use App\Models\Notification;
use App\Models\GalleryAcedamicYear;



class HomeController extends Controller
{
    
    // public function delete_student(Request $request)
    // {
    //     $request->validate([
    //         "user_id" => "required"
    //         ]);
    //       // Retrieve the Product record by ID
    //      $product = StudentDetails::where('user_id',$request->user_id)->first();
         
    //     $payment = PaymentDetails::where('student_id',$product->id)->delete();
 
    //      // Get the image file paths
    //      $mainImagePath = $product->photo;
    //      $zipFilePath = $product->bith_certi;
 
    //      // Delete the main image file from storage
    //      if ($mainImagePath && Storage::disk('public')->exists(str_replace('storage/app/public/', '', $mainImagePath))) {
    //          Storage::disk('public')->delete(str_replace('storage/app/public/', '', $mainImagePath));
    //      }
 
    //      // Delete the zip file from storage
    //      if ($zipFilePath && Storage::disk('public')->exists(str_replace('storage/app/public/', '', $zipFilePath))) {
    //          Storage::disk('public')->delete(str_replace('storage/app/public/', '', $zipFilePath));
    //      }
 
    //      // Delete the product record from the database
    //      $product->delete();
    //       return response()->json([
    //             'status' => 200,
    //             'data' => [],
    //             'message' => 'Student deleted succesfully!',
    //         ], 200);
    // }
    
    public function dashboard(Request $request)
    {
        $user = StudentDetails::where('user_id',$request->user_id)->where('delete_status','false')->first(['id', 'user_id', 'register_number', 'name','standard','photo']);
        if($user){
            $banner = Banner::orderByDesc('created_at')->get();
            $home_video = HomeVideo::find(1);
            // $attendance = "null";
            $class_name = StudentClass::where('id',$user->standard)->first();
            $year = GalleryAcedamicYear::find(1);
            $due_amount =  PaymentDetails::where('student_id',$user->id)->where('class',$user->standard)->orderByRaw("STR_TO_DATE(payment_date, '%d-%m-%Y') DESC")->first();
            if($due_amount){
                $amount = $due_amount->balance_fees_amount;
            }else{
                $amount = "";
            }
            
            //attendance records percentage
           // Extracting years from the academic year format "2024-25"
            list($startYear, $endYear) = explode('-', $year->gallery_acedamic_year);
            $endYear = '20' . $endYear; // Convert '25' to '2025' if stored as two digits
            
            $presentRecords = Attendance::where('class', $user->standard)
                ->where('student_id', $user->id)
                ->where('class', $user->standard)
                ->where(function ($query) use ($startYear, $endYear) {
                    $query->whereYear('attendance_date', $startYear)
                          ->orWhereYear('attendance_date', $endYear);
                })
                ->where('status', "true") // Assuming attendance is stored as a boolean
                ->pluck('attendance_date') // Get only the 'attendance_date' column
                ->toArray();
                
             $absentRecords = Attendance::where('class', $user->standard)
                ->where('student_id', $user->id)
                ->where('class', $user->standard)
                ->where(function ($query) use ($startYear, $endYear) {
                    $query->whereYear('attendance_date', $startYear)
                          ->orWhereYear('attendance_date', $endYear);
                })
                ->where('status', "false") // Assuming attendance is stored as a boolean
                ->pluck('attendance_date') // Get only the 'attendance_date' column
                ->toArray();    
                
             $presentcount = Attendance::where('class', $user->standard)
                ->where('student_id', $user->id)
                ->where('class', $user->standard)
                ->where(function ($query) use ($startYear, $endYear) {
                    $query->whereYear('attendance_date', $startYear)
                          ->orWhereYear('attendance_date', $endYear);
                })
                ->where('status', "true") // Assuming attendance is stored as a boolean
                ->pluck('attendance_date') // Get only the 'attendance_date' column
                ->count();
                
             $absentcount = Attendance::where('class', $user->standard)
                ->where('student_id', $user->id)
                ->where('class', $user->standard)
                ->where(function ($query) use ($startYear, $endYear) {
                    $query->whereYear('attendance_date', $startYear)
                          ->orWhereYear('attendance_date', $endYear);
                })
                ->where('status', "false") // Assuming attendance is stored as a boolean
                ->pluck('attendance_date') // Get only the 'attendance_date' column
                ->count();        
          
            $working_days = $presentcount + $absentcount;
           
         if ($working_days > 0) {
    $attendance = sprintf("%.2f", ($presentcount / $working_days) * 100);
} else {
    $attendance = "0"; // Or any default value you prefer
}
             
            return response()->json([
                'status' => 200,
                'data' => [
                    "class_name" => $class_name->classes,
                    "banner" => $banner,
                    "home_video" => $home_video,
                    "user" => $user,
                    "year" => $year->gallery_acedamic_year,
                    "attendance" => $attendance,
                    "due_amount" => $amount,
                ],
                'message' => 'Welcome To Dashboard!',
            ], 200);

        }else{
            $banner = Banner::orderByDesc('created_at')->get();
            $home_video = HomeVideo::find(1);
            return response()->json([
                'status' => 200,
                'data' => [
                    "banner" => $banner,
                    "home_video" => $home_video,
                ],
                'message' => 'Welcome To Dashboard!',
            ], 200);
        }
    }

    public function why_choose_vidhyaarash()
    {
        $data = WhyVidhyaarsh::find(1);
        return response()->json([
            'status' => 200,
            'data' => $data,
            'message' => 'Vidhyaarash Feed Listed Succesfully!',
        ], 200);
    }

    public function gallery()
    {
        $data = Gallery::where('gallery_status','true')->orderByDesc('created_at')->get();
        $year = GalleryAcedamicYear::find(1);
        return response()->json([
            'status' => 200,
            'data' => $data,
            'year' => $year->gallery_acedamic_year,
            'message' => 'Gallery Listed Succesfully!',
        ], 200);
    }

    public function separate_gallery_photos(Request $request)
    {
        $request->validate([
            "gallery_id" => "required",
        ]);

        $gallery = Gallery::where('id',$request->gallery_id)->first();
        if($gallery){
            $images = json_decode($gallery->multiple_image);
            return response()->json([
                'status' => 200,
                'data' => $images,
                'message' => 'Gallery Photo Listed Succesfully!',
            ], 200);
        }else{
            return response()->json([
                'status' => 200,
                'data' => [],
                'message' => 'No Gallery Found!.',
            ], 200);
        }
    }

    public function news(Request $request)
    {
        $request->validate([
            "user_id" => "required",
        ]);
        $user = StudentDetails::where('user_id',$request->user_id)->where('delete_status','false')->first(['id', 'user_id', 'register_number', 'name','standard','photo']);
        if($user){
            $class_name = StudentClass::where('id',$user->standard)->first();
            $year = GalleryAcedamicYear::find(1);
            $data = News::where('news_status','true')->orderByDesc('created_at')->get();
            return response()->json([
                'status' => 200,
                'data' => [
                    "class_name" => $class_name->classes,
                    "user" => $user,
                    "year" => $year->gallery_acedamic_year,
                    "home_work" => $data
                ],
                'message' => 'Homework Listed Succesfully!',
            ], 200);
        }else{
            return response()->json([
                'status' => 404,
                'data' => [],
                'message' => 'Data Not FOund',
            ], 200);
        }
    }

    public function separate_news(Request $request)
    {
        $request->validate([
            "news_id" => "required",
        ]);

        $news = News::where('id',$request->news_id)->first();
        if($news){
            return response()->json([
                'status' => 200,
                'data' => $news,
                'message' => 'News Listed Succesfully!',
            ], 200);
        }else{
            return response()->json([
                'status' => 200,
                'data' => [],
                'message' => 'No News Found!.',
            ], 200);
        }
    }

    public function events()
    {
        $data = Event::where('show_status','true')->orderByDesc('created_at')->get();
        return response()->json([
            'status' => 200,
            'data' => $data,
            'message' => 'News Listed Succesfully!',
        ], 200);
    }

    public function separate_event_list(Request $request)
    {
        $request->validate([
            "event_id" => "required",
        ]);

        $event = Event::where('id',$request->event_id)->first();
        if($event){
            $event->image = json_decode($event->image);
            return response()->json([
                'status' => 200,
                'data' => $event,
                'message' => 'Event Listed Succesfully!',
            ], 200);
        }else{
            return response()->json([
                'status' => 200,
                'data' => [],
                'message' => 'No Event Found!.',
            ], 200);
        }
    }

    public function home_work(Request $request)
    {
        $request->validate([
            "user_id" => "required",
        ]);
        $user = StudentDetails::where('user_id',$request->user_id)->where('delete_status','false')->first(['id', 'user_id', 'register_number', 'name','standard','photo']);
        if($user){
            $class_name = StudentClass::where('id',$user->standard)->first();
            $year = GalleryAcedamicYear::find(1);
            $data = HomeWork::where('class',$user->standard)->orderByDesc('created_at')->get();
            return response()->json([
                'status' => 200,
                'data' => [
                    "class_name" => $class_name->classes,
                    "user" => $user,
                    "year" => $year->gallery_acedamic_year,
                    "home_work" => $data
                ],
                'message' => 'Homework Listed Succesfully!',
            ], 200);
        }else{
            return response()->json([
                'status' => 404,
                'data' => [],
                'message' => 'Data Not FOund',
            ], 200);
        }
       
    }

    public function circular(Request $request)
    {
        $request->validate([
            "user_id" => "required"
        ]);
        $user = StudentDetails::where('user_id',$request->user_id)->where('delete_status','false')->first(['id', 'user_id', 'register_number', 'name','standard','photo']);
        if($user){
            $class_name = StudentClass::where('id',$user->standard)->first();
            $data = Circular::orderByDesc('created_at')->get();
            $year = GalleryAcedamicYear::find(1);
            return response()->json([
                'status' => 200,
                'data' => [
                    "class_name" => $class_name->classes,
                    "user" => $user,
                    "year" => $year->gallery_acedamic_year,
                    "circular" => $data
                ],
                'message' => 'Circular Listed Succesfully!',
            ], 200);
        }else{
            return response()->json([
                'status' => 404,
                'data' => [],
                'message' => 'Data Not FOund',
            ], 200);
        }
        
    }

    public function separate_circular_list(Request $request)
    {
        $request->validate([
            "circular_id" => "required",
        ]);

        $circular = Circular::where('id',$request->circular_id)->first();
        if($circular){
            return response()->json([
                'status' => 200,
                'data' => $circular,
                'message' => 'Circular Listed Succesfully!',
            ], 200);
        }else{
            return response()->json([
                'status' => 200,
                'data' => [],
                'message' => 'No Circular Found!.',
            ], 200);
        }
    }

    public function exam_plans(Request $request)
    {
        $request->validate([
            "user_id" => "required"
        ]);
        $user = StudentDetails::where('user_id',$request->user_id)->where('delete_status','false')->where('delete_status','false')->first(['id', 'user_id', 'register_number', 'name','standard','photo']);
        if($user){
            $class_name = StudentClass::where('id',$user->standard)->first();
            $data = ExamPlan::where('class',$user->standard)->orderByDesc('created_at')->get();
            $year = GalleryAcedamicYear::find(1);
            return response()->json([
                'status' => 200,
                'data' => [
                    "class_name" => $class_name->classes ?? "",
                    "user" => $user,
                    "year" => $year->gallery_acedamic_year,
                    "circular" => $data
                ],
                'message' => 'Exam Listed Succesfully!',
            ], 200);
        }else{
            return response()->json([
                'status' => 404,
                'data' => [],
                'message' => 'Data Not FOund',
            ], 200);
        }
       
    }

    public function time_tables(Request $request)
    {
        $request->validate([
            "user_id" => "required"
        ]);
        $user = StudentDetails::where('user_id',$request->user_id)->where('delete_status','false')->first(['id', 'user_id', 'register_number', 'name','standard','photo']);
        if($user){
            $class_name = StudentClass::where('id',$user->standard)->first();
            $data = TimeTable::where('class',$user->standard)->orderByDesc('created_at')->get();
            $year = GalleryAcedamicYear::find(1);
            return response()->json([
                'status' => 200,
                'data' => [
                    "class_name" => $class_name->classes ?? "",
                    "user" => $user,
                    "year" => $year->gallery_acedamic_year,
                    "timetable" => $data
                ],
                'message' => 'Timetable Listed Succesfully!',
            ], 200);
        }else{
            return response()->json([
                'status' => 404,
                'data' => [],
                'message' => 'Data Not FOund',
            ], 200);
        }
       
    }

    public function fees_dues_and_details(Request $request)
    {
        $request->validate([
            "user_id" => "required"
        ]);
        $user = StudentDetails::where('user_id',$request->user_id)->where('delete_status','false')->first(['id', 'user_id', 'register_number', 'name','standard','photo']);
        if($user){
            $class_name = StudentClass::where('id',$user->standard)->first();
            $data = PaymentDetails::where('class',$user->standard)->where('student_id',$user->id)->orderByDesc('created_at')->get();
            $total_paid_amont = 0;
            foreach($data as $value){
                $total_paid_amont += $value->paid_fees_amount;
            }
            $balance_due_amount =  PaymentDetails::where('student_id',$user->id)->where('class',$user->standard)->orderByRaw("STR_TO_DATE(payment_date, '%d-%m-%Y') DESC")->first();
            if($balance_due_amount){
                $amount = $balance_due_amount->balance_fees_amount;
            }else{
                $amount = 0;
            }
            $concession_fees = PaymentDetails::where('student_id', $user->id)
            ->where('class', $user->standard)
            ->where('concession_fees', '>', 0) // Check if convenience_fees > 0
            ->first();
            $year = GalleryAcedamicYear::find(1);

            if ($concession_fees) {
                $convenience_fees = $concession_fees->concession_fees; // Access the value
                // Do something with $convenience_fees
            } else {
               $convenience_fees = 0;
            }

            $fees = Fees::where('classes',$user->standard)->first();
            if($fees){
                $fess1 = $fees->yearly_fees;
            }else{
                $fess1 = 0;
            }
            
            $student_fees = $fess1 - $convenience_fees;
            return response()->json([
                'status' => 200,
                'data' => [
                    "class_name" => $class_name->classes ?? "",
                    "fees" => (int) $fess1,
                    "concession_fees" => (int) $convenience_fees,
                    "total_paid_amont" => $total_paid_amont,
                    "balance_due_amount" => (int) $amount,
                    "user" => $user,
                    "payment_details" => $data,
                    "student_fees" => $student_fees,
                    "year" => $year->gallery_acedamic_year,
                    "class_name"=> $class_name->classes
                ],
                'message' => 'Fees Details Listed Succesfully!',
            ], 200);
        }else{
            return response()->json([
                'status' => 404,
                'data' => [],
                'message' => 'Data Not FOund',
            ], 200);
        }
       
    }

    public function view_status_updated(Request $request)
    {
        $request->validate([
            "type" => "required",
            "id" => "required",
        ]);

        switch($request->type){
            case "circular":
                $data = Circular::where('id',$request->id)->first();
                if($data){
                    $data->view_status = "true";
                    $data->save();
                    return response()->json([
                        'status' => 200,
                        'data' => [],
                        'message' => 'Circular View Status Updated SucessFully',
                    ], 200);
                }else{
                    return response()->json([
                        'status' => 404,
                        'data' => [],
                        'message' => 'Data Not FOund',
                    ], 404);
                }
            case "news":    
                $data = News::where('id',$request->id)->first();
                if($data){
                    $data->view_status = "true";
                    $data->save();
                    return response()->json([
                        'status' => 200,
                        'data' => [],
                        'message' => 'News View Status Updated SucessFully',
                    ], 200);
                }else{
                    return response()->json([
                        'status' => 404,
                        'data' => [],
                        'message' => 'Data Not FOund',
                    ], 404);
                }
            case "notification":    
                $data = Notification::where('id',$request->id)->first();
                if($data->type == "Homework"){
                      // Decode existing JSON as an array, or initialize an empty array if null
                    $existingData = json_decode($data->view_status, true) ?? [];
                    
                    // Ensure it's always an array
                    if (!is_array($existingData)) {
                        $existingData = [];
                    }
                    
                    // Append the new user entry correctly
                    $existingData[] = [
                        'user_id' => $request->user_id,
                        'status'  => "true"
                    ];
                    
                    // Save the updated JSON data
                    $data->view_status = json_encode($existingData);
                    $data->save();
                    return response()->json([
                        'status' => 200,
                        'data' => [],
                        'message' => 'Home Work Notification View Status Updated SucessFully',
                    ], 200);
                }
                elseif($data->type == "Fees"){
                    //   // Decode existing JSON as an array, or initialize an empty array if null
                    // $existingData = json_decode($data->view_status, true) ?? [];
                    
                    // // Ensure it's always an array
                    // if (!is_array($existingData)) {
                    //     $existingData = [];
                    // }
                    
                    // // Append the new user entry correctly
                    // $existingData[] = [
                    //     'user_id' => $request->user_id,
                    //     'status'  => "true"
                    // ];
                    
                    // Save the updated JSON data
                    $data->view_status = "true";
                    $data->save();
                    return response()->json([
                        'status' => 200,
                        'data' => [],
                        'message' => 'Fees Notification View Status Updated SucessFully',
                    ], 200);
                }elseif($data->type == "Circular"){
                  // Decode existing JSON as an array, or initialize an empty array if null
                    $existingData = json_decode($data->view_status, true) ?? [];
                    
                    // Ensure it's always an array
                    if (!is_array($existingData)) {
                        $existingData = [];
                    }
                    
                    // Append the new user entry correctly
                    $existingData[] = [
                        'user_id' => $request->user_id,
                        'status'  => "true"
                    ];
                    
                    // Save the updated JSON data
                    $data->view_status = json_encode($existingData);
                    $data->save();
                    return response()->json([
                        'status' => 200,
                        'data' => [],
                        'message' => 'Circular Notification Status Updated SucessFully',
                    ], 200);
                }elseif($data->type == "Event"){
                     // Decode existing JSON as an array, or initialize an empty array if null
                    $existingData = json_decode($data->view_status, true) ?? [];
                    
                    // Ensure it's always an array
                    if (!is_array($existingData)) {
                        $existingData = [];
                    }
                    
                    // Append the new user entry correctly
                    $existingData[] = [
                        'user_id' => $request->user_id,
                        'status'  => "true"
                    ];
                    
                    // Save the updated JSON data
                    $data->view_status = json_encode($existingData);
                    $data->save();
                    return response()->json([
                        'status' => 200,
                        'data' => [],
                        'message' => 'Event Notification Status Updated SucessFully',
                    ], 200);
                }     
        }
    }

    public function get_attendance(Request $request)
    {
        $request->validate([
            "month" => "required",
            "year" => "required",
            "user_id" => "required",
        ]);

        $user = StudentDetails::where('user_id',$request->user_id)->where('delete_status','false')->first(['id', 'user_id', 'register_number', 'name','standard','photo']);
        if($user){
            $class_name = StudentClass::where('id',$user->standard)->first();
            $year = GalleryAcedamicYear::find(1);
          
            // Filter attendance records for the given month, year, and user
            $presentRecords = Attendance::where('class', $user->standard)
            ->where('student_id', $user->id)
            ->whereMonth('attendance_date', $request->month)
            ->whereYear('attendance_date', $request->year)
            ->where('status', "true") // Assuming attendance is stored as a boolean
            ->pluck('attendance_date') // Get only the 'date' column
            ->toArray();
            $presentcount = Attendance::where('class', $user->standard)
            ->where('student_id', $user->id)
            ->whereMonth('attendance_date', $request->month)
            ->whereYear('attendance_date', $request->year)
            ->where('status', "true") // Assuming attendance is stored as a boolean
            ->count();
            $absentRecords = Attendance::where('class', $user->standard)
            ->where('student_id', $user->id)
            ->whereMonth('attendance_date', $request->month)
            ->whereYear('attendance_date', $request->year)
            ->where('status', "false") // Assuming attendance is stored as a boolean
            ->pluck('attendance_date') // Get only the 'date' column
            ->toArray();
            $absentcount = Attendance::where('class', $user->standard)
            ->where('student_id', $user->id)
            ->whereMonth('attendance_date', $request->month)
            ->whereYear('attendance_date', $request->year)
            ->where('status', "false") // Assuming attendance is stored as a boolean
            ->count();
            $working_days = $presentcount + $absentcount;
            return response()->json([
                'status' => 200,
                'data' => [
                    'user' => $user,
                    'class_name' => $class_name->classes,
                    'present_dates' => $presentRecords,
                    'absent_dates' => $absentRecords,
                    "present_days" => $presentcount,
                    "absent_days" => $absentcount,
                    "year" => $year->gallery_acedamic_year,
                    "working_days" => $working_days,
                ],
                'message' => 'Attendance data retrieved successfully.',
            ], 200);
           
        }else{
            return response()->json([
                'status' => 404,
                'data' => [],
                'message' => 'Data Not FOund',
            ], 404);
        }
    }

    public function get_holidays(Request $request)
    {
        $request->validate([
            "month" => "required",
            "year" => "required",
            "user_id" => "required",
        ]);

        $user = StudentDetails::where('user_id',$request->user_id)->where('delete_status','false')->first(['id', 'user_id', 'register_number', 'name','standard','photo']);
        if($user){
            $class_name = StudentClass::where('id',$user->standard)->first();
            $year = GalleryAcedamicYear::find(1);
          
            // Filter attendance records for the given month, year, and user
            $holiday_date = Holiday::
             whereMonth('date', $request->month)
            ->whereYear('date', $request->year)
            ->pluck('date') // Get only the 'date' column
            ->toArray();
            $datas = Holiday::whereMonth('date', $request->month)
            ->whereYear('date', $request->year)
            ->get()
            ->map(function ($holiday) {
                $date = Carbon::parse($holiday->date);
                return [
                    'date' => $date->format('d'),       // Full date (e.g., 2024-12-12)
                    'day' => $date->format('l'),           // Day name (e.g., Monday)
                    'month' => $date->format('F'),         // Full month name (e.g., December)
                    'holiday_title' => $holiday->title,    // Title of the holiday
                ];
            });
            return response()->json([
                'status' => 200,
                'data' => [
                    'user' => $user,
                    'class_name' => $class_name->classes,
                    'holiday_date' => $holiday_date,
                    'datas' => $datas,
                    "year" => $year->gallery_acedamic_year,
                ],
                'message' => 'Holiday data retrieved successfully.',
            ], 200);
           
        }else{
            return response()->json([
                'status' => 404,
                'data' => [],
                'message' => 'Data Not FOund',
            ], 404);
        }
    }




}
