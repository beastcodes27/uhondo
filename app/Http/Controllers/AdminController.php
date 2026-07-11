<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
        return view('admin.dashboard', compact('uploaders'));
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

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
