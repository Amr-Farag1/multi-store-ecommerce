@extends('layouts.dashboard')

@section('title', 'Categories')

@section('breadcrumb')
@parent

@endsection

@section('content')

<div class="mb-5">
    @can('categories.create')
    <a href="{{ route('dashboard.categories.create') }}" class="btn px-4 mx-2 btn-outline-primary">Create</a>
    @endcan
    <a href="{{ route('dashboard.categories.trash') }}" class="btn px-4 mx-2 btn-outline-dark">Trash</a>
</div>
<x-alert type="success"/>
<x-alert type="danger"/>
<x-alert type="info"/>

<form action="{{ URL::current() }}" method="get" class="d-flex justify-content-between mb-4 " >
<x-form.input name="name" placeholder="Search" class="mx-2" :value="request('name')"/>
<select name="status" class="form-control mx-2" id="">
    <option value="">All</option>
    <option value="active" @selected(request('status') == 'active' )>Active</option>
    <option value="archived" @selected(request('status') == 'archived' )>Archive</option>
</select>
<button class="btn btn-dark mx-2 ">Filter</button>
</form>
<table class="table">
    <thead>
        <tr>
            <th></th>
            <th>ID</th>
            <th>Name</th>
            <th>Parent</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Count</th>
            <th>Image</th>
            <th colspan="2"></th>
        </tr>
    </thead>

    <tbody>

        @forelse ($categories as $category)

        <tr>
            <td></td>
            <td>{{ $category->id }}</td>
            <td><a href="{{ route('dashboard.categories.show', $category->id) }}">{{ $category->name }}</a></td>
            <td>{{ $category->parent->name ?? '  -'}}</td>
            <td>{{ $category->status }}</td>
            <td>{{ $category->created_at }}</td>
            <td>{{ $category->products_number }}</td>
            <td><img
    src="{{ asset('storage/' . $category->image ) }}" width="80" hight="80"></td>
            <td>
                @can('categories.update')
                <a href="{{ route('dashboard.categories.edit', $category->id) }}" class="btn btn-sm px-4 btn-outline-success">Edit</a>
                @endcan
            </td>
            <td>
                 @can('categories.delete')
                <form action="{{ route('dashboard.categories.destroy', $category->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('delete')
                    <button type="submit" class="btn btn-sm px-3 btn-outline-danger">Delete</button>
                </form>
                @endcan
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9">
                No Categories Found
            </td>
        </tr>

        @endforelse

    </tbody>
</table>
{{ $categories->withQueryString()->appends(['search' => 1 ])->links() }}
@endsection

