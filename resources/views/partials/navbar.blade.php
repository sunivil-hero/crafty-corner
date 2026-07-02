<!-- Clean HTML5 Navigation Header -->
<header class="header-wrapper">
    <nav class="flex-nav-container">
        <!-- Logo Block -->
        <div class="nav-logo">
            <a href="{{ url('/') }}" class="logo-link">
                CraftyCorner
            </a>
        </div>

        <!-- Navigation Links -->
        <div class="nav-links-container">
            <ul class="inline-nav-list">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link {{ Request::is('/') ? 'active' : '' }}">
                        Home
                    </a>
                </li>
                <li class="nav-item dropdown-wrapper">
                    <a href="{{ url('/products') }}" class="nav-link dropdown-trigger">
                        Categories
                        <span class="dropdown-arrow">▼</span>
                    </a>
                    <div class="dropdown-panel">
                        <a href="{{ url('/products?category=basketry') }}" class="dropdown-link">Basketry & Weaving</a>
                        <a href="{{ url('/products?category=pottery') }}" class="dropdown-link">Pottery & Ceramics</a>
                        <a href="{{ url('/products?category=woodcraft') }}" class="dropdown-link">Wood Crafts</a>
                        <a href="{{ url('/products?category=jewelry') }}" class="dropdown-link">Jewelry & Beadwork</a>
                        <a href="{{ url('/products?category=textiles') }}" class="dropdown-link">Textiles & Fabrics</a>
                        <a href="{{ url('/products?category=leather') }}" class="dropdown-link">Leather Goods</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/products') }}" class="nav-link {{ Request::is('products*') ? 'active' : '' }}">
                        Latest Products
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/about') }}" class="nav-link {{ Request::is('about*') ? 'active' : '' }}">
                        About
                    </a>
                </li>
            </ul>

            <!-- Onboarding Button -->
            <a href="{{ route('register.seller') }}" class="artisan-button">
                Become an Artisan
            </a>
        </div>

        <!-- Search Bar -->
        <div class="search-wrapper">
            <form action="{{ url('/products') }}" method="GET" class="search-form">
                <div class="search-input-group">
                    <input 
                        type="text" 
                        name="search" 
                        class="search-field" 
                        placeholder="Search crafts, artisans..."
                        value="{{ request('search') }}"
                    >
                    <button type="submit" class="search-btn">
                        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Utility Icons & Auth Buttons -->
        <div class="right-utility-group">
            <!-- Wishlist Icon -->
            <a href="{{ url('/wishlist') }}" class="utility-icon wishlist-icon" title="Wishlist">
                <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
                <span class="icon-counter">3</span>
            </a>

            <!-- Shopping Cart -->
            <a href="{{ url('/cart') }}" class="utility-icon cart-icon" title="Shopping Cart">
                <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <span class="icon-counter cart-count">2</span>
            </a>

            <!-- Dynamic Auth Session Logic -->
            <div class="auth-actions">
                @guest
                    <a href="{{ route('login') }}" class="auth-link login-link">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="auth-link register-link">
                        Register
                    </a>
                @else
                    <div class="user-dropdown dropdown-wrapper">
                        <button class="user-button dropdown-trigger">
                            <span class="user-avatar">{{ substr(auth()->user()->first_name, 0, 1) }}</span>
                            <span class="user-name">{{ auth()->user()->first_name }}</span>
                            <span class="dropdown-arrow">▼</span>
                        </button>
                        <div class="dropdown-panel user-panel">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="dropdown-link dashboard-link">
                                    Admin Dashboard
                                </a>
                            @elseif(auth()->user()->isSeller())
                                @if(auth()->user()->isApproved())
                                    <a href="{{ route('seller.dashboard') }}" class="dropdown-link dashboard-link">
                                        Seller Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('seller.pending') }}" class="dropdown-link pending-link">
                                        Pending Approval
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('buyer.dashboard') }}" class="dropdown-link dashboard-link">
                                    My Dashboard
                                </a>
                            @endif
                            <div class="dropdown-separator"></div>
                            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                                @csrf
                                <button type="submit" class="dropdown-link logout-link">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>

        <!-- Mobile Hamburger Menu -->
        <button class="mobile-menu-trigger" onclick="toggleMobileMenu()" aria-label="Toggle mobile menu">
            <span class="hamburger-bar"></span>
            <span class="hamburger-bar"></span>
            <span class="hamburger-bar"></span>
        </button>
    </nav>

    <!-- Mobile Menu Panel -->
    <div class="mobile-menu-panel" id="mobileMenuPanel">
        <div class="mobile-search-wrapper">
            <form action="{{ url('/products') }}" method="GET" class="search-form">
                <div class="search-input-group">
                    <input 
                        type="text" 
                        name="search" 
                        class="search-field" 
                        placeholder="Search..."
                        value="{{ request('search') }}"
                    >
                    <button type="submit" class="search-btn">
                        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <ul class="mobile-nav-list">
            <li><a href="{{ url('/') }}" class="mobile-nav-link">Home</a></li>
            <li><a href="{{ url('/products') }}" class="mobile-nav-link">Latest Products</a></li>
            <li class="mobile-dropdown">
                <button class="mobile-dropdown-trigger" onclick="toggleMobileDropdown(this)">
                    Categories
                    <span class="mobile-dropdown-arrow">▼</span>
                </button>
                <div class="mobile-dropdown-content">
                    <a href="{{ url('/products?category=basketry') }}" class="mobile-dropdown-link">Basketry & Weaving</a>
                    <a href="{{ url('/products?category=pottery') }}" class="mobile-dropdown-link">Pottery & Ceramics</a>
                    <a href="{{ url('/products?category=woodcraft') }}" class="mobile-dropdown-link">Wood Crafts</a>
                    <a href="{{ url('/products?category=jewelry') }}" class="mobile-dropdown-link">Jewelry & Beadwork</a>
                    <a href="{{ url('/products?category=textiles') }}" class="mobile-dropdown-link">Textiles & Fabrics</a>
                    <a href="{{ url('/products?category=leather') }}" class="mobile-dropdown-link">Leather Goods</a>
                </div>
            </li>
            <li><a href="{{ url('/about') }}" class="mobile-nav-link">About</a></li>
            <li><a href="{{ route('register.seller') }}" class="mobile-nav-link artisan-mobile">Become an Artisan</a></li>
            
            @guest
                <li class="mobile-auth-section">
                    <a href="{{ route('login') }}" class="mobile-auth-link">Login</a>
                    <a href="{{ route('register') }}" class="mobile-auth-link register-mobile">Register</a>
                </li>
            @else
                <li class="mobile-user-section">
                    <div class="mobile-user-info">
                        <span class="mobile-user-avatar">{{ substr(auth()->user()->first_name, 0, 1) }}</span>
                        <span class="mobile-user-name">{{ auth()->user()->first_name }}</span>
                    </div>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="mobile-nav-link dashboard-mobile">Admin Dashboard</a>
                    @elseif(auth()->user()->isSeller())
                        @if(auth()->user()->isApproved())
                            <a href="{{ route('seller.dashboard') }}" class="mobile-nav-link dashboard-mobile">Seller Dashboard</a>
                        @else
                            <a href="{{ route('seller.pending') }}" class="mobile-nav-link pending-mobile">Pending Approval</a>
                        @endif
                    @else
                        <a href="{{ route('buyer.dashboard') }}" class="mobile-nav-link dashboard-mobile">My Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="mobile-logout-form">
                        @csrf
                        <button type="submit" class="mobile-logout-btn">Logout</button>
                    </form>
                </li>
            @endguest
        </ul>
    </div>
</header>