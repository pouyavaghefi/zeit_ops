@extends('frontend.layouts.master')
@section('pageTitle')
    About ZeitOps
@endsection
@section('pageWrapper')
<style>
.za{color:#102447;background:#fff}.za *{box-sizing:border-box}.za-hero{padding:80px 20px;text-align:center;background:linear-gradient(125deg,#081b43,#075ee5);color:white}.za-hero h1,.za-hero p{color:white}.za-hero h1{font-size:clamp(32px,5vw,52px);font-weight:800;margin:15px 0}.za-hero p{max-width:740px;margin:0 auto 25px;font-size:18px;line-height:1.8}.za-kicker{font-size:12px;letter-spacing:2px;font-weight:bold;text-transform:uppercase;color:#92d9ff}.za-section{padding:60px 0}.za-alt{background:#f4f8ff}.za-heading{text-align:center;margin:0 auto 32px;max-width:750px}.za-heading h2{color:#102447;font-size:32px;font-weight:800}.za-heading p,.za-card p{color:#52647c;line-height:1.8}.za-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px}.za-card{background:white;border:1px solid #dce6f3;border-radius:16px;padding:26px;box-shadow:0 6px 24px #10244709;transition:transform .2s,box-shadow .2s}.za-card:hover{transform:translateY(-5px);box-shadow:0 12px 30px #10244715}.za-icon{display:inline-flex;align-items:center;justify-content:center;width:56px;height:56px;border-radius:14px;background:#eaf2ff;color:#0866ef;font-size:26px;margin-bottom:16px}.za-card h3{color:#102447;font-size:21px;font-weight:750;margin:0 0 12px}.za-btn{display:inline-block;padding:13px 22px;margin:5px;border-radius:8px;background:#0866ef;color:white!important;font-weight:700;text-decoration:none!important}.za-btn:hover{background:#064fbf}.za-light{background:white;color:#0866ef!important}.za-light:hover{background:#eaf2ff}.za-outline{border:1px solid #b7d6ff;background:transparent}.za-cta{text-align:center;padding:50px 20px;background:#0b2454;color:white}.za-cta h2,.za-cta p{color:white}.za-location{text-align:center;padding:20px;color:#52647c}.za a:focus-visible{outline:3px solid #00a9e8;outline-offset:3px}@media(max-width:800px){.za-grid{grid-template-columns:1fr}.za-section{padding:40px 0}}@media(prefers-reduced-motion:reduce){.za-card{transition:none}.za-card:hover{transform:none}}
</style>
@php
$products = [
 ['name'=>'ZeitOps Cloud','icon'=>'fa-server','color'=>'#0866ef','description'=>'Connect your own VPS, provision websites, deploy from Git, and manage domains, SSL, databases and server access from one dashboard.'],
 ['name'=>'BotRider AI','icon'=>'fa-comments','color'=>'#7c3aed','description'=>'Create AI chatbots, train them with your knowledge base and embed them on your websites to support customers.'],
 ['name'=>'SitePulse','icon'=>'fa-line-chart','color'=>'#059669','description'=>'Understand website traffic, monitor availability and performance, and turn analytics into actionable insights.'],
];
$values = [
 ['icon'=>'fa-lightbulb-o','title'=>'Simplicity','text'=>'Make complex infrastructure and everyday workflows easier to manage.'],
 ['icon'=>'fa-shield','title'=>'Security by design','text'=>'Use dedicated SSH authentication and verified connections to help protect server access.'],
 ['icon'=>'fa-sliders','title'=>'Control and flexibility','text'=>'Bring your own infrastructure and choose the subscription that fits your projects.'],
];
@endphp
<div id="content" class="za">
 <section class="za-hero">
  <div class="za-kicker">About ZeitOps</div>
  <h1>Build Smart. Deploy Faster.<br></h1>
  <p>One platform for infrastructure, intelligent customer support and website insights. Spend less time managing tools and more time building your business.</p>
  <a class="za-btn za-light" href="{{ url('/register') }}">Get Started <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
  <a class="za-btn za-outline" href="{{ url('/demo') }}">Explore Demo</a>
 </section>
 <section class="za-section"><div class="container clearfix">
  <div class="za-heading"><div class="za-kicker" style="color:#0866ef">Our mission</div><h2>Make digital operations simpler.</h2><p>ZeitOps brings server management, application deployment, AI-powered customer service and website analytics together. Our goal is to help developers, freelancers, startups and agencies manage their digital projects with less complexity.</p></div>
  <div class="za-grid">@foreach($values as $value)<article class="za-card"><span class="za-icon"><i class="fa {{ $value['icon'] }}" aria-hidden="true"></i></span><h3>{{ $value['title'] }}</h3><p>{{ $value['text'] }}</p></article>@endforeach</div>
 </div></section>
 <section class="za-section za-alt"><div class="container clearfix">
  <div class="za-heading"><h2>Three products. One subscription.</h2><p>Build, support and understand your websites with an integrated suite. Features and usage limits depend on your selected plan.</p></div>
  <div class="za-grid">@foreach($products as $product)<article class="za-card" style="border-top:4px solid {{ $product['color'] }}"><span class="za-icon" style="color:{{ $product['color'] }}"><i class="fa {{ $product['icon'] }}" aria-hidden="true"></i></span><h3>{{ $product['name'] }}</h3><p>{{ $product['description'] }}</p><a href="{{ url('/') }}#pricing-signup" style="color:{{ $product['color'] }};font-weight:700">Explore plans &rarr;</a></article>@endforeach</div>
 </div></section>
 <section class="za-section"><div class="container clearfix"><div class="za-heading"><h2>Built for your next project</h2><p>Whether you manage a personal website or a growing portfolio of client applications, ZeitOps brings your workflows together.</p></div><div class="za-grid"><article class="za-card"><h3>Developers & freelancers</h3><p>Launch applications and manage your own VPS without switching between multiple dashboards.</p></article><article class="za-card"><h3>Startups & teams</h3><p>Coordinate deployments, customer conversations and website analytics as your business grows.</p></article><article class="za-card"><h3>Agencies & businesses</h3><p>Organize multiple websites, infrastructure and customer-facing tools across projects.</p></article></div></div></section>
 <section class="za-cta"><h2>Let's build something together.</h2><p>Discover ZeitOps or get in touch with our team.</p><a class="za-btn za-light" href="{{ route('frontend.contact') }}">Contact us</a><a class="za-btn za-outline" href="{{ route('frontend.faq') }}">Read FAQs</a></section>
 <div class="za-location"><i class="fa fa-map-marker" aria-hidden="true"></i> Apeldoorn, Gelderland, Netherlands &nbsp;·&nbsp; <a href="tel:+31651327368">+31 6 5132 7368</a></div>
</div>
@endsection
