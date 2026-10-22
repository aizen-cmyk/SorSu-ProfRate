@extends('layouts.admin')

@section('title', 'Admin dashboard | SorSU ProfRate')

@section('content')
    <main class="content-shell admin-content">
      <section class="admin-page-heading">
        <div>
          <p class="eyebrow">SORSOGON STATE UNIVERSITY</p>
          <h1>Dashboard</h1>
          <p>Campus directory and account overview.</p>
        </div>
      </section>
      <section class="admin-stat-grid" aria-label="User counts">
        <article class="admin-stat-card"><span>Total users</span><strong>{{ $userCount }}</strong></article>
        <article class="admin-stat-card"><span>Public accounts</span><strong>{{ $publicCount }}</strong></article>
        <article class="admin-stat-card"><span>Anonymous accounts</span><strong>{{ $anonymousCount }}</strong></article>
      </section>
      <section class="admin-stat-grid" aria-label="People counts">
        <article class="admin-stat-card"><span>Professors</span><strong>{{ $peopleCounts['professor'] }}</strong></article>
        <article class="admin-stat-card"><span>Staff</span><strong>{{ $peopleCounts['staff'] }}</strong></article>
        <article class="admin-stat-card"><span>Security guards</span><strong>{{ $peopleCounts['guard'] }}</strong></article>
      </section>
      <section class="admin-panel">
        <h2>Manage the directory</h2>
        <p>Review registered accounts or keep the campus directory current.</p>
        <div class="admin-actions">
          <a class="admin-button" href="{{ route('admin.users.index') }}">View users</a>
          <a class="admin-button" href="{{ route('admin.people.index') }}">Manage people</a>
        </div>
      </section>
    </main>
@endsection
