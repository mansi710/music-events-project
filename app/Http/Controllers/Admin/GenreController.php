<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['genres'] = Genre::all();
        return view('genres.index')->with($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('genres.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:genres,name'
        ]);

        try {

            $genre = new Genre();
            $genre->name = $request->name;
            $genre->save();
            return redirect()
                ->route('genres.index')
                ->with('success', 'Genre created successfully.');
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
        $data['genre'] = Genre::find($id);
        return view('genres.edit')->with($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Genre $genre)
    {
        $request->validate([
            'name' => 'required|unique:genres,name,' . $genre->id,
        ]);

        try {
            $genre = Genre::findOrFail($genre->id);
            $genre->name = $request->name;
            $genre->save();

            return redirect()
                ->route('genres.index')
                ->with('success', 'Genre updated successfully.');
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
    public function destroy(Genre $genre)
    {
        try {

            $genre->delete();

            return redirect()
                ->route('genres.index')
                ->with('success', 'Genre deleted successfully.');
        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with('error', 'Something went wrong while deleting the genre.');
        }
    }
}
