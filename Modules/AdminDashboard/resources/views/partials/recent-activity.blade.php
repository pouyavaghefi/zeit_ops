<div class="card h-280 agenda-bg">

    <div class="card-body">

        <div class="agenda">

            <div class="todays-date">
                <h5>
                    Recent Activity -
                    <span class="date">
                        {{ now()->format('d M Y') }}
                    </span>
                </h5>
            </div>

            <div style="max-height: 205px; overflow-y: auto;">

                <ul class="agenda-list">

                    @forelse($recentActivity ?? [] as $activity)

                        <li>

                            <span class="bullet {{ $loop->even ? 'secondary' : '' }}">
                                &nbsp;
                            </span>

                            <div class="details">

                                <p>
                                    {{ \Illuminate\Support\Str::limit(
                                        $activity->description ?? 'Activity recorded',
                                        80
                                    ) }}
                                </p>

                                <small>
                                    {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                                </small>

                            </div>

                        </li>

                    @empty

                        <li>

                            <span class="bullet secondary">&nbsp;</span>

                            <div class="details">

                                <p>No recent activity</p>

                                <small>
                                    Website activities will appear here.
                                </small>

                            </div>

                        </li>

                    @endforelse

                </ul>

            </div>

        </div>

    </div>

</div>
