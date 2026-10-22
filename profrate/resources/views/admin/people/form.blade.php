@extends('layouts.admin')

@section('title', ($person->exists ? 'Edit' : 'Add').' person | Admin | SorSU ProfRate')

@section('content')
    <main class="content-shell admin-content">
      <section class="admin-page-heading">
        <div>
          <p class="eyebrow">DIRECTORY MANAGEMENT</p>
          <h1>{{ $person->exists ? 'Edit person' : 'Add person' }}</h1>
        </div>
      </section>
      <section class="admin-panel admin-form-panel">
        <form class="admin-form" method="POST" enctype="multipart/form-data"
          action="{{ $person->exists ? route('admin.people.update', $person) : route('admin.people.store') }}">
          @csrf
          @if($person->exists)
            @method('PUT')
          @endif
          <div class="form-group">
            <label for="person-name">Name</label>
            <input class="profile-input" id="person-name" name="name" value="{{ old('name', $person->name) }}" maxlength="255" required>
            @error('name')<p class="admin-validation-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label for="person-category">Category</label>
            <select class="profile-input" id="person-category" name="category" required>
              <option value="">Select a category</option>
              <option value="professor" @selected(old('category', $person->category) === 'professor')>Professor</option>
              <option value="staff" @selected(old('category', $person->category) === 'staff')>Staff</option>
              <option value="guard" @selected(old('category', $person->category) === 'guard')>Security guard</option>
            </select>
            @error('category')<p class="admin-validation-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label for="person-group">Group</label>
            <input class="profile-input" id="person-group" name="group_label"
              value="{{ old('group_label', $person->group_label) }}" maxlength="255"
              list="person-group-options">
            <datalist id="person-group-options">
              <option value="Computer Science and ICT"></option>
              <option value="Math and General Education"></option>
              <option value="Administration &amp; Coordinators"></option>
              <option value="Security Guards"></option>
            </datalist>
            <p class="field-hint">Used to group people into sections on the directory page.</p>
            @error('group_label')<p class="admin-validation-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label for="person-department">Department or role</label>
            <input class="profile-input" id="person-department" name="department_or_role"
              value="{{ old('department_or_role', $person->department_or_role) }}" maxlength="255">
            @error('department_or_role')<p class="admin-validation-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label for="person-image">Image (JPG, PNG or WebP; max 2 MB)</label>
            <input class="profile-input file-input" id="person-image" name="image" type="file"
              accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            @error('image')<p class="admin-validation-error">{{ $message }}</p>@enderror
          </div>
          <div class="admin-actions">
            <button class="admin-button" type="submit">{{ $person->exists ? 'Save changes' : 'Add person' }}</button>
            <a class="admin-cancel-link" href="{{ route('admin.people.index') }}">Cancel</a>
          </div>
        </form>
      </section>
    </main>
@endsection
