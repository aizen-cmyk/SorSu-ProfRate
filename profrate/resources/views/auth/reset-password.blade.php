<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Choose a new password | SorSU ProfRate</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <script src="{{ asset('theme.js') }}"></script>
  </head>
  <body data-page="reset">
    <main class="page">
      <nav class="navbar login-navbar" aria-label="SorSU Bulan Campus">
        <a class="brand" href="{{ route('login') }}" aria-label="SorSU Bulan Campus">
          <img src="{{ asset('images/logo.png') }}" alt="Sorsogon State University seal">
        </a>
        <span class="campus-name">SorSU Bulan Campus</span>
      </nav>
      <section class="login-card" aria-labelledby="reset-title">
        <header class="card-heading">
          <h1 id="reset-title">Choose a new password</h1>
          <p>Reset your SorSU ProfRate password</p>
        </header>
        <form class="login-form" id="password-reset-form" action="{{ route('password.update') }}" method="POST" novalidate>
          @csrf
          <input type="hidden" name="token" value="{{ $token }}">
          <div class="form-group">
            <label for="reset-password-email">Email</label>
            <div class="input-wrap">
              <input id="reset-password-email" name="email" type="email" autocomplete="email"
                value="{{ $email }}" required>
            </div>
            <p class="field-error" data-reset-error="email" aria-live="polite"></p>
          </div>
          <div class="form-group">
            <label for="new-password">New password</label>
            <div class="input-wrap">
              <input id="new-password" name="password" type="password" autocomplete="new-password"
                minlength="8" required>
            </div>
            <p class="field-error" data-reset-error="password" aria-live="polite"></p>
          </div>
          <div class="form-group">
            <label for="new-password-confirmation">Confirm new password</label>
            <div class="input-wrap">
              <input id="new-password-confirmation" name="password_confirmation" type="password"
                autocomplete="new-password" required>
            </div>
            <p class="field-error" data-reset-error="password_confirmation" aria-live="polite"></p>
          </div>
          <button class="login-button auth-submit" type="submit">Reset password</button>
          <p class="form-message" id="password-reset-message" aria-live="polite"></p>
        </form>
      </section>
    </main>
    <script src="{{ asset('script.js') }}" defer></script>
  </body>
</html>
