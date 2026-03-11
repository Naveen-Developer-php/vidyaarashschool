<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomeWork;
use App\Models\HomeWorkNotification;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\StudentClass;
use App\Models\Subject;


class HomeWorkController extends Controller
{
    public function home_work_list()
    {
        $user = Auth::user();
        $class = StudentClass::all();
        $home_work = HomeWork::orderByDesc('created_at')->get();
        return view ('admin.home_work.list',compact('user','home_work','class'));
    }

    public function home_work_add()
    {
        $user = Auth::user();
        $subject = Subject::all();
        $class = StudentClass::all();
        return view ('admin.home_work.add',compact('user','class','subject'));
    }

    public function create_home_work(Request $request)
    {
        $request->validate([
            "assign_date" => "required",
            "submit_date" => "required",
            "class" => "required",
            "sub1" => "required",
            "det1" => "required",
       ]);

       $homework = new HomeWork();

       $homework->assign_date = $request->assign_date;
       $homework->submit_date = $request->submit_date;
       $homework->class = $request->class;
       $homework->subject1 = $request->sub1;
       $homework->subject2 = $request->sub2 ?? "";
       $homework->subject3 = $request->sub3 ?? "";
       $homework->details1 = $request->det1;
       $homework->details2 = $request->det2 ?? "";
       $homework->details3 = $request->det3 ?? "";
       $homework->notes = $request->note ?? "";

       $var = 'storage/app/public/';

       if ($image = $request->file('file')) {
           $imageDestinationPath = 'files/';
           $postImage = date('YmdHis') . uniqid() . "." . $image->getClientOriginalExtension();
           $image->storeAs($imageDestinationPath, $postImage, 'public');
           $homework->attach_file = "$var$imageDestinationPath$postImage";
       } else {
           $homework->attach_file = "";
       }


       $notification = new Notification();
       
       $student_class = StudentClass::where('id',$request->class)->first();
       $notification->title = "Class . $student_class->classes . New Homework Assigned Sucessfully! Kindly Check";
       $notification->classes = $request->class;
        $notification->user_id = "";
$notification->view_status = "";
$notification->type = "Homework";
       $notification->created_at = now();
       $notification->save();
       $homework->save();
       return redirect()->back()->with('success', 'HomeWork Added successfully!');
    }

    public function home_work_edit($id)
    {
        $user = Auth::user();
        $home_work = HomeWork::where('id',$id)->first();
        $subject = Subject::all();
        $class = StudentClass::all();
        return view ('admin.home_work.edit',compact('user','home_work','class','subject'));
    }

    public function update_home_work(Request $request,$id)
    {
       $homework = HomeWork::where('id',$id)->first();
   
       if($homework){
            $homework->assign_date = $request->assign_date;
            $homework->submit_date = $request->submit_date;
            $homework->class = $request->class;
            $homework->subject1 = $request->sub1;
            $homework->subject2 = $request->sub2 ?? "";
            $homework->subject3 = $request->sub3 ?? "";
            $homework->details1 = $request->det1;
            $homework->details2 = $request->det2 ?? "";
            $homework->details3 = $request->det3 ?? "";
            $homework->notes = $request->note ?? "";
    
            $var = 'storage/app/public/';
    
            if ($image = $request->file('file')) {
                $imageDestinationPath = 'files/';
                $postImage = date('YmdHis') . uniqid() . "." . $image->getClientOriginalExtension();
                $image->storeAs($imageDestinationPath, $postImage, 'public');
                $homework->attach_file = "$var$imageDestinationPath$postImage";
            } else {
                unset($homework->attach_file);
            }

            $homework->save();
            return redirect()->back()->with('success', 'HomeWork Updated successfully!');
       }else{
        return redirect()->back()->with('error', 'HomeWork Not Found!');
       }

       
    }

    public function home_work_delete($id)
    {
         // Retrieve the Product record by ID
         $product = HomeWork::findOrFail($id);
 
         // Get the image file paths
         $mainImagePath = $product->attach_file;
 
         // Delete the main image file from storage
         if ($mainImagePath && Storage::disk('public')->exists(str_replace('storage/app/public/', '', $mainImagePath))) {
             Storage::disk('public')->delete(str_replace('storage/app/public/', '', $mainImagePath));
         }
 
         // Delete the product record from the database
         $product->delete();
 
         return redirect()->back()->with('success', 'HomeWork Deleted Successfully');
    }

    public function listHomework(Request $request)
    {
        $classId = $request->get('class_id'); // Get the selected class ID
        
        // Fetch classes
        $classes = StudentClass::all();
        
        // Fetch filtered or all homework
        $home_work = HomeWork::when($classId, function ($query) use ($classId) {
            $query->where('class', $classId);
        })->get();
        $user = Auth::user();
        $class = StudentClass::all();
        
        return view('admin.home_work.list', compact('classes', 'home_work', 'classId','user','class'));
    }


   
}
