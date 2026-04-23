@extends('adminlte::page')

@section('title', 'Edit User')

@section('content_header')
    <h1 class="fw-bold">✏️ Edit User</h1>
@stop

@section('content')

<div class="card shadow-sm border-0 p-4">

<form method="POST" action="{{ route('admin.users.update',$user) }}">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Name</label>
    <input name="name" value="{{ $user->name }}" class="form-control">
</div>

<div class="mb-3">
    <label>Role</label>
    <select name="role" class="form-control">
        <option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
        <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
    </select>
</div>

<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-control">
        <option value="active" {{ $user->status=='active'?'selected':'' }}>Active</option>
        <option value="suspended" {{ $user->status=='suspended'?'selected':'' }}>Suspended</option>
    </select>
</div>

<button class="btn btn-primary px-4">Update</button>

</form>

</div>

@stop