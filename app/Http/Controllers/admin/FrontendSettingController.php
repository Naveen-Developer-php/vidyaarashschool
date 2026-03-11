<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Banner;
use App\Models\HomeVideo;
use Illuminate\Support\Facades\Storage;


class FrontendSettingController extends Controller
{
    public function banner_list()
    {
        $user = Auth::user();
        $banner = Banner::orderByDesc('created_at')->get();
        $video = HomeVideo::find(1);

        return view ('admin.frontend_setting.banner_list',compact('user','banner','video'));
    }

    public function banner_add()
    {
        $user = Auth::user();
        return view ('admin.frontend_setting.banner_add',compact('user'));
    }

    public function save_banner(Request $request)
    {
        $request->validate([
            "banner_image" => "required|mimes:jpg,png,jpeg|max:2048",
        ]);

        $banner = new Banner();
        $var = 'storage/app/public/';

        if ($image = $request->file('banner_image')) {
            $imageDestinationPath = 'files/';
            $postImage = date('YmdHis') . uniqid() . "." . $image->getClientOriginalExtension();
            $image->storeAs($imageDestinationPath, $postImage, 'public');
            $banner->banner_image = "$var$imageDestinationPath$postImage";
        } else {
            unset($banner->banner_image);
        }
        $banner->save();
        return redirect()->back()->with('success', 'Banner Image Added successfully!');

    }

    public function banner_delete($id)
    {
         // Retrieve the Product record by ID
         $banner = Banner::findOrFail($id);
 
         // Get the image file paths
         $mainImagePath = $banner->banner_image;
 
         // Delete the main image file from storage
         if ($mainImagePath && Storage::disk('public')->exists(str_replace('storage/app/public/', '', $mainImagePath))) {
             Storage::disk('public')->delete(str_replace('storage/app/public/', '', $mainImagePath));
         }
 
         // Delete the product record from the database
         $banner->delete();
 
         return redirect()->back()->with('success', 'Banner Image Deleted Successfully');
    }

    //home video parts
    public function video_edit($id)
    {
        $user = Auth::user();
        $video = HomeVideo::find($id);
        return view ('admin.frontend_setting.video_link_edit',compact('user','video'));
    }

    public function update_video(Request $request,$id)
    {
        $video = HomeVideo::where('id',$id)->first();
        if($video){
            $request->validate([
                "video" => "required",
            ]);
            $video->home_video = $request->video;
            $video->save();
            return redirect()->back()->with('success', 'Video Link Updated successfully!');
        }else{
            return redirect()->back()->with('error', 'Data Not Found');
        }
    }

}
