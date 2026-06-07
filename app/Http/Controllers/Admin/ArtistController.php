<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['artists'] = Artist::all();
        return view('artists.index')->with($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('artists.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'name' => 'required|string|max:255|unique:artists,name'
        ]);

        try {

            $artist = new Artist();
            $artist->name = $request->name;
            $artist->save();
            return redirect()
                ->route('artists.index')
                ->with('success', 'Artist created successfully.');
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
         $data['artist'] = Artist::find($id);
        return view('artists.edit')->with($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Artist $artist)
    {
        $request->validate([
            'name' => 'required|unique:artists,name,' . $artist->id,
        ]);

        try {
            $artist = Artist::findOrFail($artist->id);
            $artist->name = $request->name;
            $artist->save();

            return redirect()
                ->route('artists.index')
                ->with('success', 'Artist updated successfully.');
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
  public function destroy(Artist $artist)
    {
        try {

            $artist->delete();

            return redirect()
                ->route('artists.index')
                ->with('success', 'Artist deleted successfully.');
        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with('error', 'Something went wrong while deleting the Artist.');
        }
    }
}
