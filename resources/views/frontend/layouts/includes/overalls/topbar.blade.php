<div id="top-bar">
    <div class="container clearfix">
        <div id="top-menu">
            <ul>
                <li class="top-menu-em dropdown">
                    @guest
                        <a href="{{ route('login') }}">
                            <i class="fa fa-user"></i> Client Area
                        </a>
                    @else
                        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-user"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="/panel/dashboard">
                                    <i class="fas fa-user-circle"></i> Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/logout">
                                    <i class="fas fa-user-circle"></i> Logout
                                </a>
                            </li>
                        </ul>
                    @endguest
                </li>
                <li><span>/</span><a href="/contact">Contact</a></li>

                {{-- ZeitOps Language Selector --}}
                <li>
                    <span>/</span>
                    <a href="{{ url('/') }}">
                        English
                        <i class="fa fa-angle-down norightmargin"></i>
                    </a>

                    <ul class="language-dropdown">

                        {{-- English --}}
                        <li>
                            <a href="{{ url('/') }}">
                                <img src="https://flagcdn.com/w20/gb.png" alt="English">
                                English
                            </a>
                        </li>

                        {{-- German --}}
                        <li>
                            <a href="{{ url('/de') }}">
                                <img src="https://flagcdn.com/w20/de.png" alt="Deutsch">
                                Deutsch
                            </a>
                        </li>

                        {{-- Dutch --}}
                        <li>
                            <a href="{{ url('/nl') }}">
                                <img src="https://flagcdn.com/w20/nl.png" alt="Nederlands">
                                Nederlands
                            </a>
                        </li>

                        {{-- French --}}
                        <li>
                            <a href="{{ url('/fr') }}">
                                <img src="https://flagcdn.com/w20/fr.png" alt="Français">
                                Français
                            </a>
                        </li>

                        {{-- Norwegian --}}
                        <li>
                            <a href="{{ url('/nb') }}">
                                <img src="https://flagcdn.com/w20/no.png" alt="Norsk">
                                Norsk
                            </a>
                        </li>

                        {{-- Danish --}}
                        <li>
                            <a href="{{ url('/da') }}">
                                <img src="https://flagcdn.com/w20/dk.png" alt="Dansk">
                                Dansk
                            </a>
                        </li>

                        {{-- Finnish --}}
                        <li>
                            <a href="{{ url('/fi') }}">
                                <img src="https://flagcdn.com/w20/fi.png" alt="Suomi">
                                Suomi
                            </a>
                        </li>

                        {{-- Swedish --}}
                        <li>
                            <a href="{{ url('/sv') }}">
                                <img src="https://flagcdn.com/w20/se.png" alt="Svenska">
                                Svenska
                            </a>
                        </li>

                    </ul>
                </li>

                <li><span>/</span><a href="/">Home</a></li>
            </ul>
        </div>

        <div id="top-social">
            <ul>
                <li class="ts-youtube"><a href="https://www.youtube.com/@ZeitopsAssistant"><div class="ts-icon"></div><div class="ts-text">YouTube</div></a></li>
                <li class="ts-rss"><a href="#"><div class="ts-icon"></div><div class="ts-text">RSS</div></a></li>
                <li class="ts-phone"><a href="tel:+31617514298"><div class="ts-icon"></div><div class="ts-text" style="color:white !important">+31 651327368</div></a></li>
                <li class="ts-mail"><a href="mailto:info@zeitops.nl"><div class="ts-icon"></div><div class="ts-text">info@zeitops.nl</div></a></li>
            </ul>
        </div>
    </div>
</div>
