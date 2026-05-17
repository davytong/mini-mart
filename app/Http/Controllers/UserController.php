<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
// app/Http/Controllers/UserController.php

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    public function toggleStatus(User $user)
{
    // ❌ Prevent admin disabling self
    if ($user->id === auth()->id()) {
        return back()->with('error', 'You cannot disable your own account');
    }

    $user->update([
        'active' => !$user->active
    ]);

    return back()->with('success', 'Staff status updated successfully');
}

    // EDIT STAFF
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // UPDATE STAFF
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required|in:admin,staff',
        ]);

        $user->update([
            'name' => $request->name,
            'role' => $request->role,
        ]);

        return redirect()->route('users.index')->with('success', 'Staff updated successfully');
    }
}

