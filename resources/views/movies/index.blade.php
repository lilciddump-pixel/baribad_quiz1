@extends('layouts.app')

@section('title','All Movie Reviews')

@section('content')
<div class="space-y-4">
  <div class="flex justify-between items-center">
    <h1 class="text-2xl font-bold">All Movie Reviews</h1>
    <a href="{{ route('movies.create') }}" class="bg-indigo-600 text-white px-3 py-2 rounded">New Review</a>
  </div>

  <div class="grid gap-4">
    @forelse($movies as $movie)
      <div class="bg-white p-4 rounded shadow">
        <div class="flex justify-between items-start">
          <div>
            <h2 class="text-lg font-semibold">{{ $movie->title }}</h2>
            <div class="mt-1">
              @include('movies._stars', ['rating' => $movie->rating])
            </div>
          </div>

          <div class="text-sm text-gray-500">
            <div>Posted: {{ $movie->created_at->format('M d, Y') }}</div>
            <div class="mt-2 flex space-x-2">
              <a href="{{ route('movies.show', $movie) }}" class="px-2 py-1 border rounded">View</a>
              <a href="{{ route('movies.edit', $movie) }}" class="px-2 py-1 border rounded">Edit</a>
              <form action="{{ route('movies.destroy', $movie) }}" method="POST" onsubmit="return confirm('Delete this review?');">
                @csrf @method('DELETE')
                <button type="submit" class="px-2 py-1 border rounded text-red-600">Delete</button>
              </form>
            </div>
          </div>
        </div>

        <p class="mt-3 text-gray-700">{{ Str::limit($movie->review, 300) }}</p>
      </div>
    @empty
      <div class="bg-white p-6 rounded shadow text-gray-600">No reviews yet. Be the first to add one!</div>
    @endforelse
  </div>

  <div class="mt-6">
    {{ $movies->links() }}
  </div>
</div>
@endsection
