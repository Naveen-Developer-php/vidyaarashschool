<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\News;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function news_list()
    {
        $user = Auth::user();
        $news = News::orderByDesc('created_at')->get();
        return view ('admin.news.list',compact('user','news'));
    }

    public function news_add()
    {
        $user = Auth::user();
        return view ('admin.news.add',compact('user'));
    }

    public function save_news(Request $request)
    {
        $request->validate([
            "news_image" => "required|mimes:jpg,png,jpeg",
            "news_name" => "required",
            "description" => "required",
        ]);

        $news = new News();
        $news->news_name = $request->news_name;
        $news->description = $request->description;
        $news->news_status = "true";
        $news->view_status = "false";

        $var = 'storage/app/public/';

        if ($image = $request->file('news_image')) {
            $imageDestinationPath = 'files/';
            $postImage = date('YmdHis') . uniqid() . "." . $image->getClientOriginalExtension();
            $image->storeAs($imageDestinationPath, $postImage, 'public');
            $news->news_image = "$var$imageDestinationPath$postImage";
        } else {
            unset($news->news_image);
        }
        $news->save();
        return redirect()->back()->with('success', 'News Added successfully!');

    }

    public function news_delete($id)
    {
         // Retrieve the Product record by ID
         $news = News::findOrFail($id);
 
         // Get the image file paths
         $mainImagePath = $news->news_image;
 
         // Delete the main image file from storage
         if ($mainImagePath && Storage::disk('public')->exists(str_replace('storage/app/public/', '', $mainImagePath))) {
             Storage::disk('public')->delete(str_replace('storage/app/public/', '', $mainImagePath));
         }
 
         // Delete the product record from the database
         $news->delete();
 
         return redirect()->back()->with('success', 'News Deleted Successfully');
    }

    public function updateNewsStatus(Request $request, $id)
    {
        $news = News::findOrFail($id);
        $news->news_status = $request->has('news_status') ? 'true' : 'false';
        $news->save();
    
        return redirect()->back()->with('success', 'News status updated successfully!');
    }

    public function news_edit($id)
    {
        $user = Auth::user();
        $news = News::where('id',$id)->first();

        return view ('admin.news.edit',compact('user','news'));
    }

    public function update_news(Request $request,$id)
    {
        $news = News::where('id',$id)->first();
        if($news){
            $news->news_name = $request->news_name;
            $news->description = $request->description;
    
            $var = 'storage/app/public/';
    
            if ($image = $request->file('news_image')) {
                $imageDestinationPath = 'files/';
                $postImage = date('YmdHis') . uniqid() . "." . $image->getClientOriginalExtension();
                $image->storeAs($imageDestinationPath, $postImage, 'public');
                $news->news_image = "$var$imageDestinationPath$postImage";
            } else {
                unset($news->news_image);
            }
            $news->save();
            return redirect()->back()->with('success', 'News Updated successfully!');
        }else{
            return redirect()->back()->with('error', 'data not found!');
        }
    }
}
