@extends('layouts.admin')

@section('title', 'People | Admin | SorSU ProfRate')

@section('content')
    <main class="content-shell admin-content">
      <section class="admin-page-heading">
        <div>
          <p class="eyebrow">ADMINISTRATION</p>
          <h1>People</h1>
          <p>Manage professors, staff and security guards.</p>
        </div>
        <a class="admin-button" href="{{ route('admin.people.create') }}">Add person</a>
      </section>
      @if(session('status'))
        <p class="admin-flash" role="status">{{ session('status') }}</p>
      @endif
      <section class="admin-panel">
        <form class="admin-filter" method="GET" action="{{ route('admin.people.index') }}">
          <label for="people-category">Category</label>
          <select class="profile-input" id="people-category" name="category">
            <option value="">All categories</option>
            <option value="professor" @selected($category === 'professor')>Professors</option>
            <option value="staff" @selected($category === 'staff')>Staff</option>
            <option value="guard" @selected($category === 'guard')>Security guards</option>
          </select>
          <button class="admin-button" type="submit">Filter</button>
        </form>
        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Group</th><th>Department / role</th><th>Actions</th></tr></thead>
            <tbody>
              @forelse($people as $person)
                <tr>
                  <td>
                    @if($person->image_path)
                      <img class="admin-person-image"
                        src="{{ str_starts_with($person->image_path, 'people/') ? asset('storage/'.$person->image_path) : asset($person->image_path) }}"
                        alt="">
                    @endif
                  </td>
                  <td>{{ $person->name }}</td>
                  <td>{{ $person->category }}</td>
                  <td>{{ $person->group_label }}</td>
                  <td>{{ $person->department_or_role }}</td>
                  <td class="admin-row-actions">
                    <a class="admin-text-link" href="{{ route('admin.people.edit', $person) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.people.destroy', $person) }}" data-confirm-delete>
                      @csrf
                      @method('DELETE')
                      <button class="admin-text-button" type="submit">Delete</button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6">No people found.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="admin-pagination">{{ $people->links() }}</div>
      </section>
    </main>
@endsection
