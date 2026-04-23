@extends('adminlte::page')

@section('title', 'Users')

@section('content_header')
    <h1 class="fw-bold">👥 Users</h1>
@stop

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-body p-0">

        <table class="table table-hover text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td class="fw-bold">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>

                    <td>
                        <span class="badge bg-info">
                            {{ $user->role ?? 'user' }}
                        </span>
                    </td>

                    <td>
                        <span class="badge 
                            {{ $user->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                            {{ $user->status }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('admin.users.edit',$user) }}" 
                           class="btn btn-sm btn-warning">
                           <i class="fas fa-edit"></i> 
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>

    <div class="card-footer">
        {{ $users->links('pagination::bootstrap-4') }}
    </div>

</div>

@stop