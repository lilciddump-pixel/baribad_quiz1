@extends('layouts.app')

@section('title',$movie->title)

@section('content')
<div class="bg-white p-6 rounded shadow">
  <h1 class="text-2xl font-semibold">{{ $movie->title }}</h1>
  <div class="mt-2">@include('movies._stars', ['rating' => $movie->rating])</div>
  <p class="mt-4 text-gray-700 whitespace-pre-wrap">{{ $movie->review }}</p>

  <div class="mt-6 flex space-x-2">
    <a href="{{ route('movies.edit', $movie) }}" class="px-3 py-2 border rounded">Edit</a>
    <a href="{{ route('movies.index') }}" class="px-3 py-2 border rounded">Back</a>
  </div>
</div>
@endsection
