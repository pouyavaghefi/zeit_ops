@php
    $tiles = [
        [
            'title' => 'Registered Users',
            'value' => $statistics['users'],
            'icon' => 'icon-account_circle',
            'secondary' => false,
        ],
        [
            'title' => 'Pages',
            'value' => $statistics['pages'],
            'icon' => 'icon-description',
            'secondary' => false,
        ],
        [
            'title' => 'Page Views',
            'value' => $statistics['visitors'],
            'icon' => 'icon-visibility',
            'secondary' => false,
        ],
        [
            'title' => 'Blog Posts',
            'value' => $statistics['posts'],
            'icon' => 'icon-create',
            'secondary' => false,
        ],
        [
            'title' => 'Unread Messages',
            'value' => $statistics['messages'],
            'icon' => 'icon-mail',
            'secondary' => true,
        ],
        [
            'title' => 'Media Files',
            'value' => $statistics['media'],
            'icon' => 'icon-image',
            'secondary' => true,
        ],
    ];
@endphp

<div class="row gutters">

    @foreach($tiles as $tile)

        <div class="col-xl-6 col-lg-4 col-md-4 col-sm-4 col-12">

            <div class="info-tiles">

                <div class="info-icon {{ $tile['secondary'] ? 'secondary' : '' }}">
                    <i class="{{ $tile['icon'] }}"></i>
                </div>

                <div class="stats-detail">

                    <h3>
                        {{ $tile['value'] === null
                            ? '—'
                            : number_format($tile['value']) }}
                    </h3>

                    <p>{{ $tile['title'] }}</p>

                </div>

            </div>

        </div>

    @endforeach

</div>
