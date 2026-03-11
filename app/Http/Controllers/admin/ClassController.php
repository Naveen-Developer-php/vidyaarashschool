<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentClass;
use App\Models\Fees;
use App\Models\PaymentDetails;
use Illuminate\Support\Facades\Auth;
use App\Models\HomeWork;
use App\Models\ExamPlan;
use App\Models\ExamDate;
use App\Models\TimeTable;

class ClassController extends Controller
{
    public function class_list()
    {
        $user = Auth::user();
       $class = StudentClass::orderby('classes','asc')->get();
        return view ('admin.classes.list',compact('user','class'));
    }

    public function add_class()
    {
        $user = Auth::user();
        return view ('admin.classes.add',compact('user'));
    }

    public function save_class(Request $request)
    {
        $request->validate([
            "classes" => "required",
        ]);

        $class = new StudentClass();
        $class->classes = $request->classes ?? "";
        $class->save();
        return redirect()->back()->with('success', 'Class Added successfully!');
    }

    public function delete_class($id)
    {
        $class = StudentClass::where('id',$id)->delete();
        $fees = Fees::where('classes',$id)->delete();
        $payment =  PaymentDetails::where('class',$id)->delete();
        $homework = HomeWork::where('class',$id)->delete();
        $timetble = TimeTable::where('class',$id)->delete();
        $examplan = ExamPlan::where('class',$id)->delete();
        $examdate = ExamDate::where('classes',$id)->delete();
        
        
        return redirect()->back()->with('success', 'Class Deleted successfully!');

    }
}
