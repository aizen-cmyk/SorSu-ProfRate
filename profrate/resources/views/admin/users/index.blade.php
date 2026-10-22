@extends('layouts.admin')

@section('title', 'Users | Admin | SorSU ProfRate')

@section('content')
    <main class="content-shell admin-content">
      <section class="admin-page-heading">
        <div>
          <p class="eyebrow">ADMINISTRATION</p>
          <h1>Users</h1>
          <p>Read-only account directory.</p>
        </div>
      </section>
      <section class="admin-panel">
        <form class="admin-search" method="GET" action="{{ route('admin.users.index') }}">
          <label for="user-search">Search by name or email</label>
          <div class="admin-search-row">
            <input class="profile-input" id="user-search" name="search" type="search" value="{{ $search }}"
              placeholder="Name or email">
            <button class="admin-button" type="submit">Search</button>
          </div>
        </form>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Name</th><th>Email</th><th>Role</th><th>Account type</th>
                <th>Terms accepted</th><th>Created</th>
              </tr>
            </thead>
            <tbody>
              @forelse($users as $user)
                <tr>
                  <td>{{ $user->name }}</td>
                  <td>{{ $user->email }}</td>
                  <td>{{ $user->role }}</td>
                  <td>{{ $user->account_type }}</td>
                  <td>{{ $user->terms_accepted_at?->format('Y-m-d H:i') ?? 'No' }}</td>
                  <td>{{ $user->created_at?->format('Y-m-d') }}</td>
                </tr>
              @empty
                <tr><td colspan="6">No users match this search.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="admin-pagination">{{ $users->links() }}</div>
      </section>
    </main>
@endsection
