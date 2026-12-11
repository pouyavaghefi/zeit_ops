@extends('adminsettings::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('adminsettings.name') !!}</p>
@endsection
