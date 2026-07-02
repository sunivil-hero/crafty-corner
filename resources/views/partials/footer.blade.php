<footer class="footer">
    <div class="container">
        <div class="row">
            <!-- Company Info -->
            <div class="col-3">
                <h5>CraftyCorner</h5>
                <p class="text-muted">
                    Connecting Tanzanian artisans with global buyers. Discover authentic handmade crafts and support local communities.
                </p>
                <div class="social-media">
                    <a href="#" class="me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="me-3"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="me-3"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-2">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/about') }}">About Us</a></li>
                    <li><a href="{{ url('/products') }}">Products</a></li>
                    <li><a href="{{ url('/become-seller') }}">Become a Seller</a></li>
                    <li><a href="{{ url('/contact') }}">Contact</a></li>
                </ul>
            </div>
            
            <!-- Categories -->
            <div class="col-2">
                <h5>Categories</h5>
                <ul>
                    <li><a href="{{ url('/products?category=basketry') }}">Basketry & Weaving</a></li>
                    <li><a href="{{ url('/products?category=pottery') }}">Pottery & Ceramics</a></li>
                    <li><a href="{{ url('/products?category=woodcraft') }}">Wood Crafts</a></li>
                    <li><a href="{{ url('/products?category=jewelry') }}">Jewelry & Beadwork</a></li>
                    <li><a href="{{ url('/products?category=textiles') }}">Textiles & Fabrics</a></li>
                    <li><a href="{{ url('/products?category=leather') }}">Leather Goods</a></li>
                </ul>
            </div>
            
            <!-- Support -->
            <div class="col-2">
                <h5>Support</h5>
                <ul>
                    <li><a href="{{ url('/help') }}">Help Center</a></li>
                    <li><a href="{{ url('/shipping') }}">Shipping Info</a></li>
                    <li><a href="{{ url('/returns') }}">Returns</a></li>
                    <li><a href="{{ url('/faq') }}">FAQ</a></li>
                    <li><a href="{{ url('/track-order') }}">Track Order</a></li>
                </ul>
            </div>
            
            <!-- Newsletter -->
            <div class="col-3">
                <h5>Stay Updated</h5>
                <p class="text-muted">Subscribe to our newsletter for new arrivals and artisan stories.</p>
                <form class="newsletter-form mb-3" onsubmit="event.preventDefault(); CraftyCorner.subscribeNewsletter();">
                    <div class="input-group">
                        <input type="email" 
                               class="form-control newsletter-email" 
                               placeholder="Your email address"
                               required>
                        <button type="submit" class="btn btn-secondary">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
                <div class="contact-info">
                    <p><i class="fas fa-phone me-2"></i>+255 123 456 789</p>
                    <p><i class="fas fa-envelope me-2"></i>hello@craftycornertz.com</p>
                    <p><i class="fas fa-map-marker-alt me-2"></i>Dar es Salaam, Tanzania</p>
                </div>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="row">
                <div class="col-6">
                    <p>&copy; {{ date('Y') }} CraftyCorner. All rights reserved.</p>
                </div>
                <div class="col-6 text-right">
                    <a href="{{ url('/privacy') }}" class="me-3">Privacy Policy</a>
                    <a href="{{ url('/terms') }}" class="me-3">Terms of Service</a>
                    <a href="{{ url('/cookies') }}">Cookie Policy</a>
                </div>
            </div>
        </div>
    </div>
</footer>