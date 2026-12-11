```
<style>
    /* =========================================
       ZEITOPS PROFESSIONAL FOOTER
    ========================================= */

    #footer.zeitops-footer {
        position: relative;
        overflow: hidden;
        background: linear-gradient(
            155deg,
            #20366b 0%,
            #192650 45%,
            #121737 100%
        );
        color: #b0bbd5;
        border: none;
        font-size: 14px;
        padding: 0;
    }

    #footer.zeitops-footer * {
        box-sizing: border-box;
    }

    #footer.zeitops-footer::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 110px;
        pointer-events: none;
        background-image: radial-gradient(
            rgba(255, 255, 255, .13) 2px,
            transparent 2px
        );
        background-size: 24px 24px;
        mask-image: linear-gradient(#000, transparent);
        opacity: .6;
    }

    .zo-footer-container {
        position: relative;
        width: 100%;
        max-width: 1440px;
        padding: 65px 35px 0;
        margin: 0 auto;
    }

    /* Branding */

    .zo-footer-brand {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 30px;
        padding-bottom: 35px;
        margin-bottom: 40px;
        border-bottom: 1px solid rgba(255,255,255,.12);
    }

    .zo-footer-logo {
        display: block;
        max-width: 210px;
        max-height: 65px;
        object-fit: contain;
        margin-bottom: 12px;
    }

    .zo-footer-slogan {
        color: #fff;
        font-size: 15px;
        font-weight: 500;
        margin: 0 0 5px;
    }

    .zo-footer-description {
        font-size: 13px;
        color: #a4b2d1;
        margin: 0;
        line-height: 1.8;
    }

    /* Primary Grid */

    .zo-footer-grid {
        display: grid;
        grid-template-columns:
            repeat(4, minmax(0, 1fr))
            minmax(0, 1.5fr);
        gap: 35px;
    }

    .zo-footer-column h4 {
        font-size: 16px;
        font-weight: 700;
        color: #fff !important;
        padding-bottom: 17px;
        margin: 0 0 20px;
        border-bottom: 1px solid rgba(255,255,255,.25);
    }

    .zo-footer-column ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .zo-footer-column li {
        margin-bottom: 13px;
        line-height: 1.6;
    }

    .zo-footer-column a {
        color: #adb9d6 !important;
        text-decoration: none !important;
        font-size: 14px;
        display: inline-block;
        transition: color .2s, transform .2s;
    }

    .zo-footer-column a:hover {
        color: #fff !important;
        transform: translateX(4px);
    }

    /* Resource Cards */

    .zo-footer-resource {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 23px 20px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 12px;
        margin-bottom: 18px;
        text-decoration: none !important;
        transition: background .25s, border-color .25s;
    }

    .zo-footer-resource:hover {
        background: rgba(255,255,255,.07);
        border-color: #69bfff;
    }

    .zo-footer-resource-icon {
        color: #67c9ff;
        font-size: 26px;
        flex-shrink: 0;
    }

    .zo-footer-resource.blog
    .zo-footer-resource-icon {
        color: #ffc248;
    }

    .zo-footer-resource-text {
        flex: 1;
    }

    .zo-footer-resource-text h5 {
        color: #fff !important;
        font-size: 15px;
        font-weight: 600;
        margin: 0 0 7px;
    }

    .zo-footer-resource-text p {
        font-size: 12px;
        line-height: 1.6;
        color: #aab8d5;
        margin: 0;
    }

    .zo-footer-resource-arrow {
        font-size: 15px;
        color: #67c9ff;
    }

    /* Support */

    .zo-footer-support {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 18px 0;
    }

    .zo-footer-support-info {
        flex: 1;
    }

    .zo-footer-support-info strong {
        color: white;
        font-size: 15px;
        display: block;
        margin-bottom: 5px;
    }

    .zo-footer-support-info span {
        font-size: 12px;
        color: #aab8d5;
    }

    .zo-footer-support-btn {
        background: #ffb900;
        color: #17213d !important;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none !important;
        white-space: nowrap;
        transition: background .2s;
    }

    .zo-footer-support-btn:hover {
        background: #ffd05c;
    }

    /* Product Brands */

    .zo-footer-products {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 40px;
        padding: 30px 0;
        border-top: 1px solid rgba(255,255,255,.12);
        border-bottom: 1px solid rgba(255,255,255,.12);
    }

    .zo-footer-product {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px;
        border: 1px solid rgba(255,255,255,.1);
        background: rgba(255,255,255,.025);
        border-radius: 10px;
        text-decoration: none !important;
        transition: background .25s, border-color .25s;
    }

    .zo-footer-product:hover {
        background: rgba(255,255,255,.075);
        border-color: #67c9ff;
    }

    .zo-footer-product-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        border-radius: 10px;
        background: rgba(103,201,255,.1);
        color: #67c9ff;
        flex-shrink: 0;
    }

    .zo-footer-product strong {
        display: block;
        color: #fff;
        font-size: 16px;
        margin-bottom: 5px;
    }

    .zo-footer-product span {
        font-size: 12px;
        color: #adb9d6;
    }

    /* Technology Logos */

    .zo-footer-technologies {
        text-align: center;
        padding: 35px 0;
    }

    .zo-footer-technologies h5 {
        color: #99a9ce !important;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin: 0 0 25px;
    }

    .zo-footer-tech-list {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 35px;
    }

    .zo-footer-tech {
        display: flex;
        align-items: center;
        gap: 9px;
        opacity: .65;
        color: #fff;
        font-size: 17px;
        font-weight: 600;
        transition: opacity .25s;
    }

    .zo-footer-tech:hover {
        opacity: 1;
    }

    .zo-footer-tech i {
        font-size: 28px;
    }

    /* Bottom Footer */

    .zo-footer-bottom {
        background: rgba(0,0,0,.15);
        border-top: 1px solid rgba(255,255,255,.08);
    }

    .zo-footer-bottom-inner {
        max-width: 1440px;
        margin: 0 auto;
        padding: 24px 35px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }

    .zo-footer-copyright p {
        color: #a9b5d1;
        font-size: 13px;
        margin: 0 0 5px;
    }

    .zo-footer-copyright small {
        color: #91a0c2;
        font-size: 12px;
    }

    .zo-footer-legal {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
    }

    .zo-footer-legal a {
        color: #aab8d5 !important;
        font-size: 12px;
        text-decoration: none !important;
    }

    .zo-footer-legal a:hover {
        color: white !important;
    }

    .zo-footer-social {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .zo-footer-social a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 8px;
        border: 1px solid rgba(255,255,255,.15);
        color: #c7d2ec !important;
        font-size: 17px;
        text-decoration: none !important;
        transition: background .2s, color .2s;
    }

    .zo-footer-social a:hover {
        color: #fff !important;
        background: #3465bd;
    }

    /* Responsive */

    @media (max-width: 1200px) {

        .zo-footer-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .zo-footer-resources {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .zo-footer-support {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 768px) {

        .zo-footer-container {
            padding: 40px 22px 0;
        }

        .zo-footer-brand {
            flex-direction: column;
            align-items: flex-start;
        }

        .zo-footer-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 28px;
        }

        .zo-footer-resources,
        .zo-footer-products {
            grid-template-columns: 1fr;
        }

        .zo-footer-bottom-inner {
            flex-direction: column;
            text-align: center;
            padding: 25px 20px;
        }

        .zo-footer-legal {
            justify-content: center;
        }

        .zo-footer-tech-list {
            gap: 25px;
        }
    }

    @media (max-width: 420px) {

        .zo-footer-grid {
            grid-template-columns: 1fr;
        }

        .zo-footer-support {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    /* Animated particle background */
    #footer.zeitops-footer { isolation: isolate; background: linear-gradient(155deg,#16264b,#0d1532 65%,#080d20); }
    #footer.zeitops-footer::before { display:none; }
    #footer .zo-particle-canvas { position:absolute; inset:0; width:100%; height:100%; z-index:0; pointer-events:none; }
    #footer .zo-footer-container, #footer .zo-footer-bottom { position:relative; z-index:1; }
    #footer .zo-footer-bottom { background:rgba(5,9,24,.55); }
    @media (prefers-reduced-motion: reduce) { #footer .zo-particle-canvas { display:none; } }

</style>

<footer id="footer" class="footer-dark zeitops-footer">
    <canvas class="zo-particle-canvas" aria-hidden="true"></canvas>

    <div class="zo-footer-container">

        {{-- =====================================
             BRANDING
        ====================================== --}}

        <div class="zo-footer-brand">

            <div>
                <a href="{{ url('/') }}">
                    <img
                        src="{{ asset('img/sidebar.png') }}"
                        class="zo-footer-logo"
                        alt="ZeitOps"
                    >
                </a>

                <p class="zo-footer-slogan">
                    Build Smart. Deploy Faster. Scale Anywhere.
                </p>

                <p class="zo-footer-description">
                    Your unified platform for infrastructure,
                    website creation and intelligent automation.
                </p>
            </div>

            <a href="{{ url('/register') }}"
               class="zo-footer-support-btn">

                <i class="fa fa-rocket"></i>
                &nbsp; Get Started with ZeitOps

            </a>

        </div>

        {{-- =====================================
             MAIN NAVIGATION
        ====================================== --}}

        <div class="zo-footer-grid">

            {{-- Infrastructure --}}

            <div class="zo-footer-column">

                <h4>Infrastructure</h4>

                <ul>
                    <li>
                        <a href="{{ url('/panel/servers/all') }}">
                            Server Management
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/panel/websites/all') }}">
                            Website Management
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/panel/deployments') }}">
                            Application Deployment
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/panel/dns') }}">
                            DNS Management
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/panel/uptime') }}">
                            Uptime Monitoring
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/panel/servers/all') }}">
                            SSH &amp; Server Access
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/panel/agent') }}">
                            Infrastructure Health
                        </a>
                    </li>
                </ul>

            </div>

            {{-- Products --}}

            <div class="zo-footer-column">

                <h4>Products</h4>

                <ul>
                    <li>
                        <a href="{{ url('/panel/siteplus') }}">
                            SitePlus
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/panel/agent') }}">
                            ZeitOps Agent
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/panel/botrider') }}">
                            BotRider
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/panel/siteplus') }}">
                            Visual Website Builder
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/panel/botrider') }}">
                            AI Customer Support
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/panel/agent') }}">
                            Real-Time Monitoring
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/panel/automation') }}">
                            Automation
                        </a>
                    </li>
                </ul>

            </div>

            {{-- Resources --}}

            <div class="zo-footer-column">

                <h4>Resources</h4>

                <ul>
                    <li>
                        <a href="{{ url('/documentation') }}">
                            Documentation
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/blog') }}">
                            Blog &amp; Articles
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/faq') }}">
                            Frequently Asked Questions
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/knowledge-base') }}">
                            Knowledge Base
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/developers') }}">
                            Developer Resources
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/demo') }}">
                            Platform Demo
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/changelog') }}">
                            Release Notes
                        </a>
                    </li>
                </ul>

            </div>

            {{-- Company --}}

            <div class="zo-footer-column">

                <h4>Company</h4>

                <ul>
                    <li>
                        <a href="{{ url('/about') }}">
                            About ZeitOps
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/contact') }}">
                            Contact Us
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/pricing') }}">
                            Pricing &amp; Plans
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/careers') }}">
                            Careers
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/partners') }}">
                            Partnerships
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/privacy') }}">
                            Privacy Policy
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/terms') }}">
                            Terms of Service
                        </a>
                    </li>
                </ul>

            </div>

            {{-- Resource Cards & Support --}}

            <div class="zo-footer-resources">

                <a href="{{ url('/blog') }}"
                   class="zo-footer-resource blog">

                    <i class="fa fa-newspaper-o
                              zo-footer-resource-icon"></i>

                    <div class="zo-footer-resource-text">
                        <h5>ZeitOps Magazine</h5>
                        <p>
                            Explore technology, DevOps
                            and industry insights.
                        </p>
                    </div>

                    <i class="fa fa-arrow-right
                              zo-footer-resource-arrow"></i>

                </a>

                <a href="{{ url('/knowledge-base') }}"
                   class="zo-footer-resource">

                    <i class="fa fa-book
                              zo-footer-resource-icon"></i>

                    <div class="zo-footer-resource-text">
                        <h5>Knowledge Base</h5>
                        <p>
                            Learn, troubleshoot and
                            get more from ZeitOps.
                        </p>
                    </div>

                    <i class="fa fa-arrow-right
                              zo-footer-resource-arrow"></i>

                </a>

                <div class="zo-footer-support">

                    <div class="zo-footer-support-info">
                        <strong>Need assistance?</strong>
                        <span>We're here to help.</span>
                    </div>

                    <a href="{{ url('/contact') }}"
                       class="zo-footer-support-btn">

                        <i class="fa fa-comments"></i>
                        Support

                    </a>

                </div>

            </div>

        </div>

        {{-- =====================================
             ZEITOPS PRODUCT ECOSYSTEM
        ====================================== --}}

        <div class="zo-footer-products">

            <a href="{{ url('/panel/siteplus') }}"
               class="zo-footer-product">

                <div class="zo-footer-product-icon">
                    <i class="fa fa-th-large"></i>
                </div>

                <div>
                    <strong>SitePlus</strong>
                    <span>
                        Create, customize and publish websites.
                    </span>
                </div>

            </a>

            <a href="{{ url('/panel/agent') }}"
               class="zo-footer-product">

                <div class="zo-footer-product-icon">
                    <i class="fa fa-microchip"></i>
                </div>

                <div>
                    <strong>ZeitOps Agent</strong>
                    <span>
                        Monitor and understand your infrastructure.
                    </span>
                </div>

            </a>

            <a href="{{ url('/panel/botrider') }}"
               class="zo-footer-product">

                <div class="zo-footer-product-icon">
                    <i class="fa fa-comments-o"></i>
                </div>

                <div>
                    <strong>BotRider</strong>
                    <span>
                        Build intelligent AI-powered chatbots.
                    </span>
                </div>

            </a>

        </div>

        {{-- =====================================
             TECHNOLOGY ECOSYSTEM
        ====================================== --}}

        <div class="zo-footer-technologies">

            <h5>Built with modern technologies</h5>

            <div class="zo-footer-tech-list">

                <div class="zo-footer-tech">
                    <i class="fa fa-linux"></i>
                    Linux
                </div>

                <div class="zo-footer-tech">
                    <i class="fa fa-cube"></i>
                    Docker
                </div>

                <div class="zo-footer-tech">
                    <i class="fa fa-code"></i>
                    Laravel
                </div>

                <div class="zo-footer-tech">
                    <i class="fa fa-cog"></i>
                    Rust
                </div>

                <div class="zo-footer-tech">
                    <i class="fa fa-github"></i>
                    GitHub
                </div>

                <div class="zo-footer-tech">
                    <i class="fa fa-database"></i>
                    MySQL
                </div>

                <div class="zo-footer-tech">
                    <i class="fa fa-cloud"></i>
                    Cloudflare
                </div>

            </div>

        </div>

    </div>

    {{-- =====================================
         COPYRIGHT & SOCIAL MEDIA
    ====================================== --}}

    <div class="zo-footer-bottom">

        <div class="zo-footer-bottom-inner">

            <div class="zo-footer-copyright">

                <p>
                    &copy; {{ date('Y') }} ZeitOps.
                    All rights reserved.
                </p>

                <small>
                    Developed in the Netherlands 🇳🇱
                </small>

            </div>

            <div class="zo-footer-legal">

                <a href="{{ url('/privacy') }}">
                    Privacy
                </a>

                <a href="{{ url('/terms') }}">
                    Terms
                </a>

                <a href="{{ url('/cookies') }}">
                    Cookies
                </a>

                <a href="{{ url('/contact') }}">
                    Contact
                </a>

            </div>

            <div class="zo-footer-social">

                {{-- Instagram --}}
                <a href="https://www.instagram.com/zeitops.eu/"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="ZeitOps Instagram"
                   title="Follow us on Instagram">

                    <i class="fa fa-instagram"></i>

                </a>

                {{-- YouTube --}}
                <a href="https://www.youtube.com/@ZeitopsAssistant"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="ZeitOps YouTube"
                   title="Subscribe to our YouTube channel">

                    <i class="fa fa-youtube-play"></i>

                </a>

            </div>

        </div>

    </div>

</footer>

```
<script>
    (() => {
        const footer = document.querySelector('#footer.zeitops-footer');
        const canvas = footer?.querySelector('.zo-particle-canvas');
        if (!canvas || canvas.dataset.initialized) return;
        canvas.dataset.initialized = 'true';
        const ctx = canvas.getContext('2d');
        if (!ctx || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        let w = 0, h = 0, raf = 0, visible = false;
        const count = 3600;
        const points = Array.from({length: count}, (_, i) => {
            const y = 1 - 2 * (i + .5) / count;
            const a = i * Math.PI * (3 - Math.sqrt(5));
            const r = Math.sqrt(1 - y*y);
            return [r*Math.cos(a), y, r*Math.sin(a), (i%13)/13];
        });
        function resize() {
            w = footer.clientWidth; h = footer.clientHeight;
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            canvas.width = Math.round(w*dpr); canvas.height = Math.round(h*dpr);
            ctx.setTransform(dpr,0,0,dpr,0,0);
        }
        function draw(ms) {
            raf = 0;
            if (!visible || document.hidden) return;
            const t = ms * .001;
            ctx.clearRect(0,0,w,h);
            const radius = Math.min(w*.37,h*.46,430);
            const cx = w*.52, cy = h*.44;
            const glow = ctx.createRadialGradient(cx,cy,0,cx,cy,radius*1.65);
            glow.addColorStop(0,'rgba(40,100,220,.13)');
            glow.addColorStop(1,'rgba(40,100,220,0)');
            ctx.fillStyle = glow; ctx.fillRect(0,0,w,h);
            const a = t*.19, ca = Math.cos(a), sa = Math.sin(a);
            const b = t*.13, cb = Math.cos(b), sb = Math.sin(b);
            for (const [x,y,z,seed] of points) {
                const wave = 1 + .21*Math.sin(5*x+3*y+t*1.15)*Math.cos(4*z-t*.8)
                    + .12*Math.sin(7*y+4*z+t*.7);
                const X = x*wave, Y = y*wave, Z = z*wave;
                const rx = X*ca+Z*sa, rz = -X*sa+Z*ca;
                const ry = Y*cb-rz*sb, depth = Y*sb+rz*cb;
                const perspective = 3.8/(3.8-depth);
                const px = cx+rx*radius*perspective, py = cy+ry*radius*perspective;
                const light = Math.max(0, .5+depth*.38);
                const ridge = Math.pow(Math.abs(Math.sin(5*x+3*y+t*1.15)),8);
                const alpha = Math.min(.65, .05+light*.18+ridge*.25);
                const size = (.55+seed*.8)*perspective;
                ctx.fillStyle = `rgba(${Math.round(100+light*100)},${Math.round(155+light*80)},255,${alpha})`;
                ctx.fillRect(px,py,size,size);
            }
            raf = requestAnimationFrame(draw);
        }
        function sync() {
            if (visible && !document.hidden && !raf) raf = requestAnimationFrame(draw);
            else if ((!visible || document.hidden) && raf) { cancelAnimationFrame(raf); raf=0; }
        }
        resize();
        if ('ResizeObserver' in window) new ResizeObserver(resize).observe(footer);
        else window.addEventListener('resize',resize);
        if ('IntersectionObserver' in window) {
            new IntersectionObserver(([entry]) => { visible=entry.isIntersecting; sync(); }).observe(footer);
        } else { visible=true; sync(); }
        document.addEventListener('visibilitychange',sync);
    })();
</script>
