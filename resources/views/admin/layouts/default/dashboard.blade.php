@extends('admin.layouts.default.baseof')


@section('main')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('admin.layouts.partials.sidebar')

    <div class="flex pt-16 overflow-hidden bg-white lg:ml-64">
      @include('admin.layouts.partials.navbar-dashboard')
      <div id="main-content" class="relative w-full h-full overflow-y-auto bg-white">
        <main class="p-2 lg:p-6 md:p-2 2xl:p-2" >
          @yield('content')
        </main>
      </div>
    </div>
@endsection
