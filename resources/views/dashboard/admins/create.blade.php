@extends('layouts.dashboard')

@section('title', 'Admin')

@section('breadcrumb')
@parent

@endsection

@section('content')
<form action="{{ route('dashboard.admins.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    @include('dashboard.admins._form')
</form>
@endsection
