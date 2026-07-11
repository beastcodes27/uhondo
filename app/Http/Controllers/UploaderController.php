<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UploaderController extends Controller
{
    public function loginForm()
    {
        return view('uploader.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->is_uploader) {
                return redirect()->route('uploader.dashboard');
            }

            Auth::logout();
            return back()->withErrors(['email' => 'Unauthorized access.']);
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function dashboard()
    {
        $videos = Auth::user()->videos()->latest()->paginate(20);
        return view('uploader.dashboard', compact('videos'));
    }

    public function uploadForm()
    {
        $categories = Category::all();
        return view('uploader.upload', compact('categories'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'video_url' => 'required|url',
            'thumbnail_url' => 'nullable|url',
            'duration' => 'nullable|string|max:20',
        ]);

        $slug = Str::slug($request->title) . '-' . uniqid();
        $thumbnail = $request->thumbnail_url;

        if (!$thumbnail) {
            $thumbnail = $this->extractThumbnail($request->video_url, $slug);
        }

        Video::create([
            'category_id' => $request->category_id,
            'uploaded_by' => Auth::id(),
            'title' => $request->title,
            'slug' => $slug,
            'description' => $request->description,
            'video_url' => $request->video_url,
            'thumbnail_url' => $thumbnail,
            'duration' => $request->duration ?? '0:00',
        ]);

        return redirect()->route('uploader.dashboard')->with('status', 'Video uploaded successfully.');
    }

    private function extractThumbnail(string $videoUrl, string $slug): string
    {
        $thumbDir = storage_path('app/public/thumbnails');
        if (!is_dir($thumbDir)) {
            mkdir($thumbDir, 0755, true);
        }

        $outputPath = "$thumbDir/$slug.jpg";

        $ffmpeg = exec('which ffmpeg 2>/dev/null', $out, $code);

        if ($code === 0) {
            $cmd = escapeshellcmd($ffmpeg) . " -ss 5 -i " . escapeshellarg($videoUrl) . " -vframes 1 -q:v 2 " . escapeshellarg($outputPath) . " 2>/dev/null";
            exec($cmd, $ffmpegOut, $ffmpegCode);

            if ($ffmpegCode === 0 && file_exists($outputPath)) {
                return asset('storage/thumbnails/' . $slug . '.jpg');
            }
        }

        return 'https://picsum.photos/seed/' . $slug . '/320/180';
    }

        return redirect()->route('uploader.dashboard')->with('status', 'Video uploaded successfully.');
    }

    public function editVideo(Video $video)
    {
        if ($video->uploaded_by !== Auth::id()) {
            return back()->withErrors(['error' => 'Not your video.']);
        }
        $categories = Category::all();
        return view('uploader.edit', compact('video', 'categories'));
    }

    public function updateVideo(Request $request, Video $video)
    {
        if ($video->uploaded_by !== Auth::id()) {
            return back()->withErrors(['error' => 'Not your video.']);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'video_url' => 'required|url',
            'thumbnail_url' => 'nullable|url',
            'duration' => 'nullable|string|max:20',
        ]);

        $data = $request->only('title', 'description', 'category_id', 'video_url', 'duration');

        if ($request->filled('thumbnail_url')) {
            $data['thumbnail_url'] = $request->thumbnail_url;
        } elseif (!$video->thumbnail_url || $request->video_url !== $video->video_url) {
            $data['thumbnail_url'] = $this->extractThumbnail($request->video_url, $video->slug);
        }

        $video->update($data);

        return redirect()->route('uploader.dashboard')->with('status', 'Video updated.');
    }

    public function deleteVideo(Video $video)
    {
        if ($video->uploaded_by !== Auth::id()) {
            return back()->withErrors(['error' => 'Not your video.']);
        }
        $video->delete();
        return redirect()->route('uploader.dashboard')->with('status', 'Video deleted.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
