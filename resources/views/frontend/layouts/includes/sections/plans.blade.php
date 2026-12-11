{{-- ZeitOps pricing partial: no external JS or CSS required. --}}
@php
    $zp = json_decode(<<<'JSON'
{
  "plans": [
    {
      "name": "Personal Plan",
      "slug": "personal",
      "price": "$9.99",
      "subtitle": "For developers, freelancers and small projects",
      "description": "Everything you need to launch your first online business."
    },
    {
      "name": "Growth Plan",
      "slug": "growth",
      "price": "$29.99",
      "subtitle": "For growing businesses, startups and teams",
      "description": "Powerful automation to manage and grow your business."
    },
    {
      "name": "Professional Plan",
      "slug": "professional",
      "price": "$79.99",
      "subtitle": "For agencies and established businesses",
      "description": "Complete control, advanced intelligence and business automation."
    }
  ],
  "groups": [
    {
      "name": "ZeitOps Cloud",
      "icon": "fa-server",
      "rows": [
        {
          "label": "Managed servers",
          "values": [
            "2 Managed Servers",
            "7 Managed Servers",
            "15 Managed Servers"
          ]
        },
        {
          "label": "Websites",
          "values": [
            "Unlimited Websites",
            "Unlimited Websites",
            "Unlimited Websites"
          ]
        },
        {
          "label": "Deployments",
          "values": [
            "Unlimited Deployments*",
            "Unlimited Deployments*",
            "Unlimited Deployments*"
          ]
        },
        {
          "label": "Email server domains",
          "values": [
            "2 Email Server Domains",
            "7 Email Server Domains",
            "15 Email Server Domains"
          ]
        },
        {
          "label": "Direct upload limit",
          "values": [
            "128 MB Direct Upload Limit",
            "256 MB Direct Upload Limit",
            "512 MB Direct Upload Limit"
          ]
        },
        {
          "label": "Server Provisioning",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Website Provisioning",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Git Repository Integration",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Automated Deployments",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Deployment History",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Custom Domain Management",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Free SSL Certificates",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Automatic SSL Renewal",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Isolated Websites",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Alias Domains",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Basic Authentication",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Redirect Rules Management",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Server Network Management",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Database Management",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Environment Variables",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "SSH Key Management",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Scheduled Jobs",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Queue Management",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Real-Time Server Monitoring",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Zero-Downtime Deployments",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Deployment Rollbacks",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Automated File Backups",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Automated Database Backups",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Web File Manager",
          "values": [
            false,
            false,
            true
          ]
        }
      ]
    },
    {
      "name": "BotRider AI",
      "icon": "fa-comments",
      "rows": [
        {
          "label": "AI chatbots",
          "values": [
            "1 AI Chatbot",
            "5 AI Chatbots",
            "20 AI Chatbots"
          ]
        },
        {
          "label": "AI responses / month",
          "values": [
            "500 AI Responses / Month",
            "3,000 AI Responses / Month",
            "10,000 AI Responses / Month"
          ]
        },
        {
          "label": "Training documents",
          "values": [
            "10 Training Documents",
            "100 Training Documents",
            "500 Training Documents"
          ]
        },
        {
          "label": "Knowledge base storage",
          "values": [
            "50 MB Knowledge Base Storage",
            "500 MB Knowledge Base Storage",
            "2 GB Knowledge Base Storage"
          ]
        },
        {
          "label": "Website integrations",
          "values": [
            "1 Website Integration",
            "5 Website Integrations",
            "Unlimited Website Integrations*"
          ]
        },
        {
          "label": "Visual Chatbot Builder",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Embeddable Chat Widget",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Custom Welcome Messages",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Custom Chatbot Appearance",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "FAQ-Based Training",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Text-Based Training",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "PDF Document Training",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Website Content Training",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Custom AI Instructions",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Multilingual Conversations",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Conversation History",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Basic Chatbot Analytics",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Lead Collection",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Automatic Knowledge Synchronization",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Human Agent Handover",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Advanced Conversation Analytics",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Webhook Integration",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Custom API Integration",
          "values": [
            false,
            false,
            true
          ]
        },
        {
          "label": "Remove BotRider Branding",
          "values": [
            false,
            false,
            true
          ]
        }
      ]
    },
    {
      "name": "SitePulse",
      "icon": "fa-line-chart",
      "rows": [
        {
          "label": "Tracked websites",
          "values": [
            "1 Tracked Website",
            "10 Tracked Websites",
            "30 Tracked Websites"
          ]
        },
        {
          "label": "Monthly pageviews",
          "values": [
            "10,000 Monthly Pageviews",
            "100,000 Monthly Pageviews",
            "500,000 Monthly Pageviews"
          ]
        },
        {
          "label": "Uptime checks",
          "values": [
            "5-Minute Uptime Checks",
            "1-Minute Uptime Checks",
            "30-Second Uptime Checks"
          ]
        },
        {
          "label": "Data retention",
          "values": [
            "30-Day Data Retention",
            "180-Day Data Retention",
            "365-Day Data Retention"
          ]
        },
        {
          "label": "Website Traffic Analytics",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Visitor Statistics",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Pageview Tracking",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Traffic Source Tracking",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Device & Browser Statistics",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Geographic Analytics",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Website Uptime Monitoring",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "SSL Expiration Monitoring",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Basic Performance Analysis",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Email Downtime Alerts",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Advanced SEO Audits",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Broken Link Detection",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Conversion Tracking",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Custom Event Tracking",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Public Status Pages",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "AI Improvement Suggestions",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Automated Analytics Reports",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Competitor Monitoring",
          "values": [
            false,
            false,
            true
          ]
        }
      ]
    },
    {
      "name": "Platform & Support",
      "icon": "fa-cogs",
      "rows": [
        {
          "label": "Account users",
          "values": [
            "1 Account User",
            "5 Account Users",
            "15 Account Users"
          ]
        },
        {
          "label": "Unified Dashboard",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Two-Factor Authentication",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Documentation & Knowledge Base",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Standard Email Support",
          "values": [
            true,
            true,
            true
          ]
        },
        {
          "label": "Team Collaboration",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Role-Based Permissions",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Platform API Access",
          "values": [
            false,
            true,
            true
          ]
        },
        {
          "label": "Priority Support",
          "values": [
            false,
            false,
            true
          ]
        }
      ]
    }
  ]
}
JSON
    , true);
@endphp

<style>
    /* =========================================
   ZeitOps Pricing — Particle Background
========================================= */

    .zp {
        position: relative;
        background: transparent !important;
    }

    /* Pricing introduction */

    .zp .zp-intro {
        position: relative;
        background: transparent;
    }

    .zp .zp-products {
        background: transparent;
    }

    .zp .zp-product {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(6px);
    }

    /* Glass-style pricing cards */

    .zp .zp-card {
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);

        border: 1px solid rgba(219, 229, 242, 0.9);

        box-shadow:
            0 8px 32px rgba(19, 35, 63, 0.06),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);

        transition:
            transform 0.3s ease,
            box-shadow 0.3s ease,
            border-color 0.3s ease;
    }

    /* Card hover */

    .zp .zp-card:hover {
        transform: translateY(-7px);
        border-color: rgba(18, 98, 235, 0.45);
        box-shadow: 0 16px 45px rgba(18, 98, 235, 0.12);
    }

    /* Growth plan */

    .zp .zp-card.zp-popular {
        border: 2px solid #1262eb;

        background: linear-gradient(
            160deg,
            rgba(232, 242, 255, 0.93),
            rgba(255, 255, 255, 0.88)
        );

        box-shadow: 0 10px 40px rgba(18, 98, 235, 0.09);
    }

    /* Feature comparison */

    .zp .zp-compare {
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
    }

    /* Highlighted comparison column */

    .zp th:nth-child(3),
    .zp td:nth-child(3) {
        background: rgba(235, 243, 255, 0.8);
    }

    /* Call-to-action buttons */

    .zp .zp-btn {
        background: rgba(255, 255, 255, 0.95);
    }

    .zp .zp-popular .zp-btn,
    .zp .zp-btn:hover {
        background: #1262eb;
    }

    /* Accessibility */

    @media (prefers-reduced-motion: reduce) {
        .zp .zp-card {
            transition: none;
        }

        .zp .zp-card:hover {
            transform: none;
        }
    }
    .zp{--blue:#1262eb;--ink:#13233f;--muted:#64748b;--line:#dbe5f2;color:var(--ink);padding:36px 0;font-family:inherit}.zp *{box-sizing:border-box}.zp h2,.zp h3,.zp p{margin:0}.zp .zp-intro{text-align:center;margin:0 auto 34px;max-width:740px}.zp .zp-kicker{font-size:12px;letter-spacing:2px;text-transform:uppercase;font-weight:800;color:var(--blue)}.zp .zp-intro h2{font-size:clamp(26px,4vw,38px);line-height:1.2;color:var(--ink);margin:12px 0}.zp .zp-intro p{color:var(--muted);font-size:16px;line-height:1.7}.zp .zp-products{display:flex;justify-content:center;flex-wrap:wrap;gap:12px;margin:20px 0}.zp .zp-product{padding:8px 14px;border:1px solid var(--line);border-radius:24px;font-weight:700;background:#fff}.zp .zp-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px;align-items:stretch}.zp .zp-card{position:relative;display:flex;flex-direction:column;gap:16px;padding:27px 22px;background:#fff;border:1px solid var(--line);border-radius:18px;box-shadow:0 6px 24px #163c7010;transition:transform .2s,box-shadow .2s}.zp .zp-card:hover{transform:translateY(-5px);box-shadow:0 16px 35px #163c7020}.zp .zp-card.zp-popular{border:2px solid var(--blue);background:linear-gradient(180deg,#edf5ff 0%,#fff 42%)}.zp .zp-tag{font-size:11px;font-weight:800;letter-spacing:1px;color:#fff;background:var(--blue);border-radius:20px;padding:5px 12px;align-self:flex-start}.zp .zp-tag-space{height:26px}.zp .zp-card h3{font-size:23px;color:var(--ink);font-weight:800}.zp .zp-sub{font-size:14px;color:var(--muted);min-height:44px}.zp .zp-price{font-size:42px;font-weight:800;letter-spacing:-2px;line-height:1.2}.zp .zp-price small{font-size:14px;font-weight:400;letter-spacing:0;color:var(--muted)}.zp .zp-desc{font-size:14px;line-height:1.6;color:var(--muted);min-height:48px}.zp .zp-btn{display:block;text-align:center;padding:13px 15px;border:1px solid var(--blue);border-radius:9px;color:var(--blue)!important;text-decoration:none!important;font-weight:800;background:#fff;transition:background .2s,color .2s}.zp .zp-popular .zp-btn,.zp .zp-btn:hover{color:#fff!important;background:var(--blue)}.zp .zp-summary{list-style:none;padding:17px 0 0;margin:0;border-top:1px solid var(--line);display:grid;gap:11px}.zp .zp-summary li{font-size:14px;line-height:1.5;color:var(--ink)}.zp .zp-check{color:#07865d;font-weight:800}.zp .zp-no{color:#94a3b8}.zp .zp-compare{margin-top:42px;border:1px solid var(--line);border-radius:18px;background:#fff;padding:22px;box-shadow:0 6px 24px #163c700b}.zp .zp-compare h3{text-align:center;font-size:26px;color:var(--ink)}.zp .zp-tabs{display:flex;gap:8px;flex-wrap:wrap;justify-content:center;margin:24px 0}.zp button{font-family:inherit;cursor:pointer}.zp .zp-tab,.zp .zp-more{background:#f1f5fb;border:1px solid var(--line);border-radius:9px;padding:11px 15px;color:var(--ink);font-size:14px;font-weight:700}.zp .zp-tab[aria-pressed=true]{background:var(--blue);border-color:var(--blue);color:white}.zp .zp-scroll{overflow-x:auto}.zp table{width:100%;min-width:540px;border-collapse:collapse;table-layout:fixed;margin:0}.zp th,.zp td{padding:13px 9px;border-bottom:1px solid #e8eef6;text-align:center;font-size:13px;overflow-wrap:anywhere;vertical-align:middle}.zp th:first-child,.zp td:first-child{text-align:left;width:37%}.zp th:nth-child(3),.zp td:nth-child(3){background:#f1f6ff}.zp th{color:var(--ink);font-weight:800}.zp .zp-panel h4{font-size:18px;margin:8px 0;color:var(--ink)}.zp .zp-controls{display:flex;justify-content:center;margin:20px 0 0}.zp [hidden]{display:none!important}.zp .zp-note{font-size:12px;color:var(--muted);line-height:1.7;text-align:center;margin:24px auto 0;max-width:760px}.zp a:focus-visible,.zp button:focus-visible{outline:3px solid #65a6ff;outline-offset:3px}@media(max-width:850px){.zp .zp-grid{grid-template-columns:1fr}.zp .zp-sub,.zp .zp-desc{min-height:0}.zp .zp-tag-space{display:none}.zp .zp-card{padding:22px}.zp .zp-compare{padding:14px}}@media(prefers-reduced-motion:reduce){.zp *{transition:none!important}.zp .zp-card:hover{transform:none}}
</style>
<section class="zp" data-zp>
    <div class="zp-intro">
        <span class="zp-kicker">Simple, transparent pricing</span>
        <h2>One subscription. Three powerful products.</h2>
        <p>Deploy smarter, automate customer support and understand your website performance.</p>
        <div class="zp-products">
            @foreach(array_slice($zp['groups'],0,3) as $group)
                <span class="zp-product" style="color:{{ ['#1262eb','#7c3aed','#07865d'][$loop->index] }}"><i class="fa {{ $group['icon'] }}" aria-hidden="true"></i> {{ $group['name'] }}</span>
            @endforeach
        </div>
    </div>
    <div class="zp-grid">
        @foreach($zp['plans'] as $plan)
            @php $i = $loop->index; @endphp
            <article class="zp-card {{ $i === 1 ? 'zp-popular' : '' }}">
                @if($i === 1)<span class="zp-tag">MOST POPULAR</span>@else<div class="zp-tag-space" aria-hidden="true"></div>@endif
                <h3>{{ $plan['name'] }}</h3>
                <p class="zp-sub">{{ $plan['subtitle'] }}</p>
                <div class="zp-price">{{ $plan['price'] }} <small>/ month</small></div>
                <p class="zp-desc">{{ $plan['description'] }}</p>
                <a class="zp-btn" href="{{ url('/register?plan=' . $plan['slug']) }}">Get Started <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                <ul class="zp-summary">
                    @foreach([ $zp['groups'][0]['rows'][0]['values'][$i], $zp['groups'][1]['rows'][0]['values'][$i], $zp['groups'][1]['rows'][1]['values'][$i], $zp['groups'][2]['rows'][0]['values'][$i], $zp['groups'][2]['rows'][1]['values'][$i], 'Unlimited Websites', 'Git Repository Integration', 'Free SSL Certificates', $zp['groups'][3]['rows'][0]['values'][$i] ] as $highlight)
                        <li><span class="zp-check" aria-hidden="true">✓</span> {{ $highlight }}</li>
                    @endforeach
                </ul>
            </article>
        @endforeach
    </div>
    <div class="zp-compare">
        <h3>Compare every feature</h3>
        <div class="zp-tabs" data-zp-tabs hidden>
            @foreach($zp['groups'] as $group)
                <button type="button" class="zp-tab" data-zp-tab="{{ $loop->index }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"><i class="fa {{ $group['icon'] }}" aria-hidden="true"></i> {{ $group['name'] }}</button>
            @endforeach
        </div>
        @foreach($zp['groups'] as $group)
            <section class="zp-panel" data-zp-panel="{{ $loop->index }}">
                <h4>{{ $group['name'] }}</h4>
                <div class="zp-scroll" tabindex="0" aria-label="Scrollable feature comparison">
                    <table>
                        <thead><tr><th scope="col">Feature</th>@foreach($zp['plans'] as $plan)<th scope="col">{{ $plan['name'] }}<br>{{ $plan['price'] }}/mo</th>@endforeach</tr></thead>
                        <tbody>
                        @foreach($group['rows'] as $row)
                            <tr @if($loop->index >= 7) data-zp-extra @endif>
                                <th scope="row">{{ $row['label'] }}</th>
                                @foreach($row['values'] as $value)
                                    <td>@if(is_bool($value))<span class="{{ $value ? 'zp-check' : 'zp-no' }}" aria-label="{{ $value ? 'Included' : 'Not included' }}">{{ $value ? '✓' : '—' }}</span>@else{{ $value }}@endif</td>
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="zp-controls" hidden><button type="button" class="zp-more" aria-expanded="false">Show all features ↓</button></div>
            </section>
        @endforeach
    </div>
    <p class="zp-note">All plans include access to ZeitOps Cloud, BotRider AI and SitePulse through a single subscription.<br>* Unlimited features are subject to our fair usage policy. Server hosting, domain registration and additional third-party service costs are not included. Usage limits are shared across each subscription.</p>
</section>
<script>
    (function(){
        document.querySelectorAll('[data-zp]:not([data-zp-ready])').forEach(function(root){
            root.setAttribute('data-zp-ready','');
            var tabs=root.querySelectorAll('[data-zp-tab]'), panels=root.querySelectorAll('[data-zp-panel]');
            root.querySelector('[data-zp-tabs]').hidden=false;
            function select(id){tabs.forEach(function(t){t.setAttribute('aria-pressed',String(t.dataset.zpTab===id));});panels.forEach(function(p){p.hidden=p.dataset.zpPanel!==id;});}
            tabs.forEach(function(t){t.addEventListener('click',function(){select(t.dataset.zpTab);});});
            panels.forEach(function(p){var extra=p.querySelectorAll('[data-zp-extra]'),control=p.querySelector('.zp-controls'),btn=p.querySelector('.zp-more');if(!extra.length)return;control.hidden=false;extra.forEach(function(r){r.hidden=true;});btn.addEventListener('click',function(){var open=btn.getAttribute('aria-expanded')!=='true';btn.setAttribute('aria-expanded',String(open));btn.textContent=open?'Show fewer features ↑':'Show all features ↓';extra.forEach(function(r){r.hidden=!open;});});});
            select('0');
        });
    })();
</script>
