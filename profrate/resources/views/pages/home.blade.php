@extends('layouts.site')

@section('title', 'SorSU ProfRate | Home')
@section('page', 'main')
@section('hero_eyebrow', 'SorSU Bulan Campus')
@section('hero_title', 'SorSU ProfRate')

@section('content')
    @php
        $ratingLabels = [
            1 => 'Poor',
            2 => 'Fair',
            3 => 'Good',
            4 => 'Very good',
            5 => 'Excellent',
        ];
    @endphp

    <main class="content-shell">
      <section class="directory-toolbar" aria-label="Search and filter the campus directory">
        <label class="directory-search" for="directory-search">
          <span class="visually-hidden">Search the campus directory</span>
          <input type="search" id="directory-search" name="directory-search"
            placeholder="Search by name, subject or role" autocomplete="off">
        </label>
        <div class="filter-chips" id="directory-filters" role="group" aria-label="Filter by group"></div>
      </section>

      <section class="staff-section" aria-labelledby="staff-section-title">
        <div class="section-heading">
          <div>
            <p class="eyebrow">OUR CAMPUS COMMUNITY</p>
            <h2 id="staff-section-title">Staffs &amp; Security Guards</h2>
          </div>
        </div>
        <div class="people-row">
          <h2>STAFFS / REGISTRAR</h2>
          <div class="horizontal-strip" id="staff-list" aria-label="Staff members"></div>
        </div>
        <div class="people-row">
          <h2>SECURITY GUARDS</h2>
          <div class="horizontal-strip" id="guard-list" aria-label="Security guards"></div>
        </div>
      </section>

      <section class="professor-section" aria-labelledby="professor-heading">
        <div class="section-heading">
          <div>
            <p class="eyebrow">DISCOVER &amp; RATE</p>
            <h2 id="professor-heading">Professors of SorSU Bulan Campus</h2>
          </div>
        </div>
        <p class="data-notice" id="data-notice" role="status"></p>
        <div class="group-list" id="professor-list"></div>
        <p class="data-notice" id="no-results" role="status" hidden>No one matches that search.</p>
      </section>
    </main>

    <div class="detail-backdrop" id="detail-backdrop" data-close-detail></div>

    <aside class="detail-panel" id="detail-panel" aria-labelledby="detail-name" aria-hidden="true">
      <header class="detail-header">
        <button class="detail-close" type="button" aria-label="Close details" data-close-detail>&times;</button>

        <div class="detail-identity">
          <img class="detail-photo" id="detail-photo" src="/images/placeholder-person.png" alt="">
          <div class="detail-heading">
            <h2 id="detail-name"></h2>
            <p class="detail-role" id="detail-role"></p>
            <p class="detail-group" id="detail-group" hidden></p>
          </div>
        </div>

        <div class="detail-score" id="detail-score">
          <span class="detail-score-star" id="detail-score-star" aria-hidden="true">&star;</span>
          <span class="detail-score-value" id="detail-score-value"></span>
          <span class="detail-score-count" id="detail-score-count"></span>
        </div>
      </header>

      <div class="detail-body">
        <form class="review-form" id="review-form" novalidate>
          <h3 class="detail-section-title">Your rating</h3>

          <div class="rating-field">
            <div class="rating-stars" id="rating-stars" role="radiogroup" aria-labelledby="rating-caption">
              @foreach ($ratingLabels as $value => $label)
                <input type="radio" id="rating-{{ $value }}" name="rating" value="{{ $value }}"
                  data-rating-label="{{ $label }}"
                  aria-label="{{ $value }} {{ $value > 1 ? 'stars' : 'star' }}: {{ $label }}"
                  required>
                <label for="rating-{{ $value }}" title="{{ $label }}"><span aria-hidden="true">&star;</span></label>
              @endforeach
            </div>
            <p class="rating-caption" id="rating-caption" aria-live="polite">Select a rating</p>
            <p class="field-error" id="rating-error" aria-live="polite"></p>
          </div>

          <div class="comment-field">
            <label for="review-comment">Comment</label>
            <textarea id="review-comment" name="comment" rows="4" maxlength="500"
              placeholder="Share your experience (optional)"></textarea>
            <p class="char-counter" id="comment-counter">0/500</p>
          </div>

          <p class="review-message" id="review-message" aria-live="polite"></p>

          <div class="review-actions">
            <button class="review-submit" id="review-submit" type="submit">Submit review</button>
            <button class="review-delete" id="review-delete" type="button" hidden>Delete my review</button>
          </div>
        </form>

        <section class="review-list-section" aria-labelledby="review-list-title">
          <h3 class="detail-section-title" id="review-list-title">Reviews</h3>
          <ul class="review-list" id="review-list"></ul>
          <p class="review-empty" id="review-empty" hidden>No reviews yet. Be the first to rate.</p>
        </section>
      </div>
    </aside>
@endsection
