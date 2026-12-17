<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserAdminController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $role = $request->query('role');
        $users = User::query()
            ->when($q, fn($w) => $w->where(fn($s) => $s->where('name','like',"%$q%")->orWhere('email','like',"%$q%")))
            ->when($role, fn($w) => $w->where('role',$role))
            ->paginate(10);
        return view('admin.users', compact('users','q','role'));
    }

    public function updateRole(Request $request, User $user)
    {
        $user->update(['role' => $request->validate(['role' => 'required|in:reader,librarian,admin'])['role']]);
        return back();
    }

    public function destroy(User $user)
    {
        if ($user->id !== auth()->id()) $user->delete();
        return back();
    }
}