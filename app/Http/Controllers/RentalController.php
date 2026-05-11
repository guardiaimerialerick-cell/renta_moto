<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Client;
use App\Models\Motorcycle;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RentalController extends Controller
{
    public function create()
    {
        return view('rentar');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'motorcycle_id' => 'required|exists:motorcycles,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);

        // Find or create client
        $client = Client::firstOrCreate(
            ['email' => $request->email],
            ['name' => $request->name, 'phone' => $request->phone]
        );

        $motorcycle = Motorcycle::findOrFail($request->motorcycle_id);
        
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $days = $start->diffInDays($end);
        $total = $days * $motorcycle->price_per_day;

        Rental::create([
            'client_id' => $client->id,
            'motorcycle_id' => $motorcycle->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_price' => $total,
        ]);

        return back()->with('success', '¡Tu reserva ha sido enviada con éxito!');
    }
}
