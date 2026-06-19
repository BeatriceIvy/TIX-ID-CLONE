<header class="navbar">
    <a href="#" class="logo">TIX ID</a>
    <nav>
        <ul class="nav-links">
            <li><a href="{{ url('/') }}">HOME</a></li>
            <li><a href="#">TIX NOW</a></li>
            <li><a href="#">TIX EVENTS</a></li>
            <li><a href="#">CAREERS</a></li>
        </ul>
    </nav>
    <button class="navbar-btn">DOWNLOAD TIX ID</button>
    <div class="navbar-auth-group" style="display: flex; align-items: center; gap: 15px;"></div>
    <button id="theme-toggle"
        style="background: var(--dark-blue); color: var(--text-dynamic); padding: 8px 16px; border: 1px solid var(--text-dynamic); border-radius: 20px; font-weight: bold;">
        🌙 Dark Mode
    </button>
    @if (Auth::check())
            <span style="font-weight: bold; color: var(--text-dynamic);">👋 {{ Auth::user()->name }}</span>
            
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-secondary" style="margin: 0; padding: 6px 12px;">
                    LOGOUT
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn-secondary">LOGIN</a>
            <a href="{{ route('register') }}" class="btn-secondary" style="text-decoration: none; padding: 8px 14px; margin: 0;">REGISTER</a>
        @endif
</header>
<!-- NAVBAR END -->