<header class="navbar-wrapper">
    <div class="container">
        <nav class="navbar">
            <a href="{{ route('home') }}" class="brand-logo">
                <div class="brand-icon">&lt;/&gt;</div>
                <div class="brand-text">Porto<span>folio</span></div>
            </a>

            <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle Navigation">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>

            <ul class="nav-links" id="navLinks">
                <li>
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                        About
                    </a>
                </li>
                <li>
                    <a href="{{ route('education') }}" class="nav-link {{ request()->routeIs('education') ? 'active' : '' }}">
                        Education
                    </a>
                </li>
                <li>
                    <a href="{{ route('projects') }}" class="nav-link {{ request()->routeIs('projects*') ? 'active' : '' }}">
                        Projects
                    </a>
                </li>
                <li>
                    <a href="{{ route('gallery.index') }}" class="nav-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}">
                        Gallery
                    </a>
                </li>
                <li>
                    <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact*') ? 'active' : '' }}">
                        Contact
                    </a>
                </li>
                @auth
                    <li>
                        <a href="{{ route('post.contacts.index') }}" class="nav-link {{ request()->routeIs('post.contacts.*') ? 'active' : '' }}">
                            Messages
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('post.profile') }}" class="nav-link nav-user {{ request()->routeIs('post.profile') ? 'active' : '' }}" title="{{ Auth::user()->name }}">
                            @if (Auth::user()->photo_square ?? Auth::user()->photo)
                                <img src="{{ asset('storage/' . (Auth::user()->photo_square ?? Auth::user()->photo)) }}" alt="" width="20" height="20" class="nav-avatar">
                            @else
                                <span class="nav-dot" aria-hidden="true"></span>
                            @endif
                            <span class="nav-user-name">{{ Auth::user()->name }}</span>
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="nav-logout-form">
                            @csrf
                            <button type="submit" class="nav-link nav-logout">Logout</button>
                        </form>
                    </li>
                @else
                    <li>
                        <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">
                            Login
                        </a>
                    </li>
                @endauth
            </ul>
        </nav>
    </div>
</header>
