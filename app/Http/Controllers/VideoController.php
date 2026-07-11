<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $categories = Category::with('videos')->get();
        $videos = Video::latest()->paginate(24);
        return view('videos.index', compact('categories', 'videos'));
    }

    public function show(Video $video)
    {
        $video->increment('views');
        $related = Video::where('category_id', $video->category_id)
            ->where('id', '!=', $video->id)
            ->limit(12)
            ->get();
        return view('videos.show', compact('video', 'related'));
    }

    public function category(Category $category)
    {
        $videos = $category->videos()->latest()->paginate(24);
        return view('videos.index', compact('category', 'videos'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $videos = Video::where('title', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->latest()
            ->paginate(24);
        return view('videos.index', compact('videos', 'query'));
    }
}
