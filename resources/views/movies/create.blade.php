@extends('layouts.app')

@section('title','Add Review')

@section('content')
<div class="bg-white p-6 rounded shadow">
  <h1 class="text-xl font-semibold mb-4">Add Movie Review</h1>

  @if ($errors->any())
    <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded">
      <ul class="list-disc pl-5">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form id="movieForm" action="{{ route('movies.store') }}" method="POST">
    @csrf

    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Movie Title</label>
      <input type="text" name="title" value="{{ old('title') }}" maxlength="255" required
             class="w-full border px-3 py-2 rounded" />
    </div>

    {{-- Star rating UI --}}
    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Star Rating</label>
      <div id="starRating" class="flex space-x-1" role="radiogroup" aria-label="Star rating">
        {{-- Render 5 star buttons (value 1..5) --}}
        @for($i = 1; $i <= 5; $i++)
          <button type="button" class="star-btn" data-value="{{ $i }}" aria-checked="false" role="radio" title="{{ $i }} star">
            <svg class="w-8 h-8 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
              <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.955a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.955c.3.921-.755 1.688-1.54 1.118L10 13.347l-3.37 2.448c-.784.57-1.838-.197-1.539-1.118l1.286-3.955a1 1 0 00-.364-1.118L2.642 9.382c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.287-3.955z"/>
            </svg>
          </button>
        @endfor
      </div>

      {{-- Hidden input that will be submitted --}}
      <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating', '') }}" required>
    </div>

    <div class="mb-4">
      <label class="block text-sm font-medium mb-1">Review Content</label>
      <textarea name="review" rows="6" required class="w-full border px-3 py-2 rounded">{{ old('review') }}</textarea>
    </div>

    <div class="flex space-x-2">
      <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Save</button>
      <a href="{{ route('movies.index') }}" class="px-4 py-2 border rounded">Cancel</a>
    </div>
  </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const stars = Array.from(document.querySelectorAll('#starRating .star-btn'));
  const ratingInput = document.getElementById('ratingInput');
  const form = document.getElementById('movieForm');

  function setRating(rating) {
    // store
    ratingInput.value = rating;
    // visually update
    stars.forEach(s => {
      const v = Number(s.dataset.value);
      const svg = s.querySelector('svg');
      if (v <= rating) {
        svg.classList.add('text-yellow-400');
        svg.classList.remove('text-gray-300');
        s.setAttribute('aria-checked','true');
      } else {
        svg.classList.remove('text-yellow-400');
        svg.classList.add('text-gray-300');
        s.setAttribute('aria-checked','false');
      }
    });
  }

  // click & hover handlers
  stars.forEach(star => {
    star.addEventListener('click', () => setRating(Number(star.dataset.value)));
    star.addEventListener('mouseenter', () => {
      const val = Number(star.dataset.value);
      stars.forEach(s => {
        const svg = s.querySelector('svg');
        if (Number(s.dataset.value) <= val) {
          svg.classList.add('text-yellow-400'); svg.classList.remove('text-gray-300');
        } else {
          svg.classList.remove('text-yellow-400'); svg.classList.add('text-gray-300');
        }
      });
    });
  });

  document.getElementById('starRating').addEventListener('mouseleave', () => {
    setRating(Number(ratingInput.value) || 0);
  });

  // final safety: before submitting, log the rating and ensure value > 0
  form.addEventListener('submit', (e) => {
    // debug log (open browser console to see this)
    console.log('Submitting rating:', ratingInput.value);
    if (!ratingInput.value) {
      // prevent accidental submit without rating — remove this block if you want server to handle validation
      e.preventDefault();
      alert('Please select a star rating before submitting.');
    }
  });

  // initialize (if old value present)
  if (ratingInput.value) {
    setRating(Number(ratingInput.value));
  } else {
    setRating(0);
  }
});
</script>
@endpush
