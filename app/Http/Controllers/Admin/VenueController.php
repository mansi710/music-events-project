<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['venues'] = Venue::all();
        return view('venues.index')->with($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('venues.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:venues,name',
            'address' => 'required',
            'contact_number' => 'required|digits_between:10,15',

        ]);

        try {

            $venue = new Venue();
            $venue->name = $request->name;
            $venue->address = $request->address;
            $venue->contact_number = $request->contact_number;

            $venue->save();
            return redirect()
                ->route('venues.index')
                ->with('success', 'Venue created successfully.');
        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again.');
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
        $data['venue'] = Venue::find($id);
        return view('venues.edit')->with($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Venue $venue)
    {
        $request->validate([
            'name' => 'required|unique:venues,name,' . $venue->id,
            'address' => 'required',
            'contact_number' => 'required|digits_between:10,15',
        ]);

        try {
            $venue = Venue::findOrFail($venue->id);
            $venue->name = $request->name;
            $venue->address = $request->address;
            $venue->contact_number = $request->contact_number;

            $venue->save();

            return redirect()
                ->route('venues.index')
                ->with('success', 'Venue updated successfully.');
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
    public function destroy(Venue $venue)
    {
        try {

            $venue->delete();

            return redirect()
                ->route('venues.index')
                ->with('success', 'Venue deleted successfully.');
        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with('error', 'Something went wrong while deleting the Venue.');
        }
    }
}
