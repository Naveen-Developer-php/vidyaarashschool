<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ExamPlan;
use App\Models\ExamDate;
use Illuminate\Support\Facades\Auth;
use App\Models\StudentClass;
use App\Models\Subject;

class ExamPlanerController extends Controller
{
    public function exam_planer_list()
    {
        $user = Auth::user();
      $class = StudentClass::orderby('classes','asc')->get();
        $subject = Subject::all();
        $exam_planer = ExamPlan::orderByDesc('created_at')->get();

        return view ('admin.exam_planer.list',compact('user','exam_planer','subject','class'));
    }

    public function exam_planer_add()
    {
        $user = Auth::user();
       $class = StudentClass::orderby('classes','asc')->get();
        $subject = Subject::all();
        $start_date = null;
        $end_date = null;
        return view ('admin.exam_planer.add',compact('user','class','subject','start_date','end_date'));
    }

    public function create_exam_planer(Request $request)
    {
        $request->validate([
            "class" => "required",
            "start_date" => "required",
            "end_date" => "required",
            "exam_type" => "required",
            "subject1" => "required",
            "subject1_exam_date" => "required",
            "subject1_end_time" => "required",
            "subject1_start_time" => "required",
            "subject1_syallbus" => "required",
            "subject2" => "required",
            "subject2_exam_date" => "required",
            "subject2_end_time" => "required",
            "subject2_start_time" => "required",
            "subject2_syallbus" => "required",
            "subject3" => "required",
            "subject3_exam_date" => "required",
            "subject3_end_time" => "required",
            "subject3_start_time" => "required",
            "subject3_syallbus" => "required",
            "subject4" => "required",
            "subject4_exam_date" => "required",
            "subject4_end_time" => "required",
            "subject4_start_time" => "required",
            "subject4_syallbus" => "required",
            "subject5" => "required",
            "subject5_exam_date" => "required",
            "subject5_end_time" => "required",
            "subject5_start_time" => "required",
            "subject5_syallbus" => "required",
       ]);

       $exam_palner = new ExamPlan();
       $exam_palner->class = $request->class;
       $exam_palner->start_date = $request->start_date;
       $exam_palner->end_date = $request->end_date;
       $exam_palner->exam_type = $request->exam_type;
       $exam_palner->subject1 = $request->subject1;
       $exam_palner->subject1_exam_date = $request->subject1_exam_date;
       $exam_palner->subject1_end_time = $request->subject1_end_time;
       $exam_palner->subject1_start_time = $request->subject1_start_time;
       $exam_palner->subject1_syallbus = $request->subject1_syallbus;
       $exam_palner->subject2 = $request->subject2;
       $exam_palner->subject2_exam_date = $request->subject2_exam_date;
       $exam_palner->subject2_end_time = $request->subject2_end_time;
       $exam_palner->subject2_start_time = $request->subject2_start_time;
       $exam_palner->subject2_syallbus = $request->subject2_syallbus;
       $exam_palner->subject3 = $request->subject3;
       $exam_palner->subject3_exam_date = $request->subject3_exam_date;
       $exam_palner->subject3_end_time = $request->subject3_end_time;
       $exam_palner->subject3_start_time = $request->subject3_start_time;
       $exam_palner->subject3_syallbus = $request->subject3_syallbus;
       $exam_palner->subject4 = $request->subject4;
       $exam_palner->subject4_exam_date = $request->subject4_exam_date;
       $exam_palner->subject4_end_time = $request->subject4_end_time;
       $exam_palner->subject4_start_time = $request->subject4_start_time;
       $exam_palner->subject4_syallbus = $request->subject4_syallbus;
       $exam_palner->subject5 = $request->subject5;
       $exam_palner->subject5_exam_date = $request->subject5_exam_date;
       $exam_palner->subject5_end_time = $request->subject5_end_time;
       $exam_palner->subject5_start_time = $request->subject5_start_time;
       $exam_palner->subject5_syallbus = $request->subject5_syallbus;
       $exam_palner->subject6 = $request->subject6 ?? "";
       $exam_palner->subject6_exam_date = $request->subject6_exam_date ?? "";
       $exam_palner->subject6_end_time = $request->subject6_end_time ?? "";
       $exam_palner->subject6_start_time = $request->subject6_start_time ?? "";
       $exam_palner->subject6_syallbus = $request->subject6_syallbus ?? "";
       $exam_palner->subject7 = $request->subject7 ?? "";
       $exam_palner->subject7_exam_date = $request->subject7_exam_date ?? "";
       $exam_palner->subject7_end_time = $request->subject7_end_time ?? "";
       $exam_palner->subject7_start_time = $request->subject7_start_time ?? "";
       $exam_palner->subject7_syallbus = $request->subject7_syallbus ?? "";
       $exam_palner->subject8 = $request->subject8 ?? "";
       $exam_palner->subject8_exam_date = $request->subject8_exam_date ?? "";
       $exam_palner->subject8_end_time = $request->subject8_end_time ?? "";
       $exam_palner->subject8_start_time = $request->subject8_start_time ?? "";
       $exam_palner->subject8_syallbus = $request->subject8_syallbus ?? "";
       $exam_palner->subject9 = $request->subject9 ?? "";
       $exam_palner->subject9_exam_date = $request->subject9_exam_date ?? "";
       $exam_palner->subject9_end_time = $request->subject9_end_time ?? "";
       $exam_palner->subject9_start_time = $request->subject9_start_time ?? "";
       $exam_palner->subject9_syallbus = $request->subject9_syallbus ?? "";
       $exam_palner->subject10 = $request->subject10 ?? "";
       $exam_palner->subject10_exam_date = $request->subject10_exam_date ?? "";
       $exam_palner->subject10_end_time = $request->subject10_end_time ?? "";
       $exam_palner->subject10_start_time = $request->subject10_start_time ?? "";
       $exam_palner->subject10_syallbus = $request->subject10_syallbus ?? "";
       $exam_palner->save();
       return redirect()->back()->with('success', 'ExamPlaner Added successfully!');
    }

    public function exam_planer_edit($id)
    {
        $user = Auth::user();
        $exam_planer = ExamPlan::where('id',$id)->first();
        $class = StudentClass::orderby('classes','asc')->get();
        $subject = Subject::all();
        return view ('admin.exam_planer.edit',compact('user','class','subject','exam_planer'));
    }
    
      public function exam_planer_view($id)
    {
        $user = Auth::user();
        $exam_planer = ExamPlan::where('id',$id)->first();
         $student_class = StudentClass::where('id',$exam_planer->class)->first();
        $class_name = $student_class->classes;
        return view ('admin.exam_planer.view',compact('user','class_name','exam_planer'));
    }

    public function update_exam_planer(Request $request,$id)
    {
       $exam_palner = ExamPlan::where('id',$id)->first();
   
       if($exam_palner){
            $exam_palner->exam_type = $request->exam_type;
            $exam_palner->subject1 = $request->subject1;
            $exam_palner->subject1_exam_date = $request->subject1_exam_date;
            $exam_palner->subject1_end_time = $request->subject1_end_time;
            $exam_palner->subject1_start_time = $request->subject1_start_time;
            $exam_palner->subject1_syallbus = $request->subject1_syallbus;
            $exam_palner->subject2 = $request->subject2;
            $exam_palner->subject2_exam_date = $request->subject2_exam_date;
            $exam_palner->subject2_end_time = $request->subject2_end_time;
            $exam_palner->subject2_start_time = $request->subject2_start_time;
            $exam_palner->subject2_syallbus = $request->subject2_syallbus;
            $exam_palner->subject3 = $request->subject3;
            $exam_palner->subject3_exam_date = $request->subject3_exam_date;
            $exam_palner->subject3_end_time = $request->subject3_end_time;
            $exam_palner->subject3_start_time = $request->subject3_start_time;
            $exam_palner->subject3_syallbus = $request->subject3_syallbus;
            $exam_palner->subject4 = $request->subject4;
            $exam_palner->subject4_exam_date = $request->subject4_exam_date;
            $exam_palner->subject4_end_time = $request->subject4_end_time;
            $exam_palner->subject4_start_time = $request->subject4_start_time;
            $exam_palner->subject4_syallbus = $request->subject4_syallbus;
            $exam_palner->subject5 = $request->subject5;
            $exam_palner->subject5_exam_date = $request->subject5_exam_date;
            $exam_palner->subject5_end_time = $request->subject5_end_time;
            $exam_palner->subject5_start_time = $request->subject5_start_time;
            $exam_palner->subject5_syallbus = $request->subject5_syallbus;
            $exam_palner->subject6 = $request->subject6 ?? "";
            
            $exam_palner->subject6_exam_date = $request->subject6_exam_date ?? "";
            $exam_palner->subject6_end_time = $request->subject6_end_time ?? "";
            $exam_palner->subject6_start_time = $request->subject6_start_time ?? "";
            $exam_palner->subject6_syallbus = $request->subject6_syallbus ?? "";
            $exam_palner->subject7 = $request->subject7 ?? "";
            $exam_palner->subject7_exam_date = $request->subject7_exam_date ?? "";
            $exam_palner->subject7_end_time = $request->subject7_end_time ?? "";
            $exam_palner->subject7_start_time = $request->subject7_start_time ?? "";
            $exam_palner->subject7_syallbus = $request->subject7_syallbus ?? "";
            $exam_palner->subject8 = $request->subject8 ?? "";
            $exam_palner->subject8_exam_date = $request->subject8_exam_date ?? "";
            $exam_palner->subject8_end_time = $request->subject8_end_time ?? "";
            $exam_palner->subject8_start_time = $request->subject8_start_time ?? "";
            $exam_palner->subject8_syallbus = $request->subject8_syallbus ?? "";
            $exam_palner->subject9 = $request->subject9 ?? "";
            $exam_palner->subject9_exam_date = $request->subject9_exam_date ?? "";
            $exam_palner->subject9_end_time = $request->subject9_end_time ?? "";
            $exam_palner->subject9_start_time = $request->subject9_start_time ?? "";
            $exam_palner->subject9_syallbus = $request->subject9_syallbus ?? "";
            $exam_palner->subject10 = $request->subject10 ?? "";
            $exam_palner->subject10_exam_date = $request->subject10_exam_date ?? "";
            $exam_palner->subject10_end_time = $request->subject10_end_time ?? "";
            $exam_palner->subject10_start_time = $request->subject10_start_time ?? "";
            $exam_palner->subject10_syallbus = $request->subject10_syallbus ?? "";
            $exam_palner->save();
            return redirect()->back()->with('success', 'ExamPlaner Updated successfully!');
       }else{
        return redirect()->back()->with('error', 'ExamPlaner Not Found!');
       }
       
    }

    public function exam_planer_delete($id)
    {
        // Retrieve the Product record by ID
        $product = ExamPlan::where('id',$id)->delete();
         return redirect()->back()->with('success', 'ExamPlaner Deleted Successfully');
    }

    public function listExamPlanerTable(Request $request)
    {
        $classId = $request->get('class_id'); // Get the selected class ID
        
        // Fetch classes
       $class = StudentClass::orderby('classes','asc')->get();
        
        // Fetch filtered or all homework
        $exam_planer = ExamPlan::when($classId, function ($query) use ($classId) {
            $query->where('class', $classId);
        })->get();
        $user = Auth::user();
        $class = StudentClass::orderby('classes','asc')->get();
        return view('admin.exam_planer.list', compact('classes', 'exam_planer', 'classId','user','class'));
    }

    public function get_exam_date($classId)
    {
        $examDates = ExamDate::where('classes', $classId)->first();

        if ($examDates) {
            return response()->json([
                'success' => true,
                'start_date' => $examDates->exam_start_date,
                'end_date' => $examDates->exam_end_date,
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No exam dates found for the selected class.',
            ]);
        }
    }
}
