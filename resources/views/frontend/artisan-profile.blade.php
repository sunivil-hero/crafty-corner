@extends('layouts.app')

@section('title', $artisan->name . ' - Artisan Profile - CraftyCorner')
@section('meta_description', 'Learn more about ' . $artisan->name . ', ' . $artisan->specialty . ' from ' . $artisan->location . '. ' . $artisan->description)

@section('content')
<!-- Hero Section -->
<section class="py-5 bg-light-brown">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4 text-center mb-4 mb-lg-0">
                <img src="{{ $artisan->profile_photo_url }}" 
                     alt="{{ $artisan->name }}"
                     class="rounded-circle shadow-lg artisan-photo" 
                     style="width: 250px; height: 250px; object-fit: cover; border: 6px solid #FF6B35;">
            </div>
            <div class="col-lg-8">
                <div class="fade-in-up">
                    <h1 class="display-4 fw-bold mb-3">{{ $artisan->name }}</h1>
                    <h2 class="h4 text-primary mb-3">{{ $artisan->specialty }}</h2>
                    <p class="lead mb-4">
                        <i class="fas fa-map-marker-alt me-2"></i>{{ $artisan->location }}
                    </p>
                    <p class="fs-5 mb-4">{{ $artisan->description }}</p>
                    
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-white rounded shadow-sm">
                                <h3 class="text-primary mb-1">{{ $artisan->experience }}</h3>
                                <p class="text-muted mb-0">Experience</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-white rounded shadow-sm">
                                <h3 class="text-success mb-1">{{ $artisan->product_count }}</h3>
                                <p class="text-muted mb-0">Products Created</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-white rounded shadow-sm">
                                <h3 class="text-warning mb-1">4.8</h3>
                                <p class="text-muted mb-0">Average Rating</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="text-center mb-5 fade-in-up">
                    <h2 class="display-5 fw-bold mb-3">About {{ explode(' ', $artisan->name)[0] }}</h2>
                    <p class="lead text-muted">Discover the artistry and tradition behind the craft</p>
                </div>
                
                <div class="fade-in-up">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-5">
                            <p class="fs-5 lh-lg">{{ $artisan->description }}</p>
                            
                            @if($artisan->specialty === 'Master Textile Weaver')
                                <p class="mt-4">Fadhila's journey into textile weaving began over two decades ago when she learned traditional kitenge patterns from her grandmother. Today, she combines ancient techniques with contemporary designs, creating pieces that tell the story of Tanzanian culture while appealing to modern tastes.</p>
                                
                                <p>Her workshop in Mwanza employs several local women, providing them with valuable skills and sustainable income. Each piece is meticulously handwoven using locally sourced cotton and natural dyes, ensuring authenticity and supporting the local economy.</p>
                            @elseif($artisan->specialty === 'Makonde Wood Sculptor')
                                <p class="mt-4">Maximillian comes from a long line of Makonde sculptors, inheriting centuries-old techniques passed down through generations. His work bridges traditional African spirituality with contemporary artistic expression, creating pieces that resonate with both local and international audiences.</p>
                                
                                <p>Working primarily with ebony and other hardwoods from sustainable sources, Maximillian's sculptures often depict the interconnectedness of life, a central theme in Makonde philosophy. Each piece can take weeks or even months to complete, reflecting the patience and dedication required in this ancient craft.</p>
                            @elseif($artisan->specialty === 'Master Leather Craftsman')
                                <p class="mt-4">Ambrose's mastery of leatherwork spans over 25 years, during which he has perfected traditional Tanzanian leather crafting techniques. His workshop in Arusha is renowned for producing some of the finest leather goods in East Africa, from everyday sandals to luxury furniture pieces.</p>
                                
                                <p>Using locally sourced hides and traditional tanning methods, Ambrose ensures that each product is not only beautiful but also durable and environmentally conscious. His commitment to quality has earned him customers from around the world who appreciate authentic African craftsmanship.</p>
                            @elseif($artisan->specialty === 'Traditional Potter & Jeweler')
                                <p class="mt-4">Heri's artistic journey encompasses both the ancient art of pottery and the intricate craft of Maasai beadwork. Based in Dodoma, he has spent years perfecting traditional techniques while developing his own unique style that honors cultural heritage.</p>
                                
                                <p>His pottery pieces are created using traditional clay firing methods, while his jewelry incorporates authentic Maasai beading patterns that carry cultural significance. Each piece tells a story, connecting the wearer to the rich traditions of Tanzanian craftsmanship.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-5 bg-cream">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="display-5 fw-bold mb-3">Featured Works</h2>
            <p class="lead text-muted">Explore {{ explode(' ', $artisan->name)[0] }}'s most popular creations</p>
        </div>
        
        <!-- Placeholder for future product integration -->
        <div class="row g-4 fade-in-up">
            <div class="col-12 text-center">
                <div class="py-5">
                    <i class="fas fa-hammer fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Products Coming Soon</h4>
                    <p class="text-muted">{{ $artisan->name }}'s beautiful handcrafted products will be available here soon.</p>
                    <a href="{{ route('products') }}" class="btn btn-primary">
                        <i class="fas fa-shopping-bag me-2"></i>Browse All Products
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Crafting Process Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="display-5 fw-bold mb-3">The Craft Process</h2>
            <p class="lead text-muted">From tradition to masterpiece</p>
        </div>
        
        <div class="row g-4">
            @if($artisan->specialty === 'Master Textile Weaver')
                <div class="col-md-3 fade-in-up">
                    <div class="text-center p-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-seedling text-white fa-2x"></i>
                        </div>
                        <h5>Cotton Selection</h5>
                        <p class="text-muted">Choosing the finest local cotton for weaving</p>
                    </div>
                </div>
                <div class="col-md-3 fade-in-up">
                    <div class="text-center p-4">
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-palette text-white fa-2x"></i>
                        </div>
                        <h5>Natural Dyeing</h5>
                        <p class="text-muted">Creating vibrant colors using traditional natural dyes</p>
                    </div>
                </div>
                <div class="col-md-3 fade-in-up">
                    <div class="text-center p-4">
                        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-grip-lines text-white fa-2x"></i>
                        </div>
                        <h5>Pattern Weaving</h5>
                        <p class="text-muted">Hand-weaving intricate traditional patterns</p>
                    </div>
                </div>
                <div class="col-md-3 fade-in-up">
                    <div class="text-center p-4">
                        <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-check text-white fa-2x"></i>
                        </div>
                        <h5>Final Finishing</h5>
                        <p class="text-muted">Quality checking and final touches</p>
                    </div>
                </div>
            @else
                <div class="col-md-3 fade-in-up">
                    <div class="text-center p-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-eye text-white fa-2x"></i>
                        </div>
                        <h5>Design Concept</h5>
                        <p class="text-muted">Visualizing the traditional and modern elements</p>
                    </div>
                </div>
                <div class="col-md-3 fade-in-up">
                    <div class="text-center p-4">
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-tree text-white fa-2x"></i>
                        </div>
                        <h5>Material Selection</h5>
                        <p class="text-muted">Choosing the finest sustainable materials</p>
                    </div>
                </div>
                <div class="col-md-3 fade-in-up">
                    <div class="text-center p-4">
                        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-hammer text-white fa-2x"></i>
                        </div>
                        <h5>Handcrafting</h5>
                        <p class="text-muted">Using traditional tools and techniques</p>
                    </div>
                </div>
                <div class="col-md-3 fade-in-up">
                    <div class="text-center p-4">
                        <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-star text-white fa-2x"></i>
                        </div>
                        <h5>Masterpiece</h5>
                        <p class="text-muted">Completing the authentic handcrafted piece</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 fade-in-up">
                <h3 class="fw-bold mb-3">Interested in {{ explode(' ', $artisan->name)[0] }}'s Work?</h3>
                <p class="mb-4">Discover authentic handcrafted pieces that tell the story of Tanzanian tradition and artistry.</p>
            </div>
            <div class="col-lg-4 text-lg-end fade-in-up">
                <a href="{{ route('products') }}" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-shopping-bag me-2"></i>Browse Products
                </a>
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-arrow-left me-2"></i>Back to Home
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    :root {
        --warm-orange: #FF6B35;
        --warm-gold: #F7931E;
        --warm-brown: #8B4513;
        --cream: #FFF8E7;
    }

    .bg-light-brown {
        background: linear-gradient(135deg, var(--cream) 0%, #F5F5DC 100%);
    }

    .bg-cream {
        background-color: var(--cream);
    }

    .text-primary {
        color: var(--warm-brown) !important;
    }

    .bg-primary {
        background: linear-gradient(135deg, var(--warm-orange) 0%, var(--warm-gold) 100%) !important;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--warm-orange) 0%, var(--warm-gold) 100%);
        border: none;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, var(--warm-gold) 0%, var(--warm-orange) 100%);
        transform: translateY(-2px);
    }

    .btn-outline {
        border: 2px solid var(--warm-orange);
        color: var(--warm-orange);
        background: transparent;
    }

    .btn-outline:hover {
        background: var(--warm-orange);
        color: white;
        transform: translateY(-1px);
    }

    .artisan-photo {
        transition: all 0.3s ease;
    }

    .artisan-photo:hover {
        transform: scale(1.05);
    }

    .fade-in-up {
        animation: fadeInUp 0.8s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .card {
        border: none;
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
</style>
@endpush