@extends('admincore::layouts.master')

@section('title', 'ZeitOps | Dashboard')

@section('page-header')
    @include('admindashboard::partials.page-header')
@endsection

@section('content')

    {{-- Overview Section --}}
    <div class="row gutters">

        {{-- Statistics --}}
        <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12">
            @include('admindashboard::partials.statistics')
        </div>

        {{-- Website Traffic --}}
        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12">
            @include('admindashboard::partials.traffic')
        </div>

        {{-- Recent Activity --}}
        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6 col-12">
            @include('admindashboard::partials.recent-activity')
        </div>

    </div>

    {{-- Reports Section --}}
    <div class="row gutters">

        {{-- Visitor Locations --}}
        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            @includeIf('admindashboard::partials.visitor-map')
        </div>

        {{-- Content Statistics --}}
        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            @includeIf('admindashboard::partials.reports')
        </div>

    </div>

    {{-- Activity Section --}}
    <div class="row gutters">

        {{-- Contact Messages --}}
        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
            @include('admindashboard::partials.messages')
        </div>

        {{-- Most Visited Pages --}}
        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
            @include('admindashboard::partials.popular-pages')
        </div>

        {{-- Website Analytics --}}
        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-12">
            @includeIf('admindashboard::partials.analytics')
        </div>

    </div>

@endsection
