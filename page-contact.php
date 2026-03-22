<?php
/**
 * Template Name: Contact Page
 * Description: Ultra-Premium Contact Us page for MindSmart AI with glassmorphism forms and AI-themed aesthetics.
 */

get_header(); ?>

<main class="contact-page-wrapper overflow-hidden bg-white">

    <!-- High-Impact Contact Hero -->
    <section class="contact-hero position-relative d-flex align-items-center py-6 overflow-hidden" style="min-height: 50vh; background: #020617;">
        <!-- Technical Dot Grid -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background-image: radial-gradient(rgba(124, 58, 237, 0.15) 1px, transparent 1px); background-size: 50px 50px; z-index: 0;"></div>
        
        <div class="container position-relative z-2 pt-5">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill mb-4 glass-card border border-white border-opacity-10 shadow-lg">
                        <span class="pulse-dot-small"></span>
                        <span class="text-white small fw-bold text-uppercase ls-2">Let’s Connect</span>
                    </div>
                    <h1 class="display-3 fw-bold text-white mb-4 ls-n2">
                        Let’s Build Something <span class="text-gradient">Intelligent</span> Together
                    </h1>
                    <p class="lead text-muted-light mb-0 mx-auto" style="max-width: 750px;">
                        Have a project in mind, need AI-powered solutions, or want to scale your business with smart technology? MindSmart AI is here to help you transform ideas into intelligent, scalable digital systems.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Contact Section -->
    <section class="py-6 position-relative bg-white">
        <div class="container position-relative z-1">
            <div class="row g-5">
                <!-- Contact Info & Benefits -->
                <div class="col-lg-5">
                    <div class="tech-tag mb-4">M_01 // COMMUNICATIONS</div>
                    <h2 class="display-6 fw-bold text-dark mb-4">How Can We Help You?</h2>
                    
                    <div class="contact-services-list mb-5">
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-start gap-3">
                                <div class="icon-circle bg-primary-soft text-primary-custom mt-1"><i class="fas fa-robot small"></i></div>
                                <div><h6 class="fw-bold text-dark mb-1">AI automation & chatbots</h6><p class="small text-muted mb-0">Custom agents built for operational excellence.</p></div>
                            </li>
                            <li class="mb-3 d-flex align-items-start gap-3">
                                <div class="icon-circle bg-purple-soft text-purple-custom mt-1"><i class="fas fa-rocket small"></i></div>
                                <div><h6 class="fw-bold text-dark mb-1">SEO & digital growth</h6><p class="small text-muted mb-0">Visibility strategies designed for global scale.</p></div>
                            </li>
                            <li class="mb-3 d-flex align-items-start gap-3">
                                <div class="icon-circle bg-info-soft text-info mt-1"><i class="fas fa-laptop-code small"></i></div>
                                <div><h6 class="fw-bold text-dark mb-1">Web & Dashboard Dev</h6><p class="small text-muted mb-0">High-performance custom software solutions.</p></div>
                            </li>
                            <li class="mb-3 d-flex align-items-start gap-3">
                                <div class="icon-circle bg-success-soft text-success mt-1"><i class="fas fa-network-wired small"></i></div>
                                <div><h6 class="fw-bold text-dark mb-1">Enterprise APIs & Consulting</h6><p class="small text-muted mb-0">SMS, Email, and Strategic AI planning.</p></div>
                            </li>
                        </ul>
                    </div>

                    <div class="p-4 rounded-4 bg-light border border-light">
                        <h5 class="fw-bold text-dark mb-3"><i class="fas fa-lightbulb text-warning me-2"></i> Not sure what you need?</h5>
                        <p class="text-muted small mb-0">That’s okay! Our team will help you figure out the best technological roadmap for your specific business goals. <strong>Smart decisions start with the right conversation.</strong></p>
                    </div>

                    <div class="mt-5">
                        <h5 class="fw-bold text-dark mb-4">Why Choose MindSmart AI?</h5>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="d-flex align-items-center gap-2 small text-muted"><i class="fas fa-check-circle text-primary"></i> AI-first approach</div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center gap-2 small text-muted"><i class="fas fa-check-circle text-primary"></i> Custom solutions</div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center gap-2 small text-muted"><i class="fas fa-check-circle text-primary"></i> Business-focused</div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center gap-2 small text-muted"><i class="fas fa-check-circle text-primary"></i> Secure & Scalable</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="contact-form-card p-5 rounded-5 shadow-xl border border-light bg-white position-relative overflow-hidden">
                        <div class="position-absolute top-0 end-0 p-4 opacity-10"><i class="fas fa-paper-plane display-1"></i></div>
                        <h3 class="fw-bold text-dark mb-2">Request Free Consultation</h3>
                        <p class="text-muted mb-4 small">Please fill out the form below and our team will get back to you within 24 hours.</p>
                        
                        <form action="#" class="row g-4 pt-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Full Name</label>
                                <input type="text" class="form-control custom-input" placeholder="Neural Node-01" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Email Address</label>
                                <input type="email" class="form-control custom-input" placeholder="connect@mindsmartai.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Phone Number (Optional)</label>
                                <input type="text" class="form-control custom-input" placeholder="+1 (555) 000-0000">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">Company Name</label>
                                <input type="text" class="form-control custom-input" placeholder="Enterprise Group">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark">Service Interested In</label>
                                <select class="form-select custom-input shadow-none">
                                    <option selected disabled>Choose a service stack...</option>
                                    <option>AI Automation & Chatbots</option>
                                    <option>SEO & Digital Growth</option>
                                    <option>Website & App Development</option>
                                    <option>Enterprise APIs</option>
                                    <option>AI Consulting</option>
                                    <option>Other / Custom Project</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark">Your Message</label>
                                <textarea class="form-control custom-input" rows="4" placeholder="Tell us about your business goals and challenges..."></textarea>
                            </div>
                            <div class="col-12 pt-3">
                                <button type="submit" class="btn btn-primary-glow w-100 py-3 rounded-pill fw-bold">
                                    <i class="fas fa-rocket me-2"></i> Request Free Consultation
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- What Happens Next? - Process Blocks -->
    <section class="py-6 bg-light">
        <div class="container text-center mb-5">
            <h2 class="display-6 fw-bold text-dark mb-3">⏱ What Happens Next?</h2>
            <p class="text-muted">Simple. Transparent. Intelligent.</p>
        </div>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="step-card p-4 text-center">
                        <div class="step-number mb-3">01</div>
                        <h6 class="fw-bold text-dark mb-2">We Review Request</h6>
                        <p class="extra-small text-muted mb-0">Our analysts technical team reviews your goals.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-card p-4 text-center">
                        <div class="step-number mb-3">02</div>
                        <h6 class="fw-bold text-dark mb-2">Team Connects</h6>
                        <p class="extra-small text-muted mb-0">We reach out for a deeper discovery session.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-card p-4 text-center">
                        <div class="step-number mb-3">03</div>
                        <h6 class="fw-bold text-dark mb-2">Analyze Needs</h6>
                        <p class="extra-small text-muted mb-0">We map the tech stack required for your scale.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-card p-4 text-center">
                        <div class="step-number mb-3">04</div>
                        <h6 class="fw-bold text-dark mb-2">Action Plan</h6>
                        <p class="extra-small text-muted mb-0">You receive a clear, AI-driven action plan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Direct Contact Stacks -->
    <section class="py-6 bg-white border-top">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h2 class="display-6 fw-bold text-dark mb-4">📩 Prefer Email or Direct Contact?</h2>
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3 p-3 rounded-4 border border-light bg-light">
                            <div class="icon-circle bg-primary text-white"><i class="fas fa-envelope"></i></div>
                            <div>
                                <small class="text-muted d-block">Support & Assistance</small>
                                <a href="mailto:support@mindsmartai.com" class="fw-bold text-dark text-decoration-none">support@mindsmartai.com</a>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3 p-3 rounded-4 border border-light bg-light">
                            <div class="icon-circle bg-purple text-dark"><i class="fas fa-briefcase"></i></div>
                            <div>
                                <small class="text-muted text-dark d-block">Business Inquiries</small>
                                <a href="mailto:business@mindsmartai.com" class="fw-bold text-dark text-decoration-none">business@mindsmartai.com</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center text-lg-end">
                    <div class="p-5 rounded-5 bg-dark text-white position-relative overflow-hidden">
                        <h3 class="fw-bold mb-3">Ready to Get Started?</h3>
                        <p class="text-muted-light mb-4">Your next phase of growth starts with one smart step.</p>
                        <a href="<?php echo home_url('/services'); ?>" class="btn btn-outline-light px-5 py-3 rounded-pill fw-bold">Explore Our Services <i class="fas fa-arrow-right ms-2"></i></a>
                        <!-- Tech background detail -->
                        <div class="position-absolute bottom-0 start-0 w-100 opacity-5" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px; height: 100px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<style>
.contact-page-wrapper .text-muted-light { color: rgba(255, 255, 255, 0.6); }
.contact-page-wrapper .ls-n2 { letter-spacing: -2.5px; }
.contact-page-wrapper .extra-small { font-size: 0.75rem; }
.py-6 { padding-top: 5rem; padding-bottom: 5rem; }

/* Icon Circles */
.icon-circle {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
}

/* Custom Input Styling */
.custom-input {
    border: 1px solid rgba(0,0,0,0.08) !important;
    padding: 12px 20px;
    border-radius: 12px;
    background: #f8fafc;
    transition: all 0.3s ease;
}
.custom-input:focus {
    background: #fff;
    border-color: var(--primary-purple) !important;
    box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1) !important;
}

/* Step Cards */
.step-card {
    border-radius: 20px;
    background: white;
    border: 1px solid rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}
.step-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}
.step-number {
    font-size: 0.75rem;
    font-weight: 900;
    color: var(--primary-purple);
    background: rgba(124, 58, 237, 0.1);
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    margin-left: auto;
    margin-right: auto;
}

/* Shadow XL */
.shadow-xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
}

.pulse-dot-small {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10b981;
    display: inline-block;
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}

.tech-tag {
    display: inline-block;
    font-family: var(--font-mono);
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 2px;
    padding: 6px 12px;
    background: rgba(124, 58, 237, 0.05);
    color: var(--primary-purple);
    border-radius: 4px;
    border-left: 3px solid var(--primary-purple);
}

/* Soft Color Utility */
.bg-primary-soft { background: rgba(59, 130, 246, 0.1); }
.bg-purple-soft { background: rgba(124, 58, 237, 0.1); }
.bg-info-soft { background: rgba(6, 182, 212, 0.1); }
.bg-success-soft { background: rgba(16, 185, 129, 0.1); }
</style>

<?php get_footer(); ?>
