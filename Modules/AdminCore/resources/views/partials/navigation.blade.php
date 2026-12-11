@php
    $navigation = [
        [
            'title' => 'Dashboard',
            'icon' => 'icon-devices_other',
            'route' => 'admin.dashboard',
        ],
        [
            'title' => 'CMS',
            'icon' => 'icon-file-text',
            'children' => [
                ['title' => 'Navbar', 'route' => 'admin.cms.navbar.index'],
                ['title' => 'Slider', 'route' => 'admin.cms.slider.index'],
                ['title' => 'Plans', 'route' => 'admin.cms.plans.index'],
                ['title' => 'Blogs', 'route' => 'admin.cms.blogs.index'],
                ['title' => 'Categories', 'route' => 'admin.cms.categories.index'],
                ['title' => 'Projects', 'route' => 'admin.cms.projects.index'],
                ['title' => 'Demos', 'route' => 'admin.cms.demos.index'],
            ],
        ],
        [
            'title' => 'CRM',
            'icon' => 'icon-briefcase',
            'route' => 'admin.crm.index',
        ],
        [
            'title' => 'Forum',
            'icon' => 'icon-message-circle',
            'children' => [
                ['title' => 'Questions', 'route' => 'admin.forum.questions.index'],
                ['title' => 'Answers', 'route' => 'admin.forum.answers.index'],
                ['title' => 'Tags', 'route' => 'admin.forum.tags.index'],
                ['title' => 'Categories', 'route' => 'admin.forum.categories.index'],
            ],
        ],
        [
            'title' => 'Users',
            'icon' => 'icon-users',
            'children' => [
                ['title' => 'Admins', 'route' => 'admin.users.admins.index'],
                ['title' => 'Clients', 'route' => 'admin.users.clients.index'],
            ],
        ],
        [
            'title' => 'Payments',
            'icon' => 'icon-credit-card',
            'route' => 'admin.payments.index',
        ],
        [
            'title' => 'Products',
            'icon' => 'icon-package',
            'children' => [
                [
                    'title' => 'BotRider',
                    'children' => [
                        [
                            'title' => 'Product Information',
                            'route' => 'admin.products.botrider.info',
                        ],
                        [
                            'title' => 'Templates',
                            'route' => 'admin.products.botrider.templates.index',
                        ],
                    ],
                ],
                [
                    'title' => 'SitePlus',
                    'children' => [
                        [
                            'title' => 'Product Information',
                            'route' => 'admin.products.siteplus.info',
                        ],
                    ],
                ],
                [
                    'title' => 'Nexus',
                    'children' => [
                        [
                            'title' => 'Product Information',
                            'route' => 'admin.products.nexus.info',
                        ],
                    ],
                ],
            ],
        ],
        [
            'title' => 'Settings',
            'icon' => 'icon-settings1',
            'children' => [
                ['title' => 'Languages', 'route' => 'admin.settings.languages.index'],
                ['title' => 'General Info', 'route' => 'admin.settings.general.index'],
                ['title' => 'Landing Page', 'route' => 'admin.settings.landing.index'],
            ],
        ],
        [
            'title' => 'ContactBox',
            'icon' => 'icon-mail',
            'children' => collect($mailAccounts ?? [])
                ->map(function ($account) {
                    return [
                        'title' => $account->email,
                        'children' => [
                            [
                                'title' => 'Inbox',
                                'route' => 'admin.contactbox.inbox',
                                'params' => ['account' => $account->id],
                            ],
                            [
                                'title' => 'Compose',
                                'route' => 'admin.contactbox.compose',
                                'params' => ['account' => $account->id],
                            ],
                            [
                                'title' => 'Archive',
                                'route' => 'admin.contactbox.archive',
                                'params' => ['account' => $account->id],
                            ],
                            [
                                'title' => 'Starred',
                                'route' => 'admin.contactbox.starred',
                                'params' => ['account' => $account->id],
                            ],
                        ],
                    ];
                })->all(),
        ],
        [
            'title' => 'ContactInfo',
            'icon' => 'icon-phone',
            'route' => 'admin.contactinfo.index',
        ],
        [
            'title' => 'Managers',
            'icon' => 'icon-shield',
            'route' => 'admin.managers.index',
        ],
    ];
@endphp

<nav class="navbar navbar-expand-lg custom-navbar">

    <button class="navbar-toggler"
            type="button"
            data-toggle="collapse"
            data-target="#WafiAdminNavbar"
            aria-controls="WafiAdminNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation">

        <span class="navbar-toggler-icon">
            <i></i>
            <i></i>
            <i></i>
        </span>

    </button>

    <div class="collapse navbar-collapse"
         id="WafiAdminNavbar">

        <ul class="navbar-nav">

            @foreach($navigation as $item)

                @include('admincore::partials.navigation-item', [
                    'item' => $item,
                    'level' => 0,
                    'menuId' => 'nav-' . $loop->index,
                ])

            @endforeach

        </ul>

    </div>

</nav>
