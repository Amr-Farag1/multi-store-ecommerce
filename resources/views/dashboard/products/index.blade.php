@extends('layouts.dashboard')

@section('title', 'Products')

@section('breadcrumb')
@parent
@endsection

@section('content')

<div class="mb-5">

    <a href="{{ route('dashboard.products.create') }}" class="btn px-4 mx-2 btn-outline-primary">Create</a>
    <a href="{{ route('dashboard.products.trash') }}" class="btn px-4 mx-2 btn-outline-dark">Trash</a>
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
            <th>Category</th>
            <th>Store</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Image</th>
            <th colspan="2"></th>
        </tr>
    </thead>

    <tbody>

        @forelse ($products as $product)

        <tr>
            <td></td>
            <td>{{ $product->id }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->name?? ''}}</td>
            <td>{{ $product->store->name  }}</td>
            <td>{{ $product->status }}</td>
            <td>{{ $product->created_at }}</td>
            <td><img
    src="{{ asset('storage/' . $product->image ) }}" width="80" hight="80"></td>
            <td>
                <a href="{{ route('dashboard.products.edit', $product->id) }}" class="btn btn-sm px-4 btn-outline-success">Edit</a>
            </td>
            <td>
                <form action="{{ route('dashboard.products.destroy', $product->id) }}"
      method="POST"
      onsubmit="return confirm('Are you sure?')">
    @csrf
    @method('DELETE')

    <button class="btn btn-sm btn-danger">
        Delete
    </button>
</form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9">
                No products Found
            </td>
        </tr>

        @endforelse
    </tbody>
</table>
{{ $products->withQueryString()->links() }}

@endsection

