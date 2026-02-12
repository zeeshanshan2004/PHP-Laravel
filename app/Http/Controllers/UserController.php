<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ================= INDEX =================
    public function index()
    {
        $users = User::latest()->get();
        // return $users;
        return view('user.index', compact('users'));
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'image' => 'required|image|mimes:png,jpg,jpeg'
        ]);

        $imageName = time().'_'.$request->image->getClientOriginalName();
        $request->image->move(public_path('uploads'), $imageName);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'image' => $imageName
        ]);

        return redirect()->route('user.index')->with('success', 'Saved Successfully');
    }

    // ================= SHOW =================
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('user.view', compact('user'));
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('edit', compact('user'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($request->hasFile('image')) {

            // old image delete
            if ($user->image && file_exists(public_path('uploads/'.$user->image))) {
                unlink(public_path('uploads/'.$user->image));
            }

            $imageName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('uploads'), $imageName);
            $user->image = $imageName;
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return redirect()->route('user.index')->with('success', 'Updated Successfully');
    }

    // ================= DELETE =================
    public function delete($id)
    {
        $user = User::findOrFail($id);

        if ($user->image && file_exists(public_path('uploads/'.$user->image))) {
            unlink(public_path('uploads/'.$user->image));
        }

        $user->delete();

        return redirect()->route('user.index')->with('success', 'Deleted Successfully');
    }
}
