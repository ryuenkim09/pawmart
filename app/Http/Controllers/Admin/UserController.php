<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function edit($id)
    {
        $user = \App\Models\User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'role' => 'required|in:admin,user',
            'active' => 'required|boolean',
        ]);

        // prevent admin deactivating themselves
        if ((int) Auth::id() === $user->id && !$data['active']) {
            return redirect()->back()->with('status','You cannot deactivate your own account.');
        }

        $user->update($data);
        return redirect()->route('admin.dashboard.users')->with('status', 'User updated.');
    }

    public function destroy($id)
    {
        $user = \App\Models\User::findOrFail($id);
        // avoid deleting self
        if ((int) Auth::user()->id === (int) $id) {
            return redirect()->back()->with('status', 'Cannot delete yourself.');
        }
        $user->delete();
        return redirect()->route('admin.dashboard.users')->with('status', 'User deleted.');
    }
}
