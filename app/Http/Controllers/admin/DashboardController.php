<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WhyVidhyaarsh;
use App\Models\PaymentDetails;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $today = Carbon::today()->format('Y-m-d'); // Format today's date as '2025-01-28'

$student_payment = PaymentDetails::whereRaw(
    "STR_TO_DATE(payment_date, '%Y-%m-%d') = ?",
    [$today]
)->get();
        //  $student_payment = PaymentDetails::whereDate('payment_date', Carbon::today())->get();
        return view('admin.dashboard',compact('user','student_payment'));
    }

    public function why_vidhyaarsh()
    {
        $user = Auth::user();
        $data = WhyVidhyaarsh::find(1);
        return view('admin.why_vidhyaarsh',compact('user','data'));
    }

    public function update_feed_vidhyaarsh(Request $request,$id)
    {
      
        $data =  WhyVidhyaarsh::find($id);
        if($data){
            $data->description = $request->description;
            $data->save();
            return redirect()->back()->with('success', 'Vidhyaarsh Feed Updated Sucessfully');
        }else{
            return redirect()->back()->with('error', 'Data not found');
        }
    }
    
    public function clear_all_notification()
    {
         Notification::truncate(); // Deletes all records and resets the table ID
        return redirect()->back()->with('success', 'All notifications cleared.');
    }
}
