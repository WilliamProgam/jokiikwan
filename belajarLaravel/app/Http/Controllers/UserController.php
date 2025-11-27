<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function dashboard()
    {
        $users = User::all();
        return view('dashboard', ['users' => $users]);
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);
        if ($user) {
            $user->name = $request->input('username');
            if ($request->filled('password')) {
                $user->password = $request->input('password');
            }
            $user->save();
            return redirect('/dashboard')->with('success', 'User updated successfully.');
        } else {
            return redirect('/dashboard')->with('error', 'User not found.');
        }
    }

    public function delete($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return redirect('/dashboard')->with('success', 'User deleted successfully.');
        } else {
            return redirect('/dashboard')->with('error', 'User not found.');
        }
    }
}
