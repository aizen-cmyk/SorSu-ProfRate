<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#e8f2f6">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin | SorSU ProfRate')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <script src="{{ asset('theme.js') }}"></script>
  </head>
  <body class="app-body admin-body" data-page="admin">
    <header class="app-header">
      <div class="header-inner admin-header-inner">
        <div class="header-left admin-brand">
          <span class="admin-badge">Admin</span>
          <span class="profile-name">{{ Auth::user()->name }}</span>
        </div>
        <nav class="app-nav admin-nav" aria-label="Admin navigation">
          <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">DASHBOARD</a>
          <a class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">USERS</a>
          <a class="{{ request()->routeIs('admin.people.*') ? 'active' : '' }}" href="{{ route('admin.people.index') }}">PEOPLE</a>
        </nav>
        <div class="header-actions">
          <a class="admin-back-link" href="{{ route('home') }}">Back to site</a>
          <button class="icon-button theme-toggle" type="button" aria-label="Switch to night mode" title="Switch theme">
            <svg class="sun-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path></svg>
            <svg class="night-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.2 15.2A8.5 8.5 0 0 1 8.8 3.8 8.5 8.5 0 1 0 20.2 15.2Z"></path></svg>
          </button>
          <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="admin-logout" type="submit">Log out</button>
          </form>
        </div>
      </div>
    </header>
    @yield('content')
    <script src="{{ asset('script.js') }}" defer></script>
  </body>
</html>
