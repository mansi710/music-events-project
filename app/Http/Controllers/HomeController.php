<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Event;
use App\Models\Genre;
use App\Models\Venue;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $events = Event::with(['genre', 'venue','artist']);

        // Search by Event Name
        if ($request->filled('search')) {
            $events->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by Genre
        if ($request->filled('genre_id')) {
            $events->where('genre_id', $request->genre_id);
        }

        // Filter by Venue
        if ($request->filled('venue_id')) {
            $events->where('venue_id', $request->venue_id);
        }

        // Filter by Date
        if ($request->filled('date')) {
            $events->whereDate('date', $request->date);
        }
        if ($request->filled('artist_id')) {
            $events->where('artist_id', $request->artist_id);
        }
        $data['events'] = $events
            ->orderBy('id','desc')
            ->paginate(5)
            ->withQueryString();

        $data['genres'] = Genre::orderBy('name')->get();
        $data['venues'] = Venue::orderBy('name')->get();
        $data['artists'] = Artist::orderBy('name')->get();
        return view('home')->with($data);
    }
}
