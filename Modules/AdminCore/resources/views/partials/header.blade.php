@php
    $admin = auth('admin')->user();

    $adminName = $admin?->name ?? 'Administrator';

    $adminInitials = \Illuminate\Support\Str::upper(
        \Illuminate\Support\Str::substr($adminName, 0, 2)
    );

    $headerTasks = collect($headerTasks ?? []);
    $headerNotifications = collect($headerNotifications ?? []);
@endphp

    <!-- Header start -->
<header class="header">

    <!-- Logo Wrapper -->
    <div class="logo-wrapper">

        <a href="{{ url('/') }}"
           class="logo"
           target="_blank"
           rel="noopener noreferrer"
           title="Visit ZeitOps Website">

            <img src="{{ asset('adm/img/logo.png') }}"
                 alt="ZeitOps" />

        </a>

        <a href="#"
           class="quick-links-btn"
           data-toggle="tooltip"
           data-placement="right"
           title="Quick Links">

            <i class="icon-menu1"></i>

        </a>

    </div>

    <!-- Header Items -->
    <div class="header-items">

        <!-- Administrator Branding -->
        <div class="zeitops-header-brand">

            <span class="zeitops-admin-title">
                Administration
            </span>

            <span class="zeitops-admin-subtitle">
                ZeitOps Control Panel
            </span>

        </div>

        <!-- Header Actions -->
        <ul class="header-actions">

            <!-- Dashboard -->
            <li>

                <a href="{{ route('admin.dashboard') }}"
                   data-toggle="tooltip"
                   data-placement="bottom"
                   title="Dashboard">

                    <i class="icon-home"></i>

                </a>

            </li>

            <!-- Tasks -->
            <li class="dropdown">

                <a href="#"
                   id="headerTasks"
                   data-toggle="dropdown"
                   aria-haspopup="true"
                   aria-expanded="false"
                   aria-label="Tasks">

                    <i class="icon-box"></i>

                    @if($headerTasks->isNotEmpty())
                        <span class="count-label">
                            {{ $headerTasks->count() }}
                        </span>
                    @endif

                </a>

                <div class="dropdown-menu dropdown-menu-right lrg"
                     aria-labelledby="headerTasks">

                    <div class="dropdown-menu-header">
                        Tasks ({{ $headerTasks->count() }})
                    </div>

                    <ul class="header-tasks">

                        @forelse($headerTasks as $task)

                            @php
                                $progress = max(
                                    0,
                                    min(100, (int) data_get($task, 'progress', 0))
                                );
                            @endphp

                            <li>

                                <p>

                                    {{ data_get($task, 'title', 'Task') }}

                                    <span>{{ $progress }}%</span>

                                </p>

                                <div class="progress">

                                    <div class="progress-bar {{ $progress >= 50 ? 'bg-primary' : 'bg-secondary' }}"
                                         role="progressbar"
                                         aria-valuenow="{{ $progress }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100"
                                         style="width: {{ $progress }}%">

                                        <span class="sr-only">
                                            {{ $progress }}% Complete
                                        </span>

                                    </div>

                                </div>

                            </li>

                        @empty

                            <li class="zeitops-header-empty">

                                <i class="icon-check_circle"></i>

                                <h6>No pending tasks</h6>

                                <p>You are all caught up.</p>

                            </li>

                        @endforelse

                    </ul>

                </div>

            </li>

            <!-- Notifications -->
            <li class="dropdown">

                <a href="#"
                   id="notifications"
                   data-toggle="dropdown"
                   aria-haspopup="true"
                   aria-expanded="false"
                   aria-label="Notifications">

                    <i class="icon-bell"></i>

                    @if($headerNotifications->isNotEmpty())

                        <span class="count-label">
                            {{ $headerNotifications->count() }}
                        </span>

                    @endif

                </a>

                <div class="dropdown-menu dropdown-menu-right lrg"
                     aria-labelledby="notifications">

                    <div class="dropdown-menu-header">
                        Notifications ({{ $headerNotifications->count() }})
                    </div>

                    <ul class="header-notifications">

                        @forelse($headerNotifications as $notification)

                            <li>

                                <div class="zeitops-notification-item">

                                    <div class="zeitops-notification-icon">

                                        <i class="icon-bell"></i>

                                    </div>

                                    <div class="details">

                                        <div class="user-title">

                                            {{ data_get($notification, 'title', 'Notification') }}

                                        </div>

                                        <div class="noti-details">

                                            {{ data_get($notification, 'message', '') }}

                                        </div>

                                        @if(data_get($notification, 'created_at'))

                                            <div class="noti-date">

                                                {{ \Carbon\Carbon::parse(
                                                    data_get($notification, 'created_at')
                                                )->diffForHumans() }}

                                            </div>

                                        @endif

                                    </div>

                                </div>

                            </li>

                        @empty

                            <li class="zeitops-header-empty">

                                <i class="icon-bell"></i>

                                <h6>No new notifications</h6>

                                <p>You're up to date.</p>

                            </li>

                        @endforelse

                    </ul>

                </div>

            </li>

            <!-- Administrator Profile -->
            <li class="dropdown">

                <a href="#"
                   id="userSettings"
                   class="user-settings"
                   data-toggle="dropdown"
                   aria-haspopup="true"
                   aria-expanded="false">

                    <span class="user-name">

                        {{ $adminName }}

                    </span>

                    <span class="avatar">

                        {{ $adminInitials }}

                        <span class="status online"></span>

                    </span>

                </a>

                <div class="dropdown-menu dropdown-menu-right"
                     aria-labelledby="userSettings">

                    <div class="header-profile-actions">

                        <div class="header-user-profile">

                            <div class="header-user">

                                <div class="zeitops-profile-avatar">
                                    {{ $adminInitials }}
                                </div>

                            </div>

                            <h5>{{ $adminName }}</h5>

                            <p>Administrator</p>

                        </div>

                        <!-- Dashboard -->
                        <a href="{{ route('admin.dashboard') }}">

                            <i class="icon-home"></i>

                            Dashboard

                        </a>

                        <!-- Visit Website -->
                        <a href="{{ url('/') }}"
                           target="_blank"
                           rel="noopener noreferrer">

                            <i class="icon-external-link"></i>

                            Visit Website

                        </a>

                        <!-- My Profile -->
                        @if(\Illuminate\Support\Facades\Route::has('admin.profile'))

                            <a href="{{ route('admin.profile') }}">

                                <i class="icon-user1"></i>

                                My Profile

                            </a>

                        @endif

                        <!-- Account Settings -->
                        @if(\Illuminate\Support\Facades\Route::has('admin.settings'))

                            <a href="{{ route('admin.settings') }}">

                                <i class="icon-settings1"></i>

                                Account Settings

                            </a>

                        @endif

                        <!-- Logout -->
                        <a href="#"
                           class="zeitops-logout-link"
                           onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">

                            <i class="icon-log-out1"></i>

                            Sign Out

                        </a>

                        <form id="admin-logout-form"
                              method="POST"
                              action="{{ route('admin.logout') }}"
                              class="d-none">

                            @csrf

                        </form>

                    </div>

                </div>

            </li>

            <!-- Quick Settings -->
            <li>

                <a href="#"
                   class="quick-settings-btn"
                   data-toggle="tooltip"
                   data-placement="left"
                   title="Quick Settings">

                    <i class="icon-list"></i>

                </a>

            </li>

        </ul>
        <!-- Header Actions End -->

    </div>

</header>
<!-- Header End -->
