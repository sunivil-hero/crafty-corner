@extends('layouts.app')

@section('title', 'Contact Us')
@section('page_title', 'Get in Touch')
@section('meta_description', 'Contact CraftyCorner for questions about our Tanzanian crafts, artisan partnerships, shipping, or any other inquiries. We\'re here to help!')

@section('content')
<!-- Page Header -->
<section class="py-5 bg-cream">
    <div class="container">
        <div class="text-center fade-in-up">
            <h1 class="display-4 fw-bold mb-3">Contact Us</h1>
            <p class="lead text-muted">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mt-4">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<!-- Contact Information -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 fade-in-up">
                <div class="card text-center h-100">
                    <div class="card-body p-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-phone text-white fa-lg"></i>
                        </div>
                        <h5>Phone</h5>
                        <p class="text-muted mb-3">Call us for immediate assistance</p>
                        <p class="fw-semibold">+255 618 791 128</p>
                        <p class="text-muted small">Monday - Friday: 8:00 AM - 6:00 PM (EAT)<br>Saturday: 9:00 AM - 2:00 PM</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 fade-in-up">
                <div class="card text-center h-100">
                    <div class="card-body p-4">
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-envelope text-white fa-lg"></i>
                        </div>
                        <h5>Email</h5>
                        <p class="text-muted mb-3">Send us an email anytime</p>
                        <p class="fw-semibold">hello@craftycorner.co.tz</p>
                        <p class="text-muted small">We typically respond within 24 hours</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 fade-in-up">
                <div class="card text-center h-100">
                    <div class="card-body p-4">
                        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-map-marker-alt text-white fa-lg"></i>
                        </div>
                        <h5>Address</h5>
                        <p class="text-muted mb-3">Visit our office</p>
                        <p class="fw-semibold">1374 Uhuru Street<br>Kivukoni, Dar es Salaam<br>Tanzania</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form & Map -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-7 fade-in-up">
                <div class="card">
                    <div class="card-body p-4">
                        <h3 class="mb-4">Send us a Message</h3>
                        
                        <form id="contact-form" onsubmit="handleContactForm(event)">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="firstName" class="form-label">First Name *</label>
                                    <input type="text" class="form-control" id="firstName" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="lastName" class="form-label">Last Name *</label>
                                    <input type="text" class="form-control" id="lastName" required>
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-2">
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone">
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <label for="subject" class="form-label">Subject *</label>
                                <select class="form-select" id="subject" required>
                                    <option value="">Please select a subject</option>
                                    <option value="product-inquiry">Product Inquiry</option>
                                    <option value="order-support">Order Support</option>
                                    <option value="artisan-partnership">Artisan Partnership</option>
                                    <option value="wholesale-inquiry">Wholesale Inquiry</option>
                                    <option value="shipping-returns">Shipping & Returns</option>
                                    <option value="technical-support">Technical Support</option>
                                    <option value="media-press">Media & Press</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <div class="mt-3">
                                <label for="message" class="form-label">Message *</label>
                                <textarea class="form-control" id="message" rows="6" 
                                          placeholder="Please provide as much detail as possible..." 
                                          required></textarea>
                                <div class="form-text">Minimum 10 characters required</div>
                            </div>
                            
                            <!-- File Upload for Order Issues -->
                            <div class="mt-3">
                                <label for="attachment" class="form-label">Attachment (Optional)</label>
                                <input type="file" class="form-control" id="attachment" 
                                       accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                <div class="form-text">Upload images or documents related to your inquiry (Max 5MB)</div>
                            </div>
                            
                            <!-- Newsletter Subscription -->
                            <div class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="newsletter" checked>
                                    <label class="form-check-label" for="newsletter">
                                        Subscribe to our newsletter for updates and exclusive offers
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Privacy Policy -->
                            <div class="mt-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="privacy" required>
                                    <label class="form-check-label" for="privacy">
                                        I agree to the <a href="{{ url('/privacy-policy') }}" target="_blank">Privacy Policy</a> *
                                    </label>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Send Message
                                </button>
                                <button type="reset" class="btn btn-outline ms-3">
                                    <i class="fas fa-undo me-2"></i>Clear Form
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Additional Information -->
            <div class="col-lg-5 fade-in-up">
                <!-- Quick Contact Info -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-clock me-2 text-primary"></i>Business Hours
                        </h5>
                        <ul class="list-unstyled mb-0">
                            <li class="d-flex justify-content-between py-1">
                                <span>Monday - Friday:</span>
                                <strong>8:00 AM - 6:00 PM</strong>
                            </li>
                            <li class="d-flex justify-content-between py-1">
                                <span>Saturday:</span>
                                <strong>9:00 AM - 2:00 PM</strong>
                            </li>
                            <li class="d-flex justify-content-between py-1">
                                <span>Sunday:</span>
                                <strong>Closed</strong>
                            </li>
                        </ul>
                        <hr class="my-3">
                        <p class="text-muted small mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            All times are in East Africa Time (EAT). We respond to emails within 24 hours during business days.
                        </p>
                    </div>
                </div>
                
                <!-- FAQ Section -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-question-circle me-2 text-secondary"></i>Frequently Asked Questions
                        </h5>
                        <div class="accordion accordion-flush" id="faqAccordion">
                            <div class="accordion-item">
                                <h6 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                        How long does shipping take?
                                    </button>
                                </h6>
                                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Domestic shipping within Tanzania takes 3-5 business days. International shipping takes 7-14 business days depending on the destination.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h6 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                        Can I return or exchange items?
                                    </button>
                                </h6>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Yes, we accept returns within 14 days of delivery for unused items in original condition. Custom items may have different return policies.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h6 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                        Do you offer wholesale pricing?
                                    </button>
                                </h6>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Yes, we offer wholesale pricing for orders of 10+ items. Contact us with your requirements for a custom quote.
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <a href="{{ url('/faq') }}" class="btn btn-outline btn-sm">
                                <i class="fas fa-external-link-alt me-2"></i>View All FAQs
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fas fa-share-alt me-2 text-success"></i>Follow Us
                        </h5>
                        <p class="text-muted">Stay connected on social media for the latest updates and artisan stories.</p>
                        
                        <div class="d-flex flex-wrap gap-2">
                            <a href="#" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-facebook-f me-1"></i>Facebook
                            </a>
                            <a href="#" class="btn btn-outline-info btn-sm">
                                <i class="fab fa-twitter me-1"></i>Twitter
                            </a>
                            <a href="#" class="btn btn-outline-danger btn-sm">
                                <i class="fab fa-instagram me-1"></i>Instagram
                            </a>
                            <a href="#" class="btn btn-outline-dark btn-sm">
                                <i class="fab fa-tiktok me-1"></i>TikTok
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <h2 class="display-5 fw-bold mb-3">Visit Our Office</h2>
            <p class="lead text-muted">Located in the heart of Dar es Salaam</p>
        </div>
        
        <div class="fade-in-up">
            <div class="card">
                <div class="card-body p-0">
                    <!-- Placeholder for Google Maps -->
                    <div class="bg-light d-flex align-items-center justify-content-center" 
                         style="height: 400px; border-radius: var(--radius-lg);">
                        <div class="text-center">
                            <i class="fas fa-map-marked-alt fa-3x text-primary mb-3"></i>
                            <h5>Interactive Map</h5>
                            <p class="text-muted">Map will be integrated here<br>
                            <strong>123 Uhuru Street, Kivukoni<br>Dar es Salaam, Tanzania</strong></p>
                            <button class="btn btn-primary btn-sm">
                                <i class="fas fa-directions me-2"></i>Get Directions
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Location Details -->
        <div class="row g-4 mt-4">
            <div class="col-md-4 fade-in-up">
                <div class="text-center">
                    <i class="fas fa-car fa-2x text-primary mb-3"></i>
                    <h6>Parking</h6>
                    <p class="text-muted small">Free parking available<br>Street parking also available</p>
                </div>
            </div>
            
            <div class="col-md-4 fade-in-up">
                <div class="text-center">
                    <i class="fas fa-bus fa-2x text-secondary mb-3"></i>
                    <h6>Public Transport</h6>
                    <p class="text-muted small">Accessible by daladala<br>Near Kivukoni ferry terminal</p>
                </div>
            </div>
            
            <div class="col-md-4 fade-in-up">
                <div class="text-center">
                    <i class="fas fa-wheelchair fa-2x text-success mb-3"></i>
                    <h6>Accessibility</h6>
                    <p class="text-muted small">Wheelchair accessible<br>Ground floor office</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function handleContactForm(event) {
    event.preventDefault();
    
    // Get form data
    const formData = new FormData(event.target);
    const data = Object.fromEntries(formData.entries());
    
    // Basic validation
    if (!CraftyCorner.validateForm(event.target)) {
        return;
    }
    
    // Show loading state
    const submitBtn = event.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
    submitBtn.disabled = true;
    
    // Simulate API call (replace with actual implementation)
    setTimeout(() => {
        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        // Show success message
        CraftyCorner.showToast('Message sent successfully! We\'ll get back to you soon.', 'success');
        
        // Reset form
        event.target.reset();
        
        // TODO: Implement actual form submission
        console.log('Contact form submitted:', data);
    }, 2000);
}

// Character counter for message textarea
document.getElementById('message').addEventListener('input', function() {
    const current = this.value.length;
    const min = 10;
    
    let feedback = this.parentNode.querySelector('.char-counter');
    if (!feedback) {
        feedback = document.createElement('div');
        feedback.className = 'form-text char-counter';
        this.parentNode.appendChild(feedback);
    }
    
    if (current < min) {
        feedback.textContent = `${min - current} more characters needed`;
        feedback.className = 'form-text char-counter text-warning';
    } else {
        feedback.textContent = `${current} characters`;
        feedback.className = 'form-text char-counter text-muted';
    }
});

// File upload validation
document.getElementById('attachment').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const maxSize = 5 * 1024 * 1024; // 5MB
        if (file.size > maxSize) {
            CraftyCorner.showToast('File size must be less than 5MB', 'error');
            this.value = '';
        }
    }
});
</script>
@endpush