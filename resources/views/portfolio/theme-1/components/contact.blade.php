<section id="contact" class="section">
    <div class="container">
        <h2 class="section-title animate__animated animate__fadeIn">Contact Me</h2>
        <!-- Contact form will be added here -->
        <div class="row">
            <div class="col-lg-6 animate__animated animate__slideInLeft mt-3">
                <form method="POST" action="{{ route('portfolio.contact') }}">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ $data->id }}">
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Your Name" name="name" required>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Your Email" name="email" required>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" rows="5" placeholder="Your Message" name="message" required></textarea>
                        @error('message')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
            <div class="col-lg-6 animate__animated animate__slideInRight mt-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Contact Info</h5>
                        <ul class="list-unstyled">
                            <li class="mb-3"><i class="fas fa-map-marker-alt me-2 text-primary"></i>
                                @if ($data->resume && $data->resume->address)
                                    {{ $data->resume->address }}
                                @endif
                            </li>
                            <li class="mb-3"><i class="fas fa-phone me-2 text-primary"></i>
                                @if (($data->resume && $data->resume->phone1) || ($data->resume && $data->resume->phone2))
                                    {{ $data->resume->phone1 ?? $data->resume->phone2 }}
                                @endif
                            </li>
                            <li class="mb-3"><i class="fas fa-envelope me-2 text-primary"></i>
                                @if ($data->resume && $data->resume->email)
                                    {{ $data->resume->email }}
                                @endif
                            </li>
                        </ul>
                        <div class="social-icons mt-4">
                            @if ($data->resume && $data->resume->linkedin)
                                <a href="{{ $data->resume->linkedin }}"><i class="fab fa-linkedin-in"></i></a>
                            @endif
                            @if ($data->resume && $data->resume->facebook)
                                <a href="{{ $data->resume->facebook }}"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if ($data->resume && $data->resume->instagram)
                                <a href="{{ $data->resume->instagram }}"><i class="fab fa-instagram"></i></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
