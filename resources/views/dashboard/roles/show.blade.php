@extends('layouts.dashboard')

@section('title', $role->name)

@section('breadcrumb')
@parent
<li class="breadcrumb-item active"><a href="#">Roles</a></li>
<li class="breadcrumb-item active"><a href="#">{{$role->name}}</a></li>
@endsection
@section('content')
<table class="table">
    <thead>
        <tr>
            <th></th>
            <th>Name</th>
            <th>Store</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Image</th>
            <th colspan="2"></th>
        </tr>
    </thead>

    <tbody>

        @forelse ($roles as $role)

        <tr>
            <td></td>
            <td>{{ $role->name ?? '-' }}</td>
            <td>{{ $role->store->name ?? '-' }}</td>
            <td>{{ $role->status }}</td>
            <td>{{ $role->created_at }}</td>
            <td>
                <img src="{{ asset('storage/' . $role->image ) }}" width="80" hight="80">
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">
                No roles Found
            </td>
        </tr>

        @endforelse

    </tbody>
</table>
{{ $roles->links() }}
@endsection
