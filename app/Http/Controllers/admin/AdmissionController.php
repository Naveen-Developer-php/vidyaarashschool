<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AdmissionForm;
use Illuminate\Support\Facades\Storage;


class AdmissionController extends Controller
{
    public function admission_list()
    {
        $user = Auth::user();
        $admission = AdmissionForm::orderByDesc('created_at')->get();
        return view ('admin.admission_form.list',compact('user','admission'));
    }

    public function admission_view($id)
    {
        $user = Auth::user();
        $admission = AdmissionForm::where('id',$id)->first();
        return view ('admin.admission_form.view',compact('user','admission'));
    }

    public function update_status(Request $request, $id)
    {
        // Validate the status input
        $request->validate([
            'admission_status' => 'required|in:Accept,Reject,Pending', // Add possible status values here
        ]);

        // Find the record and update its status
        $admission = AdmissionForm::findOrFail($id);
        $admission->admission_status = $request->admission_status;
        $admission->save();

        // Optionally, return a success message
        return redirect()->back()->with('success', 'Status updated successfully!');
    }

    public function admission_delete($id)
    {
         // Retrieve the Product record by ID
         $product = AdmissionForm::findOrFail($id);
 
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
 
         return redirect()->back()->with('success', 'Admission Deleted Successfully');
    }
}
