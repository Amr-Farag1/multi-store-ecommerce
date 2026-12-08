@extends('layouts.dashboard')

@section('title', 'Roles')

@section('breadcrumb')
@parent

@endsection

@section('content')
<form action="{{ route('dashboard.roles.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    @include('dashboard.roles._form')
</form>
@endsection
