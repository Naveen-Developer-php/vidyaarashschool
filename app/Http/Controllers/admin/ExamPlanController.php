<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentClass;
use App\Models\ExamDate;
use Illuminate\Support\Facades\Auth;

class ExamPlanController extends Controller
{
    public function exam_plan_list()
    {
        $user = Auth::user();
        $examplan = ExamDate::orderByDesc('created_at')->get();
        return view ('admin.exam_date_plan.list',compact('user','examplan'));
    }

    public function add_exam_plan()
    {
        $user = Auth::user();
        $class = StudentClass::orderby('classes','asc')->get();
        return view ('admin.exam_date_plan.add',compact('user','class'));
    }

    public function save_exam_plan(Request $request)
    {
        $request->validate([
            "classes" => "required",
            "exam_start_date" => "required",
            "exam_end_date" => "required",
        ]);

        $examplan = new ExamDate();
        $examplan->exam_start_date = $request->exam_start_date ?? "";
        $examplan->exam_end_date = $request->exam_end_date ?? "";
        $examplan->classes = $request->classes ?? "";
        $examplan->save();
        return redirect()->back()->with('success', 'ExamPlan Added successfully!');
    }

    public function delete_exam_plan($id)
    {
        $examplan = ExamDate::where('id',$id)->delete();
        return redirect()->back()->with('success', 'ExamPlan Deleted successfully!');

    }
}
