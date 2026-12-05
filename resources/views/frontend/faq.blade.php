@extends('frontend.layouts.master')
@section('pageTitle')
    Frequently Asked Questions — ZeitOps
@endsection
@section('pageWrapper')
@php
$groups = [
 'Getting started'=>[
 ['What is ZeitOps?','ZeitOps is a platform combining VPS and website management, AI chatbots and website analytics through one subscription.'],
 ['Who is ZeitOps for?','Developers, freelancers, startups, teams and agencies managing websites and digital services.'],
 ['Do I need my own server?','For ZeitOps Cloud, you bring a compatible VPS. Server hosting is not included in the subscription.'],
 ['Can I explore the platform before registering?','Yes. Visit the demo page to explore the read-only dashboard demonstration and portfolio.'],
 ],
 'ZeitOps Cloud'=>[
 ['How do I connect a server?','Enter your VPS details, run the generated installation command on your server and complete SSH authentication and access verification.'],
 ['Do you need my root password?','The guided onboarding uses dedicated SSH keys and does not request your existing root password.'],
 ['How do I deploy a website?','Connect a server, add a website and Git repository, configure your application and start deployment.'],
 ['Can I manage custom domains and SSL?','Yes. The plans include custom domain management, free SSL certificates and automatic SSL renewal.'],
 ['How many servers can I manage?','Personal includes 2 managed servers, Growth includes 7 and Professional includes 15.'],
 ['Are backups and rollbacks included?','Automated file and database backups, deployment rollbacks and zero-downtime deployments are included in Growth and Professional.'],
 ['Can I manage databases and scheduled jobs?','Yes. Database management, environment variables, scheduled jobs and queue management are included in all plans.'],
 ],
 'BotRider AI'=>[
 ['What is BotRider AI?','An AI chatbot platform for creating and embedding customer support assistants on your websites.'],
 ['How can I train my chatbot?','Use FAQs, text, PDF documents and website content to build its knowledge base and configure custom AI instructions.'],
 ['How many chatbots and responses are included?','Personal includes 1 chatbot and 500 responses per month; Growth includes 5 and 3,000; Professional includes 20 and 10,000.'],
 ['Can I customize the chatbot appearance?','Yes. All plans include custom appearance, welcome messages and an embeddable widget.'],
 ['Can a chatbot hand over to a human?','Human agent handover is included in Growth and Professional.'],
 ['Can I remove BotRider branding?','Branding removal and custom API integration are included in Professional.'],
 ],
 'SitePulse'=>[
 ['What is SitePulse?','SitePulse provides website traffic analytics, uptime monitoring, visitor statistics and performance insights.'],
 ['How many websites can I track?','Personal includes 1 tracked website, Growth includes 10 and Professional includes 30.'],
 ['How frequently are uptime checks performed?','Personal checks every 5 minutes, Growth every minute and Professional every 30 seconds.'],
 ['How long is analytics data retained?','Personal retains data for 30 days, Growth for 180 days and Professional for 365 days.'],
 ['Are SEO audits and conversion tracking included?','Advanced SEO audits, broken link detection, conversion tracking and custom event tracking are included in Growth and Professional.'],
 ],
 'Billing & plans'=>[
 ['How much does ZeitOps cost?','Personal costs $9.99 per month, Growth $29.99 and Professional $79.99.'],
 ['Do I need separate subscriptions for each product?','No. Each plan includes ZeitOps Cloud, BotRider AI and SitePulse, with different limits and feature entitlements.'],
 ['Are VPS hosting and domain registration included?','No. Server hosting, domain registration and additional third-party service costs are separate.'],
 ['What does unlimited mean?','Unlimited features marked with an asterisk are subject to the fair usage policy. Usage limits are shared across each subscription.'],
 ['Can I change or cancel my plan?','Contact our billing department for the applicable subscription change and cancellation terms.'],
 ],
 'Security & support'=>[
 ['Is two-factor authentication available?','Yes. Two-factor authentication is included in all plans.'],
 ['Can my team use ZeitOps?','Personal includes 1 account user, Growth 5 and Professional 15. Team collaboration and role-based permissions are included in Growth and Professional.'],
 ['How can I contact support?','Use our contact page to select a department, or contact us by phone, WhatsApp or Telegram.'],
 ['Is priority support available?','Priority support is included in Professional. Standard email support is included in all plans.'],
 ['Where is ZeitOps based?','Apeldoorn, Gelderland, Netherlands.'],
 ],
];
@endphp
<style>
.zf{background:#fff;color:#102447}.zf *{box-sizing:border-box}.zf-hero{padding:65px 20px;text-align:center;background:linear-gradient(125deg,#081b43,#0866ef);color:#fff}.zf-hero h1,.zf-hero p{color:white}.zf-hero h1{font-size:clamp(30px,5vw,48px);font-weight:800;margin:12px 0}.zf-hero p{font-size:17px;margin:0 auto 24px;max-width:650px}.zf-search{display:flex;align-items:center;gap:12px;background:white;color:#0866ef;border-radius:12px;max-width:620px;margin:auto;padding:0 16px;box-shadow:0 8px 30px #06183b33}.zf-search input{width:100%;height:54px;border:0!important;background:white!important;color:#102447!important;box-shadow:none!important;margin:0!important;font-size:16px}.zf-main{padding:45px 0}.zf-tabs{display:flex;gap:9px;flex-wrap:wrap;justify-content:center;margin-bottom:30px}.zf-tabs button,.zf-tools button{border:1px solid #dce6f3;background:#f4f8ff;color:#294365;border-radius:8px;padding:10px 15px;cursor:pointer;font:inherit;font-weight:600}.zf-tabs button[aria-pressed=true]{background:#0866ef;color:white;border-color:#0866ef}.zf-tools{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:15px;color:#52647c}.zf-group{margin-bottom:28px}.zf-group h2{font-size:23px;color:#102447;font-weight:750;margin:0 0 12px}.zf-item{border:1px solid #dce6f3;border-radius:10px;margin-bottom:10px;background:white;overflow:hidden}.zf-item[open]{border-color:#9bbffc;background:#f8fbff}.zf-item summary{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:17px 20px;cursor:pointer;font-weight:700;color:#102447;list-style:none}.zf-item summary::-webkit-details-marker{display:none}.zf-item summary::after{content:'+';color:#0866ef;font-size:23px;font-weight:400}.zf-item[open] summary::after{content:'−'}.zf-answer{padding:0 20px 20px;color:#52647c;line-height:1.8}.zf-answer p{margin:0}.zf [hidden]{display:none!important}.zf-empty{text-align:center;padding:40px;background:#f4f8ff;border-radius:12px}.zf-cta{text-align:center;padding:45px 20px;background:#0b2454;color:white}.zf-cta h2,.zf-cta p{color:white}.zf-btn{display:inline-block;padding:13px 22px;margin:5px;border-radius:8px;background:#0866ef;color:white!important;font-weight:700;text-decoration:none!important}.zf-light{background:white;color:#0866ef!important}.zf :focus-visible{outline:3px solid #00a9e8;outline-offset:3px}@media(max-width:600px){.zf-hero{padding:42px 15px}.zf-main{padding:28px 0}.zf-item summary{padding:14px}.zf-answer{padding:0 14px 14px}}
</style>
<div id="content" class="zf">
 <section class="zf-hero"><div style="font-size:12px;letter-spacing:2px;font-weight:bold;color:#a6ddff">ZEITOPS HELP CENTER</div><h1>How can we help?</h1><p>Find answers about your servers, deployments, AI chatbots, analytics and subscription.</p><label class="zf-search"><i class="fa fa-search" aria-hidden="true"></i><input id="zf-search" type="search" placeholder="Search frequently asked questions..." aria-label="Search frequently asked questions" autocomplete="off"></label></section>
 <section class="zf-main"><div class="container clearfix">
 <div class="zf-tabs" aria-label="Filter FAQs"><button type="button" data-category="all" aria-pressed="true">All questions</button>@foreach($groups as $category=>$questions)<button type="button" data-category="{{ $loop->index }}" aria-pressed="false">{{ $category }}</button>@endforeach</div>
 <div class="zf-tools"><span id="zf-count" role="status" aria-live="polite">{{ array_sum(array_map('count',$groups)) }} questions</span><div><button type="button" id="zf-expand">Expand all</button> <button type="button" id="zf-collapse">Collapse all</button></div></div>
 @foreach($groups as $category=>$questions)
 <section class="zf-group" data-group="{{ $loop->index }}"><h2>{{ $category }}</h2>@foreach($questions as $question)<details class="zf-item"><summary>{{ $question[0] }}</summary><div class="zf-answer"><p>{{ $question[1] }}</p></div></details>@endforeach</section>
 @endforeach
 <div id="zf-empty" class="zf-empty" hidden><h3>No matching questions</h3><p>Try a different search or contact our team.</p><button type="button" id="zf-reset">Clear filters</button></div>
 </div></section>
 <section class="zf-cta"><h2>Still have a question?</h2><p>Contact the right department and tell us how we can help.</p><a class="zf-btn zf-light" href="{{ route('frontend.contact') }}">Contact support</a><a class="zf-btn" href="https://wa.me/31651327368" target="_blank" rel="noopener noreferrer"><i class="fa fa-whatsapp" aria-hidden="true"></i> WhatsApp</a></section>
</div>
<script>
(function(){
 const root=document.querySelector('.zf'); if(!root)return;
 const search=root.querySelector('#zf-search'), tabs=[...root.querySelectorAll('[data-category]')], groups=[...root.querySelectorAll('[data-group]')];
 let category='all';
 function filter(){const query=search.value.trim().toLowerCase();let count=0;groups.forEach(group=>{let visible=0;group.querySelectorAll('details').forEach(item=>{const show=(category==='all'||group.dataset.group===category)&&item.textContent.toLowerCase().includes(query);item.hidden=!show;if(show)visible++;});group.hidden=visible===0;count+=visible;});root.querySelector('#zf-count').textContent=count+' '+(count===1?'question':'questions');root.querySelector('#zf-empty').hidden=count!==0;}
 function select(value){category=value;tabs.forEach(tab=>tab.setAttribute('aria-pressed',String(tab.dataset.category===value)));filter();}
 tabs.forEach(tab=>tab.addEventListener('click',()=>select(tab.dataset.category)));search.addEventListener('input',filter);
 root.querySelector('#zf-expand').addEventListener('click',()=>root.querySelectorAll('details:not([hidden])').forEach(item=>item.open=true));
 root.querySelector('#zf-collapse').addEventListener('click',()=>root.querySelectorAll('details').forEach(item=>item.open=false));
 root.querySelector('#zf-reset').addEventListener('click',()=>{search.value='';select('all');search.focus();});
})();
</script>
@endsection
