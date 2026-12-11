@extends('admincore::layouts.master')

@section('title', 'Dashboard')

@section('page-header')

    @include('admindashboard::partials.page-header')

@endsection

@section('content')

    @include('admindashboard::widgets.overview')

    @include('admindashboard::widgets.reports')

    @include('admindashboard::widgets.activity')

@endsection
