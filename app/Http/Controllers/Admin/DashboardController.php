<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalBooks'     => Book::count(),
            'totalReaders'   => User::where('role','reader')->count(),
            'newRequests'    => Reservation::whereIn('status',['new','processing'])->count(),
            'issued'         => Reservation::where('status','issued')->count(),
            'latest'         => Reservation::with(['user','book'])->orderByDesc('reserved_at')->take(5)->get(),
        ]);
    }
}