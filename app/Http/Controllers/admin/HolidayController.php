<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Holiday;
use Illuminate\Support\Facades\Auth;

class HolidayController extends Controller
{
    public function holiday()
    {
        $user = Auth::user();
        $holiday = Holiday::orderBy('created_at','desc')->get();
        return view('admin.holiday.holiday_list',compact('user','holiday'));
    }

    public function add_holiday(Request $request)
    {
        $holiday = new Holiday();
        $holiday->title = $request->title;
        $holiday->date = $request->date;
        $holiday->save();
        return redirect()->back()->with('success', 'Holiday Added successfully!');
    }

    public function view_holiday($id)
    {
        $view_data = Holiday::findorfail($id);
     
        $user = Auth::user();
        return view('admin.holiday.holiday_list',compact('user','view_data'));
    }

    public function update_holiday(Request $request)
    {
        $holiday = Holiday::where('id',$request->id)->first();
        if($holiday){
            $holiday->title = $request->title;
            $holiday->date = $request->date;
            $holiday->save();
            return redirect()->back()->with('success', 'Holiday Updated successfully!');
        }else{
            return redirect()->back()->with('error', 'Data Not FOund!');
        }
      
    }

    public function destroy($id)
    {
        $event = Holiday::find($id);

        if ($event) {
            $event->delete();
            return redirect()->back()->with('success', 'Holiday Deleted successfully!');
        }

        return redirect()->back()->with('error', 'Data Not FOund!');
    }
}
