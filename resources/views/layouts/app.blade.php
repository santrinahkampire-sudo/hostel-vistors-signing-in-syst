<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title') - Hostel Visitors Sign-In</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  {{-- Navbar: the links shown depend on the logged in user's role --}}
  @php $role = auth()->user()->role; @endphp
  <div class="navbar">
    <span class="brand">Hostel Visitors Sign-In</span>

    @if ($role === 'guard')
      <a href="/guard" class="{{ request()->is('guard') ? 'active' : '' }}">Gate</a>
    @endif
    @if ($role === 'manager' || $role === 'admin')
      <a href="/manager" class="{{ request()->is('manager') ? 'active' : '' }}">Visits and reports</a>
    @endif
    @if ($role === 'admin')
      <a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}">Users and residents</a>
    @endif

    <span class="user">{{ auth()->user()->name }}</span>
    <form method="POST" action="/logout">
      @csrf
      <button type="submit">Sign out</button>
    </form>
  </div>

  <div class="container">
    @yield('content')
  </div>

  {{-- common.js is used by every page, then each page adds its own script --}}
  <script src="{{ asset('js/common.js') }}"></script>
  @yield('scripts')
</body>
</html>
