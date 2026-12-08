@extends('layouts.dashboard')

@section('title', 'Trashed role')

@section('breadcrumb')
@parent
<li class="breadcrumb-item">Roles</li>
<li class="breadcrumb-item active">Trash</li>
@endsection

@section('content')

<div class="mb-5">
    <a href="{{ route('dashboard.roles.index') }}" class="btn px-4 mx-2 btn-outline-primary">Back</a>
</div>
<x-alert />

<form action="{{ URL::current() }}" method="get" class="d-flex justify-content-between mb-4 ">
    <x-form.input name="name" placeholder="Search" class="mx-2" :value="request('name')" />
    <select name="status" class="form-control mx-2" id="">
        <option value="">All</option>
        <option value="active" @selected(request('status')=='active' )>Active</option>
        <option value="archived" @selected(request('status')=='archived' )>Archive</option>
    </select>
    <button class="btn btn-dark mx-2 ">Filter</button>
</form>
<table class="table">
    <thead>
        <tr>
            <th></th>
            <th>ID</th>
            <th>Name</th>
            <th>Role</th>
            <th colspan="2"></th>
        </tr>
    </thead>

    <tbody>

        @forelse ($roles as $role)

        <tr>
            <td></td>
            <td>{{ $role->id }}</td>
            <td>{{ $role->name }}</td>
            <td><img
                    src="{{ asset('storage/' . $role->image ) }}" width="80" hight="80"></td>
            <td>
                <form action="{{ route('dashboard.role.restore', $role->id) }}" method="post">
                    @csrf
                    @method('PUT')

                    <button type="submit" class="btn btn-sm btn-outline-info">
                        Restore
                    </button>
                </form>
            <td>
                <form action="{{ route('dashboard.role.force-delete', $role->id) }}" method="post">
                    @csrf
                    @method('Delete')

                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7">
                No Roles Found
            </td>
        </tr>

        @endforelse

    </tbody>
</table>
{{ $role->withQueryString()->links() }}
@endsection
