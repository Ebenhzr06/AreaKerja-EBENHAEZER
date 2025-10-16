<!doctype html>
<html lang="en" class="dark">
  <head>
    @include('nonuser.layouts.partials.header')
  </head>
  @php
    $whiteBg = isset($params['white_bg']) && $params['white_bg'];
  @endphp

<body class="{{ $whiteBg ? 'bg-white ' : 'bg-white' }}">

  @yield('main')
  @include('nonuser.layouts.partials.scripts')
</body>
</html>
