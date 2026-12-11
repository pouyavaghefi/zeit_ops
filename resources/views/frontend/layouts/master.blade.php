<!DOCTYPE html>
<html dir="ltr" lang="en-US">

<head>

    @include('frontend.layouts.includes.init.head')

    <title>@yield('pageTitle')</title>

    <style>

        ul li ul li a {
            white-space: nowrap;
        }

        /* =========================================
           ZeitOps Particle Background
        ========================================= */

        #zeitops-particle-area {
            position: relative;
            isolation: isolate;
            width: 100%;
            background: #ffffff;
        }

        #zeitops-particles {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        #zeitops-particles canvas {
            display: block;
            width: 100%;
            height: 100%;
        }

        #zeitops-page-content {
            position: relative;
            z-index: 1;
            background: transparent;
        }

        /* Make white content sections transparent */

        #zeitops-page-content #content,
        #zeitops-page-content .content-wrap,
        #zeitops-page-content .container,
        #zeitops-page-content .zp,
        #zeitops-page-content #zeitops-social-heading,
        #zeitops-page-content #zeitops-animation {
            background-color: transparent !important;
        }

        /* Preserve the video background */

        #zeitops-video-banner {
            position: relative;
            background: #080d18 !important;
            isolation: isolate;
        }

        /* Pricing cards */

        #zeitops-page-content .zp .zp-card {
            background: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(6px);
        }

        #zeitops-page-content .zp .zp-card.zp-popular {
            background: linear-gradient(
                180deg,
                rgba(235, 244, 255, 0.94),
                rgba(255, 255, 255, 0.90)
            );
        }

        #zeitops-page-content .zp .zp-compare {
            background: rgba(255, 255, 255, 0.94);
        }

        /* Accessibility */

        @media (prefers-reduced-motion: reduce) {

            #zeitops-particles {
                display: none;
            }

        }

    </style>

</head>

<body class="stretched">

<div id="wrapper" class="clearfix">
    @include('frontend.layouts.includes.gadgets.preloader')

    {{-- Topbar --}}

    @include('frontend.layouts.includes.overalls.topbar')


    {{-- Navigation --}}

    @include('frontend.layouts.includes.overalls.header')


    {{-- Original Slider --}}

    @include('frontend.layouts.includes.gadgets.slider')


    {{-- =========================================
         Animated background starts after slider
    ========================================= --}}

    <div id="zeitops-particle-area">

        <div
            id="zeitops-particles"
            aria-hidden="true"
        ></div>

        <div id="zeitops-page-content">

            @yield('pageWrapper')

        </div>

    </div>


    {{-- Original Footer --}}

    @include('frontend.layouts.includes.overalls.footer2')

    <div class="clear"></div>

</div>


@include('frontend.layouts.includes.parsers.go-to-top')

@include('frontend.layouts.includes.init.scripts')


{{-- Particles.js --}}

<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
<script>

    document.addEventListener('DOMContentLoaded', function () {

        const area = document.getElementById(
            'zeitops-particle-area'
        );

        if (!area || typeof particlesJS !== 'function') {
            return;
        }

        if (window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches) {
            return;
        }

        const isMobile = window.innerWidth < 768;

        particlesJS('zeitops-particles', {

            particles: {

                number: {
                    value: isMobile ? 25 : 70,

                    density: {
                        enable: true,
                        value_area: 1200
                    }
                },

                color: {
                    value: [
                        '#2563eb',
                        '#60a5fa',
                        '#94a3b8',
                        '#8b5cf6'
                    ]
                },

                shape: {
                    type: 'circle'
                },

                opacity: {
                    value: 0.45,
                    random: true,

                    anim: {
                        enable: true,
                        speed: 0.4,
                        opacity_min: 0.15,
                        sync: false
                    }
                },

                size: {
                    value: 3,
                    random: true
                },

                line_linked: {
                    enable: true,
                    distance: 160,
                    color: '#80a9e8',
                    opacity: 0.30,
                    width: 1
                },

                move: {
                    enable: true,
                    speed: 0.7,
                    direction: 'none',
                    random: true,
                    straight: false,
                    out_mode: 'out',
                    bounce: false
                }

            },

            interactivity: {

                detect_on: 'window',

                events: {

                    onhover: {
                        enable: false
                    },

                    onclick: {
                        enable: false
                    },

                    resize: true

                }

            },

            retina_detect: true

        });

        /*
         * Update canvas dimensions when the page grows,
         * for example when pricing features are expanded.
         */

        if ('ResizeObserver' in window) {

            let lastWidth = area.clientWidth;
            let lastHeight = area.clientHeight;

            const observer = new ResizeObserver(function () {

                const width = area.clientWidth;
                const height = area.clientHeight;

                if (
                    width === lastWidth &&
                    height === lastHeight
                ) {
                    return;
                }

                lastWidth = width;
                lastHeight = height;

                window.dispatchEvent(new Event('resize'));

            });

            observer.observe(area);

        }

    });

</script>

</body>
</html>
