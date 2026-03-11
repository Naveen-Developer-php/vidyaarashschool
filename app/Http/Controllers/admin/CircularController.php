<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Circular;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class CircularController extends Controller
{
    public function list_circular()
    {
        $user = Auth::user();
        $circular = Circular::orderByDesc('created_at')->get();
        return view ('admin.circular.list',compact('user','circular'));
    }
    public function add_circular()
    {
        $user = Auth::user();
        return view ('admin.circular.add',compact('user'));
    }
    public function create_circular(Request $request)
    {
       $request->validate([
            "circular_title" => "required",
            "circular_date" => "required",
            "description" => "required",
       ]);

       $circular = new Circular();
       $circular->circular_title = $request->circular_title;
       $circular->circular_date = $request->circular_date;
       $circular->description = $request->description;
       $circular->view_status = "false";
       $circular->created_at = now();

       $notification = new Notification();
       $notification->title = "$request->circular_title . New Circular Posted Sucessfully! Kindly Check";
        $notification->user_id = "";
        $notification->classes = "";
        $notification->view_status = "";
        $notification->type = "Circular";
       $notification->created_at = now();
       $notification->save();
       $circular->save();
       return redirect()->back()->with('success','Circular Posted Sucessfully');

    }
    public function edit_circular($id)
    {
        $user = Auth::user();
        $circular = Circular::where('id',$id)->first();
        return view ('admin.circular.edit',compact('user','circular'));
    }
    public function update_circular(Request $request,$id)
    {
        $circular = Circular::where('id',$id)->first();
        if($circular){
            $circular->circular_title = $request->circular_title;
            $circular->circular_date = $request->circular_date;
            $circular->description = $request->description;
            $circular->updated_at = now();
            $circular->save();
            return redirect()->back()->with('success','Circular Updated Sucessfully');
        }else{
            return redirect()->back()->with('error','Data Not Found');
        }
    }
    public function delete_circular($id)
    {
        $circular = Circular::where('id',$id)->delete();
        return redirect()->back()->with('success','Circular Deleted Sucessfully');
    }
}
