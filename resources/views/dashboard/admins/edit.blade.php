@extends('layouts.dashboard')

@section('title', 'Edit Admins')

@section('breadcrumb')
@parent
<li class="breadcrumb-item active"><a href="#">Admins</a></li>
<li class="breadcrumb-item active"><a href="#">Edit Admin</a></li>
@endsection

@section('content')
<form action="{{ route('dashboard.admins.update', $admin->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('put')
    @include('dashboard.admins._form',[
    'button_label' => 'Update'
    ])
</form>
@endsection
