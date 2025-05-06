@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit User</h1>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')


        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="NIF" class="form-label">NIF</label>
            <input type="text" name="NIF" class="form-control" value="{{ old('NIF', $user->NIF) }}" required>
            @error('NIF') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
            @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}" required>
            @error('address') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="country" class="form-label">Country</label>
            <input type="text" name="country" class="form-control" value="{{ old('country', $user->country) }}" required>
            @error('country') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">New Password <small class="text-muted">(leave blank to keep current)</small></label>
            <input type="password" name="password" class="form-control">
            @error('password') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
    <label class="form-label">Roles</label>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="roles[]" value="1" id="role_admin"
               {{ isset($user) && in_array(1, json_decode($user->roles)) ? 'checked' : '' }}>
        <label class="form-check-label" for="role_admin">Admin</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="roles[]" value="2" id="role_owner"
               {{ isset($user) && in_array(2, json_decode($user->roles)) ? 'checked' : '' }}>
        <label class="form-check-label" for="role_owner">Owner</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" name="roles[]" value="3" id="role_client"
               {{ isset($user) && in_array(3, json_decode($user->roles)) ? 'checked' : '' }}>
        <label class="form-check-label" for="role_client">Client</label>
    </div>
    @error('roles') <div class="text-danger">{{ $message }}</div> @enderror
</div>


        <button type="submit" class="btn btn-primary">Update User</button>
    </form>
</div>
@endsection
