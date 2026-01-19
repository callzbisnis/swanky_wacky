<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\blog;
use Illuminate\support\Facades\Auth;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function guest()
    {
        $isian = blog::all();

        return view('blog.swanky-wacky', compact('isian'));
    }
    public function index()
    {
        $isian = blog::all();
        $useran = User::all();

        return view('blog.index', compact('isian', 'useran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            blog::create([
                'title' => $request->title,
                'image' => $path,
                'description' => $request->description
            ]);
        } else {
            blog::create([
                'title' => $request->title,
                'description' => $request->description
            ]);
        }

        return redirect()->route('blog.index')->with('success', 'Upload Succed');
    }

    public function createUser()
    {
        return view('User.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required|min:8',
            'role' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role
        ]);

        return redirect()->route('blog.index')->with('success', 'Account Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $isian = blog::findOrFail($id);

        return view('blog.article', compact('isian'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $isian = blog::findOrFail($id);

        return view('blog.edit', compact('isian'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required'
        ]);

        $isian = blog::findOrFail($id);

        $itemDelete = 'storage/' . $isian->image;

        if (file_exists($itemDelete) == old('image', $isian->image)) {
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('images', 'public');
                unlink($itemDelete);
                $isian->update([
                    'title' => $request->title,
                    'image' => $path,
                    'description' => $request->description
                ]);
            } else {
                $isian->update([
                    'title' => $request->title,
                    'description' => $request->description
                ]);
            }

        } else {
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('images', 'public');
                $isian->update([
                    'title' => $request->title,
                    'image' => $path,
                    'description' => $request->description
                ]);
            } else {
                $isian->update([
                    'title' => $request->title,
                    'description' => $request->description
                ]);
            }

        }

        return redirect()->route('blog.index')->with('success', 'Data Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $isian = blog::findOrFail($id);
        $isian->delete();

        $itemDelete = 'storage/' . $isian->image;
        unlink($itemDelete);

        return redirect()->route('blog.index')
            ->with('success', 'Data Erased Successfully!');
    }
}
