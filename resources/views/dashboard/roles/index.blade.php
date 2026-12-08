@extends('layouts.dashboard')

@section('title', 'Roles')

@section('breadcrumb')
@parent

@endsection

@section('content')

<div class="mb-5">

    <a href="{{ route('dashboard.roles.create') }}" class="btn px-4 mx-2 btn-outline-primary">Create</a>

</div>
<x-alert />


<table class="table">
    <thead>
        <tr>
            <th></th>
            <th>ID</th>
            <th>Name</th>
            <th>Created At</th>

            <th colspan="2"></th>
        </tr>
    </thead>

    <tbody>

        @forelse ($roles as $role)

        <tr>
            <td></td>
            <td>{{ $role->id }}</td>
            <td><a href="{{ route('dashboard.roles.show', $role->id) }}">{{ $role->name }}</a></td>
            <td>{{ $role->created_at }}</td>
            <td>
                <a href="{{ route('dashboard.roles.edit', $role->id) }}" class="btn btn-sm px-4 btn-outline-success">Edit</a>

            </td>
            <td>
                <form action="{{ route('dashboard.roles.destroy', $role->id) }}" method="post" onsubmit="return confirm('Are you sure you want to delete this role?')">
                    @csrf
                    @method('delete')
                    <button type="submit" class="btn btn-sm px-3 btn-outline-danger">Delete</button>
                </form>

            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8">
                No Roles Found
            </td>
        </tr>

        @endforelse

    </tbody>
</table>
{{ $roles->withQueryString()->links() }}
@endsection

{{-- <a href="{{ route('dashboard.roles.trash') }}" class="btn px-4 mx-2 btn-outline-dark">Trash</a> --}}
