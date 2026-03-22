<?php
/**
 * Template Name: About Page
 * Description: Ultra-Premium About page template for MindSmart AI with advanced aesthetics and dynamic layouts.
 */

get_header(); ?>

<main class="about-page-wrapper overflow-hidden neural-section-dark position-relative">

    <!-- Neural Intelligence Background System -->
    <div class="neural-container">
        <div class="neural-core" style="top: 20%; opacity: 0.4;">
            <div class="brain-pulse"></div>
            <div class="synapse-orbiter" style="animation-delay: -2s;"></div>
        </div>
        <div class="neural-line" style="top: 20%; left: 0; animation-duration: 8s; opacity: 0.1;"></div>
        <div class="neural-line v" style="top: 0; left: 30%; animation-duration: 12s; opacity: 0.05;"></div>
    </div>

    <!-- Premium Hero Section -->
    <section class="about-hero position-relative d-flex align-items-center py-6 overflow-hidden" style="min-height: 85vh;">
        <div class="container position-relative z-2">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="badge-wrapper mb-4 animate__animated animate__fadeInDown">
                        <span class="badge rounded-pill border px-4 py-2 glass-badge-premium text-primary-custom" style="background: rgba(124, 58, 237, 0.1); border-color: rgba(124, 58, 237, 0.3) !important; letter-spacing: 2px;">
                            <i class="fas fa-microchip me-2"></i> PIONEERING AI SOLUTIONS
                        </span>
                    </div>
                    
                    <h1 class="display-3 fw-bold text-white mb-4 animate__animated animate__fadeInUp ls-n2">
                        Engineering the <span class="text-gradient">Autonomy of Tomorrow</span>
                    </h1>
                    
                    <p class="lead text-muted mx-auto mb-5 animate__animated animate__fadeInUp animate__delay-1s" style="font-size: 1.25rem; line-height: 1.6;">
                        MindSmart AI is a next-generation technology refinery. We build <span class="text-white fw-semibold">intelligent digital ecosystems</span> that transform raw data and complex business challenges into scalable growth engines.
                    </p>
                    
                    <div class="hero-stats d-flex gap-5 mt-5 animate__animated animate__fadeInUp animate__delay-2s">
                        <div>
                            <h4 class="fw-bold text-white mb-0 display-6">100%</h4>
                            <p class="small text-muted text-uppercase mb-0 ls-1">AI Integrated</p>
                        </div>
                        <div class="vr bg-secondary opacity-25"></div>
                        <div>
                            <h4 class="fw-bold text-white mb-0 display-6">5.2x</h4>
                            <p class="small text-muted text-uppercase mb-0 ls-1">Avg. Client ROI</p>
                        </div>
                        <div class="vr bg-secondary opacity-25"></div>
                        <div>
                            <h4 class="fw-bold text-white mb-0 display-6">24/7</h4>
                            <p class="small text-muted text-uppercase mb-0 ls-1">Smart Support</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative animate__animated animate__fadeInRight">
                        <div class="image-frame-neural p-2 rounded-5 overflow-hidden position-relative">
                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-primary opacity-25" style="filter: blur(40px);"></div>
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-hero.png" alt="Neural Network Visual" class="img-fluid rounded-5 shadow-2xl position-relative z-1 border border-white border-opacity-10 w-100" style="object-fit: cover; min-height: 500px;">
                            
                            <!-- Floating Card Overlay -->
                            <div class="glass-card position-absolute bottom-0 start-0 m-4 p-3 rounded-4 z-2 d-none d-md-block" style="max-width: 250px;">
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <div class="bg-primary rounded-circle p-2"><i class="fas fa-brain text-white"></i></div>
                                    <div>
                                        <div class="small fw-bold text-white">Neural Core</div>
                                        <div class="extra-small text-muted">Status: Active</div>
                                    </div>
                                </div>
                                <div class="progress" style="height: 4px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: 92%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Split Section: Who We Are & Team -->
    <section class="py-6 position-relative overflow-hidden z-1">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 order-lg-2">
                    <div class="section-title-wrapper mb-5 ps-lg-5">
                        <span class="tech-tag tag-purple mb-3">Real Intelligence</span>
                        <h2 class="display-4 fw-bold text-white mt-2 mb-4">Beyond the <span class="text-gradient">Hype Curve</span></h2>
                        <p class="text-muted lead mb-4">
                            We don’t just deploy algorithms; we engineer results. MindSmart AI identifies the operational friction in your business and solves it with custom-built artificial intelligence.
                        </p>
                        
                        <div class="d-flex flex-column gap-3 mb-5">
                            <div class="service-card-neural p-4 d-flex align-items-start gap-3">
                                <div class="bg-primary-soft text-primary-custom rounded-circle p-3"><i class="fas fa-bullseye fs-4"></i></div>
                                <div>
                                    <h5 class="fw-bold text-white mb-1">Our Mission</h5>
                                    <p class="text-muted small mb-0">Turn raw data and ideas into scalable business growth engines.</p>
                                </div>
                            </div>
                            <div class="service-card-neural p-4 d-flex align-items-start gap-3">
                                <div class="bg-purple-soft text-purple-custom rounded-circle p-3"><i class="fas fa-globe-americas fs-4"></i></div>
                                <div>
                                    <h5 class="fw-bold text-white mb-1">Our Vision</h5>
                                    <p class="text-muted small mb-0">To be the global benchmark for practical, ROI-focused AI implementation.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 order-lg-1">
                    <div class="position-relative">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-team.png" alt="Future AI Team" class="img-fluid rounded-5 shadow-2xl border border-white border-opacity-10 w-100">
                        
                        <!-- Terminal Overlay (Retained & styled) -->
                        <div class="terminal-container-premium position-absolute bottom-0 end-0 m-4 shadow-2xl border border-white border-opacity-10 d-none d-lg-block" style="max-width: 400px; transform: translate(10%, 20%);">
                            <div class="terminal-header bg-dark p-2 d-flex align-items-center gap-2 border-bottom border-secondary border-opacity-25">
                                <span class="dot-btn bg-danger"></span>
                                <span class="dot-btn bg-warning"></span>
                                <span class="dot-btn bg-success"></span>
                                <span class="ms-auto font-monospace extra-small text-muted">cli-agent-v2</span>
                            </div>
                            <div class="terminal-body p-3 font-monospace bg-black bg-opacity-90 backdrop-blur" style="color: #4ade80; font-size: 0.8rem;">
                                <p class="mb-1 opacity-75">> Initializing team protocols...</p>
                                <p class="mb-1 text-white">[OK] Engineers Online</p>
                                <p class="mb-1 opacity-75">> Optimizing workflow...</p>
                                <div class="progress mb-2 mt-2" style="height: 2px; background: #333;">
                                    <div class="progress-bar bg-success" style="width: 85%"></div>
                                </div>
                                <p class="mb-0 text-white">> Ready to deploy.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Capabilities Grid -->
    <section id="services" class="py-6 position-relative z-1">
        <div class="container">
            <div class="row align-items-end mb-5 g-4">
                <div class="col-lg-7">
                    <h2 class="display-5 fw-bold text-white mb-0">Our Technical <span class="text-gradient">Ecosystem</span></h2>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <p class="text-muted mb-0">A vertically integrated approach to digital dominance.</p>
                </div>
            </div>

            <div class="row g-4">
                <!-- Digital Growth -->
                <div class="col-lg-6">
                    <div class="service-card-neural glow-blue p-5 h-100">
                        <div class="position-absolute top-0 end-0 p-4 opacity-10">
                            <i class="fas fa-chart-line fa-8x text-white"></i>
                        </div>
                        <div class="position-relative z-1">
                            <div class="tech-tag mb-4">Marketing & SEO</div>
                            <h3 class="fw-bold text-white mb-4">Digital Growth Strategy</h3>
                            <ul class="list-unstyled d-flex flex-column gap-3 mb-5">
                                <li class="d-flex align-items-center gap-3"><i class="fas fa-check-circle text-primary"></i> <span class="text-white fw-semibold">Data-Driven SEO</span> (Local & Global)</li>
                                <li class="d-flex align-items-center gap-3"><i class="fas fa-check-circle text-primary"></i> <span class="text-white fw-semibold">Performance PPC</span> (AI bidding)</li>
                                <li class="d-flex align-items-center gap-3"><i class="fas fa-check-circle text-primary"></i> <span class="text-white fw-semibold">Content Intelligence</span></li>
                            </ul>
                            <a href="<?php echo site_url('/services/'); ?>" class="btn btn-outline-light rounded-pill px-4 btn-sm">View Frameworks <i class="fas fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>

                <!-- AI Automation -->
                <div class="col-lg-6">
                    <div class="service-card-neural glow-purple p-5 h-100">
                        <div class="position-absolute top-0 end-0 p-4 opacity-10">
                            <i class="fas fa-brain fa-8x text-white"></i>
                        </div>
                        <div class="position-relative z-1">
                            <div class="tech-tag tag-purple mb-4">Core Technology</div>
                            <h3 class="fw-bold text-white mb-4">AI & Machine Learning</h3>
                            <ul class="list-unstyled d-flex flex-column gap-3 mb-5 text-white-50">
                                <li class="d-flex align-items-center gap-3"><i class="fas fa-check-circle text-primary-purple"></i> <span class="text-white fw-semibold">Autonomous Agents</span> & Chatbots</li>
                                <li class="d-flex align-items-center gap-3"><i class="fas fa-check-circle text-primary-purple"></i> <span class="text-white fw-semibold">Workflow Automation</span></li>
                                <li class="d-flex align-items-center gap-3"><i class="fas fa-check-circle text-primary-purple"></i> <span class="text-white fw-semibold">Custom API Integrations</span></li>
                            </ul>
                            <a href="<?php echo site_url('/services/'); ?>" class="btn btn-primary-glow rounded-pill px-4 btn-sm">Explore AI Lab <i class="fas fa-bolt ms-2"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Industries Marquee Style -->
    <section class="py-5 border-top border-light border-opacity-10 position-relative z-1">
        <div class="container py-4">
            <h5 class="text-center text-muted text-uppercase mb-5 ls-2 extra-small">Empowering diverse market sectors</h5>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-4 justify-content-center text-center">
                <?php
                $industries = [
                    ['icon' => 'fa-shopping-bag', 'label' => 'E-Commerce'],
                    ['icon' => 'fa-house-user', 'label' => 'Real Estate'],
                    ['icon' => 'fa-heartbeat', 'label' => 'Healthcare'],
                    ['icon' => 'fa-user-graduate', 'label' => 'Education'],
                    ['icon' => 'fa-rocket', 'label' => 'SaaS'],
                    ['icon' => 'fa-briefcase', 'label' => 'Enterprise']
                ];
                foreach ($industries as $ind): ?>
                <div class="col">
                    <div class="industry-tag d-flex flex-column align-items-center gap-2 grayscale-hover opacity-50 hover-opacity-100">
                        <i class="fas <?php echo $ind['icon']; ?> fs-3 text-white mb-1"></i>
                        <span class="small fw-bold text-white text-uppercase"><?php echo $ind['label']; ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Final CTA Area -->
    <?php get_template_part('template-parts/cta', 'neural-form'); ?>

</main>


<?php get_footer(); ?>
