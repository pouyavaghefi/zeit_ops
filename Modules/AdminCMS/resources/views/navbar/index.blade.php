@extends('admincore::layouts.master')
@section('title','ZeitOps | Navbar')
@section('page-header')
<div class="page-header"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li><li class="breadcrumb-item">CMS</li><li class="breadcrumb-item active">Navbar</li></ol></div>
@endsection
@section('content')
<div class="card"><div class="card-header d-flex justify-content-between align-items-center"><div class="card-title">Navbar Management</div><a class="btn btn-primary" href="{{ route('admin.cms.navbar.create') }}">Add menu item</a></div>
<div class="card-body">
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="table-responsive"><table class="table table-hover"><thead><tr><th>Title</th><th>Destination</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@forelse($items as $item)
@include('admincms::navbar.partials.row',['item'=>$item,'child'=>false])
@foreach($item->children as $childItem)
@include('admincms::navbar.partials.row',['item'=>$childItem,'child'=>true])
@endforeach
@empty<tr><td colspan="5" class="text-center text-muted">No menu items yet.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection
