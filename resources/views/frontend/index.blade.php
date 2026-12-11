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

    <style>
        /* Rotating portfolio showcase — scoped to the demo page */
        .zo-home-carousel-section {background:linear-gradient(180deg,#17263e,#080e1b);padding:36px 0 30px;color:#fff;overflow:hidden;text-align:center;}
        .zo-home-carousel-section h2 {color:#fff;font-size:30px;margin:0 0 8px;}
        .zo-home-carousel-section p {color:#b9c9e0;margin:0 0 12px;}
        .zo-home-orbit {position:relative;max-width:1120px;height:370px;margin:0 auto;overflow:hidden;isolation:isolate;touch-action:pan-y;}
        .zo-home-orbit-card {position:absolute;left:50%;top:44%;width:clamp(150px,28vw,310px);aspect-ratio: 1.48;display:block;border:1px solid #ffffff45;border-radius:8px;overflow:visible;transform:translate(-50%,-50%);background:var(--cover);color:#fff!important;text-decoration:none!important;box-shadow:0 15px 32px #0007;-webkit-box-reflect:below 3px linear-gradient(transparent 25%,#ffffff30);}
        .zo-home-orbit-card:focus-visible {outline:3px solid #69d7ff;outline-offset:3px;}
        .zo-home-orbit-art {position:absolute;inset:0;border-radius:7px;overflow:hidden;background:var(--cover);display:flex;flex-direction:column;justify-content:center;align-items:center;gap:12px;}
        .zo-home-orbit-art img {position:absolute;inset:0;width:100%;height:100%;object-fit:cover;}
        .zo-home-orbit-art i {font-size:clamp(28px,5vw,58px);color:#fff;}
        .zo-home-orbit-art strong {font-size:clamp(15px,2vw,24px);color:#fff;}
        .zo-home-orbit-art small {color:#e2edff;font-size:12px;}
        .zo-home-orbit-card.has-image .zo-home-orbit-art strong {position:absolute;bottom:0;left:0;right:0;padding:10px;background:linear-gradient(transparent,#071326e8);text-align:left;}
        .zo-home-orbit-controls {display:flex;align-items:center;justify-content:center;gap:10px;}
        .zo-home-orbit-controls button {width:42px;height:42px;border:1px solid #ffffff45;background:#ffffff12;color:white;border-radius:7px;cursor:pointer;font-size:16px;}
        .zo-home-orbit-controls button:hover,.zo-home-orbit-controls button:focus-visible {background:#0866ef;}
        .zo-home-orbit-caption {margin-top:14px!important;font-size:14px;min-height:22px;}
        @media(max-width:600px){.zo-home-orbit {height:255px;}.zo-home-orbit-card{width:clamp(140px,48vw,220px);}.zo-home-carousel-section h2{font-size:24px;}}
    </style>

    @php
        $homeCarouselProjects = [
            [
                'name' => 'PouyaIT',
                'domain' => 'pouyait.nl',
                'category' => 'Technology',
                'description' => 'A technology and software development portfolio showcasing digital projects and technical expertise.',
                'icon' => 'fa-code',
                'color' => '#0755d9',
                'color_end' => '#30b5ef',
            ],
            [
                'name' => 'Dictionary',
                'domain' => 'dictionary.pouyait.nl',
                'category' => 'Education',
                'description' => 'An online dictionary project designed to support vocabulary development and language learning.',
                'icon' => 'fa-book',
                'color' => '#5b21b6',
                'color_end' => '#a855f7',
            ],
            [
                'name' => 'Dutch Learning',
                'domain' => 'nl.pouyait.nl',
                'category' => 'Language Learning',
                'description' => 'A digital learning platform focused on Dutch language practice and educational resources.',
                'icon' => 'fa-language',
                'color' => '#ea580c',
                'color_end' => '#fb923c',
            ],
            [
                'name' => 'IP Tools',
                'domain' => 'ip.pouyait.nl',
                'category' => 'Developer Tools',
                'description' => 'A web-based project focused on IP addresses and network-related utilities.',
                'icon' => 'fa-globe',
                'color' => '#0f766e',
                'color_end' => '#22d3ee',
            ],
            [
                'name' => 'Web Intersect',
                'domain' => 'web-intersect.pouyait.nl',
                'category' => 'Web Application',
                'description' => 'A web application project exploring modern web development and digital interaction.',
                'icon' => 'fa-sitemap',
                'color' => '#3730a3',
                'color_end' => '#818cf8',
            ],
            [
                'name' => 'Chat Messenger',
                'domain' => 'chat-messenger.pouyait.nl',
                'category' => 'Communication',
                'description' => 'A web-based messaging project focused on digital communication between users.',
                'icon' => 'fa-comments',
                'color' => '#047857',
                'color_end' => '#34d399',
            ],
//            [
//                'name' => 'DutchDaily',
//                'domain' => 'dutchdaily.site',
//                'category' => 'EdTech',
//                'description' => 'An interactive Dutch learning platform with vocabulary, grammar, exercises and daily language practice.',
//                'icon' => 'fa-graduation-cap',
//                'color' => '#be123c',
//                'color_end' => '#fb923c',
//            ],
        ];
    @endphp

    {{-- Rotating project carousel --}}
    <section class="zo-home-carousel-section" aria-label="Featured project carousel">
        <div class="container clearfix">
            <h2>Explore the ZeitOps Portfolio</h2>
            <p>Explore websites and applications deployed with ZeitOps.</p>
            <div class="zo-home-orbit" id="zo-home-orbit">
                @foreach($homeCarouselProjects as $project)
                    @php
                        $coverPath = 'img/demo/' . \Illuminate\Support\Str::slug($project['name']) . '.webp';
                        $hasCover = is_file(public_path($coverPath));
                    @endphp
                    <a class="zo-home-orbit-card {{ $hasCover ? 'has-image' : '' }}"
                       href="https://{{ $project['domain'] }}" target="_blank" rel="noopener noreferrer"
                       data-title="{{ $project['name'] }}" data-domain="{{ $project['domain'] }}"
                       style="--cover:linear-gradient(135deg,{{ $project['color'] }},{{ $project['color_end'] }});">
                        <div class="zo-home-orbit-art">
                            @if($hasCover)
                                <img src="{{ asset($coverPath) }}" alt="{{ $project['name'] }} website screenshot">
                            @else
                                <i class="fa {{ $project['icon'] }}" aria-hidden="true"></i>
                                <small>{{ $project['domain'] }}</small>
                            @endif
                            <strong>{{ $project['name'] }}</strong>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="zo-home-orbit-controls">
                <button type="button" data-home-orbit-prev aria-label="Previous project"><i class="fa fa-chevron-left" aria-hidden="true"></i></button>
                <button type="button" data-home-orbit-toggle aria-label="Pause rotation"><i class="fa fa-pause" aria-hidden="true"></i></button>
                <button type="button" data-home-orbit-next aria-label="Next project"><i class="fa fa-chevron-right" aria-hidden="true"></i></button>
            </div>
            <p class="zo-home-orbit-caption" id="zo-home-orbit-caption"></p>
        </div>
    </section>

    <script>
        (function () {
            function initOrbit() {
                const stage = document.getElementById('zo-home-orbit');
                if (!stage) return;
                const section = stage.closest('.zo-home-carousel-section');
                const cards = Array.from(stage.querySelectorAll('.zo-home-orbit-card'));
                if (!cards.length) return;
                const caption = section.querySelector('#zo-home-orbit-caption');
                const toggle = section.querySelector('[data-home-orbit-toggle]');
                const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
                const step = Math.PI * 2 / cards.length;
                let angle = 0, target = 0, paused = motion.matches, hover = false, focus = false, visible = true;
                let last = 0, frame = 0, startX = null, dragged = false;
                function draw() {
                    const w = stage.clientWidth, h = stage.clientHeight;
                    const radius = Math.max(0, (w - cards[0].offsetWidth) * .46);
                    let best = 0, bestDepth = -Infinity;
                    cards.forEach((card, i) => {
                        const theta = angle + i * step;
                        const depth = (Math.cos(theta) + 1) / 2;
                        const x = Math.sin(theta) * radius;
                        const y = (depth - .5) * h * .19;
                        const scale = .54 + depth * .46;
                        card.style.transform = `translate(-50%, -50%) translate(${x}px, ${y}px) scale(${scale})`;
                        card.style.zIndex = String(Math.round(depth * 100) + 1);
                        card.style.opacity = String(.42 + depth * .58);
                        if (depth > bestDepth) {bestDepth = depth; best = i;}
                    });
                    const label = cards[best].dataset.title + ' — ' + cards[best].dataset.domain;
                    if (caption.textContent !== label) caption.textContent = label;
                }
                function tick(now) {
                    const dt = last ? Math.min((now - last) / 1000, .05) : 0;
                    last = now;
                    if (!paused && !hover && !focus && visible && !document.hidden && startX === null) target -= dt * .34;
                    angle = motion.matches ? target : angle + (target - angle) * Math.min(1, dt * 8);
                    draw();
                    frame = requestAnimationFrame(tick);
                }
                function move(dir) {target = Math.round(target / step) * step - dir * step; if (motion.matches) {angle = target;draw();}}
                function updateToggle() {
                    toggle.setAttribute('aria-label', paused ? 'Play rotation' : 'Pause rotation');
                    toggle.firstElementChild.className = paused ? 'fa fa-play' : 'fa fa-pause';
                }
                section.querySelector('[data-home-orbit-prev]').addEventListener('click', () => move(-1));
                section.querySelector('[data-home-orbit-next]').addEventListener('click', () => move(1));
                toggle.addEventListener('click', () => {paused = !paused;updateToggle();});
                stage.addEventListener('pointerenter', e => {if(e.pointerType === 'mouse') hover = true;});
                stage.addEventListener('pointerleave', () => {hover = false;});
                section.addEventListener('focusin', () => {focus = true;});
                section.addEventListener('focusout', e => {if (!section.contains(e.relatedTarget)) focus = false;});
                stage.addEventListener('pointerdown', e => {startX = e.clientX;dragged = false;});
                window.addEventListener('pointerup', e => {if(startX === null) return;const dx = e.clientX - startX;startX = null;if(Math.abs(dx)>35){dragged=true;move(dx<0?1:-1);}});
                window.addEventListener('pointercancel', () => {startX = null;});
                stage.addEventListener('click', e => {if(dragged){e.preventDefault();dragged=false;}}, true);
                stage.addEventListener('keydown', e => {if(e.key==='ArrowLeft'||e.key==='ArrowRight'){e.preventDefault();move(e.key==='ArrowLeft'?-1:1);}});
                if ('IntersectionObserver' in window) new IntersectionObserver(entries => {visible = entries[0].isIntersecting;}).observe(stage);
                motion.addEventListener('change', () => {paused = motion.matches;updateToggle();});
                updateToggle();draw();frame = requestAnimationFrame(tick);
            }
            if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initOrbit);else initOrbit();
        })();
    </script>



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

    {{-- Testimonials --}}
    <style>
        #zo-testimonials { padding: 72px 20px 82px; background: #f5f7fb; color: #17233c; }
        #zo-testimonials * { box-sizing: border-box; }
        #zo-testimonials .zot-inner { max-width: 1140px; margin: auto; }
        #zo-testimonials .zot-heading { text-align: center; margin-bottom: 36px; }
        #zo-testimonials .zot-eyebrow { color: #0866ef; font-size: 13px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; }
        #zo-testimonials h2 { color: #14213b; font-size: clamp(26px, 3vw, 36px); margin: 10px 0 12px; font-weight: 800; }
        #zo-testimonials .zot-line { display: block; width: 48px; height: 3px; margin: 0 auto 16px; background: #0866ef; border-radius: 3px; }
        #zo-testimonials .zot-heading p { color: #64748b; margin: 0; font-size: 14px; }
        #zo-testimonials .zot-grid { display: grid; grid-template-columns: repeat(3,minmax(0,1fr)); gap: 24px; align-items: stretch; }
        #zo-testimonials .zot-card { position: relative; isolation: isolate; overflow: hidden; display: flex; flex-direction: column; align-items: center; text-align: center; background: #fff; border: 1px solid #e1e7f0; border-radius: 14px; padding: 86px 26px 30px; min-height: 330px; box-shadow: 0 7px 24px rgba(15,35,70,.06); transition: transform .3s ease, box-shadow .3s ease; }
        #zo-testimonials .zot-card::before { content: ''; position: absolute; z-index: -1; inset: 0; background: linear-gradient(135deg,#0866ef,#164ab8); clip-path: circle(72px at 0 0); transition: clip-path .48s cubic-bezier(.22,.61,.36,1); pointer-events: none; }
        #zo-testimonials .zot-card:is(:hover,:focus-visible)::before { clip-path: circle(150% at 0 0); }
        #zo-testimonials .zot-card:is(:hover,:focus-visible) { transform: translateY(-4px); box-shadow: 0 15px 32px rgba(8,102,239,.18); }
        #zo-testimonials .zot-quote { position: absolute; top: 10px; left: 14px; color: #fff; font: bold 44px/1 Georgia,serif; pointer-events: none; }
        #zo-testimonials .zot-card h3 { font-size: 19px; line-height: 1.4; font-weight: 700; color: #14213b; margin: 0 0 14px; }
        #zo-testimonials blockquote { border: 0; padding: 0; margin: 0 0 24px; color: #526179; font: inherit; font-size: 14px; line-height: 1.8; flex: 1; }
        #zo-testimonials .zot-avatar { display: grid; place-items: center; width: 58px; height: 58px; border-radius: 50%; background: #eaf2ff; border: 2px solid #b5d1ff; color: #0866ef; font-weight: 700; font-size: 17px; object-fit: cover; margin-bottom: 10px; }
        #zo-testimonials .zot-name { color: #0866ef; font-size: 15px; font-weight: 700; }
        #zo-testimonials .zot-role { color: #64748b; font-size: 12px; margin-top: 5px; }
        /* Switch the text only once the expanding background has covered it. */
        #zo-testimonials .zot-card:is(:hover,:focus-visible) :is(h3,blockquote,.zot-name,.zot-role) { color: #fff; transition: color .12s .38s; }
        #zo-testimonials .zot-card:focus-visible { outline: 3px solid #0866ef; outline-offset: 4px; }
        @media(max-width: 800px) { #zo-testimonials .zot-grid { grid-template-columns: 1fr; max-width: 500px; margin: auto; } #zo-testimonials { padding: 48px 16px; } #zo-testimonials .zot-card { min-height: 290px; } }
        @media(prefers-reduced-motion: reduce) { #zo-testimonials *, #zo-testimonials *::before { transition: none !important; } #zo-testimonials .zot-card:is(:hover,:focus-visible) { transform: none; } }
    </style>

    @php
        // Replace these illustrative entries with approved, genuine customer reviews before publishing.
        $zoTestimonials = [
            ['title' => 'Simple server management', 'quote' => 'A single dashboard for servers, websites and deployments makes infrastructure easier to manage.', 'name' => 'Example customer', 'role' => 'Developer · Sample review', 'initials' => 'DV', 'photo' => null],
            ['title' => 'From code to production', 'quote' => 'A guided deployment workflow helps keep application releases organized and reduces repetitive tasks.', 'name' => 'Example customer', 'role' => 'Agency · Sample review', 'initials' => 'AG', 'photo' => null],
            ['title' => 'Infrastructure visibility', 'quote' => 'Having resource usage and server health in one place would help us understand our infrastructure.', 'name' => 'Example customer', 'role' => 'IT team · Sample review', 'initials' => 'IT', 'photo' => null],
        ];
    @endphp
    <section id="zo-testimonials" aria-labelledby="zot-title">
        <div class="zot-inner">
            <header class="zot-heading">
                <span class="zot-eyebrow">Testimonials</span>
                <h2 id="zot-title">What our customers say</h2>
                <span class="zot-line" aria-hidden="true"></span>
                <p>Illustrative reviews — customer testimonials coming soon.</p>
            </header>
            <div class="zot-grid">
                @foreach($zoTestimonials as $testimonial)
                    <article class="zot-card" tabindex="0">
                        <span class="zot-quote" aria-hidden="true">&ldquo;</span>
                        <h3>{{ $testimonial['title'] }}</h3>
                        <blockquote>{{ $testimonial['quote'] }}</blockquote>
                        @if(!empty($testimonial['photo']))
                            <img class="zot-avatar" src="{{ asset($testimonial['photo']) }}" alt="" loading="lazy" width="68" height="68">
                        @else
                            <span class="zot-avatar" aria-hidden="true">{{ $testimonial['initials'] }}</span>
                        @endif
                        <strong class="zot-name">{{ $testimonial['name'] }}</strong>
                        <span class="zot-role">{{ $testimonial['role'] }}</span>
                    </article>
                @endforeach
            </div>
        </div>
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
