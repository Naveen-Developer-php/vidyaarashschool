<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    public function subject_list()
    {
        $user = Auth::user();
        $subject = Subject::orderByDesc('created_at')->get();
        return view ('admin.subject.list',compact('user','subject'));
    }

    public function add_subject()
    {
        $user = Auth::user();
        return view ('admin.subject.add',compact('user'));
    }

    public function save_subject(Request $request)
    {
        $request->validate([
            "subject_name" => "required",
        ]);

        $subject = new Subject();
        $subject->subject_name = $request->subject_name ?? "";
        $subject->save();
        return redirect()->back()->with('success', 'Subject Added successfully!');
    }

    public function delete_subject($id)
    {
        $subject = Subject::where('id',$id)->delete();
        return redirect()->back()->with('success', 'Subject Deleted successfully!');

    }
}
