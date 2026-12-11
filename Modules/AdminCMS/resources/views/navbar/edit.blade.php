@extends('admincore::layouts.master')
@section('title','ZeitOps | Edit menu item')
@section('page-header')
<div class="page-header"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.cms.navbar.index') }}">Navbar</a></li><li class="breadcrumb-item active">Edit</li></ol></div>
@endsection
@section('content')
<div class="card"><div class="card-header"><div class="card-title">Edit menu item</div></div><div class="card-body">
<form method="POST" action="{{ route('admin.cms.navbar.update',$item) }}">
@csrf
@method('PUT')
@include('admincms::navbar.partials.form')
<button type="submit" class="btn btn-primary">Save</button>
<a href="{{ route('admin.cms.navbar.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div>
@endsection
