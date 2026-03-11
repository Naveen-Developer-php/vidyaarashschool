<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class EventController extends Controller
{
    public function event_list()
    {
        $user = Auth::user();
        $event = Event::orderByDesc('created_at')->get();
        return view ('admin.event.list',compact('user','event'));
    }

    public function event_add()
    {
        $user = Auth::user();
        return view ('admin.event.add',compact('user'));
    }

    public function create_event(Request $request)
    {
        $request->validate([
            "event_name" => "required",
            'thumbnail_image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'image.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            "event_status" => "required",
            "event_date" => "required",
            "description" => "required",
       ]);

       $event = new Event();

       $event->event_name = $request->event_name;
       $event->event_status = $request->event_status;
       $event->show_status = "true";
       $event->event_date = $request->event_date;
       $event->description = $request->description;

       $var = 'storage/app/public/';

       if ($image = $request->file('thumbnail_image')) {
           $imageDestinationPath = 'files/';
           $postImage = date('YmdHis') . uniqid() . "." . $image->getClientOriginalExtension();
           $image->storeAs($imageDestinationPath, $postImage, 'public');
           $event->thumbnail_image = "$var$imageDestinationPath$postImage";
       } else {
           unset($event->thumbnail_image);
       }

        // Handle multiple images
        if ($multiple_images = $request->file('image')) {
            $multiple_imageDestinationPath = 'files/';
            $savedImages = []; // To store paths of all uploaded images

            foreach ($multiple_images as $multiple_image) {
                $postMultipleImage = date('YmdHis') . uniqid() . "." . $multiple_image->getClientOriginalExtension();
                $multiple_image->storeAs($multiple_imageDestinationPath, $postMultipleImage, 'public');
                $savedImages[] = "$var$multiple_imageDestinationPath$postMultipleImage";
            }

            // Convert saved images array to JSON for storage in the database
            $event->image = json_encode($savedImages);
        }


       $notification = new Notification();
       $notification->title = "$request->event_name . New Event Posted Sucessfully! Kindly Check";
        $notification->user_id = "";
        $notification->view_status = "";
        $notification->classes = "";
        $notification->type = "Event";
       $notification->created_at = now();
       $notification->save();
       $event->save();
       return redirect()->back()->with('success', 'Event Added successfully!');
    }

    public function event_edit($id)
    {
        $user = Auth::user();
        $event = Event::where('id',$id)->first();
        return view ('admin.event.edit',compact('user','event'));
    }

    public function update_event(Request $request,$id)
    {
       $event = Event::where('id',$id)->first();
   
       if($event){
            $event->event_name = $request->event_name;
            $event->event_status = $request->event_status;
            $event->event_date = $request->event_date;
            $event->description = $request->description;
    
            $var = 'storage/app/public/';
    
            if ($image = $request->file('thumbnail_image')) {
                $imageDestinationPath = 'files/';
                $postImage = date('YmdHis') . uniqid() . "." . $image->getClientOriginalExtension();
                $image->storeAs($imageDestinationPath, $postImage, 'public');
                $event->thumbnail_image = "$var$imageDestinationPath$postImage";
            } else {
                unset($event->thumbnail_image);
            }
    
          // Handle multiple images
          if ($multiple_images = $request->file('image')) {
            $multiple_imageDestinationPath = 'files/';
            $savedImages = []; // To store paths of all uploaded images

            foreach ($multiple_images as $multiple_image) {
                $postMultipleImage = date('YmdHis') . uniqid() . "." . $multiple_image->getClientOriginalExtension();
                $multiple_image->storeAs($multiple_imageDestinationPath, $postMultipleImage, 'public');
                $savedImages[] = "$var$multiple_imageDestinationPath$postMultipleImage";
            }

            // Convert saved images array to JSON for storage in the database
            $event->image = json_encode($savedImages);
        }

            $event->save();
            return redirect()->back()->with('success', 'Event Updated successfully!');
       }else{
        return redirect()->back()->with('error', 'Event Not Found!');
       }

       
    }

    public function event_delete($id)
    {
         // Retrieve the Product record by ID
         $product = Event::findOrFail($id);
 
         // Get the image file paths
         $mainImagePath = $product->thumbnail_image;
         $zipFilePath = $product->image;
 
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
 
         return redirect()->back()->with('success', 'Gallery Deleted Successfully');
    }

    public function updateEventStatus(Request $request, $id)
    {
        $gallery = Event::findOrFail($id);
        $gallery->show_status = $request->has('show_status') ? 'true' : 'false';
        $gallery->save();
    
        return redirect()->back()->with('success', 'Event status updated successfully!');
    }

    public function removeeventImage(Request $request)
    {
        $gallery = Event::find($request->eventId);
        if (!$gallery) {
            return response()->json(['success' => false, 'message' => 'Event not found']);
        }
        Log::info('Request Path', [
            'event_id' => $request->eventId,
            'path' => $request->imagePath,
        ]);
        $imagePath = $request->imagePath;

        if ($imagePath === $gallery->thumbnail_image) {
            // Delete thumbnail image
            if (file_exists(public_path($imagePath))) {
                unlink(public_path($imagePath)); // Delete the file
            }
            $gallery->thumbnail_image = null;
        } else {
            // Remove from multiple images
            $multipleImages = json_decode($gallery->image, true);
            if (($key = array_search($imagePath, $multipleImages)) !== false) {
                unset($multipleImages[$key]);
                if (file_exists(public_path($imagePath))) {
                    unlink(public_path($imagePath)); // Delete the file
                }
            }
            $gallery->image = json_encode(array_values($multipleImages)); // Re-encode the remaining images
        }

        $gallery->save();

        return response()->json(['success' => true, 'message' => 'Image removed successfully']);
    }
 
  
}
