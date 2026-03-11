<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TimeTable;
use Illuminate\Support\Facades\Auth;
use App\Models\StudentClass;
use App\Models\Subject;


class TimeTableController extends Controller
{
    public function time_table_list()
    {
        $user = Auth::user();
        $time_table = TimeTable::orderByDesc('created_at')->get();
        return view ('admin.time_table.list',compact('user','time_table'));
    }

    public function time_table_view($class)
    {
        $user = Auth::user();
        // $classes = StudentClass::all();
         $classes = StudentClass::orderby('classes','asc')->get();
        $class_name = StudentClass::find($class)->classes;
        $time_table = TimeTable::where('class',$class)->orderBy('day')->get();
        return view ('admin.time_table.view',compact('user','time_table','classes','class_name'));
    }

    public function time_table_add()
    {
        $user = Auth::user();
        $class = StudentClass::orderby('classes','asc')->get();
        $subject = Subject::all();
        return view ('admin.time_table.add',compact('user','class','subject'));
    }

    public function create_time_table(Request $request)
    {
        $request->validate([
            "class" => "required",
            "day" => "required",
            "subject1" => "required",
            "subject2" => "required",
            "subject3" => "required",
            "subject4" => "required",
            "subject5" => "required",
            "time1" => "required",
            "time2" => "required",
            "time3" => "required",
            "time4" => "required",
            "time5" => "required",
           
       ]);

       $timetable = new TimeTable();

       $timetable->class = $request->class;
       $timetable->day = $request->day;
       $timetable->subject1 = $request->subject1;
       $timetable->subject2 = $request->subject2;
       $timetable->subject3 = $request->subject3;
       $timetable->subject4 = $request->subject4;
       $timetable->subject5 = $request->subject5;
       $timetable->subject6 = $request->subject6 ?? "";
       $timetable->subject7 = $request->subject7 ?? "";
       $timetable->subject8 = $request->subject8 ?? "";
       $timetable->time1 = $request->time1;
       $timetable->time2 = $request->time2;
       $timetable->time3 = $request->time3;
       $timetable->time4 = $request->time4;
       $timetable->time5 = $request->time5;
       $timetable->time6 = $request->time6 ?? "";
       $timetable->time7 = $request->time7 ?? "";
        $timetable->time8 = $request->time8 ?? "";
       $timetable->save();
       return redirect()->back()->with('success', 'TimeTable Added successfully!');
    }

    public function time_table_edit($id)
    {
        $user = Auth::user();
        $time_table = TimeTable::where('id',$id)->first();
        $class = StudentClass::orderby('classes','asc')->get();
        $subject = Subject::all();
        return view ('admin.time_table.edit',compact('user','time_table','class','subject'));
    }

    public function update_time_table(Request $request,$id)
    {
       $timetable = TimeTable::where('id',$id)->first();
   
       if($timetable){
           
            $timetable->class = $request->class;
            $timetable->day = $request->day;
            $timetable->subject1 = $request->subject1;
            $timetable->subject2 = $request->subject2;
            $timetable->subject3 = $request->subject3;
            $timetable->subject4 = $request->subject4;
            $timetable->subject5 = $request->subject5;
            $timetable->subject6 = $request->subject6 ?? "";
            $timetable->subject7 = $request->subject7 ?? "";
            $timetable->subject8 = $request->subject8 ?? "";
            $timetable->time1 = $request->time1;
            $timetable->time2 = $request->time2;
            $timetable->time3 = $request->time3;
            $timetable->time4 = $request->time4;
            $timetable->time5 = $request->time5;
            $timetable->time6 = $request->time6 ?? "";
            $timetable->time7 = $request->time7 ?? "";
             $timetable->time8 = $request->time8 ?? "";
            $timetable->save();
            return redirect()->back()->with('success', 'TimeTable Updated successfully!');
       }else{
        return redirect()->back()->with('error', 'TimeTable Not Found!');
       }
       
    }

    public function time_table_delete($id)
    {
        // Retrieve the Product record by ID
        $product = TimeTable::where('id',$id)->delete();
         return redirect()->back()->with('success', 'TimeTable Deleted Successfully');
    }

    public function listTimeTable(Request $request)
    {
        $classId = $request->get('class_id'); // Get the selected class ID
        
        // Fetch classes
        $classes = StudentClass::orderby('classes','asc')->get();
        
        // Fetch filtered or all homework
        $time_table = TimeTable::when($classId, function ($query) use ($classId) {
            $query->where('class', $classId);
        })->get();
        $user = Auth::user();
        $classes = StudentClass::orderby('classes','asc')->get();
        // $class_name = StudentClass::find($classId)->classes;
        $find_class = StudentClass::where('id',$classId)->first();
        if($find_class){
            $class_name = $find_class->classes;
        }else{
            $class_name = "";
        }
        return view('admin.time_table.view', compact('classes', 'time_table', 'classId','user','classes','class_name'));
    }

}
