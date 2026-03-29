<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Reservation;

class ReservationController extends Controller
{
    public function index()
    {
        $rooms = Room::all();
        $reservations = Reservation::with('room')
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return view('rooms.index', compact('rooms', 'reservations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'room_id' => 'required',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        $exists = Reservation::where('room_id', $request->room_id)
            ->where('date', $request->date)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('start_time', '<=', $request->start_time)
                          ->where('end_time', '>=', $request->end_time);
                    });
            })
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'error' => 'Cette salle est déjà réservée sur ce créneau.'
            ]);
        }

        Reservation::create($request->all());

        return back()->with('success', 'Réservation créée !');
    }
}