@php
    $trafficLabels = $traffic['labels'] ?? [
        'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'
    ];

    $trafficValues = $traffic['values'] ?? [
        0, 0, 0, 0, 0, 0, 0
    ];

    $weeklyViews = array_sum($trafficValues);
    $todayViews = $trafficValues[6] ?? 0;
@endphp

<div class="card h-280">

    <div class="card-header">
        <div class="card-title">Website Traffic</div>
    </div>

    <div class="card-body">

        <div class="chartist bar-scheme-one">
            <div class="websiteTrafficChart"></div>
        </div>

        <div class="row gutters justify-content-center">

            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
                <div class="info-stats m-0">

                    <span class="info-label"></span>

                    <p class="info-title">Weekly Views</p>

                    <h3 class="info-total">
                        {{ number_format($weeklyViews) }}
                    </h3>

                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6">
                <div class="info-stats m-0">

                    <span class="info-label secondary"></span>

                    <p class="info-title">Today's Views</p>

                    <h3 class="info-total">
                        {{ number_format($todayViews) }}
                    </h3>

                </div>
            </div>

        </div>

    </div>

</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            if (typeof Chartist === 'undefined') {
                console.error('Chartist is not loaded.');
                return;
            }

            const labels = {{ \Illuminate\Support\Js::from($trafficLabels) }};
            const values = {{ \Illuminate\Support\Js::from($trafficValues) }};

            new Chartist.Bar('.websiteTrafficChart', {

                labels: labels,
                series: [values]

            }, {

                height: '150px',
                fullWidth: true,
                seriesBarDistance: 15,
                low: 0,

                axisX: {
                    showGrid: false
                },

                axisY: {
                    onlyInteger: true,
                    offset: 35
                },

                chartPadding: {
                    top: 10,
                    right: 15,
                    bottom: 0,
                    left: 0
                }

            });

        });
    </script>
@endpush
