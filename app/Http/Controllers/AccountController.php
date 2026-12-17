<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function reservations()
    {
        $reservations = Reservation::with('book')->where('user_id', auth()->id())->orderByDesc('reserved_at')->get();
        return view('account.reservations', compact('reservations'));
    }

    public function history()
    {
        $history = Reservation::with('book')->where('user_id', auth()->id())
            ->whereIn('status', ['returned','cancelled'])->orderByDesc('reserved_at')->get();
        return view('account.history', compact('history'));
    }

    public function profile()
    {
        return view('account.profile');
    }

    public function updateProfile(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255', 'email' => 'required|email|unique:users,email,' . auth()->id()]);
        auth()->user()->update($request->only('name','email'));
        return back()->with('success','Профиль обновлён');
    }
}