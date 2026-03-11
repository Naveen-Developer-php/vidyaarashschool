<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\HomeWorkNotification;
use App\Models\FeesNotification;
use App\Models\StudentDetails;
use App\Models\StudentClass;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use App\Models\GalleryAcedamicYear;


class NotificationController extends Controller
{
    public function notification_list(Request $request)
    {
        $request->validate([
            "user_id" => "required"
        ]);
        $user = StudentDetails::where('user_id',$request->user_id)->where('delete_status','false')->first(['id', 'user_id', 'register_number', 'name','standard','photo']);
        if($user){
            $class_name = StudentClass::where('id',$user->standard)->first();
            $request_user_id = $request->user_id;
    //      $notifications = Notification::
    // whereNotIn('type', ['Fees', 'Homework']) // Correct condition for excluding values
    // ->orderBy('created_at', 'desc')
    // ->get();
            // $total_count = Notification::where('view_status','false')->orderBy('created_at', 'desc')
            // ->count();
            // $home_work = Notification::where('classes',$user->standard)->where('type','Homework')->get();
            
      $notifications = Notification::whereNotIn('type', ['Fees', 'Homework']) // Exclude specific types
    ->where(function ($query) use ($request_user_id) {
        // Check that the user_id is not in the view_status JSON array
        $query->whereRaw('NOT JSON_CONTAINS(view_status, ?, "$")', [json_encode(['user_id' => $request_user_id])])
              // Check that view_status is not an empty string
              ->orWhere('view_status', ''); // or view_status is an empty string
    })
    ->orderBy('created_at', 'desc')
    ->get();

$home_work = Notification::where('classes', $user->standard)  // Filter based on the class
    ->where('type', 'Homework')       // Filter based on type 'Homework'
    ->where(function ($query) use ($request_user_id) {
        // Check that the user_id is not in the view_status JSON array
        $query->whereRaw('NOT JSON_CONTAINS(view_status, ?, "$")', [json_encode(['user_id' => $request_user_id])])
              // Check that view_status is not an empty string
              ->orWhere('view_status', ''); // or view_status is an empty string
    })
    ->orderBy('created_at', 'desc') // Order by creation date
    ->get();
    
            $fees = Notification::where('user_id',$user->id)->whereIn('view_status', ["", 'false'])->where('type','Fees')->get();

             // Merge all notifications into a single collection
            $allNotifications = $notifications
            ->merge($home_work)
            ->merge($fees)
            ->sortByDesc('created_at'); // Sort by created_at in descending order
$year = GalleryAcedamicYear::find(1);
            // Convert to array if needed
            $notificationsArray = $allNotifications->values()->toArray();
// Get the final notification count
$total_count = count($notificationsArray);
            return response()->json([
                'status' => 200,
                'data' => [
                    "class_name" => $class_name->classes ?? "",
                    "user" => $user,
                    "notification" => $notificationsArray ,
                    "year" => $year->gallery_acedamic_year,
                    "total_count" => $total_count,
                ],
                'message' => 'Notification Listed Succesfully!',
            ], 200);
        }else{
            return response()->json([
                'status' => 404,
                'data' => [],
                'message' => 'Data Not FOund',
            ], 404);
        }
    }

    /**
     * Custom pagination method
     */
    private function paginate($items, $perPage, $page, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new \Illuminate\Pagination\LengthAwarePaginator(
            $items->forPage($page, $perPage),
            $items->count(),
            $perPage,
            $page,
            $options
        );
    }

    public function user_change_password(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'current_password' => 'required|min:8',
            'new_password' => 'required|min:8',
            'confirm_password' => 'required|min:8|same:new_password',
        ]);
        $current_password = $request->current_password;
        $new_password = $request->new_password;
        $confirm_password = $request->confirm_password;
        $user = StudentDetails::where('user_id',$request->user_id)->first();
            if ($user) {
                // Check if the current password is correct
                if (Hash::check($current_password, $user->password)) {
                    // Update the password
                    $user->password = Hash::make($new_password);
                    $user->decrypt = $new_password;
                    $user->save();
            
                    return response()->json([
                        'status' => 200,
                        'data' => $user,
                        'message' => 'Password changed successfully.',
                    ], 200);
                } else {
                    return response()->json([
                        'status' => 402,
                        'data' => [],
                        'message' => 'Current password is incorrect! Please Check',
                    ], 402);
                }
            } else {
                return response()->json([
                    'status' => 402,
                    'data' => [],
                    'message' => 'Invalid User',
                ], 402);
            }
    }

    public function user_profile(Request $request)
    {
        $request->validate([
            "user_id" => "required",
        ]);
        $user = StudentDetails::where('user_id',$request->user_id)->first();
        if($user){
            $class_name = StudentClass::where('id',$user->standard)->first();
            $year = GalleryAcedamicYear::find(1);
            return response()->json([
                'status' => 200,
                'data' => [
                    "class_name" => $class_name->classes ?? "",
                    "user_profile" => $user,
                    "year" => $year->gallery_acedamic_year,
                ],
                'message' => 'User Profile Listed Succesfully!',
            ], 200);
        }else{
            return response()->json([
                'status' => 404,
                'data' => [],
                'message' => 'Data Not FOund',
            ], 404);
        }
    }
}
