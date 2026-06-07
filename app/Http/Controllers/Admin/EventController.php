<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\Event;
use App\Models\Genre;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['events'] = Event::with(['genre', 'venue'])->get();

        return view('events.index')->with($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['genres'] = Genre::all();
        $data['venues'] = Venue::all();
        $data['artists'] = Artist::all();


        return view('events.create')->with($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'genre_id'          => 'required|exists:genres,id',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'short_description' => 'nullable|string',
            'amount'            => 'required|numeric|min:0',
            'date'              => 'required|date',
            'venue_id'          => 'required|exists:venues,id',
            'artist_id'          => 'required|exists:artists,id',

        ]);

        try {

            $imagePath = null;

            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')
                    ->store('events', 'public');
            }

            $event = new Event();
            $event->title = $request->title;
            $event->genre_id = $request->genre_id;
            $event->image = $imagePath;
            $event->short_description = $request->short_description;
            $event->amount = $request->amount;
            $event->date = $request->date;
            $event->artist_id = $request->artist_id;

            $event->venue_id = $request->venue_id;
            $event->save();

            return redirect()
                ->route('events.index')
                ->with('success', 'Event created successfully.');
        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong.');
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['genres'] = Genre::all();
        $data['venues'] = Venue::all();
        $data['artists'] = Artist::all();
        $data['event'] = Event::find($id);

        return view('events.edit')->with($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'genre_id'          => 'required|exists:genres,id',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'short_description' => 'nullable|string',
            'amount'            => 'required|numeric|min:0',
            'date'              => 'required|date',
            'venue_id'          => 'required|exists:venues,id',
            'artist_id'          => 'required|exists:artists,id',

        ]);

        try {

            if ($request->hasFile('image')) {

                // Delete old image
                if ($event->image && Storage::disk('public')->exists($event->image)) {
                    Storage::disk('public')->delete($event->image);
                }

                $imagePath = $request->file('image')
                    ->store('events', 'public');

                $event->image = $imagePath;
            }

            $event->title = $request->title;
            $event->genre_id = $request->genre_id;
            $event->short_description = $request->short_description;
            $event->amount = $request->amount;
            $event->date = $request->date;
            $event->artist_id = $request->artist_id;
            $event->venue_id = $request->venue_id;
            $event->save();

            return redirect()
                ->route('events.index')
                ->with('success', 'Event updated successfully.');
        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        try {

            // Delete image if exists
            if ($event->image && Storage::disk('public')->exists($event->image)) {
                Storage::disk('public')->delete($event->image);
            }

            $event->delete();

            return redirect()
                ->route('events.index')
                ->with('success', 'Event deleted successfully.');
        } catch (\Exception $e) {

            return redirect()
                ->route('events.index')
                ->with('error', 'Something went wrong.');
        }
    }
}
