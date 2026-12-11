<!doctype html>
<html lang="en">
<head>
    @include('admincore::partials.head')
    @stack('styles')
</head>
<body>
    @include('admincore::partials.loading')
    @include('admincore::partials.header')
    <div class="screen-overlay"></div>
    @include('admincore::partials.quick-links')
    @include('admincore::partials.quick-settings')
    <div class="container-fluid">
        @include('admincore::partials.navigation')
        <div class="main-container">
            @yield('page-header')
            <div class="content-wrapper">
                @yield('content')
            </div>
        </div>
        @include('admincore::partials.footer')
    </div>
    @include('admincore::partials.scripts')
    @stack('scripts')
</body>
</html>
