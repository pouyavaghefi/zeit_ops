<div class="card h-320">

    <div class="card-header">
        <div class="card-title">Most Visited Pages</div>
    </div>

    <div class="card-body">

        <div class="customScroll5">

            <div class="top-agents-container">

                @php
                    $pages = collect($popularPages ?? []);
                    $maxVisits = max(1, (int) $pages->max('visits'));
                @endphp

                @forelse($pages as $page)

                    @php
                        $percentage = round(
                            ($page->visits / $maxVisits) * 100
                        );
                    @endphp

                    <div class="top-agent">

                        <div class="agent-details w-100">

                            <h6>
                                <i class="icon-description mr-1"></i>

                                /{{ ltrim($page->path, '/') }}
                            </h6>

                            <div class="agent-score">

                                <div class="progress">

                                    <div class="progress-bar {{ $loop->iteration <= 2 ? 'bg-primary' : 'bg-secondary' }}"
                                         role="progressbar"
                                         style="width: {{ $percentage }}%"
                                         aria-valuenow="{{ $percentage }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">
                                    </div>

                                </div>

                                <div class="points">

                                    <div class="left">
                                        Rank #{{ $loop->iteration }}
                                    </div>

                                    <div class="right">
                                        {{ number_format($page->visits) }} Views
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-4">

                        <i class="icon-visibility"
                           style="font-size: 32px; opacity: .5;">
                        </i>

                        <h6 class="mt-3">
                            No visitor data yet
                        </h6>

                        <p class="text-muted">
                            Popular pages will appear here once
                            website traffic is recorded.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</div>
