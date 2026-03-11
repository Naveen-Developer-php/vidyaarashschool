<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentDetails;
use Illuminate\Support\Facades\Auth;
use App\Models\StudentClass;
use App\Models\PaymentDetails;
use App\Models\Attendance;
use Illuminate\Support\Facades\Storage;


class StudentController extends Controller
{
    public function preview_class()
    {
        $user = Auth::user();
        $class = StudentClass::orderby('classes','asc')->get();
        return view ('admin.student.preview_class',compact('user','class'));
    }

    public function student_add()
    {
        $user = Auth::user();
       $class = StudentClass::orderby('classes','asc')->get();
        return view ('admin.student.add',compact('user','class'));
    }

    public function create_student(Request $request)
    {
        $request->validate([
            "name" => "required",
            "father_name" => "required",
            "mother_name" => "required",
            "dob" => "required",
            // "aadhar_no" => "required|string|size:12|unique:student_details,aadhar_no|regex:/^[0-9]{12}$/",
            "birth_place" => "required",
            "birth_city" => "required",
            "birth_state" => "required",
            "birth_district" => "required",
            "disability" => "required",
            "religion" => "required",
            "mother_tongue" => "required",
            "caste" => "required",
            "category" => "required",
            "last_school_attened" => "required",
            "standard" => "required",
            "registerd_address" => "required",
            "mobile_no" => "required|string|size:10|unique:student_details,mobile_no|regex:/^[0-9]{10}$/",
            // "email" => "required|email|unique:student_details,email",
            "current_city" => "required",
            "current_state" => "required",
            "current_pincode" => "required",
           
        ]);

        $admission = new StudentDetails();
        $admission->name = $request->name;
        $admission->register_number = $request->register_number ?? "";
        $random_number = rand(0,9999);
        $admission->user_id = "STU".$random_number;
        $admission->surname = $request->surname ?? "";
        $admission->father_name = $request->father_name;
        $admission->mother_name = $request->mother_name;
        $admission->dob = $request->dob;
        $admission->aadhar_no = $request->aadhar_no ?? $random_number;
        $admission->birth_city = $request->birth_city;
        $admission->birth_place = $request->birth_place;
        $admission->birth_state = $request->birth_state;
        $admission->birth_district = $request->birth_district;
        $admission->disability = $request->disability;
        $admission->login_status = "false";
        $admission->delete_status = "false";
        $admission->religion = $request->religion;
        $admission->mother_tongue = $request->mother_tongue;
        $admission->caste = $request->caste;
        $admission->category = $request->category;
        $admission->last_school_attened = $request->last_school_attened;
        $admission->standard = $request->standard;
        $admission->registerd_address = $request->registerd_address;
        $admission->mobile_no = $request->mobile_no;
        $admission->lanline_no = $request->lanline_no ?? "";
        $admission->email = $request->email ?? $random_number;
        $admission->current_city = $request->current_city;
        $admission->current_state = $request->current_state;
        $admission->current_district = $request->current_district ?? "";
        $admission->current_pincode = $request->current_pincode;
        $admission->blood_group = $request->blood_group ?? "";
        $admission->idtification_mark = $request->idtification_mark ?? "";
        $admission->password = bcrypt($request->mobile_no);
        $admission->decrypt = $request->mobile_no;

        $var = 'storage/app/public/';

        if ($image = $request->file('photo')) {
            $imageDestinationPath = 'files/';
            $postImage = date('YmdHis') . uniqid() . "." . $image->getClientOriginalExtension();
            $image->storeAs($imageDestinationPath, $postImage, 'public');
            $admission->photo = "$var$imageDestinationPath$postImage";
        } else {
            // unset($admission->photo);
             $admission->photo = "";
        }
        
        if ($birth_certi = $request->file('birth_certi')) {
            $birth_certiDestinationPath = 'files/';
            $postbirth_certi = date('YmdHis') . uniqid() . "." . $birth_certi->getClientOriginalExtension();
            $birth_certi->storeAs($birth_certiDestinationPath, $postbirth_certi, 'public');
            $admission->bith_certi = "$var$birth_certiDestinationPath$postbirth_certi";
        } else {
            // unset($admission->bith_certi);
            $admission->bith_certi = "";
        }
        
        $admission->save();
        // return $admission;
        return redirect()->back()->with('success', "Student Added Succesfully");
    }

    public function student_list($id)
    {
        $user = Auth::user();
        $class = StudentClass::all();
        $student_list = StudentDetails::where('standard',$id)->where('delete_status','false')->get();
        $student_class = StudentClass::where('id',$id)->first();
        $class_name = $student_class->classes;
        return view ('admin.student.list',compact('user','class','student_list','class_name'));
    }
    
    public function old_student_list()
    {
         $user = Auth::user();
        $student_list = StudentDetails::where('delete_status','true')->get();
        return view ('admin.student.old_student_list',compact('user','student_list'));
    }

    public function filter_class(Request $request)
    {
        $classId = $request->get('class_id'); // Get the selected class ID
        
        // Fetch classes
        $class = StudentClass::orderby('classes','asc')->get();
        
        // Fetch filtered or all homework
        $student_list = StudentDetails::when($classId, function ($query) use ($classId) {
            $query->where('standard', $classId);
        })->where('delete_status', 'false')->get();
        $user = Auth::user();
        $class = StudentClass::orderby('classes','asc')->get();
         $student_class = StudentClass::where('id',$classId)->first();
        $class_name = $student_class->classes;
        return view ('admin.student.list',compact('user','class','student_list','classes','class_name'));
    }

    public function updateloginStatus(Request $request)
    {
        // $gallery = StudentDetails::findOrFail($id);
        // $gallery->login_status = $request->has('login_status') ? 'true' : 'false';
        // $gallery->save();
    
        // return redirect()->back()->with('success', 'Student Login status updated successfully!');
        
         $validated = $request->validate([
        'id' => 'required|exists:student_details,id',
        'login_status' => 'required|in:"true","false"',
    ]);

    $student = StudentDetails::find($validated['id']);
    $student->login_status = $validated['login_status'];
    $student->save();

    return response()->json(['success' => true]);
    }

    public function student_delete($id)
    {
         // Retrieve the Product record by ID
         $product = StudentDetails::findOrFail($id);
         
        $payment = PaymentDetails::where('student_id',$id)->delete();
 
         // Get the image file paths
         $mainImagePath = $product->photo;
         $zipFilePath = $product->bith_certi;
 
         // Delete the main image file from storage
         if ($mainImagePath && Storage::disk('public')->exists(str_replace('storage/app/public/', '', $mainImagePath))) {
             Storage::disk('public')->delete(str_replace('storage/app/public/', '', $mainImagePath));
         }
 
         // Delete the zip file from storage
         if ($zipFilePath && Storage::disk('public')->exists(str_replace('storage/app/public/', '', $zipFilePath))) {
             Storage::disk('public')->delete(str_replace('storage/app/public/', '', $zipFilePath));
         }
 
         // Delete the product record from the database
         $product->delete();
         return redirect()->back()->with('success', 'Student Details Deleted Successfully');
    }
    
    public function student_delete_temporarily($id)
    {
        $student = StudentDetails::where('id',$id)->first();
        if($student){
            $student->delete_status = "true";
            $student->save();
            return redirect()->back()->with('success', 'Student Details Deleted Successfully');
        }else{
            return redirect()->back()->with('error', 'Data Not Found');
        }
    }

    public function student_view($id)
    {
        $user = Auth::user();
        $student_list = StudentDetails::where('id',$id)->first();
        return view ('admin.student.view',compact('user','student_list'));
    }

    public function student_edit($id)
    {
        $user = Auth::user();
        $class = StudentClass::orderby('classes','asc')->get();
        $student_list = StudentDetails::where('id',$id)->first();
        return view ('admin.student.edit',compact('user','student_list','class'));
    }

    public function update_student(Request $request,$id)
    {
        $admission = StudentDetails::where('id',$id)->first();
        if($admission){
              $random_number = rand(0,9999);
            $admission->name = $request->name;
            $admission->register_number = $request->register_number ?? "";
            $admission->surname = $request->surname ?? "";
            $admission->father_name = $request->father_name;
            $admission->mother_name = $request->mother_name;
            $admission->dob = $request->dob;
            $admission->aadhar_no = $request->aadhar_no ?? $random_number;
            $admission->birth_city = $request->birth_city;
            $admission->birth_place = $request->birth_place;
            $admission->birth_state = $request->birth_state;
            $admission->birth_district = $request->birth_district;
            $admission->disability = $request->disability;
            $admission->religion = $request->religion;
            $admission->mother_tongue = $request->mother_tongue;
            $admission->caste = $request->caste;
            $admission->category = $request->category;
            $admission->last_school_attened = $request->last_school_attened;
            $admission->standard = $request->standard;
            $admission->registerd_address = $request->registerd_address;
            $admission->mobile_no = $request->mobile_no;
            $admission->lanline_no = $request->lanline_no ?? "";
            $admission->email = $request->email ?? $random_number;
            $admission->current_city = $request->current_city;
            $admission->current_state = $request->current_state;
            $admission->current_district = $request->current_district ?? "";
            $admission->current_pincode = $request->current_pincode;
            $admission->blood_group = $request->blood_group ?? "";
            $admission->idtification_mark = $request->idtification_mark ?? "";
            $admission->password = bcrypt($request->mobile_no);
            $admission->decrypt = $request->mobile_no;


            $var = 'storage/app/public/';

            if ($image = $request->file('photo')) {
                $imageDestinationPath = 'files/';
                $postImage = date('YmdHis') . uniqid() . "." . $image->getClientOriginalExtension();
                $image->storeAs($imageDestinationPath, $postImage, 'public');
                $admission->photo = "$var$imageDestinationPath$postImage";
            } else {
                // unset($admission->photo);
                $admission->photo = "";
            }
            
            if ($birth_certi = $request->file('birth_certi')) {
                $birth_certiDestinationPath = 'files/';
                $postbirth_certi = date('YmdHis') . uniqid() . "." . $birth_certi->getClientOriginalExtension();
                $birth_certi->storeAs($birth_certiDestinationPath, $postbirth_certi, 'public');
                $admission->bith_certi = "$var$birth_certiDestinationPath$postbirth_certi";
            } else {
                // unset($admission->bith_certi);
                $admission->bith_certi = "";
            }
            
            $admission->save();
            // return $admission;
            return redirect()->back()->with('success', "Student updated Succesfully");
        }else{
            return redirect()->back()->with('success', "Data Not Found");
        }

    }
    
    public function promote_student_class(Request $request)
    {

        // Validate the incoming request
        $validated = $request->validate([
            'class_id' => 'required|exists:student_classes,id',
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'exists:student_details,id',
        ]);


        // // Update the students' class
        // StudentDetails::whereIn('id', $validated['student_ids'])->update(['standard' => $validated['class_id']]);

        // // Return a success message
        // return back()->with('success', 'Selected students have been moved to the new class.');
        
            // Process each student one by one
    // foreach ($validated['student_ids'] as $student_id) {
    //     // Get the student's current class (standard)
    //     $student = StudentDetails::find($student_id);

    //     if ($student) {
    //         // Delete attendance records for this student in their current class
    //         Attendance::where('student_id', $student->id)
    //             ->where('class', $student->standard) // Delete only from their old class
    //             ->delete();

           
    //     }
    // }
    
    
        // // Update the students' class
        StudentDetails::whereIn('id', $validated['student_ids'])->update(['standard' => $validated['class_id']]);

    // Return success message
    return back()->with('success', 'Selected students have been moved to the new class, and their previous attendance records have been cleared.');

   
    }
}
