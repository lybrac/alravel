@extends('layouts.main')
@section('judul', 'Edit Profil')
@section('konten')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Profil</h6>
    </div>
    <div class="card-body">
        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Nama</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Username</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="username" value="{{ old('username', $user->username) }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10">
                    <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Password Baru</label>
                <div class="col-sm-10">
                    <input type="password" class="form-control" name="password" placeholder="Kosongkan jika tidak diubah">
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 col-form-label">Konfirmasi Password</label>
                <div class="col-sm-10">
                    <input type="password" class="form-control" name="password_confirmation">
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-10 offset-sm-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ url('/home') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <!-- ... field lainnya ... -->
    <div class="form-group row">
        <label class="col-sm-2 col-form-label">Foto Profile</label>
        <div class="col-sm-10">
            @if($user->avatar)
                <img src="{{ asset('storage/'.$user->avatar) }}" width="100" class="img-thumbnail mb-2"><br>
            @endif
            <input type="file" class="form-control-file" name="avatar" accept="image/*">
            <small class="form-text text-muted">Format: jpg, png (max 2MB)</small>
        </div>
    </div>
@endsection