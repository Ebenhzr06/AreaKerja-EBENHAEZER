@extends('nonuser.layouts.default.baseof')
@section('main')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <div class="bg-white text-gray-800 min-h-screen flex flex-col">
      @include('nonuser.layouts.partials.navbar-dashboard')
      <div id="main-content" class="relative w-full h-full overflow-y-auto bg-white">
        <main class="">
          @yield('content')
        </main>
        @include('nonuser.layouts.partials.footer-dashboard')
      </div>
    </div>
@endsection
