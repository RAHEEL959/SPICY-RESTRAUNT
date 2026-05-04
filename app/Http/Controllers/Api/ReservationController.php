<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\Table;
use App\Models\Reservation;
use Illuminate\Support\Facades\Validator;

class ReservationController extends Controller
{
    // Fetch all restaurant branches
    public function getBranches()
    {
        $branches = Branch::all();
        return response()->json($branches);
    }

    // Check which tables are free for a specific branch, date, and time
    public function checkAvailability(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'branch_id' => 'required|exists:branches,id',
            'res_date'  => 'required|date|after_or_equal:today',
            'res_time'  => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Get IDs of tables already booked for this slot
        $bookedTableIds = Reservation::where('branch_id', $request->branch_id)
            ->where('res_date', $request->res_date)
            ->where('res_time', $request->res_time)
            ->whereIn('status', ['confirmed', 'pending'])
            ->pluck('table_id');

        // Fetch all tables for the branch and append availability status
        $tables = Table::where('branch_id', $request->branch_id)->get()->map(function($table) use ($bookedTableIds) {
            $table->is_available = !$bookedTableIds->contains($table->id);
            return $table;
        });

        return response()->json($tables);
    }

    // Confirm and save the reservation
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'branch_id'    => 'required|exists:branches,id',
            'table_id'     => 'required|exists:tables,id',
            'res_date'     => 'required|date|after_or_equal:today',
            'res_time'     => 'required',
            'total_guests' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Double-check to prevent double booking race conditions
        $isAlreadyBooked = Reservation::where('table_id', $request->table_id)
            ->where('res_date', $request->res_date)
            ->where('res_time', $request->res_time)
            ->whereIn('status', ['confirmed', 'pending'])
            ->exists();

        if ($isAlreadyBooked) {
            return response()->json(['message' => 'This table was just taken! Please choose another.'], 409);
        }

        $reservation = Reservation::create([
            'user_id'      => auth()->id(),
            'branch_id'    => $request->branch_id,
            'table_id'     => $request->table_id,
            'res_date'     => $request->res_date,
            'res_time'     => $request->res_time,
            'total_guests' => $request->total_guests,
            'status'       => 'confirmed'
        ]);

        return response()->json([
            'message' => 'Table Reserved Successfully',
            'reservation' => $reservation->load(['branch', 'table'])
        ]);
    }

    // Fetch the logged-in user's reservation history
    public function userReservations()
    {
        $reservations = Reservation::with(['branch', 'table'])
            ->where('user_id', auth()->id())
            ->orderBy('res_date', 'desc')
            ->orderBy('res_time', 'desc')
            ->get();

        return response()->json($reservations);
    }
}