<footer class="site-footer">
  <div class="site-footer-inner">
    <section class="footer-column" aria-labelledby="footer-about-heading">
      <h2 class="footer-heading" id="footer-about-heading">About ProfRate</h2>
      <p>SorSU ProfRate is a student-made site where students of SorSU Bulan Campus rate and comment on professors, staff and security guards.</p>
      <p>Every rating is stored with its author and the average score of each person is shown on their card.</p>
    </section>

    <section class="footer-column" aria-labelledby="footer-links-heading">
      <h2 class="footer-heading" id="footer-links-heading">Quick Links</h2>
      <ul class="footer-links">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('about') }}">About</a></li>
        <li><a href="{{ route('courses') }}">Courses</a></li>
        <li><a href="#terms">Terms of Service</a></li>
        <li><a href="#policies">Policies &amp; Regulations</a></li>
      </ul>
    </section>

    <section class="footer-column" aria-labelledby="footer-contact-heading">
      <h2 class="footer-heading" id="footer-contact-heading">Contact</h2>
      @if (config('admin.email'))
        <p class="footer-contact">
          <a href="mailto:{{ config('admin.email') }}">{{ config('admin.email') }}</a>
        </p>
      @endif
      <p>Questions about the directory or your account can be sent to the site administrator.</p>
    </section>
  </div>

  <div class="site-footer-bottom">
    <p>&copy; 2026 SorSU ProfRate. A student project. Not an official website of Sorsogon State University.</p>
  </div>
</footer>
