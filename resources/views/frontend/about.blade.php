@extends('layouts.app')

@section('title', 'About Us')
@section('page_title', 'Our Story & Mission')
@section('meta_description', 'Learn about CraftyCorner\'s mission to connect Tanzanian artisans with global buyers, preserving traditional crafts and supporting local communities.')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-12 text-center hero-content fade-in-up">
                <h1 class="display-4 fw-bold mb-4">About CraftyCorner</h1>
                <p class="lead">Bridging cultures through authentic Tanzanian craftsmanship</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Story -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 fade-in-up">
                <h2 class="display-5 fw-bold mb-4">Our Story</h2>
                <p class="lead mb-4">
                    CraftyCorner was born from a simple yet powerful vision: to celebrate and preserve Tanzania's rich artisan traditions while providing sustainable livelihoods for local craftspeople.
                </p>
                <p class="mb-4">
                    Founded in 2024, we recognized that Tanzania's incredible artisan heritage was at risk of being lost to modernization. From the intricate Makonde wood carvings of the south to the vibrant Maasai beadwork of the north, these traditions represent centuries of cultural knowledge passed down through generations.
                </p>
                <p class="mb-4">
                    Our platform connects these talented artisans directly with craft lovers worldwide, ensuring fair compensation and cultural preservation while bringing authentic African artistry to homes across the globe.
                </p>
            </div>
            <div class="col-lg-6 fade-in">
                <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     alt="Traditional Tanzanian pottery being crafted by local artisan"
                     class="img-fluid rounded-lg shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Our Mission -->
<section class="py-5 bg-cream">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="display-5 fw-bold mb-3">Our Mission</h2>
            <p class="lead text-muted">Empowering artisans, preserving culture, connecting communities</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 fade-in-up">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-users text-white fa-2x"></i>
                        </div>
                        <h4 class="mb-3">Empower Artisans</h4>
                        <p class="text-muted">
                            We provide a global platform for Tanzanian artisans to showcase their skills, reach international markets, and earn sustainable incomes from their traditional crafts.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 fade-in-up">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-globe-africa text-white fa-2x"></i>
                        </div>
                        <h4 class="mb-3">Preserve Culture</h4>
                        <p class="text-muted">
                            By creating demand for traditional crafts, we help preserve ancient techniques and cultural knowledge that might otherwise be lost to future generations.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 fade-in-up">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-4" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-handshake text-white fa-2x"></i>
                        </div>
                        <h4 class="mb-3">Connect Communities</h4>
                        <p class="text-muted">
                            We bridge the gap between local artisans and global buyers, creating meaningful connections that go beyond simple transactions.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="display-5 fw-bold mb-3">Our Values</h2>
            <p class="lead text-muted">The principles that guide everything we do</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-6 fade-in-up">
                <div class="d-flex align-items-start mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-certificate text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5>Authenticity</h5>
                        <p class="text-muted">Every product on our platform is genuinely handcrafted using traditional techniques, ensuring authenticity and cultural integrity.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 fade-in-up">
                <div class="d-flex align-items-start mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-balance-scale text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5>Fair Trade</h5>
                        <p class="text-muted">We ensure artisans receive fair compensation for their work, promoting ethical trade practices and sustainable livelihoods.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 fade-in-up">
                <div class="d-flex align-items-start mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-leaf text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5>Sustainability</h5>
                        <p class="text-muted">We promote environmentally conscious practices, supporting crafts made from sustainable and locally sourced materials.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 fade-in-up">
                <div class="d-flex align-items-start mb-4">
                    <div class="flex-shrink-0">
                        <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-shield-alt text-white"></i>
                        </div>
                    </div>
                    <div class="ms-3">
                        <h5>Quality</h5>
                        <p class="text-muted">We maintain high standards for craftsmanship and customer service, ensuring every purchase meets our quality expectations.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Impact Statistics -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="display-5 fw-bold mb-3">Our Impact</h2>
            <p class="lead">Creating positive change in Tanzanian communities</p>
        </div>
        
        <div class="row text-center g-4">
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="counter" data-target="500">0</div>
                <h5>Artisans Supported</h5>
                <p class="mb-0">Across 15 regions in Tanzania</p>
            </div>
            
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="counter" data-target="2500">0</div>
                <h5>Products Sold</h5>
                <p class="mb-0">Authentic handcrafted items</p>
            </div>
            
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="counter" data-target="45">0</div>
                <h5>Countries Reached</h5>
                <p class="mb-0">Global craft enthusiasts served</p>
            </div>
            
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="counter" data-target="850000">0</div>
                <h5>Income Generated (TZS)</h5>
                <p class="mb-0">Direct payments to artisans</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Team -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="display-5 fw-bold mb-3">Meet Our Team</h2>
            <p class="lead text-muted">Passionate individuals dedicated to supporting Tanzanian artisans</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            @php
            $team_members = [
                [
                    'name' => 'Ambrose Julius',
                    'position' => 'Founder & CEO',
                    'bio' => 'Born in Moshi, Ambrose has dedicated his career to promoting Tanzanian culture and supporting local artisans.',
                    'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80',
                    'linkedin' => '#'
                ],
                [
                    'name' => 'Maximillian William',
                    'position' => 'Head of Artisan Relations',
                    'bio' => 'With 20 years in community development, Maximillian builds relationships with artisan cooperatives across Tanzania.',
                    'image' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80',
                    'linkedin' => '#'
                ],
                [
                    'name' => 'Fadhila Mdachi',
                    'position' => 'Cultural Heritage Specialist',
                    'bio' => 'Fadhila ensures the authenticity and cultural significance of every craft featured on our platform.',
                    'image' => 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80',
                    'linkedin' => '#'
                ],
                [
                    'name' => 'Heri Ngorinde',
                    'position' => 'Technology Director',
                    'bio' => 'Heri leads our technical team in building innovative solutions to connect artisans with global markets.',
                    'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=300&q=80',
                    'linkedin' => '#'
                ]
            ];
            @endphp

            @foreach($team_members as $member)
            <div class="col-lg-3 col-md-6 fade-in-up">
                <div class="card text-center h-100">
                    <div class="card-body p-4">
                        <img src="{{ $member['image'] }}" 
                             alt="Portrait of {{ $member['name'] }}, {{ $member['position'] }} at CraftyCorner"
                             class="rounded-circle mb-3 shadow" 
                             style="width: 120px; height: 120px; object-fit: cover;">
                        <h5 class="card-title">{{ $member['name'] }}</h5>
                        <p class="text-primary mb-3">{{ $member['position'] }}</p>
                        <p class="text-muted small">{{ $member['bio'] }}</p>
                        <a href="{{ $member['linkedin'] }}" class="btn btn-outline btn-sm">
                            <i class="fab fa-linkedin me-1"></i>Connect
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-light-brown">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 fade-in-up">
                <h3 class="fw-bold mb-3">Ready to Discover Authentic Tanzanian Crafts?</h3>
                <p class="lead mb-4">
                    Join our community of craft lovers and artisan supporters. Every purchase makes a difference in preserving cultural heritage and supporting local communities.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end fade-in-up">
                <a href="{{ url('/products') }}" class="btn btn-primary btn-lg me-3 mb-2">
                    <i class="fas fa-shopping-bag me-2"></i>Shop Now
                </a>
                <a href="{{ url('/become-seller') }}" class="btn btn-outline btn-lg mb-2">
                    <i class="fas fa-handshake me-2"></i>Become a Seller
                </a>
            </div>
        </div>
    </div>
</section>
@endsection