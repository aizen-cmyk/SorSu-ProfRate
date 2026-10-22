<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#e8f2f6">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign in | SorSU Bulan Campus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <script src="{{ asset('theme.js') }}"></script>
  </head>
  <body data-page="login" data-initial-view="{{ request()->routeIs('password.request') ? 'reset' : 'login' }}">
    <main class="page">
      <nav class="navbar login-navbar" aria-label="SorSU Bulan Campus">
        <a class="brand" href="{{ route('login') }}" aria-label="SorSU Bulan Campus">
          <img src="{{ asset('images/logo.png') }}" alt="Sorsogon State University seal">
        </a>
        <span class="campus-name">SorSU Bulan Campus</span>
      </nav>

      <section class="login-card" aria-labelledby="auth-title">
        <header class="card-heading">
          <h1 id="auth-title">Welcome back</h1>
          <p id="auth-subtitle">Sign in to SorSU ProfRate</p>
        </header>

        <div class="auth-view" id="login-view" data-auth-panel="login">
          <form class="login-form" id="login-form" action="{{ route('login.store') }}" method="POST" novalidate>
            @csrf
            <div class="form-group">
              <label for="username">Email</label>
              <div class="input-wrap">
                <svg class="input-icon" viewBox="0 0 24 24" aria-hidden="true">
                  <circle cx="12" cy="8" r="4"></circle>
                  <path d="M5 20a7 7 0 0 1 14 0"></path>
                </svg>
                <input id="username" name="email" type="email" autocomplete="username"
                  placeholder="Enter your email" aria-describedby="username-error" required>
              </div>
              <p class="field-error" id="username-error" aria-live="polite"></p>
            </div>

            <div class="form-group password-group">
              <label for="password">Password</label>
              <div class="input-wrap">
                <svg class="input-icon" viewBox="0 0 24 24" aria-hidden="true">
                  <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                  <path d="M8 10V7a4 4 0 1 1 8 0v3"></path>
                </svg>
                <input id="password" name="password" type="password" autocomplete="current-password"
                  placeholder="Enter your password" aria-describedby="password-error" required>
                <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false">
                  <svg class="eye-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                  </svg>
                </button>
              </div>
              <p class="field-error" id="password-error" aria-live="polite"></p>
              <a class="forgot-link" href="{{ route('password.request') }}" data-auth-view="reset">Forgot password?</a>
            </div>

            <div class="terms-row" id="terms-row">
              <input id="terms-checkbox" name="terms" type="checkbox" value="1" required>
              <label for="terms-checkbox">
                I agree to the
                <a href="#terms" data-open-terms="terms">Terms of Service</a> and
                <a href="#terms" data-open-terms="policies">Policies &amp; Regulations</a>
              </label>
            </div>
            <p class="field-error terms-error" id="terms-error" aria-live="polite"></p>

            <div class="guarded-action">
              <button class="login-button" id="login-button" type="submit" disabled>LOGIN</button>
            </div>
            <p class="form-message" id="form-message" aria-live="polite">@if(session('error')){{ session('error') }}@endif</p>
          </form>

          <div class="divider" aria-hidden="true"><span>or</span></div>
          <div class="social-buttons" aria-label="Other sign-in options">
            <div class="guarded-action">
              <button class="social-button" type="button" data-provider="google" disabled>
                <svg class="google-icon" viewBox="0 0 24 24" aria-hidden="true">
                  <path fill="#4285F4" d="M21.6 12.23c0-.71-.06-1.39-.18-2.05H12v3.88h5.38a4.6 4.6 0 0 1-2 3.02v2.52h3.24c1.9-1.75 2.98-4.33 2.98-7.37Z"></path>
                  <path fill="#34A853" d="M12 22c2.7 0 4.96-.9 6.62-2.4l-3.24-2.52c-.9.6-2.04.96-3.38.96-2.6 0-4.8-1.76-5.58-4.12H3.08v2.6A10 10 0 0 0 12 22Z"></path>
                  <path fill="#FBBC05" d="M6.42 13.92a6 6 0 0 1 0-3.84v-2.6H3.08a10 10 0 0 0 0 9.04l3.34-2.6Z"></path>
                  <path fill="#EA4335" d="M12 5.96c1.47 0 2.78.5 3.82 1.5l2.86-2.87C16.95 2.97 14.7 2 12 2a10 10 0 0 0-8.92 5.48l3.34 2.6C7.2 7.72 9.4 5.96 12 5.96Z"></path>
                </svg>
                <span class="button-label">Continue with Google</span>
              </button>
            </div>
            <div class="guarded-action">
              <button class="social-button" type="button" data-provider="facebook" disabled>
                <svg class="facebook-icon" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M13.5 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H7.3V13h2.8v8h3.4Z"></path>
                </svg>
                <span class="button-label">Continue with Facebook</span>
              </button>
            </div>
          </div>
          <p class="social-notice">Signing in with Google or Facebook is currently disabled. Please use your email and password.</p>
          <p class="signup-prompt">Don't have an account? <a href="#sign-up" data-auth-view="signup">Sign up</a></p>
        </div>

        <div class="auth-view" id="signup-view" data-auth-panel="signup" hidden>
          <form class="login-form" id="signup-form" action="{{ route('register') }}" method="POST" novalidate>
            @csrf
            <div class="form-group">
              <label for="signup-name">Full name</label>
              <div class="input-wrap">
                <input id="signup-name" name="name" type="text" autocomplete="name"
                  placeholder="Enter your full name" aria-describedby="signup-name-error" required>
              </div>
              <p class="field-error" id="signup-name-error" aria-live="polite"></p>
            </div>
            <div class="form-group">
              <label for="signup-email">Email</label>
              <div class="input-wrap">
                <input id="signup-email" name="email" type="email" autocomplete="email"
                  placeholder="Enter your email" aria-describedby="signup-email-error" required>
              </div>
              <p class="field-error" id="signup-email-error" aria-live="polite"></p>
            </div>
            <div class="form-group">
              <label for="signup-password">Password</label>
              <div class="input-wrap">
                <input id="signup-password" name="password" type="password" autocomplete="new-password"
                  placeholder="At least 8 characters" minlength="8"
                  aria-describedby="signup-password-error" required>
              </div>
              <p class="field-error" id="signup-password-error" aria-live="polite"></p>
            </div>
            <div class="form-group">
              <label for="signup-confirm-password">Confirm password</label>
              <div class="input-wrap">
                <input id="signup-confirm-password" name="password_confirmation" type="password"
                  autocomplete="new-password" placeholder="Re-enter your password"
                  aria-describedby="signup-confirm-password-error" required>
              </div>
              <p class="field-error" id="signup-confirm-password-error" aria-live="polite"></p>
            </div>
            <div class="terms-row" id="signup-terms-row">
              <input id="signup-terms-checkbox" name="terms" type="checkbox" value="1"
                aria-describedby="signup-terms-checkbox-error" required>
              <label for="signup-terms-checkbox">
                I agree to the
                <a href="#terms" data-open-terms="terms">Terms of Service</a> and
                <a href="#terms" data-open-terms="policies">Policies &amp; Regulations</a>
              </label>
            </div>
            <p class="field-error terms-error" id="signup-terms-checkbox-error" aria-live="polite"></p>
            <button class="login-button auth-submit" type="submit">Create account</button>
            <p class="form-message" id="signup-message" aria-live="polite"></p>
            <p class="signup-prompt">Already have an account? <a href="#login" data-auth-view="login">Log in</a></p>
          </form>
        </div>

        <div class="auth-view" id="reset-view" data-auth-panel="reset" hidden>
          <form class="login-form" id="reset-form" action="{{ route('password.email') }}" method="POST" novalidate>
            @csrf
            <div class="form-group">
              <label for="reset-email">Email</label>
              <div class="input-wrap">
                <input id="reset-email" name="email" type="email" autocomplete="email"
                  placeholder="Enter your email" aria-describedby="reset-email-error" required>
              </div>
              <p class="field-error" id="reset-email-error" aria-live="polite"></p>
            </div>
            <button class="login-button auth-submit" type="submit">Send reset link</button>
            <p class="form-message" id="reset-message" aria-live="polite"></p>
            <p class="signup-prompt"><a href="#login" data-auth-view="login">Back to login</a></p>
          </form>
        </div>

        <p class="form-message config-message" id="config-message" role="status"></p>
      </section>
    </main>

    <div class="modal-backdrop" id="terms-modal" hidden>
      <section class="terms-modal" role="dialog" aria-modal="true" aria-labelledby="terms-title">
        <header class="modal-header">
          <h2 id="terms-title">Terms of Service</h2>
          <button class="modal-close" type="button" aria-label="Close terms">&times;</button>
        </header>
        <div class="modal-tabs" role="tablist" aria-label="Terms documents">
          <button class="modal-tab" id="terms-tab" type="button" role="tab" aria-selected="true"
            aria-controls="terms-panel" tabindex="0" data-terms-tab="terms">Terms of Service</button>
          <button class="modal-tab" id="policies-tab" type="button" role="tab" aria-selected="false"
            aria-controls="policies-panel" tabindex="-1" data-terms-tab="policies">Policies &amp; Regulations</button>
        </div>
        <!-- Terms of Service: the rules users agree to follow when using SorSU ProfRate. -->
        <div class="modal-body" id="terms-panel" role="tabpanel" aria-labelledby="terms-tab" tabindex="0" data-terms-panel="terms">
          <h2>Terms of Service</h2>
          <p>By using SorSU ProfRate you agree to these terms.</p>
          <h3>WHO CAN USE THIS SITE</h3>
          <p>This site is for the SorSU Bulan Campus community. You must sign in with your own account.</p>
          <h3>YOUR ACCOUNT</h3>
          <p>Use only your own account, never share your login, and you are responsible for activity under it.</p>
          <h3>WHAT YOU MUST FOLLOW</h3>
          <ul>
            <li>Rate and comment only on professional conduct (teaching, grading, communication, behavior toward students).</li>
            <li>No personal attacks, harassment, hate speech, threats, or discrimination.</li>
            <li>Only rate people you have actually had a class or transaction with.</li>
            <li>No fake, duplicate, or spam ratings.</li>
            <li>Don't post private information (phone numbers, addresses, personal data of others).</li>
          </ul>
          <h3>YOUR CONTENT</h3>
          <p>You are responsible for what you post. You allow the site to display it, and we may edit or remove it if it breaks these terms.</p>
          <h3>RISKS OF USING THIS WEBSITE</h3>
          <ul>
            <li>Ratings and comments are personal opinions, not official evaluations by SorSU.</li>
            <li>Posts are visible to other users.</li>
            <li>False or defamatory statements can expose you to legal liability (for example, cyber libel under the Cybercrime Prevention Act of 2012).</li>
            <li>The website is provided "as is": accuracy and availability aren't guaranteed, and data may be lost or changed.</li>
          </ul>
          <h3>VIOLATIONS</h3>
          <p>Content may be removed and accounts suspended or banned for breaking these terms.</p>
        </div>
        <!-- Policies & Regulations: how the site handles user data, content and complaints. -->
        <div class="modal-body" id="policies-panel" role="tabpanel" aria-labelledby="policies-tab" tabindex="0"
          data-terms-panel="policies" hidden>
          <h2>Policies &amp; Regulations</h2>
          <p>How SorSU ProfRate handles your data, content and complaints.</p>
          <h3>DATA PRIVACY</h3>
          <p>Handled under the Data Privacy Act of 2012 (RA 10173).</p>
          <ul>
            <li>What we collect: your name, email and profile photo (from Google or Facebook), your ratings and comments, and the time you accepted these terms.</li>
            <li>Why: to run your account, show your posts, and moderate the site.</li>
            <li>Where: stored in SorSU ProfRate's MySQL database. We don't sell your data.</li>
          </ul>
          <h3>ANONYMOUS POSTS</h3>
          <p>Anonymous posts hide your name from other users. Administrators can still access account records for moderation and legal requests.</p>
          <h3>MODERATION POLICY</h3>
          <ul>
            <li>Comments may be reviewed, edited or removed without notice.</li>
            <li>Removal reasons: harassment, hate speech, threats, private information, false claims, spam, or off-topic content.</li>
            <li>Repeat violations lead to suspension or a permanent ban.</li>
          </ul>
          <h3>RATING GUIDELINES</h3>
          <p>Ratings should reflect your own experience. Duplicate ratings for the same person in the same term are not allowed.</p>
          <h3>REPORTING &amp; APPEALS</h3>
          <p>You can report a post or ask for a review of a removal or suspension by contacting the site admin at [admin email placeholder].</p>
          <h3>YOUR RIGHTS</h3>
          <p>You may ask to access, correct or delete your account data.</p>
          <h3>COMPLIANCE</h3>
          <p>This site follows SorSU policies and Philippine laws, including the Data Privacy Act of 2012 and the Cybercrime Prevention Act of 2012.</p>
          <h3>CHANGES</h3>
          <p>These policies may be updated. Continued use means you accept the changes.</p>
        </div>
        <footer class="modal-footer">
          <button class="modal-accept" type="button">I understand</button>
        </footer>
      </section>
    </div>
    <script src="{{ asset('script.js') }}" defer></script>
  </body>
</html>
