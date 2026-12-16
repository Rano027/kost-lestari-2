<?php

namespace App\Http\Controllers;

use App\Models\Room;

class HomeController extends Controller
{
    public function index()
    {
        $rooms = Room::where('status', 'available')
            ->get()
            ->sortBy('room_number', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        return view('welcome', compact('rooms'));
    }

    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }
}