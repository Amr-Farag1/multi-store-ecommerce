@extends('layouts.dashboard')

@section('title', 'Edit Roles')

@section('breadcrumb')
@parent
<li class="breadcrumb-item active"><a href="#">Roles</a></li>
<li class="breadcrumb-item active"><a href="#">Edit Roles</a></li>
@endsection

@section('content')
<form action="{{ route('dashboard.roles.update', $role->id) }}" method="post">
    @csrf
    @method('put')
    @include('dashboard.roles._form',[
    'buttun_label' => 'Update'
    ])
</form>
@endsection
