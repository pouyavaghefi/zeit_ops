@extends('admincore::layouts.master')
@section('title','ZeitOps | Create menu item')
@section('page-header')
<div class="page-header"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.cms.navbar.index') }}">Navbar</a></li><li class="breadcrumb-item active">Create</li></ol></div>
@endsection
@section('content')
<div class="card"><div class="card-header"><div class="card-title">Create menu item</div></div><div class="card-body">
<form method="POST" action="{{ route('admin.cms.navbar.store') }}">
@csrf

@include('admincms::navbar.partials.form')
<button type="submit" class="btn btn-primary">Save</button>
<a href="{{ route('admin.cms.navbar.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div>
@endsection
