@extends('frontend.layouts.master')
@section('pageTitle')
    Contact & Support — ZeitOps
@endsection
@section('pageWrapper')
    <style>
        .zcontact{--blue:#0866ef;--ink:#112344;--muted:#52647c;--line:#dce6f3;background:#f6f9ff;color:var(--ink)}
        .zcontact *{box-sizing:border-box}.zcontact h1,.zcontact h2,.zcontact h3{color:var(--ink);margin:0 0 12px;font-weight:750}.zcontact p{color:var(--muted);line-height:1.75;margin:0 0 16px}.zc-hero{position:relative;overflow:hidden;text-align:center;padding:70px 20px;background:radial-gradient(ellipse at 85% 0%,#087de7,transparent 55%),linear-gradient(125deg,#081b40,#154bb0);color:white}.zc-hero h1{font-size:clamp(32px,5vw,52px);color:white;line-height:1.2}.zc-hero p{color:#d8eaff;max-width:660px;margin:12px auto 24px;font-size:17px}.zc-kicker{display:inline-block;font-size:12px;font-weight:700;letter-spacing:1.6px;color:#a6e4ff;margin-bottom:16px}.zc-hero a{display:inline-block;color:white!important;border:1px solid #92bfff;padding:11px 20px;border-radius:8px;text-decoration:none}.zc-wrap{padding-top:45px;padding-bottom:55px}.zc-heading{text-align:center;margin-bottom:24px}.zc-heading h2{font-size:30px}.zc-depts{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:35px}.zc-dept{font:inherit;text-align:left;background:white;border:1px solid var(--line);border-radius:13px;padding:18px;cursor:pointer;color:var(--ink);transition:transform .2s,box-shadow .2s,border-color .2s;min-width:0}.zc-dept:hover,.zc-dept[aria-pressed=true]{border-color:var(--blue);box-shadow:0 8px 26px #0b51bd18;transform:translateY(-3px)}.zc-dept strong{display:block;font-size:15px;margin:12px 0 6px}.zc-dept small{display:block;color:var(--muted);line-height:1.5}.zc-icon{display:inline-flex;width:42px;height:42px;align-items:center;justify-content:center;border-radius:11px;background:#eaf2ff;color:var(--blue);font-size:20px;flex-shrink:0}.zc-main{display:grid;grid-template-columns:minmax(0,1.65fr) minmax(0,1fr);gap:24px;align-items:start}.zc-card{background:white;border:1px solid var(--line);border-radius:16px;padding:28px;box-shadow:0 8px 28px #102e6510;min-width:0}.zc-card h2{font-size:25px}.zc-card h3{font-size:19px}.zc-field{margin:0 0 17px}.zc-field label{display:block;font-size:13px;font-weight:700;color:var(--ink);margin:0 0 7px}.zc-field input,.zc-field select,.zc-field textarea{display:block;width:100%;max-width:100%;border:1px solid #cbd8e8;background:#fbfdff;border-radius:8px;padding:12px;color:var(--ink);font:inherit;line-height:1.5;height:auto;margin:0;box-shadow:none}.zc-field input:focus,.zc-field select:focus,.zc-field textarea:focus{outline:2px solid #86b8ff;outline-offset:1px;border-color:var(--blue)}.zc-field textarea{min-height:150px;resize:vertical}.zc-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}.zc-submit{display:block;width:100%;padding:14px 20px;border:0;border-radius:9px;background:linear-gradient(110deg,#0755d8,#087cf1);color:white;font:inherit;font-weight:700;cursor:pointer;transition:filter .2s}.zc-submit:hover{filter:brightness(1.1)}.zc-submit:disabled{opacity:.65;cursor:wait}.zc-small{font-size:12px;color:var(--muted);line-height:1.6}.zc-counter{text-align:right;margin-top:5px}.zc-channel{display:flex;align-items:center;gap:13px;padding:15px 0;border-bottom:1px solid var(--line);text-decoration:none!important;color:var(--ink)!important}.zc-channel:last-child{border:0}.zc-channel strong{display:block;font-size:15px}.zc-channel small{display:block;color:var(--muted);font-size:12px}.zc-channel .zc-arrow{margin-left:auto;color:var(--blue)}.zc-channel:hover strong{color:var(--blue)}.zc-whatsapp{background:#e2f8eb;color:#087c45}.zc-telegram{background:#e4f4ff;color:#1478b4}.zc-location{margin-top:24px}.zc-map{height:190px;border-radius:10px;background:linear-gradient(135deg,#e7f2ff,#d0e6ff);display:flex;align-items:center;justify-content:center;flex-direction:column;text-align:center;color:#124ba3;padding:18px;gap:8px}.zc-map i{font-size:34px}.zc-map a{color:#124ba3!important;font-weight:700}.zc-alert{padding:13px 15px;border-radius:8px;margin-bottom:18px;background:#e6f8ef;color:#11623e}.zc-error{background:#fff0f0;color:#a42222}.zc-error ul{margin:0;padding-left:20px}.zc-trap{position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden}.zc-faq{margin-top:35px}.zc-faq details{border-bottom:1px solid var(--line);padding:15px 0}.zc-faq summary{font-weight:700;cursor:pointer;color:var(--ink)}.zc-faq details p{margin:10px 0 0}.zcontact button:focus-visible,.zcontact a:focus-visible,.zcontact summary:focus-visible{outline:3px solid #70aaff;outline-offset:3px}@media(max-width:980px){.zc-depts{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:700px){.zc-main,.zc-row{grid-template-columns:1fr}.zc-card{padding:20px}.zc-hero{padding:45px 15px}}@media(max-width:380px){.zc-depts{grid-template-columns:1fr}}@media(prefers-reduced-motion:reduce){.zcontact *{transition:none!important;scroll-behavior:auto!important}}
    </style>
    @php
        $telegramUsername = config('contact.telegram_username');
        $telegramLink = $telegramUsername && preg_match('/^[A-Za-z0-9_]{5,32}$/', ltrim($telegramUsername, '@'))
            ? 'https://t.me/'.ltrim($telegramUsername, '@') : 'https://t.me/+31651327368';
    @endphp
    <div id="content" class="zcontact">
        <section class="zc-hero">
            <span class="zc-kicker">ZEITOPS CONTACT &amp; SUPPORT</span>
            <h1>Let's get in touch.</h1>
            <p>Have a question about infrastructure, AI, analytics or your subscription? Connect with the right team and tell us how we can help.</p>
            <a href="#zc-message"><i class="fa fa-envelope" aria-hidden="true"></i> Send a message</a>
        </section>
        <div class="container clearfix zc-wrap">
            <div class="zc-heading"><h2>How can we help?</h2><p>Select a department to direct your inquiry.</p></div>
            <div class="zc-depts">
                @foreach($departments as $key => $dept)
                    <button type="button" class="zc-dept" data-department="{{ $key }}" aria-pressed="{{ old('department', 'general') === $key ? 'true' : 'false' }}">
                        <span class="zc-icon"><i class="fa {{ $dept['icon'] }}" aria-hidden="true"></i></span>
                        <strong>{{ $dept['label'] }}</strong><small>{{ $dept['description'] }}</small>
                    </button>
                @endforeach
            </div>
            <div class="zc-main">
                <section id="zc-message" class="zc-card">
                    <h2>Send us a message</h2><p>Share the details of your request and we'll get back to you by email.</p>
                    @if(session('contact_success'))
                        <div class="zc-alert" role="status">{{ session('contact_success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="zc-alert zc-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                    @endif
                    <form id="zc-form" action="{{ route('frontend.contact.send') }}" method="POST">
                        @csrf
                        <div class="zc-field"><label for="zc-department">Department *</label><select name="department" id="zc-department" required>@foreach($departments as $key => $dept)<option value="{{ $key }}" {{ old('department', 'general') === $key ? 'selected' : '' }}>{{ $dept['label'] }}</option>@endforeach</select></div>
                        <div class="zc-row">
                            <div class="zc-field"><label for="zc-name">Full name *</label><input id="zc-name" name="name" autocomplete="name" value="{{ old('name') }}" placeholder="Your name" maxlength="100" required></div>
                            <div class="zc-field"><label for="zc-email">Email address *</label><input id="zc-email" type="email" name="email" autocomplete="email" value="{{ old('email') }}" placeholder="you@example.com" maxlength="254" required></div>
                        </div>
                        <div class="zc-field"><label for="zc-subject">Subject *</label><input id="zc-subject" name="subject" value="{{ old('subject') }}" placeholder="How can we help?" maxlength="150" required></div>
                        <div class="zc-field"><label for="zc-text">Your message *</label><textarea id="zc-text" name="message" minlength="10" maxlength="5000" required placeholder="Tell us about your request...">{{ old('message') }}</textarea><div class="zc-small zc-counter"><span id="zc-count">0</span> / 5000</div></div>
                        <div class="zc-trap" aria-hidden="true"><label for="zc-website">Leave empty</label><input id="zc-website" name="website" tabindex="-1" autocomplete="off"></div>
                        <p class="zc-small">Please do not include passwords, private SSH keys, API tokens or payment card details. Your information will be used to respond to your inquiry.</p>
                        <button class="zc-submit" id="zc-submit" type="submit"><i class="fa fa-paper-plane" aria-hidden="true"></i> Send message</button>
                    </form>
                </section>
                <aside>
                    <section class="zc-card">
                        <h2>Connect directly</h2><p>Choose your preferred communication channel.</p>
                        <a class="zc-channel" href="tel:+31651327368"><span class="zc-icon"><i class="fa fa-phone" aria-hidden="true"></i></span><span><strong>Call us</strong><small>+31 6 5132 7368</small></span><i class="fa fa-chevron-right zc-arrow" aria-hidden="true"></i></a>
                        <a class="zc-channel" href="https://wa.me/31651327368?text=Hello%20ZeitOps%2C%20I%20have%20a%20question." target="_blank" rel="noopener noreferrer"><span class="zc-icon zc-whatsapp"><i class="fa fa-comments" aria-hidden="true"></i></span><span><strong>WhatsApp</strong><small>Start a conversation</small></span><i class="fa fa-external-link zc-arrow" aria-hidden="true"></i></a>
                        <a class="zc-channel" href="{{ $telegramLink }}" target="_blank" rel="noopener noreferrer"><span class="zc-icon zc-telegram"><i class="fa fa-paper-plane" aria-hidden="true"></i></span><span><strong>Telegram</strong><small>Chat with ZeitOps</small></span><i class="fa fa-external-link zc-arrow" aria-hidden="true"></i></a>
                    </section>
                    <section class="zc-card zc-location"><h3>Our location</h3><p>Apeldoorn, Gelderland, Netherlands</p><div class="zc-map"><i class="fa fa-map-marker" aria-hidden="true"></i><strong>Apeldoorn, NL</strong><a href="https://www.google.com/maps/search/?api=1&amp;query=Apeldoorn%2C%20Netherlands" target="_blank" rel="noopener noreferrer">View location on Google Maps <i class="fa fa-external-link" style="font-size:12px" aria-hidden="true"></i></a></div><p class="zc-small" style="margin:12px 0 0">City location only; please contact us before arranging an in-person meeting.</p></section>
                </aside>
            </div>
            <section class="zc-card zc-faq"><h2>Before you contact us</h2><details><summary>Which department should I select?</summary><p>Choose Technical Support for server and deployment questions, Billing for payments, or the relevant product department. General inquiries is suitable if you are unsure.</p></details><details><summary>What should I include in a technical request?</summary><p>Include the affected feature, a description of the issue, and relevant error messages with sensitive information removed.</p></details><details><summary>Can I contact you about partnerships?</summary><p>Yes. Select Sales &amp; Partnerships and describe your business or proposed collaboration.</p></details></section>
        </div>
    </div>
    <script>
        (function(){
            function init(){
                const root=document.querySelector('.zcontact'); if(!root)return;
                const select=root.querySelector('#zc-department'), cards=root.querySelectorAll('[data-department]'), message=root.querySelector('#zc-text'), count=root.querySelector('#zc-count'), form=root.querySelector('#zc-form'), submit=root.querySelector('#zc-submit');
                function sync(){cards.forEach(card=>card.setAttribute('aria-pressed',String(card.dataset.department===select.value)));}
                cards.forEach(card=>card.addEventListener('click',()=>{select.value=card.dataset.department;sync();root.querySelector('#zc-message').scrollIntoView({behavior:window.matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth',block:'start'});select.focus({preventScroll:true});}));
                select.addEventListener('change',sync);sync();
                function update(){count.textContent=message.value.length;} message.addEventListener('input',update);update();
                form.addEventListener('submit',()=>{submit.disabled=true;submit.textContent='Sending message…';});
                window.addEventListener('pageshow',()=>{submit.disabled=false;submit.textContent='Send message';});
            }
            if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
        })();
    </script>
@endsection
