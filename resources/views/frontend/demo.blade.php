
@extends('frontend.layouts.master')

@section('pageTitle')
    ZeitOps — Live Demo & Portfolio
@endsection

@section('pageWrapper')

    <style>
        .zd-page {
            --zd-blue: #0866ef;
            --zd-dark: #0b1c3e;
            --zd-muted: #64748b;
            --zd-border: #e2e8f0;
            font-family: inherit;
            background: #fff;
        }

        .zd-page * {
            box-sizing: border-box;
        }

        .zd-hero {
            position: relative;
            overflow: hidden;
            padding: 85px 20px;
            text-align: center;
            background: linear-gradient(125deg, #071737, #103d91, #0879ef);
            color: #fff;
        }

        .zd-hero::before,
        .zd-hero::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
            pointer-events: none;
        }

        .zd-hero::before {
            top: -200px;
            left: -100px;
        }

        .zd-hero::after {
            bottom: -240px;
            right: -80px;
        }

        .zd-hero-inner {
            position: relative;
            z-index: 1;
            max-width: 850px;
            margin: auto;
        }

        .zd-eyebrow {
            display: inline-block;
            padding: 8px 18px;
            margin-bottom: 20px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 30px;
            font-size: 12px;
            letter-spacing: 2px;
            color: #b7dcff;
            font-weight: 700;
        }

        .zd-hero h1 {
            color: #fff;
            font-size: 46px;
            font-weight: 800;
            line-height: 1.2;
            margin: 0 0 20px;
        }

        .zd-hero h1 span {
            color: #69d7ff;
        }

        .zd-hero p {
            font-size: 18px;
            line-height: 1.8;
            color: #d3e4ff;
            max-width: 700px;
            margin: 0 auto 30px;
        }

        .zd-actions {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .zd-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 25px;
            border-radius: 7px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none !important;
            transition: .25s ease;
        }

        .zd-button:hover {
            transform: translateY(-3px);
        }

        .zd-button-primary {
            background: #0866ef;
            color: #fff !important;
            box-shadow: 0 6px 20px rgba(8,102,239,.25);
        }

        .zd-button-outline {
            background: transparent;
            color: #fff !important;
            border: 1px solid rgba(255,255,255,.6);
        }

        .zd-button-light {
            background: #fff;
            color: #0866ef !important;
        }

        .zd-section {
            padding: 65px 0;
        }

        .zd-section-alt {
            background: #f5f8fd;
        }

        .zd-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .zd-heading small {
            color: var(--zd-blue);
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .zd-heading h2 {
            font-size: 32px;
            font-weight: 800;
            color: var(--zd-dark);
            margin: 12px 0;
        }

        .zd-heading p {
            font-size: 16px;
            line-height: 1.8;
            color: var(--zd-muted);
            max-width: 700px;
            margin: auto;
        }

        .zd-workflow {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .zd-step {
            position: relative;
            text-align: center;
            padding: 30px 18px;
            background: #fff;
            border: 1px solid var(--zd-border);
            border-radius: 14px;
            transition: .3s ease;
        }

        .zd-step:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(8,35,80,.08);
        }

        .zd-step-number {
            position: absolute;
            top: 12px;
            right: 15px;
            color: #a4b9d8;
            font-size: 13px;
            font-weight: 700;
        }

        .zd-step-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf2ff;
            color: var(--zd-blue);
            border-radius: 16px;
            font-size: 27px;
        }

        .zd-step h3 {
            font-size: 18px;
            color: var(--zd-dark);
            font-weight: 700;
            margin-bottom: 12px;
        }

        .zd-step p {
            font-size: 14px;
            line-height: 1.8;
            color: var(--zd-muted);
            margin: 0;
        }

        .zd-features {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .zd-feature {
            background: #fff;
            border: 1px solid var(--zd-border);
            border-radius: 12px;
            padding: 26px;
        }

        .zd-feature > i {
            color: var(--zd-blue);
            font-size: 28px;
            margin-bottom: 16px;
        }

        .zd-feature h3 {
            color: var(--zd-dark);
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .zd-feature p {
            color: var(--zd-muted);
            line-height: 1.8;
            margin: 0;
        }

        .zd-portfolio {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
        }

        .zd-project {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--zd-border);
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(15,35,70,.04);
            transition: .3s ease;
        }

        .zd-project:hover {
            transform: translateY(-7px);
            border-color: #9ac0ff;
            box-shadow: 0 15px 35px rgba(15,35,70,.1);
        }

        .zd-project-cover {
            position: relative;
            height: 155px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: linear-gradient(
                135deg,
                var(--project-color),
                var(--project-color-end)
            );
        }

        .zd-project-cover::before {
            content: '';
            position: absolute;
            width: 220px;
            height: 220px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 50%;
            top: -110px;
            right: -60px;
        }

        .zd-project-cover::after {
            content: '';
            position: absolute;
            width: 180px;
            height: 180px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
            bottom: -100px;
            left: -40px;
        }

        .zd-project-cover > i {
            color: #fff;
            font-size: 52px;
            transition: .3s ease;
        }

        .zd-project:hover .zd-project-cover > i {
            transform: scale(1.12);
        }

        .zd-project-category {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(255,255,255,.18);
            color: #fff;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .zd-project-body {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 24px;
        }

        .zd-project-body h3 {
            margin: 0 0 8px;
            font-size: 22px;
            color: var(--zd-dark);
            font-weight: 700;
        }

        .zd-domain {
            font-size: 13px;
            color: var(--zd-blue);
            overflow-wrap: anywhere;
            margin-bottom: 14px;
        }

        .zd-project-body p {
            font-size: 14px;
            line-height: 1.8;
            color: var(--zd-muted);
            flex: 1;
        }

        .zd-project-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            border-top: 1px solid var(--zd-border);
            padding-top: 17px;
            margin-top: 18px;
        }

        .zd-project-label {
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
        }

        .zd-visit {
            padding: 9px 15px;
            background: #eaf2ff;
            color: var(--zd-blue) !important;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            transition: .2s ease;
        }

        .zd-visit:hover {
            background: var(--zd-blue);
            color: #fff !important;
        }

        .zd-demo-panel {
            display: grid;
            grid-template-columns: 220px minmax(0, 1fr);
            border: 1px solid var(--zd-border);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(15,35,70,.08);
        }

        .zd-demo-sidebar {
            padding: 25px 18px;
            background: linear-gradient(160deg, #1468ef, #4034cc);
            color: #fff;
        }

        .zd-demo-brand {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .zd-demo-tab {
            display: block;
            width: 100%;
            border: 0;
            background: transparent;
            color: #fff;
            padding: 13px;
            margin-bottom: 5px;
            border-radius: 7px;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
        }

        .zd-demo-tab i {
            width: 22px;
        }

        .zd-demo-tab:hover,
        .zd-demo-tab.active {
            background: rgba(255,255,255,.2);
        }

        .zd-demo-content {
            min-width: 0;
            background: #f5f7fc;
            padding: 28px;
        }

        .zd-demo-view {
            display: none;
        }

        .zd-demo-view.active {
            display: block;
        }

        .zd-demo-view h3 {
            color: var(--zd-dark);
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .zd-demo-view p {
            color: var(--zd-muted);
        }

        .zd-demo-notice {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 5px;
            background: #e6eeff;
            color: #1757b9;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .zd-demo-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0,1fr));
            gap: 12px;
            margin: 20px 0;
        }

        .zd-demo-stat {
            background: #fff;
            border: 1px solid var(--zd-border);
            border-radius: 10px;
            padding: 17px;
            border-left: 3px solid var(--zd-blue);
        }

        .zd-demo-stat strong {
            display: block;
            font-size: 28px;
            color: var(--zd-dark);
        }

        .zd-demo-stat small {
            font-size: 12px;
            color: var(--zd-muted);
        }

        .zd-demo-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            background: #fff;
            border: 1px solid var(--zd-border);
            border-radius: 9px;
            padding: 15px;
            margin-bottom: 12px;
        }

        .zd-demo-item strong {
            color: var(--zd-dark);
        }

        .zd-demo-item small {
            display: block;
            margin-top: 5px;
            color: var(--zd-muted);
        }

        .zd-demo-status {
            color: #087c50;
            background: #e0f7ec;
            border-radius: 20px;
            font-weight: 700;
            padding: 5px 12px;
            font-size: 12px;
        }

        .zd-cta {
            background: linear-gradient(120deg, #0756d9, #0788f5);
            text-align: center;
            padding: 55px 20px;
            color: #fff;
        }

        .zd-cta h2 {
            color: #fff;
            font-size: 31px;
            font-weight: 800;
            margin-bottom: 14px;
        }

        .zd-cta p {
            color: #e0edff;
            font-size: 16px;
            margin-bottom: 25px;
        }

        @media (max-width: 991px) {
            .zd-portfolio,
            .zd-features {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .zd-workflow {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .zd-hero {
                padding: 55px 15px;
            }

            .zd-hero h1 {
                font-size: 32px;
            }

            .zd-section {
                padding: 40px 0;
            }

            .zd-heading h2 {
                font-size: 26px;
            }

            .zd-portfolio,
            .zd-features,
            .zd-workflow {
                grid-template-columns: 1fr;
            }

            .zd-demo-panel {
                grid-template-columns: 1fr;
            }

            .zd-demo-content {
                padding: 16px;
            }

            .zd-demo-stats {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .zd-page * {
                transition: none !important;
                scroll-behavior: auto !important;
            }
        }
    </style>

    @php
        $projects = [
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

        $steps = [
            [
                'icon' => 'fa-server',
                'title' => 'Connect Your VPS',
                'description' => 'Register your server using its IP address and SSH port.',
            ],
            [
                'icon' => 'fa-key',
                'title' => 'Authenticate',
                'description' => 'Configure dedicated SSH access and verify your server connection.',
            ],
            [
                'icon' => 'fa-github',
                'title' => 'Connect Repository',
                'description' => 'Add your Git repository and configure your application.',
            ],
            [
                'icon' => 'fa-rocket',
                'title' => 'Deploy',
                'description' => 'Launch your application and manage it through ZeitOps.',
            ],
        ];

        $features = [
            [
                'icon' => 'fa-server',
                'title' => 'Server Management',
                'description' => 'Manage your connected VPS infrastructure from a centralized interface.',
            ],
            [
                'icon' => 'fa-shield',
                'title' => 'Secure SSH Access',
                'description' => 'Connect servers through dedicated SSH keys without submitting your root password.',
            ],
            [
                'icon' => 'fa-rocket',
                'title' => 'Website Deployment',
                'description' => 'Deploy applications from your source code repositories.',
            ],
            [
                'icon' => 'fa-globe',
                'title' => 'Domain Management',
                'description' => 'Organize your websites and associated domain configurations.',
            ],
            [
                'icon' => 'fa-database',
                'title' => 'Application Databases',
                'description' => 'Manage database resources associated with your applications.',
            ],
            [
                'icon' => 'fa-dashboard',
                'title' => 'Centralized Dashboard',
                'description' => 'View connected servers, registered websites and deployment information.',
            ],
        ];
    @endphp

    <div id="content" class="zd-page">

        {{-- Hero Section --}}
        <section class="zd-hero">
            <div class="zd-hero-inner">

            <span class="zd-eyebrow">
                ZEITOPS PLATFORM DEMONSTRATION
            </span>

                <h1>
                    From Code to <span>Production.</span>
                </h1>

                <p>
                    Discover a smarter way to manage your servers,
                    deploy your applications and simplify your
                    infrastructure with ZeitOps.
                </p>

                <div class="zd-actions">

                    <a href="{{ url('/register') }}"
                       class="zd-button zd-button-primary">
                        <i class="fa fa-rocket"></i>
                        Get Started
                    </a>

                    <a href="#interactive-demo"
                       class="zd-button zd-button-outline">
                        <i class="fa fa-play-circle"></i>
                        Interactive Demo
                    </a>

                    <a href="#portfolio"
                       class="zd-button zd-button-outline">
                        <i class="fa fa-briefcase"></i>
                        Explore Portfolio
                    </a>

                </div>
            </div>
        </section>

        {{-- Deployment Workflow --}}
        <section class="zd-section">
            <div class="container clearfix">

                <div class="zd-heading">
                    <small>Simple Workflow</small>

                    <h2>How ZeitOps Works</h2>

                    <p>
                        From connecting your server to deploying
                        your application, manage your infrastructure
                        through a guided workflow.
                    </p>
                </div>

                <div class="zd-workflow">

                    @foreach($steps as $step)
                        <article class="zd-step">

                        <span class="zd-step-number">
                            0{{ $loop->iteration }}
                        </span>

                            <div class="zd-step-icon">
                                <i class="fa {{ $step['icon'] }}"></i>
                            </div>

                            <h3>{{ $step['title'] }}</h3>

                            <p>{{ $step['description'] }}</p>

                        </article>
                    @endforeach

                </div>

            </div>
        </section>

        {{-- Interactive Dashboard Demo --}}
        <section id="interactive-demo"
                 class="zd-section zd-section-alt">

            <div class="container clearfix">

                <div class="zd-heading">

                    <small>Try the Experience</small>

                    <h2>Explore the ZeitOps Dashboard</h2>

                    <p>
                        Discover how infrastructure, websites and
                        deployments are organized within the platform.
                        Select a section to explore the demonstration.
                    </p>

                </div>

                <div class="zd-demo-panel">

                    <aside class="zd-demo-sidebar">

                        <div class="zd-demo-brand">
                            <i class="fa fa-server"></i>
                            ZeitOps
                        </div>

                        <button type="button"
                                class="zd-demo-tab active"
                                data-demo-tab="dashboard"
                                aria-pressed="true">
                            <i class="fa fa-home"></i>
                            Dashboard
                        </button>

                        <button type="button"
                                class="zd-demo-tab"
                                data-demo-tab="servers"
                                aria-pressed="false">
                            <i class="fa fa-server"></i>
                            Infrastructure
                        </button>

                        <button type="button"
                                class="zd-demo-tab"
                                data-demo-tab="websites"
                                aria-pressed="false">
                            <i class="fa fa-globe"></i>
                            Websites
                        </button>

                        <button type="button"
                                class="zd-demo-tab"
                                data-demo-tab="deployments"
                                aria-pressed="false">
                            <i class="fa fa-cloud-upload"></i>
                            Deployments
                        </button>

                        <button type="button"
                                class="zd-demo-tab"
                                data-demo-tab="security"
                                aria-pressed="false">
                            <i class="fa fa-shield"></i>
                            Security
                        </button>

                    </aside>

                    <div class="zd-demo-content">

                    <span class="zd-demo-notice">
                        READ-ONLY DEMONSTRATION
                    </span>

                        {{-- Dashboard --}}
                        <div class="zd-demo-view active"
                             data-demo-view="dashboard">

                            <h3>Infrastructure Overview</h3>

                            <p>
                                Manage your resources from one dashboard.
                            </p>

                            <div class="zd-demo-stats">

                                <div class="zd-demo-stat">
                                    <strong>2</strong>
                                    <small>Example Servers</small>
                                </div>

                                <div class="zd-demo-stat">
                                    <strong>7</strong>
                                    <small>Portfolio Projects</small>
                                </div>

                                <div class="zd-demo-stat">
                                    <strong>0</strong>
                                    <small>Example Failed Checks</small>
                                </div>

                            </div>

                            <div class="zd-demo-item">
                                <div>
                                    <strong>Production Server</strong>
                                    <small>Ubuntu · Apache · PHP</small>
                                </div>

                                <span class="zd-demo-status">
                                Connected
                            </span>
                            </div>

                            <div class="zd-demo-item">
                                <div>
                                    <strong>Application Server</strong>
                                    <small>Ubuntu · MySQL · PHP</small>
                                </div>

                                <span class="zd-demo-status">
                                Connected
                            </span>
                            </div>

                        </div>

                        {{-- Infrastructure --}}
                        <div class="zd-demo-view"
                             data-demo-view="servers">

                            <h3>Your Servers</h3>

                            <p>
                                View registered infrastructure and
                                connection information.
                            </p>

                            <div class="zd-demo-item">

                                <div>
                                    <strong>Production Server</strong>
                                    <small>203.0.113.10 · SSH 22</small>
                                </div>

                                <span class="zd-demo-status">
                                Connected
                            </span>

                            </div>

                            <div class="zd-demo-item">

                                <div>
                                    <strong>Application Server</strong>
                                    <small>203.0.113.20 · SSH 22</small>
                                </div>

                                <span class="zd-demo-status">
                                Connected
                            </span>

                            </div>

                            <a href="{{ url('/servers/new') }}"
                               class="zd-button zd-button-primary">
                                <i class="fa fa-plus"></i>
                                Connect Your Server
                            </a>

                        </div>

                        {{-- Websites --}}
                        <div class="zd-demo-view"
                             data-demo-view="websites">

                            <h3>Website Portfolio</h3>

                            <p>
                                Explore the projects associated with
                                this portfolio.
                            </p>

                            @foreach($projects as $project)

                                <div class="zd-demo-item">

                                    <div>
                                        <strong>
                                            {{ $project['name'] }}
                                        </strong>

                                        <small>
                                            {{ $project['domain'] }}
                                        </small>
                                    </div>

                                    <a href="https://{{ $project['domain'] }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="zd-visit">
                                        Visit
                                        <i class="fa fa-external-link"></i>
                                    </a>

                                </div>

                            @endforeach

                        </div>

                        {{-- Deployments --}}
                        <div class="zd-demo-view"
                             data-demo-view="deployments">

                            <h3>Deployment Workflow</h3>

                            <p>
                                An example of an application
                                deployment sequence.
                            </p>

                            @foreach([
                                'Repository connected',
                                'Source code downloaded',
                                'Dependencies installed',
                                'Application configured',
                                'Website deployed'
                            ] as $deploymentStep)

                                <div class="zd-demo-item">

                                    <strong>
                                        <i class="fa fa-check-circle"
                                           style="color:#16a34a;"></i>

                                        {{ $deploymentStep }}
                                    </strong>

                                    <span class="zd-demo-status">
                                    Completed
                                </span>

                                </div>

                            @endforeach

                        </div>

                        {{-- Security --}}
                        <div class="zd-demo-view"
                             data-demo-view="security">

                            <h3>Server Access & Security</h3>

                            <p>
                                Explore the server authentication
                                workflow.
                            </p>

                            <div class="zd-demo-item">
                                <strong>Dedicated SSH Key</strong>
                                <span class="zd-demo-status">
                                Configured
                            </span>
                            </div>

                            <div class="zd-demo-item">
                                <strong>Host Identity</strong>
                                <span class="zd-demo-status">
                                Verified
                            </span>
                            </div>

                            <div class="zd-demo-item">
                                <strong>SSH Authentication</strong>
                                <span class="zd-demo-status">
                                Key-based
                            </span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </section>

        {{-- Platform Features --}}
        <section class="zd-section">

            <div class="container clearfix">

                <div class="zd-heading">

                    <small>Powerful Infrastructure</small>

                    <h2>Discover ZeitOps Features</h2>

                    <p>
                        Essential tools to simplify your
                        application deployment workflow.
                    </p>

                </div>

                <div class="zd-features">

                    @foreach($features as $feature)

                        <article class="zd-feature">

                            <i class="fa {{ $feature['icon'] }}"></i>

                            <h3>{{ $feature['title'] }}</h3>

                            <p>{{ $feature['description'] }}</p>

                        </article>

                    @endforeach

                </div>

            </div>

        </section>

        {{-- Portfolio --}}
        <section id="portfolio"
                 class="zd-section zd-section-alt">

            <div class="container clearfix">

                <div class="zd-heading">

                    <small>Project Showcase</small>

                    <h2>Explore Our Portfolio</h2>

                    <p>
                        Discover a collection of web applications,
                        educational platforms and developer tools.
                        Visit each project to explore its experience.
                    </p>

                </div>

                <div class="zd-portfolio">

                    @foreach($projects as $project)

                        <article class="zd-project">

                            <div class="zd-project-cover"
                                 style="
                                --project-color: {{ $project['color'] }};
                                --project-color-end: {{ $project['color_end'] }};
                             ">

                            <span class="zd-project-category">
                                {{ $project['category'] }}
                            </span>

                                <i class="fa {{ $project['icon'] }}"></i>

                            </div>

                            <div class="zd-project-body">

                                <h3>{{ $project['name'] }}</h3>

                                <div class="zd-domain">

                                    <i class="fa fa-link"></i>

                                    {{ $project['domain'] }}

                                </div>

                                <p>
                                    {{ $project['description'] }}
                                </p>

                                <div class="zd-project-footer">

                                <span class="zd-project-label">
                                    <i class="fa fa-globe"></i>
                                    Web Project
                                </span>

                                    <a href="https://{{ $project['domain'] }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="zd-visit">

                                        Visit Website

                                        <i class="fa fa-external-link"></i>

                                    </a>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            </div>

        </section>

        {{-- Final Call to Action --}}
        <section class="zd-cta">

            <h2>Ready to Deploy Your Next Project?</h2>

            <p>
                Your servers. Your applications. Your infrastructure.
            </p>

            <div class="zd-actions">

                <a href="{{ url('/register') }}"
                   class="zd-button zd-button-light">

                    <i class="fa fa-user"></i>
                    Create Your Account

                </a>

                <a href="{{ url('/servers/new') }}"
                   class="zd-button zd-button-outline">

                    <i class="fa fa-server"></i>
                    Connect Your VPS

                </a>

            </div>

            <p style="margin-top:25px; margin-bottom:0; opacity:.85;">
                Build Smart. Deploy Faster. Scale Anywhere.
            </p>

        </section>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const tabs = document.querySelectorAll('[data-demo-tab]');
            const views = document.querySelectorAll('[data-demo-view]');

            tabs.forEach(function (tab) {

                tab.addEventListener('click', function () {

                    const target = this.dataset.demoTab;

                    tabs.forEach(function (item) {
                        item.classList.remove('active');
                        item.setAttribute('aria-pressed', 'false');
                    });

                    views.forEach(function (view) {

                        view.classList.toggle(
                            'active',
                            view.dataset.demoView === target
                        );

                    });

                    this.classList.add('active');
                    this.setAttribute('aria-pressed', 'true');

                });

            });

            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

            document.querySelectorAll('.zd-page a[href^="#"]')
                .forEach(function (link) {

                    link.addEventListener('click', function (event) {

                        const target = document.querySelector(
                            this.getAttribute('href')
                        );

                        if (target) {
                            event.preventDefault();

                            target.scrollIntoView({
                                behavior: reducedMotion ? 'auto' : 'smooth',
                                block: 'start'
                            });
                        }

                    });

                });

        });
    </script>

@endsection
