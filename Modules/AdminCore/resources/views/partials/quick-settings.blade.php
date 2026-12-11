@php
    $admin = auth('admin')->user();

    $adminName = $admin?->name ?? 'Administrator';

    $initials = \Illuminate\Support\Str::upper(
        \Illuminate\Support\Str::substr($adminName, 0, 2)
    );

    $quickLinks = [
        [
            'title' => 'Dashboard',
            'description' => 'Overview and website statistics',
            'icon' => 'icon-home',
            'route' => 'admin.dashboard',
        ],
        [
            'title' => 'Content Management',
            'description' => 'Manage website content',
            'icon' => 'icon-description',
            'route' => 'admin.pages.index',
        ],
        [
            'title' => 'Administrators',
            'description' => 'Manage administrator accounts',
            'icon' => 'icon-account_circle',
            'route' => 'admin.admins.index',
        ],
        [
            'title' => 'Account Settings',
            'description' => 'Manage your preferences',
            'icon' => 'icon-settings1',
            'route' => 'admin.settings',
        ],
    ];
@endphp

<style>
    /* ========================================
       ZeitOps Quick Access Panel
    ======================================== */

    #zo-quick-access {
        --zo-background: #242b33;
        --zo-surface: #2c3540;
        --zo-border: #39434f;
        --zo-primary: #198754;
        --zo-text: #f1f5f9;
        --zo-muted: #9ca8b7;

        position: fixed !important;
        inset: 0 0 0 auto !important;

        width: 350px !important;
        max-width: 100vw !important;

        height: 100vh !important;
        height: 100dvh !important;
        max-height: 100dvh !important;

        margin: 0 !important;
        padding: 0 !important;

        background: var(--zo-background) !important;
        color: var(--zo-text) !important;

        border: 0 !important;
        border-left: 1px solid var(--zo-border) !important;
        border-radius: 0 !important;

        direction: ltr !important;
        text-align: left !important;

        overflow: hidden !important;

        box-shadow: -10px 0 45px rgba(0, 0, 0, .25);
    }

    /* Completely remove closed panel */

    #zo-quick-access:not([open]) {
        display: none !important;
    }

    #zo-quick-access[open] {
        display: flex !important;
        flex-direction: column;
        animation: zoSlideIn .25s ease-out;
    }

    #zo-quick-access::backdrop {
        background: rgba(0, 0, 0, .45);
        backdrop-filter: blur(2px);
    }

    #zo-quick-access * {
        box-sizing: border-box;
    }

    @keyframes zoSlideIn {
        from {
            transform: translateX(100%);
        }

        to {
            transform: translateX(0);
        }
    }

    /* ========================================
       Header
    ======================================== */

    #zo-quick-access .zo-header {
        display: flex;
        align-items: center;
        justify-content: space-between;

        flex-shrink: 0;

        padding: 22px 20px;

        border-bottom: 1px solid var(--zo-border);
    }

    #zo-quick-access .zo-header h4 {
        font-size: 19px;
        font-weight: 600;
        color: var(--zo-text) !important;
        margin: 0 0 6px;
        line-height: 1.4;
    }

    #zo-quick-access .zo-header p {
        font-size: 11px;
        color: var(--zo-muted) !important;
        margin: 0;
    }

    #zo-quick-access .zo-close {
        display: flex;
        align-items: center;
        justify-content: center;

        width: 34px;
        height: 34px;

        background: var(--zo-surface);
        color: var(--zo-muted) !important;

        border: 1px solid var(--zo-border);
        border-radius: 7px;

        cursor: pointer;
        font-size: 23px;
        line-height: 1;

        transition: .2s ease;
    }

    #zo-quick-access .zo-close:hover {
        background: #dc3545;
        border-color: #dc3545;
        color: #fff !important;
    }

    /* ========================================
       Body
    ======================================== */

    #zo-quick-access .zo-body {
        flex: 1;
        min-height: 0;

        padding: 20px 16px;

        overflow-x: hidden;
        overflow-y: auto;

        overscroll-behavior: contain;

        scrollbar-width: thin;
        scrollbar-color: #46515e transparent;
    }

    #zo-quick-access .zo-body::-webkit-scrollbar {
        width: 4px;
    }

    #zo-quick-access .zo-body::-webkit-scrollbar-thumb {
        background: #46515e;
        border-radius: 10px;
    }

    #zo-quick-access .zo-body::-webkit-scrollbar-track {
        background: transparent;
    }

    /* ========================================
       Administrator Profile
    ======================================== */

    #zo-quick-access .zo-profile {
        display: flex;
        align-items: center;
        gap: 13px;

        padding: 15px;

        margin-bottom: 28px;

        border: 1px solid var(--zo-border);
        border-radius: 9px;

        background: var(--zo-surface);
    }

    #zo-quick-access .zo-avatar {
        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        width: 46px;
        height: 46px;

        border-radius: 9px;
        background: var(--zo-primary);
        color: #fff !important;

        font-size: 17px;
        font-weight: 600;
    }

    #zo-quick-access .zo-profile-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--zo-text) !important;
        margin: 0 0 5px;
    }

    #zo-quick-access .zo-profile-role {
        font-size: 11px;
        color: var(--zo-muted) !important;
        margin: 0;
    }

    /* ========================================
       Sections
    ======================================== */

    #zo-quick-access .zo-section {
        margin: 0 0 28px;
        padding: 0;
        text-align: left !important;
    }

    #zo-quick-access .zo-section-title {
        font-size: 10px;
        font-weight: 600;

        text-transform: uppercase;
        letter-spacing: 1.3px;

        color: var(--zo-muted) !important;

        margin: 0 0 12px;
        padding-left: 5px;
    }

    /* ========================================
       Navigation Links
    ======================================== */

    #zo-quick-access .zo-links {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    #zo-quick-access .zo-link {
        display: flex;
        align-items: center;
        gap: 12px;

        padding: 12px 9px;

        border: 1px solid transparent;
        border-radius: 8px;

        background: transparent;

        color: var(--zo-text) !important;
        text-decoration: none !important;
        text-align: left !important;

        transition: background .2s ease,
        border-color .2s ease;
    }

    #zo-quick-access .zo-link:hover,
    #zo-quick-access .zo-link.is-active {
        background: var(--zo-surface);
        border-color: var(--zo-border);
    }

    #zo-quick-access .zo-link-icon {
        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        width: 38px;
        height: 38px;

        background: rgba(25, 135, 84, .15);
        color: #42c98b !important;

        border-radius: 8px;
        font-size: 17px;
    }

    #zo-quick-access .zo-link-icon i {
        color: inherit !important;
    }

    #zo-quick-access .zo-link-content {
        flex: 1;
        min-width: 0;
    }

    #zo-quick-access .zo-link-title {
        display: block;

        color: var(--zo-text) !important;
        font-size: 12px;
        font-weight: 600;

        margin-bottom: 4px;
    }

    #zo-quick-access .zo-link-description {
        display: block;

        font-size: 10px;
        line-height: 1.6;

        color: var(--zo-muted) !important;
    }

    #zo-quick-access .zo-arrow {
        color: var(--zo-muted) !important;
        font-size: 20px;
        font-weight: 300;
    }

    /* ========================================
       Application Information
    ======================================== */

    #zo-quick-access .zo-info {
        background: var(--zo-surface);

        border: 1px solid var(--zo-border);
        border-radius: 9px;

        padding: 3px 13px;
    }

    #zo-quick-access .zo-info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 10px;
        padding: 13px 0;

        border-bottom: 1px solid var(--zo-border);

        font-size: 11px;
    }

    #zo-quick-access .zo-info-row:last-child {
        border-bottom: none;
    }

    #zo-quick-access .zo-info-label {
        color: var(--zo-muted) !important;
    }

    #zo-quick-access .zo-info-value {
        color: var(--zo-text) !important;
        font-weight: 500;
        text-align: right;
        overflow-wrap: anywhere;
    }

    #zo-quick-access .zo-environment {
        display: inline-flex;

        padding: 4px 8px;

        border-radius: 5px;

        background: rgba(25, 135, 84, .12);
        color: #42c98b !important;

        font-size: 10px;
    }

    /* ========================================
       Footer
    ======================================== */

    #zo-quick-access .zo-footer {
        flex-shrink: 0;

        text-align: center !important;

        padding: 20px 15px;

        border-top: 1px solid var(--zo-border);

        background: var(--zo-background);
    }

    #zo-quick-access .zo-brand {
        font-size: 23px;
        font-weight: 700;
        letter-spacing: -.5px;

        color: var(--zo-text) !important;

        margin-bottom: 4px;
    }

    #zo-quick-access .zo-brand span {
        color: #42c98b !important;
    }

    #zo-quick-access .zo-slogan {
        font-size: 10px;
        color: var(--zo-muted) !important;
        letter-spacing: 1.5px;
        margin-bottom: 12px;
    }

    #zo-quick-access .zo-copyright {
        font-size: 10px;
        color: var(--zo-muted) !important;
    }

    #zo-quick-access button:focus-visible,
    #zo-quick-access a:focus-visible {
        outline: 2px solid #42c98b;
        outline-offset: 3px;
    }

    /* Mobile */

    @media (max-width: 480px) {
        #zo-quick-access {
            width: min(350px, 100vw) !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #zo-quick-access[open] {
            animation: none;
        }
    }
</style>

<!-- ZeitOps Quick Access Panel -->

<dialog id="zo-quick-access"
        aria-labelledby="zo-quick-access-title">

    <!-- Header -->

    <div class="zo-header">

        <div>

            <h4 id="zo-quick-access-title">
                Quick Access
            </h4>

            <p>
                {{ now()->format('l, d F Y') }}
            </p>

        </div>

        <button type="button"
                id="zo-close-panel"
                class="zo-close"
                aria-label="Close quick access"
                autofocus>

            &times;

        </button>

    </div>

    <!-- Scrollable Body -->

    <div class="zo-body">

        <!-- Administrator Profile -->

        <div class="zo-profile">

            <div class="zo-avatar">
                {{ $initials }}
            </div>

            <div>

                <div class="zo-profile-name">
                    {{ $adminName }}
                </div>

                <div class="zo-profile-role">
                    ZeitOps Administrator
                </div>

            </div>

        </div>

        <!-- Quick Navigation -->

        <div class="zo-section">

            <h6 class="zo-section-title">
                Quick Navigation
            </h6>

            <div class="zo-links">

                @foreach($quickLinks as $link)

                    @if(\Illuminate\Support\Facades\Route::has($link['route']))

                        <a href="{{ route($link['route']) }}"
                           class="zo-link {{ request()->routeIs($link['route']) ? 'is-active' : '' }}">

                            <div class="zo-link-icon">

                                <i class="{{ $link['icon'] }}"></i>

                            </div>

                            <div class="zo-link-content">

                                <span class="zo-link-title">
                                    {{ $link['title'] }}
                                </span>

                                <span class="zo-link-description">
                                    {{ $link['description'] }}
                                </span>

                            </div>

                            <span class="zo-arrow">
                                &rsaquo;
                            </span>

                        </a>

                    @endif

                @endforeach

                <!-- Frontend Website -->

                <a href="{{ url('/') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="zo-link">

                    <div class="zo-link-icon">

                        <i class="icon-visibility"></i>

                    </div>

                    <div class="zo-link-content">

                        <span class="zo-link-title">
                            Visit Website
                        </span>

                        <span class="zo-link-description">
                            Open the public ZeitOps website
                        </span>

                    </div>

                    <span class="zo-arrow">
                        &rsaquo;
                    </span>

                </a>

            </div>

        </div>

        <!-- Application Information -->

        <div class="zo-section">

            <h6 class="zo-section-title">
                Application Information
            </h6>

            <div class="zo-info">

                <div class="zo-info-row">

                    <span class="zo-info-label">
                        Application
                    </span>

                    <span class="zo-info-value">
                        ZeitOps
                    </span>

                </div>

                <div class="zo-info-row">

                    <span class="zo-info-label">
                        Version
                    </span>

                    <span class="zo-info-value">
                        {{ config('app.version', 'Not configured') }}
                    </span>

                </div>

                <div class="zo-info-row">

                    <span class="zo-info-label">
                        Environment
                    </span>

                    <span class="zo-environment">
                        {{ ucfirst(app()->environment()) }}
                    </span>

                </div>

                <div class="zo-info-row">

                    <span class="zo-info-label">
                        Timezone
                    </span>

                    <span class="zo-info-value">
                        {{ config('app.timezone') }}
                    </span>

                </div>

            </div>

        </div>

    </div>

    <!-- Footer -->

    <div class="zo-footer">

        <div class="zo-brand">
            Zeit<span>Ops</span>
        </div>

        <div class="zo-slogan">
            BUILD SMART.
        </div>

        <div class="zo-copyright">
            &copy; {{ now()->year }} ZeitOps.
            All rights reserved.
        </div>

    </div>

</dialog>

<script>
    (function () {

        const panel = document.getElementById('zo-quick-access');
        const closeButton = document.getElementById('zo-close-panel');

        if (!panel || !closeButton) {
            return;
        }

        let lastTrigger = null;

        function openPanel(trigger) {

            if (panel.open) {
                return;
            }

            lastTrigger = trigger;

            panel.showModal();

            trigger.setAttribute('aria-expanded', 'true');

        }

        function closePanel() {

            if (panel.open) {
                panel.close();
            }

        }

        /* Open panel from header */

        document.addEventListener('click', function (event) {

            const trigger = event.target.closest(
                '[data-zo-quick-access], .quick-settings-btn'
            );

            if (!trigger) {
                return;
            }

            event.preventDefault();
            event.stopImmediatePropagation();

            if (panel.open) {
                closePanel();
            } else {
                openPanel(trigger);
            }

        }, true);

        /* Close button */

        closeButton.addEventListener('click', closePanel);

        /* Close when clicking the backdrop */

        panel.addEventListener('click', function (event) {

            if (event.target !== panel) {
                return;
            }

            const rect = panel.getBoundingClientRect();

            const outside =
                event.clientX < rect.left ||
                event.clientX > rect.right ||
                event.clientY < rect.top ||
                event.clientY > rect.bottom;

            if (outside) {
                closePanel();
            }

        });

        /* Escape is handled natively by dialog */

        panel.addEventListener('close', function () {

            if (lastTrigger) {

                lastTrigger.setAttribute('aria-expanded', 'false');

                lastTrigger.focus({
                    preventScroll: true
                });

            }

        });

    })();
</script>

<!-- ZeitOps Quick Access Panel End -->
