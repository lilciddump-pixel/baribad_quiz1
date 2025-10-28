<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    // 📁 index: resources/views/movies/index.blade.php
    public function index()
    {
        $movies = Movie::orderBy('created_at', 'desc')->paginate(10);
        return view('movies.index', compact('movies'));
    }

    // 📁 create: resources/views/movies/create.blade.php
    public function create()
    {
        return view('movies.create');
    }

    // 📁 store: handle form submission from create
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string',
        ]);

        Movie::create($validated);

        return redirect()->route('movies.index')->with('success', 'Movie review created successfully.');
    }

    // 📁 show: resources/views/movies/show.blade.php
    public function show(Movie $movie)
    {
        return view('movies.show', compact('movie'));
    }

    // 📁 edit: resources/views/movies/edit.blade.php
    public function edit(Movie $movie)
    {
        return view('movies.edit', compact('movie'));
    }

    // 📁 update: handle form submission from edit
    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string',
        ]);

        $movie->update($validated);

        return redirect()->route('movies.index')->with('success', 'Movie review updated successfully.');
    }

    // 📁 destroy: delete record
    public function destroy(Movie $movie)
    {
        $movie->delete();
        return redirect()->route('movies.index')->with('success', 'Movie review deleted successfully.');
    }
}
