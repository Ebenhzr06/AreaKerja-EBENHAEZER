@extends('nonuser.layouts.default.baseof')

@section('main')
@vite(['resources/css/app.css', 'resources/js/app.js'])


<main class="bg-gray-50 dark:bg-white  flex flex-col">
  <div class="">
    @yield('content')
  </div>
</main>

@endsection
