@extends('admincore::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('admincore.name') !!}</p>
@endsection
