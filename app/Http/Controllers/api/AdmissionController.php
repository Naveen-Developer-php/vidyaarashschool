<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdmissionForm;
use App\Models\StudentDetails;
use App\Models\PaymentDetails;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdmissionController extends Controller
{
    public function admission_add(Request $request)
    {
        $request->validate([
            "name" => "required",
            "surname" => "required",
            "father_name" => "required",
            "mother_name" => "required",
            "dob" => "required",
            "aadhar_no" => "required|string|size:12|unique:admission_forms,aadhar_no|regex:/^[0-9]{12}$/",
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
            "mobile_no" => "required|string|size:10|unique:admission_forms,mobile_no|regex:/^[0-9]{10}$/",
            "lanline_no" => "required|string|unique:admission_forms,lanline_no",
            "email" => "required|email|unique:admission_forms,email",
            "current_city" => "required",
            "current_state" => "required",
            "current_district" => "required",
            "current_pincode" => "required",
            "blood_group" => "required",
            "idtification_mark" => "required",
            "photo" => "required|mimes:jpg,png,jpeg|max:2048",
            "birth_certi" => "required|mimes:jpg,png,jpeg,pdf|max:2048",
        ]);

        $admission = new AdmissionForm();
        $admission->name = $request->name;
        $admission->surname = $request->surname;
        $admission->fateher_name = $request->father_name;
        $admission->mother_name = $request->mother_name;
        $admission->dob = $request->dob;
        $admission->aadhar_no = $request->aadhar_no;
        $admission->birth_city = $request->birth_city;
        $admission->birth_state = $request->birth_state;
        $admission->birth_district = $request->birth_district;
        $admission->disability = $request->disability;
        $admission->payment_ststus = $request->payment_status ?? "";
        $admission->admission_status = "pending";
        $admission->religion = $request->religion;
        $admission->mother_tongue = $request->mother_tongue;
        $admission->caste = $request->caste;
        $admission->category = $request->category;
        $admission->last_school_attened = $request->last_school_attened;
        $admission->standard = $request->standard;
        $admission->registerd_address = $request->registerd_address;
        $admission->mobile_no = $request->mobile_no;
        $admission->lanline_no = $request->lanline_no;
        $admission->email = $request->email;
        $admission->current_city = $request->current_city;
        $admission->current_state = $request->current_state;
        $admission->current_district = $request->current_district;
        $admission->current_pincode = $request->current_pincode;
        $admission->blood_group = $request->blood_group;
        $admission->idtification_mark = $request->idtification_mark;

        $var = 'storage/app/public/';

        if ($image = $request->file('photo')) {
            $imageDestinationPath = 'files/';
            $postImage = date('YmdHis') . uniqid() . "." . $image->getClientOriginalExtension();
            $image->storeAs($imageDestinationPath, $postImage, 'public');
            $admission->photo = "$var$imageDestinationPath$postImage";
        } else {
            unset($admission->photo);
        }
        
        if ($birth_certi = $request->file('birth_certi')) {
            $birth_certiDestinationPath = 'files/';
            $postbirth_certi = date('YmdHis') . uniqid() . "." . $birth_certi->getClientOriginalExtension();
            $birth_certi->storeAs($birth_certiDestinationPath, $postbirth_certi, 'public');
            $admission->bith_certi = "$var$birth_certiDestinationPath$postbirth_certi";
        } else {
            unset($admission->bith_certi);
        }
        
        $admission->save();
        return response()->json([
            'status' => 200,
            'data' => $admission,
            'message' => 'Admission From Submitted Successfully',
        ], 200);

    }

    public function student_login(Request $request)
    {
        $request->validate([
            "register_number" => "required",
            "password" => "required|min:8",
        ]);

        $user = StudentDetails::where('register_number',$request->register_number)->where('login_status','true')->first();
        if($user){
            if ($user && Hash::check($request->input('password'), $user->password)) {
                // Password is correct
                return response()->json([
                    'status' => 200,
                    'data' => $user,
                    'message' => 'Student Login Successfully!',
                ], 200);
            } else {
                // Either user doesn't exist or password doesn't match
                return response()->json([
                    'status' => 401,  // Unauthorized
                    'data' => [],
                    'message' => 'Password mismatch. Please check your password and try again.',
                ], 401);
            }
        }else{
            return response()->json([
                'status' => 404,
                'data' => [],
                'message' => 'Invalid User Please Check!',
            ], 200);
        }
    }

    public function student_remove(Request $request)
    {
        $request->validate([
            "user_id" => "required",
        ]);
         // Retrieve the Product record by ID
         $product = StudentDetails::where('user_id',$request->user_id)->first();
        $payment = PaymentDetails::where('student_id',$product->id)->delete();
 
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
         return response()->json([
            'status' => 200,  // Unauthorized
            'data' => [],
            'message' => 'Student Details Deleted Succesfully.',
        ], 200);
    }
    
}
