<style>
    /* =====================================
       ZEITOPS JUMP & SLIDE PRELOADER
    ===================================== */

    #zeitops-preloader {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        background: #ffffff;
        z-index: 999999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 1;
        visibility: visible;
        transition:
            opacity 0.45s ease,
            visibility 0.45s ease;
    }

    #zeitops-preloader.is-hidden {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }

    .zeitops-loader {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .zeitops-loader span {
        display: block;
        width: 18px;
        height: 18px;
        border-radius: 3px;

        animation: zeitops-jump-slide 1.65s infinite;
        animation-timing-function: ease-in-out;

        will-change: transform;
    }

    /* Individual colors and delays */

    .zeitops-loader span:nth-child(1) {
        background: #168fe5;
        animation-delay: 0s;
    }

    .zeitops-loader span:nth-child(2) {
        background: #159fe7;
        animation-delay: 0.16s;
    }

    .zeitops-loader span:nth-child(3) {
        background: #10afe8;
        animation-delay: 0.32s;
    }

    .zeitops-loader span:nth-child(4) {
        background: #0dbfea;
        animation-delay: 0.48s;
    }

    .zeitops-loader span:nth-child(5) {
        background: #13cfea;
        animation-delay: 0.64s;
    }

    /* Jump and Slide Animation */

    @keyframes zeitops-jump-slide {

        0%, 65%, 100% {
            transform:
                translate(0, 0)
                rotate(0deg)
                scale(1);
        }

        10% {
            transform:
                translateY(3px)
                scale(1.2, 0.7);
        }

        23% {
            transform:
                translate(5px, -25px)
                rotate(30deg);
        }

        36% {
            transform:
                translate(-3px, -10px)
                rotate(-20deg);
        }

        46% {
            transform:
                translateY(2px)
                scale(1.15, 0.75);
        }

        55% {
            transform:
                translate(0, 0)
                rotate(0deg)
                scale(1);
        }
    }

    /* Mobile Devices */

    @media (max-width: 576px) {

        .zeitops-loader {
            gap: 10px;
        }

        .zeitops-loader span {
            width: 15px;
            height: 15px;
        }
    }

    /* Accessibility */

    @media (prefers-reduced-motion: reduce) {

        .zeitops-loader span {
            animation: none;
        }

        #zeitops-preloader {
            transition: none;
        }
    }
</style>

<noscript>
    <style>
        #zeitops-preloader {
            display: none !important;
        }
    </style>
</noscript>

<div id="zeitops-preloader"
     role="status"
     aria-label="Loading ZeitOps">

    <div class="zeitops-loader" aria-hidden="true">

        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>

    </div>

</div>

<script>
    (function () {

        const preloader = document.getElementById(
            'zeitops-preloader'
        );

        if (!preloader) {
            return;
        }

        const startedAt = performance.now();

        const minimumDuration = 600;
        const maximumDuration = 5000;

        let dismissed = false;

        function hidePreloader() {

            if (dismissed) {
                return;
            }

            dismissed = true;

            const elapsed = performance.now() - startedAt;

            const remaining = Math.max(
                0,
                minimumDuration - elapsed
            );

            setTimeout(function () {

                preloader.classList.add('is-hidden');

                setTimeout(function () {
                    preloader.remove();
                }, 450);

            }, remaining);
        }

        // Hide when the page is fully loaded.

        if (document.readyState === 'complete') {

            hidePreloader();

        } else {

            window.addEventListener(
                'load',
                hidePreloader,
                { once: true }
            );

        }

        // Prevent the preloader from blocking the page forever.

        setTimeout(
            hidePreloader,
            maximumDuration
        );

        // Handle browser back/forward navigation.

        window.addEventListener(
            'pageshow',
            function (event) {

                if (event.persisted) {
                    hidePreloader();
                }

            }
        );

    })();
</script>
