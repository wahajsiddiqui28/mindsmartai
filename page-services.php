<?php
/**
 * Template Name: Services Page
 * Description: Ultra-Premium Services page for MindSmart AI with fixed grid aesthetics and responsive layout.
 */

get_header(); ?>

<main class="services-page-wrapper overflow-hidden neural-section-dark position-relative">
    
    <!-- Neural Intelligence Background System -->
    <div class="neural-container">
        <!-- Neural Core Centerpiece -->
        <div class="neural-core" style="top: 20%; opacity: 0.6;">
            <div class="brain-pulse"></div>
            <div class="brain-pulse-inner"></div>
            <div class="synapse-orbiter" style="animation-delay: 0s;"></div>
            <div class="synapse-orbiter" style="animation-delay: -3s;"></div>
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
    </div>

    <!-- High-Impact Tech Hero -->
    <section class="services-hero position-relative d-flex align-items-center py-6 overflow-hidden" style="min-height: 70vh;">
        <div class="container position-relative z-2 pt-5">
            <div class="row align-items-center">
                <div class="col-lg-10 mx-auto text-center">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill mb-4 service-card-neural border-0 shadow-lg" style="background: rgba(124, 58, 237, 0.1) !important;">
                        <span class="pulse-dot-small"></span>
                        <span class="text-white small fw-bold text-uppercase ls-2">Enterprise-Grade Solutions</span>
                    </div>
                    <h1 class="display-3 fw-bold text-white mb-4 ls-n2">
                        Neural <span class="text-gradient">Service</span> Matrix
                    </h1>
                    <p class="lead text-muted mb-5 mx-auto" style="max-width: 850px; font-size: 1.25rem; line-height: 1.6;">
                        Explore our comprehensive stack of AI, development, and digital marketing services designed to power the next generation of business.
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#growth" class="btn btn-primary-glow btn-lg px-5 rounded-pill">Explore Matrix</a>
                        <a href="#" class="btn btn-outline-light btn-lg px-5 rounded-pill backdrop-blur  d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#leadFormModal">Get Free Audit</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 1. DIGITAL GROWTH -->
    <section id="growth" class="py-6 position-relative z-1">
        <div class="container position-relative z-1">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <div class="tech-tag mb-3">M_01 // GROWTH_ENGINE</div>
                    <h2 class="display-5 fw-bold text-white mb-4">🚀 Digital Growth & Marketing</h2>
                    <p class="text-muted lead">Performance-driven visibility and conversion strategies designed for global scale.</p>
                </div>
            </div>
            <div class="row g-4">
                <?php 
                $growth_services = ['SEO Strategy', 'Technical SEO', 'On-Page SEO', 'Off-Page SEO', 'Local SEO', 'International SEO', 'E-commerce SEO', 'Google Ads (PPC)', 'Facebook & Instagram Ads', 'LinkedIn Ads', 'YouTube Ads', 'CRO', 'Funnel Optimization', 'Content Marketing', 'Email Marketing'];
                foreach($growth_services as $service): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="service-card-neural glow-blue p-4 h-100 d-flex align-items-center gap-3">
                        <div class="card-icon-wrapper bg-primary-soft text-primary-custom" style="width: 40px; height: 40px; font-size: 1rem;">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h5 class="fw-bold text-white mb-0 h6"><?php echo $service; ?></h5>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 2. DEVELOPMENT -->
    <!-- 2. DEVELOPMENT -->
    <section id="development" class="py-6 position-relative z-1">
        <div class="container position-relative z-2">
            <div class="row justify-content-center text-center mb-6">
                <div class="col-lg-8">
                    <div class="tech-tag tag-purple mb-3">M_02 // SYSTEM_ARCHITECTURE</div>
                    <h2 class="display-5 fw-bold text-white mb-4">💻 Advanced <span class="text-gradient">Development</span></h2>
                    <p class="text-muted lead">We build fast, secure, and scalable digital products designed for high-performance conversions.</p>
                </div>
            </div>
            <div class="row g-4">
                <?php 
                $dev_services = ['Website Development', 'Custom Web Development', 'WordPress Custom Themes', 'WordPress Plugin Development', 'Shopify Development', 'Headless CMS', 'Web Application Development', 'Admin Dashboards', 'Client Portals', 'Booking Systems', 'CRM Development', 'ERP Systems', 'API Development', 'Payment Gateway Integration', 'Progressive Web Apps (PWA)'];
                foreach($dev_services as $service): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="service-card-neural glow-purple p-4 h-100 d-flex align-items-center gap-3">
                        <div class="bg-purple-soft text-purple-custom rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="fas fa-code-branch"></i>
                        </div>
                        <h5 class="text-white fw-bold mb-0 h6"><?php echo $service; ?></h5>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 3. AI & AUTOMATION -->
    <!-- 3. AI & AUTOMATION -->
    <section id="ai-automation" class="py-6 position-relative z-1">
        <div class="container position-relative z-1">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <div class="tech-tag mb-3">M_03 // NEURAL_NETWORKS</div>
                    <h2 class="display-5 fw-bold text-white mb-4">🤖 AI & <span class="text-gradient">Automation</span></h2>
                    <p class="text-muted lead">Eliminating operational friction through intelligent autonomous systems.</p>
                </div>
            </div>
            <div class="row g-4">
                <?php 
                $ai_services = ['AI Chatbots', 'AI Agents', 'Customer Support Bots', 'Sales Automation Bots', 'Workflow Automation', 'Business Process Automation', 'AI CRM Automation', 'AI Lead Scoring', 'Predictive Analytics', 'AI Recommendation Systems', 'NLP', 'Computer Vision', 'AI Marketing Automation', 'AI Content Generation', 'Custom AI Model Integration'];
                foreach($ai_services as $service): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="service-card-neural glow-cyan p-4 h-100 d-flex align-items-center gap-3">
                        <div class="bg-info-soft text-info rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h5 class="fw-bold text-white mb-0 h6"><?php echo $service; ?></h5>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 4. ENTERPRISE APIs -->
    <!-- 4. ENTERPRISE APIs -->
    <section id="apis" class="py-6 position-relative z-1">
        <div class="container">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <div class="tech-tag tag-purple mb-3">M_04 // API_NODES</div>
                    <h2 class="display-5 fw-bold text-white mb-4">📡 Enterprise <span class="text-gradient">APIs</span></h2>
                    <p class="text-muted lead">High-performance API nodes for global connectivity and real-time data flow.</p>
                </div>
            </div>
            <div class="row g-3">
                <?php 
                $api_services = ['SMS API', 'WhatsApp API', 'Email API', 'OTP Verification API', 'Push Notification API', 'Maps API', 'Geolocation API', 'Tracking APIs', 'Payment APIs', 'Webhook Systems'];
                foreach($api_services as $service): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="service-card-neural glow-red p-3 h-100 text-center d-flex flex-column align-items-center justify-content-center">
                        <div class="mb-3 text-danger"><i class="fas fa-network-wired fs-4"></i></div>
                        <h6 class="text-white fw-bold mb-0 small"><?php echo $service; ?></h6>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 5, 6, 7, 8, 9, 10 Combined Stacks -->
    <section id="extra-stacks" class="py-6 position-relative z-1">
        <div class="container">
            <div class="row g-5">
                <!-- Data & Analytics -->
                <div id="analytics" class="col-lg-6">
                    <div class="service-card-neural glow-orange p-5 h-100">
                        <div class="tech-tag mb-4">M_05 // ANALYTICS</div>
                        <h3 class="fw-bold text-white mb-4"><i class="fas fa-chart-pie text-warning me-2"></i> Data & Intelligence</h3>
                        <div class="row g-3">
                            <?php 
                            $data_services = ['Business Intelligence', 'Data Dashboards', 'Real-Time Analytics', 'Data Visualization', 'Predictive Analytics', 'AI Reporting', 'KPI Monitoring', 'Customer Insights', 'Funnel Analytics', 'Data Warehousing'];
                            foreach($data_services as $s): ?>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center text-muted small">
                                    <i class="fas fa-circle text-warning me-2" style="font-size: 6px;"></i> <?php echo $s; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <!-- Cloud & DevOps -->
                <div id="cloud" class="col-lg-6">
                    <div class="service-card-neural glow-blue p-5 h-100">
                        <div class="tech-tag mb-4">M_06 // CLOUD</div>
                        <h3 class="fw-bold text-white mb-4"><i class="fas fa-cloud text-primary me-2"></i> Cloud & Infrastructure</h3>
                        <div class="row g-3">
                            <?php 
                            $cloud_services = ['AWS Infrastructure', 'Azure Infrastructure', 'Cloud Migration', 'Serverless Architecture', 'CI/CD Pipelines', 'Docker & Kubernetes', 'Load Balancing', 'Cloud Security', 'Monitoring & Logging', 'Performance Optimization'];
                            foreach($cloud_services as $s): ?>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center text-muted small">
                                    <i class="fas fa-circle text-primary me-2" style="font-size: 6px;"></i> <?php echo $s; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <!-- E-commerce -->
                <div id="ecommerce" class="col-lg-4 mt-5">
                    <div class="service-card-neural glow-orange p-4 h-100">
                        <div class="tech-tag mb-3">M_07 // SHOPPING</div>
                        <h4 class="fw-bold text-white mb-3">🛒 E-commerce</h4>
                        <ul class="list-unstyled text-muted small">
                            <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> Store Development</li>
                            <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> Shopify / Woo</li>
                            <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> Marketplace Dev</li>
                            <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> Payment Systems</li>
                            <li class="mb-2"><i class="fas fa-check text-warning me-2"></i> Inventory Automation</li>
                        </ul>
                    </div>
                </div>
                <!-- SaaS -->
                <div id="saas" class="col-lg-4 mt-5">
                    <div class="service-card-neural glow-cyan p-4 h-100">
                        <div class="tech-tag mb-3">M_08 // PLATFORMS</div>
                        <h4 class="fw-bold text-white mb-3">🚀 SaaS & Platforms</h4>
                        <ul class="list-unstyled text-muted small">
                            <li class="mb-2"><i class="fas fa-check text-info me-2"></i> Multi-Tenant Systems</li>
                            <li class="mb-2"><i class="fas fa-check text-info me-2"></i> Subscription Billing</li>
                            <li class="mb-2"><i class="fas fa-check text-info me-2"></i> SaaS Dashboards</li>
                            <li class="mb-2"><i class="fas fa-check text-info me-2"></i> Usage Tracking</li>
                            <li class="mb-2"><i class="fas fa-check text-info me-2"></i> Product Development</li>
                        </ul>
                    </div>
                </div>
                <!-- Security & Strategy -->
                <div id="strategy" class="col-lg-4 mt-5">
                    <div class="service-card-neural glow-green p-4 h-100">
                        <div class="tech-tag mb-3">M_09+10 // ADVISORY</div>
                        <h4 class="fw-bold text-white mb-3">🧠 Strategy & Security</h4>
                        <ul class="list-unstyled text-muted small">
                            <li class="mb-2"><i class="fas fa-shield-alt text-success me-2"></i> Cyber Security</li>
                            <li class="mb-2"><i class="fas fa-shield-alt text-success me-2"></i> API Protection</li>
                            <li class="mb-2"><i class="fas fa-brain text-success me-2"></i> AI Consulting</li>
                            <li class="mb-2"><i class="fas fa-brain text-success me-2"></i> Growth Strategy</li>
                            <li class="mb-2"><i class="fas fa-brain text-success me-2"></i> Tech Stack Advisory</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <?php get_template_part('template-parts/cta', 'neural-form'); ?>

</main>



<?php get_footer(); ?>
