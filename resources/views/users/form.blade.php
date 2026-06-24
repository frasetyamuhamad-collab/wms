@extends('layouts.app', ['title' => $user->exists ? 'Edit User' : 'Tambah User'])

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">{{ $user->exists ? 'Edit User' : 'Tambah User' }}</div>
    <div class="card-body">
        <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">
            @csrf
            @if ($user->exists) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Nama</label><input name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
                <div class="col-md-6"><label class="form-label">Username</label><input name="username" class="form-control" value="{{ old('username', $user->username) }}" required></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required></div>
                <div class="col-md-6">
                    <label class="form-label">Role</label>
                    <select name="role_id" class="form-select" required>
                        <option value="">Pilih role</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id) == $role->id)>{{ $role->display_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12"><label class="form-label">Password</label><input type="password" name="password" class="form-control" @required(! $user->exists)></div>
            </div>
            <div class="mt-4">
                <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Simpan</button>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

