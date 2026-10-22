<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#e8f2f6">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SorSU ProfRate')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <script src="{{ asset('theme.js') }}"></script>
  </head>
  <body class="app-body" data-page="@yield('page', 'main')">
    <header class="app-header">
      <div class="header-inner">
        <div class="header-left">
          <div class="dropdown profile-dropdown">
            <button class="profile-button dropdown-trigger" type="button" aria-expanded="false">
              <img class="avatar" src="{{ Auth::user()->avatar_url ?: asset('images/logo.png') }}" alt="">
              <span class="profile-name">{{ Auth::user()->name }}</span>
              <span class="chevron" aria-hidden="true">⌄</span>
            </button>
            <div class="dropdown-menu" hidden>
              <a href="#profile" data-open-profile>My profile</a>
              <a href="#ratings">My ratings</a>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log out</button>
              </form>
            </div>
          </div>
        </div>

        <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>

        <nav class="app-nav" aria-label="Main navigation">
          <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>HOME</a>
          <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>ABOUT</a>
          <a class="{{ request()->routeIs('courses') ? 'active' : '' }}" href="{{ route('courses') }}" @if(request()->routeIs('courses')) aria-current="page" @endif>COURSES</a>
        </nav>

        <div class="header-actions">
          <button class="icon-button theme-toggle" type="button" aria-label="Switch to night mode" title="Switch theme">
            <svg class="sun-icon" viewBox="0 0 24 24" aria-hidden="true">
              <circle cx="12" cy="12" r="4"></circle>
              <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path>
            </svg>
            <svg class="night-icon" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M20.2 15.2A8.5 8.5 0 0 1 8.8 3.8 8.5 8.5 0 1 0 20.2 15.2Z"></path>
            </svg>
          </button>
          <div class="dropdown settings-dropdown">
            <button class="icon-button dropdown-trigger" type="button" aria-label="Settings" aria-expanded="false">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="3"></circle>
                <path d="m19.4 15 .1.1a1.7 1.7 0 0 1-2.4 2.4L17 17.4a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 0 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 1 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 0 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 1 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V2a1.7 1.7 0 0 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 1 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 0 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.9Z"></path>
              </svg>
            </button>
            <div class="dropdown-menu dropdown-menu-right" hidden>
              <a href="#account">Account</a>
              <a href="#privacy">Privacy</a>
              <a href="#help">Help</a>
            </div>
          </div>
        </div>
      </div>
    </header>

    @yield('content')

    <div class="modal-backdrop" id="profile-modal" hidden>
      <section class="terms-modal profile-modal" role="dialog" aria-modal="true" aria-labelledby="profile-title">
        <header class="modal-header">
          <h2 id="profile-title">My profile</h2>
          <button class="modal-close" type="button" aria-label="Close profile">&times;</button>
        </header>
        <form id="profile-form" action="{{ route('profile.update') }}" method="POST">
          @csrf
          @method('PATCH')
          <div class="modal-body">
            <div class="form-group">
              <label for="profile-name-input">Display name</label>
              <input class="profile-input" id="profile-name-input" name="name" type="text"
                value="{{ Auth::user()->name }}" maxlength="255" required>
              <p class="field-error" data-profile-error="name" aria-live="polite"></p>
            </div>
            <div class="form-group">
              <label for="profile-account-type">Profile visibility</label>
              <select class="profile-input" id="profile-account-type" name="account_type" required>
                <option value="public" @selected(Auth::user()->account_type === 'public')>Public (show my name)</option>
                <option value="anonymous" @selected(Auth::user()->account_type === 'anonymous')>Anonymous (hide my name from other users)</option>
              </select>
            </div>
            <p class="form-message" id="profile-message" aria-live="polite"></p>
          </div>
          <footer class="modal-footer">
            <button class="modal-accept profile-save" type="submit">Save profile</button>
          </footer>
        </form>
      </section>
    </div>

    <script src="{{ asset('script.js') }}" defer></script>
  </body>
</html>
