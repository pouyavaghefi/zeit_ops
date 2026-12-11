<div id="content" style="background: transparent;">

    <div class="content-wrap" style="background: transparent;">

        <div class="container clearfix">

            {{-- Introduction --}}

            <div class="col_full center">

                <h2 style="line-height: 1.6; text-align: center;">

                    <span style="color: #007bff; font-weight: 700;">
                        ZeitOps
                    </span>

                    <br>

                    Smart Server Management. Effortless Deployment.

                    <br>

                    <small style="color: #64748b; font-size: 16px;">
                        Build Smart. Deploy Faster. Scale Anywhere.
                    </small>

                </h2>

                <a
                    href="{{ url('/register') }}"
                    class="simple-button"
                >
                    <i class="fa fa-user"></i>
                    Get Started
                </a>

                <a
                    href="{{ route('frontend.demo') }}"
                    class="simple-button"
                >
                    <i class="fa fa-tasks"></i>
                    See Demo
                </a>

                <a
                    href="{{ route('frontend.demo') }}#portfolio"
                    class="simple-button"
                >
                    <i class="fa fa-briefcase"></i>
                    See Portfolio
                </a>

            </div>


            <div class="dotted-divider"></div>


            {{-- Features --}}

            @include('frontend.layouts.includes.sections.features')


            {{-- Registration --}}

            @include('frontend.layouts.includes.sections.register')


            <div class="dotted-divider"></div>


            {{-- Pricing Plans --}}

            <h2 id="pricing-signup" class="center">
                Choose your Plan
            </h2>

            @include('frontend.layouts.includes.sections.plans')


            <div class="dotted-divider"></div>


            <script>

                $(document).ready(function () {

                    if (typeof tab_widget === 'function') {
                        tab_widget('#tabwidget-1');
                    }

                });

            </script>


            <div class="clear"></div>

        </div>

    </div>

</div>
