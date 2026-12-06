@extends('frontend.layouts.master')

@section('pageTitle')
    Zeit Ops
@endsection

@section('pageWrapper')

    <style>
        /* =========================================
           ZeitOps Full-width Video Banner
        ========================================= */

        #zeitops-video-banner {
            position: relative;
            width: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background: #080d18;
            isolation: isolate;
        }

        #zeitops-video-banner video {
            display: block;
            width: 100%;
            height: auto;
            margin: 0;
            object-fit: contain;
        }

        #zeitops-video-banner .zo-video-brand {
            position: absolute;
            top: 24px;
            left: 30px;
            z-index: 2;
            padding: 8px 18px;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 30px;
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(12px);
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        #zeitops-video-banner .zo-video-controls {
            position: absolute;
            bottom: 25px;
            right: 25px;
            display: flex;
            gap: 10px;
            z-index: 5;
        }

        #zeitops-video-banner .zo-video-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            padding: 0;
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 50%;
            background: rgba(0,0,0,0.55);
            backdrop-filter: blur(10px);
            color: #ffffff;
            cursor: pointer;
            font-size: 17px;
            transition: background 0.3s,
            transform 0.3s;
        }

        #zeitops-video-banner .zo-video-button:hover {
            background: rgba(255,255,255,0.25);
            transform: scale(1.08);
        }

        /* =========================================
           Transition Between Sections
        ========================================= */

        #zeitops-social-heading {
            padding: 45px 20px 25px;
            text-align: center;
            background: #ffffff;
        }

        #zeitops-social-heading .zo-eyebrow {
            display: inline-block;
            margin-bottom: 12px;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        #zeitops-social-heading h2 {
            margin: 0 0 10px;
            color: #0f172a;
            font-size: 32px;
            font-weight: 800;
        }

        #zeitops-social-heading p {
            margin: 0;
            color: #64748b;
            font-size: 15px;
        }

        /* =========================================
           Instagram Promotional Section
        ========================================= */

        #zeitops-animation {
            width: 100%;
            margin: 0;
            padding: 0 15px 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            background: #ffffff;
            box-sizing: border-box;
        }

        #zeitops-animation .zo-social-card {
            position: relative;
            display: block;
            width: 100%;
            max-width: 700px;
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.12);
            text-decoration: none;
            transition: transform 0.35s ease,
            box-shadow 0.35s ease;
        }

        #zeitops-animation .zo-social-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 45px rgba(0,0,0,0.20);
        }

        #zeitops-animation img {
            display: block;
            width: 100%;
            height: auto;
            margin: 0;
            object-fit: contain;
            transition: transform 0.5s ease;
        }

        #zeitops-animation .zo-social-card:hover img {
            transform: scale(1.02);
        }

        #zeitops-animation .zo-social-label {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 8px 16px;
            background: rgba(15,23,42,0.85);
            backdrop-filter: blur(8px);
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            border-radius: 30px;
        }

        #zeitops-animation .zo-social-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 25px 20px 15px;
            background: linear-gradient(
                transparent,
                rgba(0,0,0,0.85)
            );
            color: #ffffff;
            text-align: center;
        }

        #zeitops-animation .zo-social-overlay strong {
            display: block;
            font-size: 18px;
            color: #ffffff;
        }

        #zeitops-animation .zo-social-overlay span {
            font-size: 13px;
            color: #eeeeee;
        }

        #zeitops-animation .zo-instagram-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
            padding: 12px 28px;
            border-radius: 50px;
            background: linear-gradient(
                45deg,
                #f09433,
                #e6683c,
                #dc2743,
                #cc2366,
                #bc1888
            );
            color: #ffffff !important;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 5px 20px rgba(220,39,67,0.25);
            transition: transform 0.3s ease;
        }

        #zeitops-animation .zo-instagram-button:hover {
            transform: translateY(-3px);
        }

        #zeitops-animation .zo-social-description {
            margin: 12px 0 0;
            font-size: 13px;
            color: #64748b;
            text-align: center;
        }

        /* =========================================
           Responsive Design
        ========================================= */

        @media (max-width: 768px) {

            #zeitops-video-banner .zo-video-brand {
                top: 10px;
                left: 10px;
                font-size: 10px;
                padding: 5px 12px;
            }

            #zeitops-video-banner .zo-video-controls {
                right: 10px;
                bottom: 10px;
            }

            #zeitops-video-banner .zo-video-button {
                width: 34px;
                height: 34px;
                font-size: 13px;
            }

            #zeitops-social-heading {
                padding: 30px 15px 20px;
            }

            #zeitops-social-heading h2 {
                font-size: 25px;
            }

            #zeitops-animation .zo-social-card {
                max-width: 100%;
                border-radius: 10px;
            }

            #zeitops-animation .zo-social-overlay strong {
                font-size: 15px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #zeitops-animation *,
            #zeitops-video-banner * {
                transition: none !important;
            }
        }

    </style>


    {{-- Existing Homepage Content --}}

    @include('frontend.layouts.includes.sections.content')


    {{-- =========================================
         Full-width Remotion Animation
    ========================================= --}}

    <section id="zeitops-video-banner">

        <video
            id="zo-promo-video"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            aria-label="ZeitOps promotional animation"
        >
            <source
                src="{{ asset('commercial.mp4') }}"
                type="video/mp4"
            >

            Your browser does not support HTML video.

        </video>

{{--        <div class="zo-video-brand">--}}
{{--            ZEITOPS ORIGINAL--}}
{{--        </div>--}}

        <div class="zo-video-controls">

            <button
                type="button"
                id="zo-play-button"
                class="zo-video-button"
                aria-label="Pause video"
                title="Play or pause"
            >
                <span id="zo-play-icon">❚❚</span>
            </button>

            <button
                type="button"
                id="zo-sound-button"
                class="zo-video-button"
                aria-label="Unmute video"
                title="Toggle sound"
            >
                <span id="zo-sound-icon">🔇</span>
            </button>

            <button
                type="button"
                id="zo-fullscreen-button"
                class="zo-video-button"
                aria-label="Fullscreen"
                title="Fullscreen"
            >
                ⛶
            </button>

        </div>

    </section>


    {{-- Social Media Section Heading --}}

    <section id="zeitops-social-heading">

        <span class="zo-eyebrow">
            Beyond the code
        </span>

        <h2>Built for Developers.</h2>

        <p>
            Smart deployments. Developer humor.
            A community that understands you.
        </p>

    </section>


    {{-- =========================================
         Instagram GIF Section
    ========================================= --}}

    <section id="zeitops-animation">

        <a
            href="https://www.instagram.com/zeitops.eu/"
            target="_blank"
            rel="noopener noreferrer"
            class="zo-social-card"
            aria-label="Visit ZeitOps on Instagram"
        >

            <img
                src="{{ asset('bro.gif') }}"
                alt="ZeitOps — Build Smart. Deploy Faster."
                loading="lazy"
            >

            <div class="zo-social-label">

                <i class="icon-instagram"></i>

                @zeitops.eu

            </div>

            <div class="zo-social-overlay">

                <strong>
                    Build Smart. Deploy Faster.
                </strong>

                <span>
                    Discover more on Instagram ↗
                </span>

            </div>

        </a>

        <a
            href="https://www.instagram.com/zeitops.eu/"
            target="_blank"
            rel="noopener noreferrer"
            class="zo-instagram-button"
        >

            <i class="icon-instagram"></i>

            Follow us on Instagram

            <span>↗</span>

        </a>

        <p class="zo-social-description">
            Developer humor, deployment tips,
            product updates and more.
        </p>

    </section>


    {{-- =========================================
         Video Player Functionality
    ========================================= --}}

    <script>
        (function () {

            const video = document.getElementById('zo-promo-video');

            const playButton = document.getElementById('zo-play-button');
            const soundButton = document.getElementById('zo-sound-button');

            const fullscreenButton = document.getElementById(
                'zo-fullscreen-button'
            );

            const playIcon = document.getElementById('zo-play-icon');
            const soundIcon = document.getElementById('zo-sound-icon');

            if (!video) return;

            function updatePlayButton() {

                playIcon.textContent = video.paused
                    ? '▶'
                    : '❚❚';

                playButton.setAttribute(
                    'aria-label',
                    video.paused ? 'Play video' : 'Pause video'
                );

            }

            playButton.addEventListener('click', async function () {

                if (video.paused) {

                    try {
                        await video.play();
                    } catch (error) {
                        console.warn('Video playback failed:', error);
                    }

                } else {

                    video.pause();

                }

                updatePlayButton();

            });

            video.addEventListener('play', updatePlayButton);
            video.addEventListener('pause', updatePlayButton);

            soundButton.addEventListener('click', function () {

                video.muted = !video.muted;

                soundIcon.textContent = video.muted
                    ? '🔇'
                    : '🔊';

                soundButton.setAttribute(
                    'aria-label',
                    video.muted ? 'Unmute video' : 'Mute video'
                );

            });

            fullscreenButton.addEventListener('click', async function () {

                try {

                    if (document.fullscreenElement) {

                        await document.exitFullscreen();

                    } else if (video.requestFullscreen) {

                        await video.requestFullscreen();

                    } else if (video.webkitEnterFullscreen) {

                        video.webkitEnterFullscreen();

                    }

                } catch (error) {

                    console.warn('Fullscreen unavailable:', error);

                }

            });

            // Respect reduced-motion preferences.

            if (window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches) {

                video.autoplay = false;
                video.pause();

            }

            updatePlayButton();

        })();
    </script>

@endsection
