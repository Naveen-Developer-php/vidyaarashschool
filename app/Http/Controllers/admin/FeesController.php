<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fees;
use App\Models\PaymentDetails;
use App\Models\StudentClass;
use App\Models\StudentDetails;
use App\Models\FeesNotification;
use App\Models\Notification;
use Illuminate\Support\Carbon;
use App\Models\Attendance;


use Illuminate\Support\Facades\Auth;

class FeesController extends Controller
{
    public function fees_list()
    {
        $user = Auth::user();
        $fees = Fees::orderByDesc('created_at')->get();
        return view ('admin.fees.list',compact('user','fees'));
    }

    public function add_fees()
    {
        $user = Auth::user();
      $class = StudentClass::orderby('classes','asc')->get();
        return view ('admin.fees.add',compact('user','class'));
    }

    public function save_fees(Request $request)
    {
        $request->validate([
            "classes" => "required",
            "yearly_fees" => "required",
        ]);

        $fees = new Fees();
        $fees->yearly_fees = $request->yearly_fees ?? "";
        $fees->classes = $request->classes ?? "";
        $fees->save();
        return redirect()->back()->with('success', 'Fees Added successfully!');
    }

    public function delete_fees($id)
    {
        $fees = Fees::where('id',$id)->delete();
        return redirect()->back()->with('success', 'Fees Deleted successfully!');
    }

    public function fees_details()
    {
        $user = Auth::user();
        $class = StudentClass::orderby('classes','asc')->get();
        $student = "";
        return view ('admin.student_fees.fees_list',compact('user','class','student'));
    }

    public function search_student(Request $request)
    {
        $user = Auth::user();
      $class = StudentClass::orderby('classes','asc')->get();
    
        // Check if either mobile_no or register_number is provided
        if (!$request->filled('mobile_no') && !$request->filled('register_number')) {
            // Redirect back with an error if neither is provided
            return redirect()->back()->with('error', 'Please provide either Mobile Number or Register Number.');
        }
    
        // Start the query
        $query = StudentDetails::query();
    
        // Apply the class_id condition
        if ($request->filled('class_id')) {
            $query->where('standard', $request->class_id);
        }
    
        // Apply the mobile_no condition if provided
        if ($request->filled('mobile_no')) {
            $query->where('mobile_no', $request->mobile_no);
        }
    
        // Apply the register_number condition if provided
        if ($request->filled('register_number')) {
            $query->where('register_number', $request->register_number);
        }
    
        // Fetch the first result
        $student = $query->first();
    
        // Return the view with the search result
        return view('admin.student_fees.fees_list', compact('user', 'class', 'student'));
    }
    

    public function add_student_payment(Request $request)
    {
        $payment = new PaymentDetails();

        $payment->class = $request->class;
        $payment->student_id = $request->student_id;
        $payment->total_fees = $request->total_fees;
        $payment->payment_date = $request->payment_date;
        $payment->concession_fees = $request->concession_fees;
        $payment->remaing_fees = $request->remaing_fees;
        $payment->payment_period = $request->payment_period;
        $payment->payment_method = $request->payment_method;
        $payment->paid_fees_amount = $request->paid_fees_amount;
        $payment->balance_fees_amount = $request->balance_fees_amount;
        $payment->recepit_no = $request->recepit_no;


        $student = StudentDetails::where('id',$request->student_id)->first();
        $notification = new Notification();
        $notification->title = "$student->name . Your Payment Paid Sucessfully! Kindly Check";
        $notification->user_id = $request->student_id;
        $notification->classes = "";
        $notification->view_status = "false";
        $notification->type = "Fees";
        $notification->created_at = now();
        $notification->save();
        $payment->save();

        return redirect()->back()->with('success', "Student Payment Added Succesfully");

    }

    public function student_fees_paid_details()
    {
        $user = Auth::user();
//         $all = PaymentDetails::all();
// foreach ($all as $payment) {
//     // Check if format is d-m-Y and convert
//     if (preg_match('/\d{2}-\d{2}-\d{4}/', $payment->payment_date)) {
//         $payment->payment_date = \Carbon\Carbon::createFromFormat('d-m-Y', $payment->payment_date)->format('Y-m-d');
//         $payment->save();
//     }
// }
       $class = StudentClass::orderby('classes','asc')->get();
        $student_payment = PaymentDetails::orderBy('payment_date','desc')->get();
        return view ('admin.student_fees.student_fees_details',compact('user','class','student_payment'));
    }

    public function search_fess_details(Request $request)
    {
        $user = Auth::user();
       $class = StudentClass::orderby('classes','asc')->get();
    
        // Search for the student
        $query = PaymentDetails::query();
    
        // Apply class filter if class is selected
        if ($request->filled('class_id') && $request->class_id != "") {
            $query->where('class', $request->class_id);
        }
    
        // Convert and filter by date range if both dates are provided
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $fromDate = Carbon::createFromFormat('Y-m-d', $request->from_date)->format('Y-m-d');
            $toDate = Carbon::createFromFormat('Y-m-d', $request->to_date)->format('Y-m-d');
            $query->whereBetween('payment_date', [$fromDate, $toDate]);
        }
    
        // Handle "Today" filter independently
        if ($request->filter == 'today') {
            $today = Carbon::now()->format('Y-m-d'); // Format to match stored payment date
          
            $query->where('payment_date', $today);
              
        }
    
        // Handle "Yesterday" filter independently
        if ($request->filter == 'yesterday') {
            $yesterday = Carbon::yesterday()->format('Y-m-d'); // Format to match stored payment date
            $query->where('payment_date', $yesterday);
        }
    
        // Get the filtered payment details
        $student_payment = $query->get(); // Use get() to retrieve multiple records
        
        // Return view with the search results
        return view('admin.student_fees.student_fees_details', compact('user', 'class', 'student_payment'));
    }

    public function student_details($id)
    {
        $user = Auth::user();
        $student = StudentDetails::where('id',$id)->first();
        $student_payment = PaymentDetails::where('student_id',$id)->where('class',$student->standard)->get();
        $last_blance_amount = PaymentDetails::where('student_id',$id)->where('class',$student->standard)->orderby('created_at','desc')->first();
        $class = StudentClass::where('id',$student->standard)->first();
        $fees = Fees::where('classes',$student->standard)->first();
        $attendance_present = Attendance::where('student_id',$id)->where('class',$student->standard)->where('status','true')->count();
        $attendance_absent = Attendance::where('student_id',$id)->where('class',$student->standard)->where('status','false')->count();
        return view ('admin.student_fees.student_details',compact('user','student_payment','student','fees','class','last_blance_amount','attendance_present','attendance_absent'));
    }
    
    public function clear_all_payments($id)
    {
        $student = StudentDetails::where('id',$id)->first();
        $student_payment = PaymentDetails::where('student_id',$id)->where('class',$student->standard)->delete();
        return redirect()->back()->with('success', "Student Payment Cleared Succesfully");
    }
    
    public function filter_attendances_date(Request $request,$id)
    {
         $user = Auth::user();
        $student = StudentDetails::where('id',$id)->first();
        $student_payment = PaymentDetails::where('student_id',$id)->where('class',$student->standard)->get();
        $last_blance_amount = PaymentDetails::where('student_id',$id)->where('class',$student->standard)->orderby('created_at','desc')->first();
        $class = StudentClass::where('id',$student->standard)->first();
        $fees = Fees::where('classes',$student->standard)->first();

       switch ($request->options) {
    case "Today":
        $attendance_present = Attendance::where('student_id', $id)
            ->where('class', $student->standard)
            ->whereDate('attendance_date', Carbon::today()) // Matches today's date
            ->where('status', 'true')
            ->count();
        
        $attendance_absent = Attendance::where('student_id', $id)
            ->where('class', $student->standard)
            ->whereDate('attendance_date', Carbon::today()) // Matches today's date
            ->where('status', 'false')
            ->count();
        break;

    case "Weekly":
        $attendance_present = Attendance::where('student_id', $id)
            ->where('class', $student->standard)
            ->whereDate('attendance_date', '>=', Carbon::now()->startOfWeek()) // Start of the week
            ->whereDate('attendance_date', '<=', Carbon::now()->endOfWeek()) // End of the week
            ->where('status', 'true')
            ->count();
        
        $attendance_absent = Attendance::where('student_id', $id)
            ->where('class', $student->standard)
            ->whereDate('attendance_date', '>=', Carbon::now()->startOfWeek()) // Start of the week
            ->whereDate('attendance_date', '<=', Carbon::now()->endOfWeek()) // End of the week
            ->where('status', 'false')
            ->count();
        break;

    case "Monthly":
        $attendance_present = Attendance::where('student_id', $id)
            ->where('class', $student->standard)
            ->whereMonth('attendance_date', Carbon::now()->month) // Current month
            ->whereYear('attendance_date', Carbon::now()->year) // Current year
            ->where('status', 'true')
            ->count();
        
        $attendance_absent = Attendance::where('student_id', $id)
            ->where('class', $student->standard)
            ->whereMonth('attendance_date', Carbon::now()->month) // Current month
            ->whereYear('attendance_date', Carbon::now()->year) // Current year
            ->where('status', 'false')
            ->count();
        break;

    case "Yearly":
        $attendance_present = Attendance::where('student_id', $id)
            ->where('class', $student->standard)
            ->whereYear('attendance_date', Carbon::now()->year) // Current year
            ->where('status', 'true')
            ->count();
        
        $attendance_absent = Attendance::where('student_id', $id)
            ->where('class', $student->standard)
            ->whereYear('attendance_date', Carbon::now()->year) // Current year
            ->where('status', 'false')
            ->count();
        break;
}
        
        
        return view ('admin.student_fees.student_details',compact('user','student_payment','student','fees','class','last_blance_amount','attendance_present','attendance_absent'));
    }
        
    

    
}
