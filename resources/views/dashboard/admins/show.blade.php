@extends('layouts.dashboard')

@section('title', $admin->name)

@section('breadcrumb')
@parent
<li class="breadcrumb-item">
    <a href="{{ route('dashboard.admins.index') }}">Admins</a>
</li>
<li class="breadcrumb-item active">
    {{ $admin->name }}
</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Admin Details</h3>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th>Name</th>
                    <td>{{ $admin->name }}</td>
                </tr>
                <tr>
                    <th>Username</th>
                    <td>{{ $admin->username }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $admin->email }}</td>
                </tr>
                <tr>
                    <th>Phone Number</th>
                    <td>{{ $admin->phone_number }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ $admin->status }}</td>
                </tr>
                <tr>
                    <th>Super Admin</th>
                    <td>{{ $admin->super_admin ? 'Yes' : 'No' }}</td>
                </tr>
                <tr>
                    <th>Roles</th>
                    <td>
                        @forelse ($admin->roles as $role)
                        <span class="badge badge-info">
                            {{ $role->name }}
                        </span>
                        @empty
                        <span class="text-muted">No roles assigned</span>
                        @endforelse
                    </td>
                </tr>
                <tr>
                    <th>Created At</th>
                    <td>{{ $admin->created_at }}</td>
                </tr>
                <tr>
                    <th>Last Updated</th>
                    <td>{{ $admin->updated_at }}</td>
                </tr>
            </tbody>
        </table>

        <a href="{{ route('dashboard.admins.index') }}"
            class="btn btn-secondary">
            Back
        </a>

        @if (auth('admin')->user()->super_admin)
        <a href="{{ route('dashboard.admins.edit', $admin->id) }}"
            class="btn btn-primary">
            Edit Admin
        </a>
        @endif
    </div>
</div>
@endsection
