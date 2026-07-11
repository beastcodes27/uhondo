<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->is_admin) {
                return redirect()->route('admin.dashboard');
            }

            Auth::logout();
            return back()->withErrors(['email' => 'Unauthorized access.']);
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function dashboard()
    {
        $uploaders = User::where('is_uploader', true)->get();
        $videos = Video::latest()->paginate(20);
        return view('admin.dashboard', compact('uploaders', 'videos'));
    }

    public function passwordForm()
    {
        return view('admin.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|min:8|confirmed',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.dashboard')->with('status', 'Password changed successfully.');
    }

    public function uploaders()
    {
        $uploaders = User::where('is_uploader', true)->get();
        return view('admin.uploaders', compact('uploaders'));
    }

    public function createUploaderForm()
    {
        return view('admin.uploader-create');
    }

    public function createUploader(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_uploader' => true,
        ]);

        return redirect()->route('admin.uploaders')->with('status', 'Uploader created successfully.');
    }

    public function deleteUploader(User $user)
    {
        if (!$user->is_uploader) {
            return back()->withErrors(['error' => 'User is not an uploader.']);
        }
        $user->delete();
        return redirect()->route('admin.uploaders')->with('status', 'Uploader deleted.');
    }

    public function categories()
    {
        $categories = Category::all();
        return view('admin.categories', compact('categories'));
    }

    public function createCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => str($request->name)->slug(),
        ]);

        return redirect()->route('admin.categories')->with('status', 'Category created.');
    }

    public function deleteCategory(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories')->with('status', 'Category deleted.');
    }

    public function uploadForm()
    {
        $categories = Category::all();
        return view('admin.upload', compact('categories'));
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

        return redirect()->route('admin.dashboard')->with('status', 'Video uploaded successfully.');
    }

    public function editVideo(Video $video)
    {
        $categories = Category::all();
        return view('admin.video-edit', compact('video', 'categories'));
    }

    public function updateVideo(Request $request, Video $video)
    {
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

        return redirect()->route('admin.dashboard')->with('status', 'Video updated.');
    }

    public function deleteVideo(Video $video)
    {
        $video->delete();
        return redirect()->route('admin.dashboard')->with('status', 'Video deleted.');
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

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
