<div class="card h-320">

    <div class="card-header">
        <div class="card-title">Recent Messages</div>
    </div>

    <div class="card-body">

        <div class="customScroll5">

            <ul class="user-messages">

                @forelse($recentMessages ?? [] as $message)

                    <li class="clearfix">

                        <div class="customer {{ $message->read_at ? 'secondary' : '' }}">
                            {{ mb_strtoupper(mb_substr($message->name ?? 'Unknown', 0, 2)) }}
                        </div>

                        <div class="delivery-details">

                            <span class="badge {{ $message->read_at ? 'badge-secondary' : 'badge-primary' }}">
                                {{ $message->read_at ? 'Read' : 'New' }}
                            </span>

                            <h5>
                                {{ $message->name ?? 'Unknown Sender' }}
                            </h5>

                            @if(!empty($message->subject))
                                <p>
                                    <strong>{{ $message->subject }}</strong>
                                </p>
                            @endif

                            <p>
                                {{ \Illuminate\Support\Str::limit($message->message ?? '', 100) }}
                            </p>

                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($message->created_at)->diffForHumans() }}
                            </small>

                        </div>

                    </li>

                @empty

                    <li class="text-center py-4">

                        <i class="icon-mail"
                           style="font-size: 32px; opacity: .5;">
                        </i>

                        <h6 class="mt-3">No messages yet</h6>

                        <p class="text-muted">
                            Incoming website messages will appear here.
                        </p>

                    </li>

                @endforelse

            </ul>

        </div>

    </div>

</div>
