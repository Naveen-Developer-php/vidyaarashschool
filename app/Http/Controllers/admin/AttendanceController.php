<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;
use App\Models\StudentClass;
use App\Models\StudentDetails;
use Illuminate\Support\Carbon;

class AttendanceController extends Controller
{
    public function preview_attendance()
    {
        $user = Auth::user();
       $class = StudentClass::orderby('classes','asc')->get();
        return view ('admin.attendance.preview_attendance',compact('user','class'));
    }

    public function add_attendance($id)
    {
        $user = Auth::user();
       $class = StudentClass::orderby('classes','asc')->get();
        $student_list = StudentDetails::where('standard',$id)->where('delete_status','false')->get();
         $student_class = StudentClass::where('id',$id)->first();
        $class_name = $student_class->classes;
        return view ('admin.attendance.add_attendance',compact('user','class','student_list','class_name'));
    }

    public function filter_student(Request $request)
    {
        $classId = $request->get('class_id'); // Get the selected class ID
        
        // Fetch classes
      $class = StudentClass::orderby('classes','asc')->get();
        
        // Fetch filtered or all homework
        $student_list = StudentDetails::when($classId, function ($query) use ($classId) {
            $query->where('standard', $classId);
        })->where('delete_status','false')->get();
        $user = Auth::user();
      $class = StudentClass::orderby('classes','asc')->get();
            $student_class = StudentClass::where('id',$classId)->first();
        $class_name = $student_class->classes;
        return view ('admin.attendance.add_attendance',compact('user','class','student_list','classes','class_name'));
    }

    public function save_attendance(Request $request)
    {
        $attendanceDate = $request->input('attendance_date');
        $students = $request->input('students');
    
        // Update or create attendance records for the selected students
        foreach ($students as $studentId => $student) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'attendance_date' => $attendanceDate,
                ],
                [
                    'class' => $student['class'],
                    'status' => $student['status'] === 'true' ? 'true' : 'false', // Store status as "true" or "false" string
                ]
            );
        }
    
        return redirect()->back()->with('success', 'Attendance Added Successfully');
    }

    public function student_attendance_details()
    {
        $user = Auth::user();
      $class = StudentClass::orderby('classes','asc')->get();
        // $attendance = Attendance::orderByDesc('created_at')->get();
        $attendance = [];
        $request_class = "";
        return view ('admin.attendance.attendance_list',compact('user','class','attendance','request_class'));
    }

    public function search_attendance_details(Request $request)
    {
        $user = Auth::user();
      $class = StudentClass::orderby('classes','asc')->get();
    
        // Search for the student
        $query = Attendance::query();
    
        // Apply class filter if class is selected
        if ($request->filled('class_id') && $request->class_id != "") {
            $query->where('class', $request->class_id);
        }
    
        // Convert and filter by date range if both dates are provided
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $fromDate = Carbon::createFromFormat('Y-m-d', $request->from_date)->format('Y-m-d');
            $toDate = Carbon::createFromFormat('Y-m-d', $request->to_date)->format('Y-m-d');
            $query->whereBetween('attendance_date', [$fromDate, $toDate]);
        }
          // Handle "Today" filter independently
          if ($request->filter == 'today') {
            $today = Carbon::now()->format('Y-m-d'); // Format to match stored payment date
            $query->where('attendance_date', $today);
        }
    
        // Handle "Yesterday" filter independently
        if ($request->filter == 'yesterday') {
            $yesterday = Carbon::yesterday()->format('Y-m-d'); // Format to match stored payment date
            $query->where('attendance_date', $yesterday);
        }
    
        // Get the filtered payment details
        $attendance = $query->get(); // Use get() to retrieve multiple records
        $request_class = $request->class_id ?? "";
        // Return view with the search results
        return view('admin.attendance.attendance_list', compact('user', 'class', 'attendance','request_class'));
    }

   public function delete_attendance($id)
   {
       $attendance = Attendance::where('id',$id)->delete();
       return redirect()->back()->with('success', 'Attendance Deleted Successfully');
   }
   
   public function clear_all_attendances($request_class)
   {
       $attendances = Attendance::where('class',$request_class)->delete();
       return redirect()->back()->with('success', 'All Attendance Cleared Successfully');
   }
   
    public function updateattendancestatus(Request $request, $id)
    {
        $gallery = Attendance::findOrFail($id);
        $gallery->status = $request->has('status') ? 'true' : 'false';
        $gallery->save();
    
        return redirect()->back()->with('success', 'Attendance status updated successfully!');
    }

   
}
