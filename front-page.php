<?php get_header(); ?>

<!-- Hero Section -->
<section class="hero-section position-relative d-flex align-items-center overflow-hidden" style="min-height: 100vh; padding-top: 100px;">
    <!-- Background Slider -->
    <div class="hero-bg-slider position-absolute top-0 start-0 w-100 h-100" style="z-index: -2;">
        <div class="hero-slide slide-1" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/hero-bg-1.png');"></div>
        <div class="hero-slide slide-2" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/hero-bg-2.png');"></div>
        <div class="hero-slide slide-3" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/hero-bg-3.png');"></div>
        <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100" style="background: rgba(2, 6, 23, 0.85);"></div>
    </div>

    <!-- Background Particles Canvas -->
    <canvas id="particles-canvas" class="position-absolute top-0 start-0 w-100 h-100" style="z-index: -1;"></canvas>
    
    <!-- Background Gradient Blob -->
    <div class="position-absolute top-50 start-50 translate-middle" style="width: 800px; height: 800px; background: radial-gradient(circle, rgba(124, 58, 237, 0.2) 0%, rgba(0,0,0,0) 70%); filter: blur(80px); z-index: -1;"></div>

    <!-- Floating AI Bots -->
    <div class="ai-bot bot-1 floating-slow"><i class="fas fa-robot"></i></div>
    <div class="ai-bot bot-2 floating-fast"><i class="fas fa-code"></i></div>
    <div class="ai-bot bot-3 floating-medium"><i class="fas fa-brain"></i></div>
    <div class="ai-bot bot-4 floating-slow"><i class="fas fa-database"></i></div>

    <div class="container position-relative" style="z-index: 1;">
        <div class="row align-items-center">
            <!-- Hero Content -->
            <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0">
                <span class="badge rounded-pill border mb-3 px-3 py-2 glass-badge" style="border-color: var(--primary-green) !important; color: var(--primary-green) !important;">
                    <i class="fas fa-bolt me-2"></i> Next-Gen AI Agency
                </span>
                
                <h1 class="display-3 fw-bold text-white mb-4" style="line-height: 1.2;">
                    We Build <span class="text-gradient">Intelligent</span><br>
                    <span id="hero-typewriter" class="text-white"></span><span class="cursor-blink text-primary">|</span>
                </h1>
                
                <p class="lead text-white mb-5" style="max-width: 600px;">
                    From advanced AI chatbots to scalable web platforms. We engineer the future of your business.
                </p>
                
                <div class="d-flex justify-content-center justify-content-lg-start gap-3">
                    <button type="button" class="btn btn-primary-glow btn-lg pulse-animation" data-bs-toggle="modal" data-bs-target="#leadFormModal">
                        <i class="fas fa-paper-plane me-2"></i> Start Project
                    </button>
                    <a href="#services" class="btn btn-outline-glow btn-lg">View Services</a>
                </div>
            </div>

            <!-- Coding Terminal -->
            <div class="col-lg-6 position-relative">
                <!-- Floating Performance Badge -->
                <div class="position-absolute d-none d-lg-flex align-items-center text-white px-3 py-2 rounded-pill shadow-lg floating-fast cursor-pointer" 
                     style="top: -20px; right: -20px; z-index: 10; background: linear-gradient(90deg, var(--primary-green) 0%, #3f8a04 100%); border: 1px solid #75e810;"
                     data-bs-toggle="modal" data-bs-target="#leadFormModal">
                    <span class="fw-bold me-2 small">GET FREE AI AUDIT</span>
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; color: var(--primary-green);">
                        <i class="fas fa-rocket fa-xs"></i>
                    </div>
                </div>

                <div class="terminal-window glass-card fade-in-up">
                    <div class="terminal-header d-flex align-items-center p-3 border-bottom border-secondary" style="background: rgba(0,0,0,0.3);">
                        <div class="d-flex gap-2 me-3">
                            <div class="rounded-circle bg-danger" style="width: 12px; height: 12px;"></div>
                            <div class="rounded-circle bg-warning" style="width: 12px; height: 12px;"></div>
                            <div class="rounded-circle" style="width: 12px; height: 12px; background-color: var(--primary-green);"></div>
                        </div>
                        <div class="text-muted font-monospace small">root@mindsmart-ai:~/growth-engine</div>
                    </div>
                    <div class="terminal-body p-4 font-monospace small text-success" style="height: 350px; overflow: hidden; background: rgba(0, 0, 0, 0.6);">
                        <div id="typewriter-text"></div>
                        <span class="cursor-blink">|</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Premium Lead Generation Modal -->
<div class="modal fade" id="leadFormModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 overflow-hidden" style="background: var(--bg-dark); border: 1px solid var(--glass-border); box-shadow: 0 0 50px rgba(124, 58, 237, 0.3);">
            <div class="row g-0">
                <!-- Left Side: Visuals -->
                <div class="col-md-5 d-none d-md-flex flex-column justify-content-between p-4 text-white" style="background: var(--gradient-main);">
                    <div>
                        <h4 class="fw-bold mb-4">Why MindSmart AI?</h4>
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle me-2"></i> 500% ROI Guarantee</li>
                            <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle me-2"></i> Automated Workflows</li>
                            <li class="mb-3 d-flex align-items-center"><i class="fas fa-check-circle me-2"></i> 24/7 AI Support</li>
                        </ul>
                    </div>
                    <div class="text-center opacity-75">
                        <i class="fas fa-rocket fa-4x mb-3 floating-medium"></i>
                        <p class="small mb-0">"Scalable solutions for modern businesses."</p>
                    </div>
                </div>
                
                <!-- Right Side: Form -->
                <div class="col-md-7 p-4 p-lg-5 text-white position-relative">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                    
                    <h3 class="fw-bold mb-2">Launch Your Project</h3>
                    <p class="text-muted mb-4 small">Fill details below and get a free roadmap.</p>
                    
                    <form>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control bg-transparent text-white border-bottom border-0 rounded-0 ps-0" id="floatingName" placeholder="John Doe" style="border-bottom: 1px solid rgba(255,255,255,0.2) !important; box-shadow: none;">
                            <label for="floatingName" class="text-muted ps-0">Full Name</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control bg-transparent text-white border-bottom border-0 rounded-0 ps-0" id="floatingEmail" placeholder="name@example.com" style="border-bottom: 1px solid rgba(255,255,255,0.2) !important; box-shadow: none;">
                            <label for="floatingEmail" class="text-muted ps-0">Email Address</label>
                        </div>
                        <div class="form-floating mb-4">
                            <select class="form-select bg-transparent text-white border-bottom border-0 rounded-0 ps-0" id="floatingSelect" style="border-bottom: 1px solid rgba(255,255,255,0.2) !important; box-shadow: none;">
                                <option value="" class="text-dark bg-dark">Select Service</option>
                                <option value="ai" class="text-dark bg-dark">AI Automation</option>
                                <option value="web" class="text-dark bg-dark">Web Development</option>
                                <option value="seo" class="text-dark bg-dark">SEO & Marketing</option>
                            </select>
                            <label for="floatingSelect" class="text-muted ps-0">Interested In</label>
                        </div>
                        <button type="submit" class="btn btn-primary-glow w-100">
                            Get Free Consultation <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Trust Signal Strip -->
<section class="py-5 position-relative z-1 border-bottom stats-strip">
    <div class="container">
        <div class="row g-4 justify-content-center">
            
            <!-- Item 1: Core Services -->
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center gap-3 stats-card transition-all">
                    <div class="icon-box-premium bg-primary-soft text-primary-custom">
                        <i class="fas fa-rocket fs-5"></i>
                    </div>
                    <div class="text-start">
                        <div class="d-flex align-items-center mb-1">
                            <span class="live-indicator"></span>
                            <span class="text-muted font-mono" style="font-size: 9px; letter-spacing: 1px;">MODULE_01</span>
                        </div>
                        <h3 class="fw-bold text-dark mb-0 h4 font-mono">10+</h3>
                        <div class="text-muted small text-uppercase ls-2 fw-bold" style="font-size: 9px;">Core Services</div>
                    </div>
                </div>
            </div>
            
            <!-- Item 2: AI Integrated -->
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center gap-3 stats-card transition-all">
                    <div class="icon-box-premium bg-purple-soft text-purple-custom">
                        <i class="fas fa-brain fs-5"></i>
                    </div>
                    <div class="text-start">
                        <div class="d-flex align-items-center mb-1">
                            <span class="live-indicator"></span>
                            <span class="text-muted font-mono" style="font-size: 9px; letter-spacing: 1px;">SYNC_STATE</span>
                        </div>
                        <h3 class="fw-bold text-dark mb-0 h4 font-mono">100%</h3>
                        <div class="text-muted small text-uppercase ls-2 fw-bold" style="font-size: 9px;">AI Integrated</div>
                    </div>
                </div>
            </div>

            <!-- Item 3: Global Base -->
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center gap-3 stats-card transition-all">
                    <div class="icon-box-premium bg-info-soft text-info">
                        <i class="fas fa-globe fs-5"></i>
                    </div>
                    <div class="text-start">
                        <div class="d-flex align-items-center mb-1">
                            <span class="live-indicator"></span>
                            <span class="text-muted font-mono" style="font-size: 9px; letter-spacing: 1px;">NODE_ACTIVE</span>
                        </div>
                        <h3 class="fw-bold text-dark mb-0 h4 font-mono">Global</h3>
                        <div class="text-muted small text-uppercase ls-2 fw-bold" style="font-size: 9px;">Client Base</div>
                    </div>
                </div>
            </div>

            <!-- Item 4: Secure Systems -->
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center gap-3 stats-card transition-all">
                    <div class="icon-box-premium bg-success-soft" style="color: var(--primary-green);">
                        <i class="fas fa-shield-alt fs-5"></i>
                    </div>
                    <div class="text-start">
                        <div class="d-flex align-items-center mb-1">
                            <span class="live-indicator"></span>
                            <span class="text-muted font-mono" style="font-size: 9px; letter-spacing: 1px;">SECURE_PASS</span>
                        </div>
                        <h3 class="fw-bold text-dark mb-0 h4 font-mono">Secure</h3>
                        <div class="text-muted small text-uppercase ls-2 fw-bold" style="font-size: 9px;">Enterprise Grade</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Core Services -->
<section id="services" class="py-5 position-relative overflow-hidden neural-section-dark">
    <!-- Neural Intelligence Background -->
    <div class="neural-container">
        <!-- Neural Core Centerpiece -->
        <div class="neural-core">
            <div class="brain-pulse"></div>
            <div class="brain-pulse-inner"></div>
            <div class="synapse-orbiter" style="animation-delay: 0s;"></div>
            <div class="synapse-orbiter" style="animation-delay: -3s;"></div>
            <div class="synapse-orbiter" style="animation-delay: -6s;"></div>
        </div>

        <!-- Floating Nodes -->
        <div class="neural-node" style="top: 15%; left: 10%; animation-delay: 0s;"></div>
        <div class="neural-node" style="top: 45%; left: 5%; animation-delay: -1s;"></div>
        <div class="neural-node" style="top: 85%; left: 15%; animation-delay: -2s;"></div>
        <div class="neural-node" style="top: 25%; right: 10%; animation-delay: -0.5s;"></div>
        <div class="neural-node" style="top: 65%; right: 8%; animation-delay: -1.5s;"></div>
        
        <!-- Moving Signals -->
        <div class="neural-line" style="top: 20%; left: 0; animation-duration: 8s; opacity: 0.1;"></div>
        <div class="neural-line v" style="top: 0; left: 30%; animation-duration: 12s; opacity: 0.05;"></div>
        <div class="neural-line" style="top: 70%; right: 0; animation-duration: 10s; animation-direction: reverse; opacity: 0.1;"></div>
        <div class="neural-line v" style="bottom: 0; right: 25%; animation-duration: 15s; opacity: 0.05;"></div>
        
        <!-- Circuit Paths (Glassy) -->
        <div class="circuit-path d-none d-xl-block" style="top: 10%; left: 5%; width: 250px; height: 150px; transform: rotate(15deg); border-color: rgba(124, 58, 237, 0.08);"></div>
        <div class="circuit-path d-none d-xl-block" style="bottom: 15%; right: 10%; width: 300px; height: 200px; transform: rotate(-10deg); border-color: rgba(59, 130, 246, 0.08);"></div>
    </div>

    <div class="container py-5 position-relative" style="z-index: 1;">
        <div class="row text-center mb-5">
            <div class="col-12 z-1">
                <span class="badge rounded-pill border border-primary text-primary mb-3 px-3 py-2 bg-transparent">
                    <i class="fas fa-layer-group me-2"></i> What We Do
                </span>
                <h2 class="display-5 fw-bold mb-3">Our <span class="text-gradient">Core Capabilities</span></h2>
                <p class="text-muted lead mx-auto" style="max-width: 700px;">
                    Comprehensive digital and AI solutions integrated into a unified neural network.
                </p>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- Service 1: Digital Growth -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card h-100 p-3 service-card-neural glow-blue">
                    <div class="scanning-line"></div>
                    <div class="mb-3 position-relative z-1">
                        <div class="service-icon-box text-primary-custom">
                            <i class="fas fa-chart-line fs-4"></i>
                        </div>
                    </div>
                    <h5 class="mb-2 position-relative z-1">Digital Growth</h5>
                    <ul class="list-unstyled mt-2 position-relative z-1 text-muted x-small">
                        <li class="mb-1"><i class="fas fa-check me-1 text-primary-custom"></i>SEO & PPC</li>
                        <li class="mb-1"><i class="fas fa-check me-1 text-primary-custom"></i>Content Strategy</li>
                    </ul>
                </div>
            </div>
            
            <!-- Service 2: Development -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card h-100 p-3 service-card-neural glow-purple">
                    <div class="scanning-line"></div>
                    <div class="mb-3 position-relative z-1">
                        <div class="service-icon-box text-purple-custom">
                            <i class="fas fa-code fs-4"></i>
                        </div>
                    </div>
                    <h5 class="mb-2 position-relative z-1">Development</h5>
                    <ul class="list-unstyled mt-2 position-relative z-1 text-muted x-small">
                        <li class="mb-1"><i class="fas fa-check me-1 text-purple-custom"></i>Web & App Dev</li>
                        <li class="mb-1"><i class="fas fa-check me-1 text-purple-custom"></i>Wordpress / CMS</li>
                    </ul>
                </div>
            </div>
            
            <!-- Service 3: AI & Automation -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card h-100 p-3 service-card-neural glow-cyan">
                    <div class="scanning-line"></div>
                    <div class="mb-3 position-relative z-1">
                        <div class="service-icon-box text-info">
                            <i class="fas fa-robot fs-4"></i>
                        </div>
                    </div>
                    <h5 class="mb-2 position-relative z-1">AI & Automation</h5>
                    <ul class="list-unstyled mt-2 position-relative z-1 text-muted x-small">
                        <li class="mb-1"><i class="fas fa-check me-1 text-info"></i>Chatbots & Agents</li>
                        <li class="mb-1"><i class="fas fa-check me-1 text-info"></i>Workflow Logic</li>
                    </ul>
                </div>
            </div>

            <!-- Service 4: Data Analytics -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card h-100 p-3 service-card-neural glow-orange">
                    <div class="scanning-line"></div>
                    <div class="mb-3 position-relative z-1">
                        <div class="service-icon-box text-warning">
                            <i class="fas fa-chart-pie fs-4"></i>
                        </div>
                    </div>
                    <h5 class="mb-2 position-relative z-1">Data Analytics</h5>
                    <ul class="list-unstyled mt-2 position-relative z-1 text-muted x-small">
                        <li class="mb-1"><i class="fas fa-check me-1 text-warning"></i>Business Intel</li>
                        <li class="mb-1"><i class="fas fa-check me-1 text-warning"></i>Visualizations</li>
                    </ul>
                </div>
            </div>

            <!-- Service 5: Cloud Solutions -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card h-100 p-3 service-card-neural glow-blue">
                    <div class="scanning-line"></div>
                    <div class="mb-3 position-relative z-1">
                        <div class="service-icon-box text-primary">
                            <i class="fas fa-cloud fs-4"></i>
                        </div>
                    </div>
                    <h5 class="mb-2 position-relative z-1">Cloud & DevOps</h5>
                    <ul class="list-unstyled mt-2 position-relative z-1 text-muted x-small">
                        <li class="mb-1"><i class="fas fa-check me-1 text-primary"></i>AWS / Azure</li>
                        <li class="mb-1"><i class="fas fa-check me-1 text-primary"></i>Serverless</li>
                    </ul>
                </div>
            </div>

            <!-- Service 6: Strategy -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card h-100 p-3 service-card-neural glow-green">
                    <div class="scanning-line"></div>
                    <div class="mb-3 position-relative z-1">
                        <div class="service-icon-box text-success">
                            <i class="fas fa-brain fs-4"></i>
                        </div>
                    </div>
                    <h5 class="mb-2 position-relative z-1">Strategy</h5>
                    <ul class="list-unstyled mt-2 position-relative z-1 text-muted x-small">
                        <li class="mb-1"><i class="fas fa-check me-1 text-success"></i>AI Consulting</li>
                        <li class="mb-1"><i class="fas fa-check me-1 text-success"></i>Digital Transform</li>
                    </ul>
                </div>
            </div>

            <!-- Service 7: Enterprise APIs -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card h-100 p-3 service-card-neural glow-red">
                    <div class="scanning-line"></div>
                    <div class="mb-3 position-relative z-1">
                        <div class="service-icon-box text-danger">
                            <i class="fas fa-network-wired fs-4"></i>
                        </div>
                    </div>
                    <h5 class="mb-2 position-relative z-1">Enterprise APIs</h5>
                    <ul class="list-unstyled mt-2 position-relative z-1 text-muted x-small">
                        <li class="mb-1"><i class="fas fa-check me-1 text-danger"></i>SMS & Email API</li>
                        <li class="mb-1"><i class="fas fa-check me-1 text-danger"></i>WhatsApp & Maps</li>
                    </ul>
                </div>
            </div>

            <!-- Service 8: E-Commerce -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card h-100 p-3 service-card-neural glow-orange">
                    <div class="scanning-line"></div>
                    <div class="mb-3 position-relative z-1">
                        <div class="service-icon-box text-warning">
                            <i class="fas fa-shopping-cart fs-4"></i>
                        </div>
                    </div>
                    <h5 class="mb-2 position-relative z-1">E-Commerce</h5>
                    <ul class="list-unstyled mt-2 position-relative z-1 text-muted x-small">
                        <li class="mb-1"><i class="fas fa-check me-1 text-warning"></i>Shopify & Woo</li>
                        <li class="mb-1"><i class="fas fa-check me-1 text-warning"></i>Marketplaces</li>
                    </ul>
                </div>
            </div>

            <!-- Service 9: SaaS & Platforms -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card h-100 p-3 service-card-neural glow-cyan">
                    <div class="scanning-line"></div>
                    <div class="mb-3 position-relative z-1">
                        <div class="service-icon-box text-info">
                            <i class="fas fa-layer-group fs-4"></i>
                        </div>
                    </div>
                    <h5 class="mb-2 position-relative z-1">SaaS & Platforms</h5>
                    <ul class="list-unstyled mt-2 position-relative z-1 text-muted x-small">
                        <li class="mb-1"><i class="fas fa-check me-1 text-info"></i>Product Dev</li>
                        <li class="mb-1"><i class="fas fa-check me-1 text-info"></i>Billing Systems</li>
                    </ul>
                </div>
            </div>

            <!-- Service 10: Security -->
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card h-100 p-3 service-card-neural glow-purple">
                    <div class="scanning-line"></div>
                    <div class="mb-3 position-relative z-1">
                        <div class="service-icon-box text-purple-custom">
                            <i class="fas fa-shield-virus fs-4"></i>
                        </div>
                    </div>
                    <h5 class="mb-2 position-relative z-1">Security</h5>
                    <ul class="list-unstyled mt-2 position-relative z-1 text-muted x-small">
                        <li class="mb-1"><i class="fas fa-check me-1 text-purple-custom"></i>Pentesting</li>
                        <li class="mb-1"><i class="fas fa-check me-1 text-purple-custom"></i>Data Compliance</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- AI Process Flow -->
<section id="process" class="py-5 position-relative overflow-hidden process-strip">
    <!-- Animated Data Flow Line (Desktop) -->
    <div class="d-none d-lg-block data-flow-line"></div>
    <div class="d-none d-lg-block process-dot start"></div>
    <div class="d-none d-lg-block process-dot mid"></div>
    <div class="d-none d-lg-block process-dot end"></div>

    <div class="container py-5 position-relative z-1">
        <div class="text-center mb-5">
            <span class="badge rounded-pill border border-purple text-purple-custom mb-3 px-4 py-2 bg-white shadow-sm" style="color: var(--primary-purple);">
                <i class="fas fa-microchip me-2"></i> Operational Intelligence
            </span>
            <h2 class="display-5 fw-bold text-dark mb-3">The <span class="text-gradient">Intelligence Loop</span></h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Our proven methodology to transform raw data into scalable business value.
            </p>
        </div>
        
        <div class="row g-5 justify-content-center">
            <!-- Step 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="process-card p-4 h-100 position-relative">
                    <div class="process-number">01</div>
                    <div class="mb-4 d-inline-block p-3 rounded-circle bg-primary-soft text-primary-custom mb-3 shadow-sm">
                        <i class="fas fa-search-dollar fa-2x"></i>
                    </div>
                    <h4 class="text-dark fw-bold h5">Analyze & Audit</h4>
                    <p class="text-muted small mb-0 lh-lg">We deep-dive into your data, identify bottlenecks, and spot high-impact automation opportunities.</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="process-card p-4 h-100 position-relative">
                    <div class="process-number">02</div>
                    <div class="mb-4 d-inline-block p-3 rounded-circle bg-purple-soft text-purple-custom mb-3 shadow-sm">
                        <i class="fas fa-chess-board fa-2x"></i>
                    </div>
                    <h4 class="text-dark fw-bold h5">Strategic AI Build</h4>
                    <p class="text-muted small mb-0 lh-lg">Developing custom AI agents and workflows tailored to your specific business ecosystem.</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="process-card p-4 h-100 position-relative">
                    <div class="process-number">03</div>
                    <div class="mb-4 d-inline-block p-3 rounded-circle bg-success-soft text-success mb-3 shadow-sm">
                        <i class="fas fa-rocket fa-2x" style="color: var(--primary-green);"></i>
                    </div>
                    <h4 class="text-dark fw-bold h5">Scale & Optimize</h4>
                    <p class="text-muted small mb-0 lh-lg">Deploying solutions that learn and adapt, ensuring continuous growth and ROI improvements.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 1. Real Business Results -->
<section class="py-5 results-section">
    <div class="container py-5">
        <div class="text-center mb-5">
            <span class="badge rounded-pill border border-success text-success mb-3 px-4 py-2 bg-white shadow-sm" style="color: var(--primary-green) !important; border-color: var(--primary-green) !important;">
                <i class="fas fa-chart-line me-2"></i> Measurable Impact
            </span>
            <h2 class="display-5 fw-bold text-dark mb-3">Real Business <span class="text-gradient">Results</span></h2>
            <p class="text-muted lead mx-auto" style="max-width: 600px;">
                Tangible value and measurable growth driven by our advanced AI solutions.
            </p>
        </div>
        
        <div class="row g-4">
            <!-- Result 1 -->
            <div class="col-md-3 col-6">
                <div class="result-card-premium">
                    <div class="status-tag">
                        <span class="pulse-dot-small"></span> Live Data
                    </div>
                    <i class="fas fa-chart-line card-icon-bg text-primary-custom"></i>
                    <div class="result-stat display-4 mb-2">300%</div>
                    <h5 class="fw-bold text-dark h6 mb-2">Lead Growth</h5>
                    <p class="text-muted extra-small mb-0">Qualified leads increase via smart automation.</p>
                </div>
            </div>
            <!-- Result 2 -->
            <div class="col-md-3 col-6">
                <div class="result-card-premium">
                    <div class="status-tag">
                        <span class="pulse-dot-small"></span> Active Sync
                    </div>
                    <i class="fas fa-cogs card-icon-bg text-purple-custom"></i>
                    <div class="result-stat display-4 mb-2">60%</div>
                    <h5 class="fw-bold text-dark h6 mb-2">Automation</h5>
                    <p class="text-muted extra-small mb-0">Manual tasks successfully automated.</p>
                </div>
            </div>
            <!-- Result 3 -->
            <div class="col-md-3 col-6">
                <div class="result-card-premium">
                    <div class="status-tag">
                        <span class="pulse-dot-small"></span> Optimized
                    </div>
                    <i class="fas fa-hand-holding-usd card-icon-bg text-success"></i>
                    <div class="result-stat display-4 mb-2">-40%</div>
                    <h5 class="fw-bold text-dark h6 mb-2">Cost Saved</h5>
                    <p class="text-muted extra-small mb-0">Lower acquisition and operational costs.</p>
                </div>
            </div>
            <!-- Result 4 -->
            <div class="col-md-3 col-6">
                <div class="result-card-premium">
                    <div class="status-tag">
                        <span class="pulse-dot-small"></span> Verified
                    </div>
                    <i class="fas fa-rocket card-icon-bg text-info"></i>
                    <div class="result-stat display-4 mb-2">2.5x</div>
                    <h5 class="fw-bold text-dark h6 mb-2">Conversion</h5>
                    <p class="text-muted extra-small mb-0">Boost in sales funnel throughput.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Why MindSmart AI (Differentiation) -->
<section class="py-5 bg-light position-relative overflow-hidden" style="background: #f8fafc;">
    <!-- Background Decoration -->
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-04 pointer-events-none" style="background-image: radial-gradient(var(--primary-purple) 1px, transparent 1px); background-size: 40px 40px;"></div>

    <div class="container py-5 position-relative z-1">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 col-md-10 mx-auto">
                <span class="badge rounded-pill border border-info text-info mb-3 px-4 py-2 bg-white shadow-sm">
                    <i class="fas fa-crown me-2"></i> Strategic Advantage
                </span>
                <h2 class="display-5 fw-bold text-dark mb-4 ls-n1">Not Just Another <br><span class="text-gradient">AI Agency</span></h2>
                <p class="text-muted lead mb-5">
                    We don't just use AI tools; we build intelligent systems. Our approach is custom, data-driven, and focused entirely on your ROI.
                </p>
                <div class="d-flex flex-column gap-4">
                    <!-- Point 1 -->
                    <div class="d-flex align-items-start gap-3">
                        <div class="feature-icon-wrapper bg-purple-soft text-purple-custom shadow-sm flex-shrink-0">
                            <i class="fas fa-brain fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">AI-First Engineering</h6>
                            <p class="small text-muted mb-0">Deep model integration and custom training for your specific business data.</p>
                        </div>
                    </div>
                    <!-- Point 2 -->
                    <div class="d-flex align-items-start gap-4">
                        <div class="feature-icon-wrapper bg-primary-soft text-primary-custom shadow-sm flex-shrink-0">
                            <i class="fas fa-code fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Custom Built Architecture</h6>
                            <p class="small text-muted mb-0">Tailored solutions that integrate perfectly with your current tech stack.</p>
                        </div>
                    </div>
                    <!-- Point 3 -->
                    <div class="d-flex align-items-start gap-4">
                        <div class="feature-icon-wrapper bg-success-soft text-success shadow-sm flex-shrink-0">
                            <i class="fas fa-chart-line fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">ROI-Focused Optimization</h6>
                            <p class="small text-muted mb-0">Continuous monitoring and scaling to ensure maximum business growth.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row g-4 justify-content-center">
                    <div class="col-sm-6 mt-lg-5">
                        <div class="feature-card-premium p-4 h-100">
                            <div class="status-tag mb-4">
                                <span class="pulse-dot-small"></span> ACTIVE
                            </div>
                            <div class="mb-4 mt-2">
                                <i class="fas fa-layer-group fa-3x text-primary-custom opacity-25"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-3">Scalable Growth</h5>
                            <p class="text-muted small mb-0">Infrastructure that evolves with your business, handling increased demand with zero friction.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="feature-card-premium p-4 h-100">
                            <div class="status-tag mb-4">
                                <span class="pulse-dot-small"></span> SECURE
                            </div>
                            <div class="mb-4 mt-2">
                                <i class="fas fa-user-shield fa-3x text-purple-custom opacity-25"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-3">Data Privacy</h5>
                            <p class="text-muted small mb-0">Grade-A encryption and privacy protocols ensuring your proprietary data stays protected.</p>
                        </div>
                    </div>
                    <div class="col-sm-6 mt-lg-n4">
                        <div class="feature-card-premium p-4 h-100">
                            <div class="status-tag mb-4">
                                <span class="pulse-dot-small"></span> SYNCED
                            </div>
                            <div class="mb-4 mt-2">
                                <i class="fas fa-network-wired fa-3x text-info opacity-25"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-3">Modular Integration</h5>
                            <p class="text-muted small mb-0">Seamless connectivity with your existing CRMs, ERPs, and specialized workflow tools.</p>
                        </div>
                    </div>
                    <div class="col-sm-6 mt-lg-n5">
                        <div class="feature-card-premium p-4 h-100">
                            <div class="status-tag mb-4">
                                <span class="pulse-dot-small"></span> EXPERT
                            </div>
                            <div class="mb-4 mt-2">
                                <i class="fas fa-microchip fa-3x text-success opacity-25"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-3">Neural Engineering</h5>
                            <p class="text-muted small mb-0">Built by world-class engineers specializing in generative AI and neural networks.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA Area -->
<?php get_template_part('template-parts/cta', 'neural-form'); ?>



<!-- 4. SEO Content Block -->
<section class="py-5 bg-white border-top border-light">
    <div class="container pb-5">
        <div class="row align-items-center g-5">
            <!-- Left Side: Text (Expanded to col-lg-7) -->
            <div class="col-lg-7">
                <h3 class="h2 fw-bold text-dark mb-4">AI-Powered Digital Solutions for Modern Businesses</h3>
                <div class="text-muted small" style="line-height: 1.8;">
                    <p class="mb-3">
                        In today's rapidly evolving digital landscape, leaning on traditional methods is no longer enough. <strong>AI automation for business</strong> has moved from a luxury to a necessity, enabling companies to streamline operations, reduce overhead, and engage customers with unprecedented personalization. At MindSmart AI, we specialize in <strong>AI-driven digital transformation</strong>, helping you navigate this shift with confidence and clarity.
                    </p>
                    <p class="mb-0">
                        Whether you are looking to integrate intelligent chatbots, automate complex workflows, or leverage predictive analytics, our team builds <strong>smart systems for growth and efficiency</strong>. We don't just implement technology; we engineer solutions that integrate seamlessly with your existing infrastructure, ensuring that your business is not just keeping up with the future, but defining it.
                    </p>
                </div>
                <div class="mt-4">
                    <a href="#services" class="btn btn-link text-primary text-decoration-none p-0 fw-bold">Explore Our Capabilities <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>

            <!-- Right Side: Image (Constrained to col-lg-5) -->
            <div class="col-lg-5">
                <div class="position-relative mx-auto" style="max-width: 450px;">
                    <!-- Decorative back splash -->
                    <div class="position-absolute top-50 start-50 translate-middle w-100 h-100 bg-primary opacity-10 rounded-circle filter-blur-50" style="transform: scale(0.8);"></div>
                    
                    <div class="ratio ratio-4x3 rounded-4 overflow-hidden shadow-lg border border-light position-relative z-1 hover-scale-sm transition-all">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-bg-3.png" alt="AI Digital Solutions" class="img-fluid object-fit-cover w-100 h-100">
                    </div>
                    
                    <!-- Floating Badge -->
                    <div class="position-absolute bottom-0 start-0 m-3 p-2 px-3 bg-white rounded-3 shadow-lg border border-light z-2 feature-badge" style="transform: translateY(20%);">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-success-soft p-1 rounded-circle text-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark small" style="font-size: 0.85rem;">Business Ready</div>
                                <div class="text-muted" style="font-size: 0.7rem;">Enterprise Grade AI</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. FAQ Section -->
<section class="py-5 position-relative overflow-hidden" style="background: #f8fafc;">
    <!-- Abstract Decoration -->
    <div class="position-absolute top-0 end-0 p-5 mt-5 d-none d-md-block">
        <i class="fas fa-question text-muted opacity-10 fa-10x" style="transform: rotate(15deg); opacity: 0.03;"></i>
    </div>

    <div class="container py-5 position-relative z-1">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <span class="badge rounded-pill bg-white border border-primary text-primary px-3 py-2 shadow-sm mb-3">
                    <i class="fas fa-life-ring me-2"></i> Support & Answers
                </span>
                <h2 class="display-5 fw-bold text-dark mb-3">Questions? <span class="text-gradient">We've Got Answers</span></h2>
                <p class="text-muted lead">
                    Clear answers to your most pressing questions about our AI services.
                </p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion custom-accordion-premium" id="faqAccordion">
                    
                    <!-- Item 1 -->
                    <div class="accordion-item bg-white border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button collapsed fw-bold text-dark bg-transparent p-4 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                <span class="me-3 p-2 rounded-circle bg-primary-soft text-primary"><i class="fas fa-robot"></i></span>
                                How can AI actually help my business growing?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted p-4 pt-0 ps-5 ms-4 border-top-0">
    AI isn't just a buzzword—it's a productivity multiplier. We implement AI agents that automate repetitive tasks (like lead qualification and data entry), giving your team 40-60% more time to focus on strategy and closing deals.
                            </div>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="accordion-item bg-white border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed fw-bold text-dark bg-transparent p-4 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                <span class="me-3 p-2 rounded-circle bg-purple-soft text-purple-custom"><i class="fas fa-laptop-code"></i></span>
                                Do I need technical knowledge?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted p-4 pt-0 ps-5 ms-4 border-top-0">
                                Not at all. We build "human-centric" systems. Whether it's a custom chatbot or an internal dashboard, we design user-friendly interfaces that integrate seamlessly with tools you already use, like Slack, Email, or CRM systems.
                            </div>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="accordion-item bg-white border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                        <h2 class="accordion-header" id="headingThree">
                             <button class="accordion-button collapsed fw-bold text-dark bg-transparent p-4 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                <span class="me-3 p-2 rounded-circle bg-success-soft text-success"><i class="fas fa-chart-line"></i></span>
                                How long does it take to see results?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted p-4 pt-0 ps-5 ms-4 border-top-0">
                                Most clients see initial efficiency gains within 2-3 weeks of deployment. For lead generation and SEO automation projects, significant ROI typically becomes visible within the first 60-90 days as the systems optimize and scale.
                            </div>
                        </div>
                    </div>

                     <!-- Item 4 -->
                    <div class="accordion-item bg-white border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed fw-bold text-dark bg-transparent p-4 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                <span class="me-3 p-2 rounded-circle bg-warning-soft text-warning"><i class="fas fa-shield-alt"></i></span>
                                Is my data secure?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted p-4 pt-0 ps-5 ms-4 border-top-0">
                                Security is our priority. We use enterprise-grade encryption and strictly adhere to data privacy regulations (GDPR/CCPA). Your proprietary data is used solely to train <em>your</em> specific models and is never shared externally.
                            </div>
                        </div>
                    </div>

                </div>

                 <div class="text-center mt-5">
                    <p class="text-muted mb-3">Still have questions?</p>
                    <a href="#" class="btn btn-outline-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#leadFormModal">Contact Support</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
