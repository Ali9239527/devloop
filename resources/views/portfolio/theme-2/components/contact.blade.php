<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary mb-3">Get In Touch</span>
            <h2 class="display-5 fw-bold mb-3">Let's Work Together</h2>
            <p class="lead text-muted">Have a project in mind? I'd love to hear about it.</p>
        </div>
    </div>
    
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="row">
                <div class="col-md-6 animate-on-scroll">
                    <form method="POST" action="{{ route('portfolio.contact') }}" class="card border-0 shadow-sm h-100">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $data->id }}">
                        
                        <div class="card-body p-4">
                            <h5 class="card-title mb-4">Send Message</h5>
                            
                            <div class="mb-3">
                                <label class="form-label">Your Name</label>
                                <input type="text" class="form-control" name="name" required placeholder="John Doe">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email" required placeholder="john@example.com">
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" rows="5" name="message" required placeholder="Tell me about your project..."></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="col-md-6 animate-on-scroll">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-4">Contact Info</h5>
                            
                            <div class="contact-info">
                                <div class="contact-item d-flex align-items-center mb-4">
                                    <div class="contact-icon bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Location</h6>
                                        <p class="text-muted mb-0">{{ $data->resume->address ?? 'Available Worldwide' }}</p>
                                    </div>
                                </div>
                                
                                <div class="contact-item d-flex align-items-center mb-4">
                                    <div class="contact-icon bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Phone</h6>
                                        <p class="text-muted mb-0">{{ $data->resume->phone1 ?? $data->resume->phone2 ?? 'Available on request' }}</p>
                                    </div>
                                </div>
                                
                                <div class="contact-item d-flex align-items-center mb-4">
                                    <div class="contact-icon bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Email</h6>
                                        <p class="text-muted mb-0">{{ $data->resume->email ?? 'contact@example.com' }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="social-links mt-4">
                                <h6 class="mb-3">Follow Me</h6>
                                <div class="d-flex gap-3">
                                    @if ($data->resume && $data->resume->linkedin)
                                        <a href="{{ $data->resume->linkedin }}" class="btn btn-outline-primary btn-sm rounded-circle">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    @endif
                                    @if ($data->resume && $data->resume->github)
                                        <a href="{{ $data->resume->github }}" class="btn btn-outline-dark btn-sm rounded-circle">
                                            <i class="fab fa-github"></i>
                                        </a>
                                    @endif
                                    @if ($data->resume && $data->resume->twitter)
                                        <a href="{{ $data->resume->twitter }}" class="btn btn-outline-info btn-sm rounded-circle">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>