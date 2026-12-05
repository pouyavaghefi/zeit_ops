<div id="header">
    <div class="container clearfix">
        <!-- Logo -->
        <div id="logo">
            <a href="{{ env('APP_URL') }}" class="standard-logo"><img src="/images/logo_transparent.png" alt="EzZeit" title="EzZeit" /></a>
        </div>

        <!-- Primary Menu -->
        <div id="primary-menu">
            <div class="rs-menu"><i class="fa fa-align-justify"></i></div>
            <ul id="main-menu">

                <li class="{{ request()->routeIs('frontend.contact') ? 'current' : '' }}">
                    <a href="{{ route('frontend.contact') }}">
                        <div>
                            <i class="fa fa-envelope"></i> Contact
                        </div>
                    </a>
                </li>

                <li class="{{ request()->routeIs('frontend.about') ? 'current' : '' }}">
                    <a href="{{ route('frontend.about') }}">
                        <div>
                            <i class="fa fa-info-circle"></i> About Us
                        </div>
                    </a>
                </li>

                <li class="{{ request()->routeIs('frontend.faq') ? 'current' : '' }}">
                    <a href="{{ route('frontend.faq') }}">
                        <div>
                            <i class="fa fa-question-circle"></i> FAQ
                        </div>
                    </a>
                </li>

                <li class="{{ request()->routeIs('frontend.demo') ? 'current' : '' }}">
                    <a href="{{ route('frontend.demo') }}">
                        <div>
                            <i class="fa fa-desktop"></i> Demo
                        </div>
                    </a>
                </li>

                <li class="{{ request()->is('blog', 'blog/*') ? 'current' : '' }}">
                    <a href="{{ url('/blog') }}">
                        <div>
                            <i class="fa fa-pencil-square-o"></i> Blog
                        </div>
                    </a>
                </li>

                <li class="{{ request()->is('/') ? 'current' : '' }}">
                    <a href="{{ url('/') }}">
                        <div>
                            <i class="fa fa-home"></i> Homepage
                        </div>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</div>
