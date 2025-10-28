<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title','Movie Reviews')</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
  <nav class="bg-white shadow">
    <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">
      <a href="{{ route('movies.index') }}" class="text-xl font-semibold">Movie Reviews</a>
      <a href="{{ route('movies.create') }}" class="bg-indigo-600 text-white px-3 py-2 rounded">Add Review</a>
    </div>
  </nav>

  <main class="max-w-5xl mx-auto px-4 py-8">
    @if(session('success'))
      <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded">
        {{ session('success') }}
      </div>
    @endif

    @yield('content')
  </main>

  {{-- Ensure scripts pushed by child templates are printed here --}}
  @stack('scripts')
</body>
</html>
