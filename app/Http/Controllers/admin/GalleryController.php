<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\GalleryAcedamicYear;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


class GalleryController extends Controller
{
    public function gallery_academic_list()
    {
        $user = Auth::user();
        $gallery_academic_year = GalleryAcedamicYear::find(1);
        return view ('admin.gallery.gallery_academic_year.list',compact('user','gallery_academic_year'));
    }

    public function edit_gallery_academic($id)
    {
        $user = Auth::user();
        $gallery_academic_year = GalleryAcedamicYear::where('id',$id)->first();
        return view ('admin.gallery.gallery_academic_year.edit',compact('user','gallery_academic_year'));
    }

    public function update_gallery_academic(Request $request,$id)
    {
        $gallery_academic_year = GalleryAcedamicYear::where('id',$id)->first();
        if($gallery_academic_year){
            $request->validate([
                "gallery_academic_year" => "required",
            ]);
            $gallery_academic_year->gallery_acedamic_year = $request->gallery_academic_year;
            $gallery_academic_year->save();
            return redirect()->back()->with('success', 'Gallery Academic Year Updated successfully!');

        }else{
            return redirect()->back()->with('error', 'Data Not Found');
        }
    }

    //gallery parts
    public function gallery_list()
    {
        $user = Auth::user();
        $gallery = Gallery::orderByDesc('created_at')->get();
        return view ('admin.gallery.list',compact('user','gallery'));
    }

    public function gallery_edit($id)
    {
        $user = Auth::user();
        $gallery = Gallery::find($id);
        return view ('admin.gallery.edit',compact('user','gallery'));
    }

    public function gallery_add()
    {
        $user = Auth::user();
        $gallery_academic_year = GalleryAcedamicYear::find(1);
        return view ('admin.gallery.add',compact('user','gallery_academic_year'));
    }

    public function gallery_save(Request $request)
    {
       $request->validate([
            "gallery_academic_year_id" => "required",
            'thumbnail_image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'multiple_image.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            "gallery_name" => "required",
       ]);

       $gallery = new Gallery();
       $gallery->gallery_name = $request->gallery_name;
       $gallery->gallery_acedamic_year = $request->gallery_academic_year_id;
       $gallery->gallery_status = "true";

       $var = 'storage/app/public/';

        if ($image = $request->file('thumbnail_image')) {
            $imageDestinationPath = 'files/';
            $postImage = date('YmdHis') . uniqid() . "." . $image->getClientOriginalExtension();
            $image->storeAs($imageDestinationPath, $postImage, 'public');
            $gallery->thumbnail_image = "$var$imageDestinationPath$postImage";
        } else {
            unset($gallery->thumbnail_image);
        }

        // Handle multiple images
        if ($multiple_images = $request->file('multiple_image')) {
            $multiple_imageDestinationPath = 'files/';
            $savedImages = []; // To store paths of all uploaded images

            foreach ($multiple_images as $multiple_image) {
                $postMultipleImage = date('YmdHis') . uniqid() . "." . $multiple_image->getClientOriginalExtension();
                $multiple_image->storeAs($multiple_imageDestinationPath, $postMultipleImage, 'public');
                $savedImages[] = "$var$multiple_imageDestinationPath$postMultipleImage";
            }

            // Convert saved images array to JSON for storage in the database
            $gallery->multiple_image = json_encode($savedImages);
        }
        $gallery->save();
        return redirect()->back()->with('success', 'Gallery Added successfully!');
    }

    public function gallery_update(Request $request,$id)
    {
        $gallery = Gallery::where('id',$id)->first();
        if($gallery){
            $gallery->gallery_name = $request->gallery_name;
            $var = 'storage/app/public/';
    
            if ($image = $request->file('thumbnail_image')) {
                $imageDestinationPath = 'files/';
                $postImage = date('YmdHis') . uniqid() . "." . $image->getClientOriginalExtension();
                $image->storeAs($imageDestinationPath, $postImage, 'public');
                $gallery->thumbnail_image = "$var$imageDestinationPath$postImage";
            } else {
                unset($gallery->thumbnail_image);
            }
    
            // Handle multiple images
            if ($multiple_images = $request->file('multiple_image')) {
                $multiple_imageDestinationPath = 'files/';
                $savedImages = []; // To store paths of all uploaded images
    
                foreach ($multiple_images as $multiple_image) {
                    $postMultipleImage = date('YmdHis') . uniqid() . "." . $multiple_image->getClientOriginalExtension();
                    $multiple_image->storeAs($multiple_imageDestinationPath, $postMultipleImage, 'public');
                    $savedImages[] = "$var$multiple_imageDestinationPath$postMultipleImage";
                }
    
                // Convert saved images array to JSON for storage in the database
                $gallery->multiple_image = json_encode($savedImages);
            }
        
            $gallery->save();
            return redirect()->back()->with('success', 'Gallery Updated successfully!');
        }else{
            return redirect()->back()->with('error', 'data Not Found!');
        }
        
    }

    public function gallery_delete($id)
    {
        // Retrieve the Product record by ID
        $product = Gallery::findOrFail($id);
 
        // Get the image file paths
        $mainImagePath = $product->thumbnail_image;
        $zipFilePath = $product->multiple_image;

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

    public function updateGalleryStatus(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);
        $gallery->gallery_status = $request->has('gallery_status') ? 'true' : 'false';
        $gallery->save();
    
        return redirect()->back()->with('success', 'Gallery status updated successfully!');
    }

    public function removeImage(Request $request)
    {
        $gallery = Gallery::find($request->galleryId);
        if (!$gallery) {
            return response()->json(['success' => false, 'message' => 'Gallery not found']);
        }
        Log::info('Request Path', [
            'gallery_id' => $request->galleryId,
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
            $multipleImages = json_decode($gallery->multiple_image, true);
            if (($key = array_search($imagePath, $multipleImages)) !== false) {
                unset($multipleImages[$key]);
                if (file_exists(public_path($imagePath))) {
                    unlink(public_path($imagePath)); // Delete the file
                }
            }
            $gallery->multiple_image = json_encode(array_values($multipleImages)); // Re-encode the remaining images
        }

        $gallery->save();

        return response()->json(['success' => true, 'message' => 'Image removed successfully']);
    }


}
