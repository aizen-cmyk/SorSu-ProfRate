<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#e8f2f6">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>Admin sign in | SorSU ProfRate</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <script src="{{ asset('theme.js') }}"></script>
  </head>
  <body data-page="admin-login">
    <main class="page">
      <nav class="navbar login-navbar" aria-label="SorSU Bulan Campus">
        <a class="brand" href="{{ route('login') }}" aria-label="SorSU Bulan Campus">
          <img src="{{ asset('images/logo.png') }}" alt="Sorsogon State University seal">
        </a>
        <span class="campus-name">SorSU Bulan Campus</span>
      </nav>
      <section class="login-card admin-login-card" aria-labelledby="admin-title">
        <header class="card-heading">
          <h1 id="admin-title">Admin sign in</h1>
          <p>Sign in to the administration area</p>
        </header>
        <form class="login-form" id="admin-login-form" method="POST" action="{{ route('admin.login.store') }}" novalidate>
          @csrf
          <div class="form-group">
            <label for="admin-email">Email</label>
            <div class="input-wrap">
              <input id="admin-email" name="email" type="email" autocomplete="username"
                placeholder="Enter your email" required>
            </div>
          </div>
          <div class="form-group">
            <label for="admin-password">Password</label>
            <div class="input-wrap">
              <input id="admin-password" name="password" type="password" autocomplete="current-password"
                placeholder="Enter your password" required>
              <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false">
                <svg class="eye-icon" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
                  <circle cx="12" cy="12" r="3"></circle>
                </svg>
              </button>
            </div>
          </div>
          <button class="login-button auth-submit" type="submit">ADMIN SIGN IN</button>
          <p class="form-message" id="admin-login-message" aria-live="polite">
            @if(session('error')){{ session('error') }}@endif
          </p>
        </form>
      </section>
    </main>
    <script src="{{ asset('script.js') }}" defer></script>
  </body>
</html>
