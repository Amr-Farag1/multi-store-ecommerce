@extends('layouts.dashboard')

@section('title', 'Edit Categories')

@section('breadcrumb')
@parent
<li class="breadcrumb-item active"><a href="#">Prosucta</a></li>
<li class="breadcrumb-item active"><a href="#">Edit Product</a></li>
@endsection

@section('content')
<form action="{{ route('dashboard.products.update', $product->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('put')
    @include('dashboard.products._form',[
    'buttun_label' => 'Update'
    ])
    </form>
@endsection
