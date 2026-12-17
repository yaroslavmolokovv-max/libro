<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationAdminController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $status = $request->query('status');
        $reservations = Reservation::with(['user','book'])
            ->when($q, fn($w) => $w->where(fn($s) => $s->where('order_number','like',"%$q%")->orWhereHas('user',fn($u)=>$u->where('name','like',"%$q%"))->orWhereHas('book',fn($b)=>$b->where('title','like',"%$q%"))))
            ->when($status, fn($w) => $w->where('status',$status))
            ->orderByDesc('reserved_at')->take(5)->get();
        return view('admin.reservations', compact('reservations','q','status'));
    }

    public function issue(Reservation $r)
    {
        $r->update(['status' => 'issued', 'issued_at' => now()]);
        return back();
    }

    public function reject(Reservation $r)
    {
        if ($r->book->available_copies >= 0) $r->book->increment('available_copies');
        $r->update(['status' => 'cancelled']);
        return back();
    }
}