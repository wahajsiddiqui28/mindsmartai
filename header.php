<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
    <script>
        // Navbar Scroll Logic
        window.addEventListener('scroll', function() {
            var navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });
    </script>
<body <?php body_class(); ?>>
    
    <nav class="navbar navbar-expand-lg fixed-top glass-card mx-3 mt-3" style="border-radius: 50px; padding: 10px 30px;">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-3" href="<?php echo home_url(); ?>">
                <div class="logo-orb-container">
                    <div class="logo-orb">
                        <div class="orb-core"></div>
                        <div class="orb-ring"></div>
                    </div>
                    <div class="logo-pulse-waves">
                        <span></span><span></span><span></span>
                    </div>
                </div>
                <div class="brand-text">
                    <span class="text-white fw-bold fs-4 d-flex align-items-center gap-2" style="font-family: var(--font-heading);">
                        MindSmart <span class="text-gradient">AI</span>
                    </span>
                    <div class="system-status">
                        <span class="status-dot"></span>
                        <span class="status-label">NEURAL_LINK // ACTIVE // <span class="text-info">ENC_AES256</span></span>
                    </div>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="fas fa-bars text-white"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-1">
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="<?php echo home_url('/about'); ?>">About</a></li>
                    
                    <div class="nav-separator"></div>
                    <li class="nav-item dropdown mega-menu">
                        <a class="nav-link nav-link-custom dropdown-toggle" href="<?php echo home_url('/services'); ?>" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Services
                        </a>
                        <div class="dropdown-menu mega-menu-content shadow-lg border-0" aria-labelledby="servicesDropdown">
                            <!-- Mega Menu Content ... -->
                            <div class="mega-menu-body p-4 bg-dark">
                                <div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-4">
                                    <!-- 1. Digital Growth -->
                                    <div class="col">
                                        <div class="mega-column">
                                            <h6 class="column-title text-primary"><i class="fas fa-rocket me-2"></i> Digital Growth</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#growth'); ?>">SEO Strategy</a></li>
                                                <li><a href="<?php echo home_url('/services#growth'); ?>">Technical SEO</a></li>
                                                <li><a href="<?php echo home_url('/services#growth'); ?>">On-Page SEO</a></li>
                                                <li><a href="<?php echo home_url('/services#growth'); ?>">Off-Page SEO</a></li>
                                                <li><a href="<?php echo home_url('/services#growth'); ?>">Local SEO</a></li>
                                                <li><a href="<?php echo home_url('/services#growth'); ?>">Google Ads (PPC)</a></li>
                                                <li><a href="<?php echo home_url('/services#growth'); ?>">PPC Funnels</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- 2. Development -->
                                    <div class="col">
                                        <div class="mega-column">
                                            <h6 class="column-title text-purple-custom"><i class="fas fa-code me-2"></i> Development</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#development'); ?>">Custom Web Dev</a></li>
                                                <li><a href="<?php echo home_url('/services#development'); ?>">WordPress Themes</a></li>
                                                <li><a href="<?php echo home_url('/services#development'); ?>">WP Plugins</a></li>
                                                <li><a href="<?php echo home_url('/services#development'); ?>">Shopify Dev</a></li>
                                                <li><a href="<?php echo home_url('/services#development'); ?>">Web Applications</a></li>
                                                <li><a href="<?php echo home_url('/services#development'); ?>">Admin Dashboards</a></li>
                                                <li><a href="<?php echo home_url('/services#development'); ?>">Client Portals</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- 3. AI & Automation -->
                                    <div class="col">
                                        <div class="mega-column">
                                            <h6 class="column-title text-info"><i class="fas fa-robot me-2"></i> AI & Automation</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#ai-automation'); ?>">AI Chatbots</a></li>
                                                <li><a href="<?php echo home_url('/services#ai-automation'); ?>">AI Agents</a></li>
                                                <li><a href="<?php echo home_url('/services#ai-automation'); ?>">Sales Bots</a></li>
                                                <li><a href="<?php echo home_url('/services#ai-automation'); ?>">Workflow Logic</a></li>
                                                <li><a href="<?php echo home_url('/services#ai-automation'); ?>">CRM Automation</a></li>
                                                <li><a href="<?php echo home_url('/services#ai-automation'); ?>">Predictive AI</a></li>
                                                <li><a href="<?php echo home_url('/services#ai-automation'); ?>">NLP / Vision</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- 4. Enterprise APIs -->
                                    <div class="col">
                                        <div class="mega-column">
                                            <h6 class="column-title text-success"><i class="fas fa-network-wired me-2"></i> Enterprise APIs</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#apis'); ?>">SMS API</a></li>
                                                <li><a href="<?php echo home_url('/services#apis'); ?>">WhatsApp API</a></li>
                                                <li><a href="<?php echo home_url('/services#apis'); ?>">Email API</a></li>
                                                <li><a href="<?php echo home_url('/services#apis'); ?>">OTP Systems</a></li>
                                                <li><a href="<?php echo home_url('/services#apis'); ?>">Maps API</a></li>
                                                <li><a href="<?php echo home_url('/services#apis'); ?>">Tracking APIs</a></li>
                                                <li><a href="<?php echo home_url('/services#apis'); ?>">Webhooks</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- 5. Data & Analytics -->
                                    <div class="col">
                                        <div class="mega-column">
                                            <h6 class="column-title text-warning"><i class="fas fa-chart-pie me-2"></i> Data & Analytics</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#analytics'); ?>">Business Intel</a></li>
                                                <li><a href="<?php echo home_url('/services#analytics'); ?>">Data Dashboards</a></li>
                                                <li><a href="<?php echo home_url('/services#analytics'); ?>">Real-Time Data</a></li>
                                                <li><a href="<?php echo home_url('/services#analytics'); ?>">Visualizations</a></li>
                                                <li><a href="<?php echo home_url('/services#analytics'); ?>">AI Reporting</a></li>
                                                <li><a href="<?php echo home_url('/services#analytics'); ?>">KPI Monitoring</a></li>
                                                <li><a href="<?php echo home_url('/services#analytics'); ?>">Data Warehousing</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- 6. Cloud & DevOps -->
                                    <div class="col">
                                        <div class="mega-column">
                                            <h6 class="column-title text-info"><i class="fas fa-cloud me-2"></i> Cloud & DevOps</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#cloud'); ?>">AWS / Azure</a></li>
                                                <li><a href="<?php echo home_url('/services#cloud'); ?>">Cloud Migration</a></li>
                                                <li><a href="<?php echo home_url('/services#cloud'); ?>">Serverless Arch</a></li>
                                                <li><a href="<?php echo home_url('/services#cloud'); ?>">CI/CD Pipelines</a></li>
                                                <li><a href="<?php echo home_url('/services#cloud'); ?>">Docker & K8s</a></li>
                                                <li><a href="<?php echo home_url('/services#cloud'); ?>">Cloud Security</a></li>
                                                <li><a href="<?php echo home_url('/services#cloud'); ?>">Optimization</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- 7. E-commerce -->
                                    <div class="col">
                                        <div class="mega-column">
                                            <h6 class="column-title text-danger"><i class="fas fa-shopping-cart me-2"></i> E-commerce</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#ecommerce'); ?>">Shopify / Woo</a></li>
                                                <li><a href="<?php echo home_url('/services#ecommerce'); ?>">Marketplace Dev</a></li>
                                                <li><a href="<?php echo home_url('/services#ecommerce'); ?>">Payment Integration</a></li>
                                                <li><a href="<?php echo home_url('/services#ecommerce'); ?>">Order Automation</a></li>
                                                <li><a href="<?php echo home_url('/services#ecommerce'); ?>">Inventory Systems</a></li>
                                                <li><a href="<?php echo home_url('/services#ecommerce'); ?>">Subscriptions</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- 8. SaaS & Platforms -->
                                    <div class="col">
                                        <div class="mega-column">
                                            <h6 class="column-title text-primary"><i class="fas fa-layer-group me-2"></i> SaaS & Platforms</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#saas'); ?>">Product Dev</a></li>
                                                <li><a href="<?php echo home_url('/services#saas'); ?>">Multi-Tenancy</a></li>
                                                <li><a href="<?php echo home_url('/services#saas'); ?>">SaaS Billing</a></li>
                                                <li><a href="<?php echo home_url('/services#saas'); ?>">User Management</a></li>
                                                <li><a href="<?php echo home_url('/services#saas'); ?>">Licensing Systems</a></li>
                                                <li><a href="<?php echo home_url('/services#saas'); ?>">Usage Tracking</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- 9. Security -->
                                    <div class="col">
                                        <div class="mega-column">
                                            <h6 class="column-title text-warning"><i class="fas fa-shield-alt me-2"></i> Security</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#security'); ?>">Website Security</a></li>
                                                <li><a href="<?php echo home_url('/services#security'); ?>">API Security</a></li>
                                                <li><a href="<?php echo home_url('/services#security'); ?>">Data Protection</a></li>
                                                <li><a href="<?php echo home_url('/services#security'); ?>">Compliance</a></li>
                                                <li><a href="<?php echo home_url('/services#security'); ?>">Pen-Testing</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!-- 10. Consulting -->
                                    <div class="col">
                                        <div class="mega-column">
                                            <h6 class="column-title text-success"><i class="fas fa-brain me-2"></i> Strategy</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#strategy'); ?>">AI Consulting</a></li>
                                                <li><a href="<?php echo home_url('/services#strategy'); ?>">Digital Transform</a></li>
                                                <li><a href="<?php echo home_url('/services#strategy'); ?>">Growth Planning</a></li>
                                                <li><a href="<?php echo home_url('/services#strategy'); ?>">Tech Advisory</a></li>
                                                <li><a href="<?php echo home_url('/services#strategy'); ?>">Startup Consulting</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mega-menu-footer p-3 text-center bg-dark border-top border-secondary border-opacity-10">
                                <a href="<?php echo home_url('/services'); ?>" class="small text-decoration-none fw-bold text-white-50">View Evolution Directory <i class="fas fa-arrow-right ms-2 text-primary"></i></a>
                            </div>
                        </div>
                    </li>

                    <div class="nav-separator"></div>

                    <li class="nav-item dropdown mega-menu d-none d-xl-block">
                        <a class="nav-link nav-link-custom nav-accent-info dropdown-toggle" href="<?php echo home_url('/services#ai-automation'); ?>" id="aiDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-microchip me-1 small"></i> AI Automation
                        </a>
                        <div class="dropdown-menu mega-menu-content shadow-lg border-0" aria-labelledby="aiDropdown">
                            <div class="mega-menu-body p-4 bg-dark">
                                <div class="row justify-content-center g-4">
                                    <div class="col-lg-3">
                                        <div class="mega-column-premium">
                                            <h6 class="column-title-premium text-info"><i class="fas fa-robot me-2"></i> AI & Automation</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#ai-automation'); ?>" data-stat="98%">AI Chatbots <span class="badge-tech">HOT</span></a></li>
                                                <li><a href="<?php echo home_url('/services#ai-automation'); ?>" data-stat="12ms">AI Agents</a></li>
                                                <li><a href="<?php echo home_url('/services#ai-automation'); ?>" data-stat="0.1s">Sales Bots</a></li>
                                                <li><a href="<?php echo home_url('/services#ai-automation'); ?>" data-stat="SYNC">Workflow Logic</a></li>
                                                <li><a href="<?php echo home_url('/services#ai-automation'); ?>" data-stat="LIVE">CRM Automation</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="mega-column-premium">
                                            <h6 class="column-title-premium text-success"><i class="fas fa-network-wired me-2"></i> Enterprise APIs</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#apis'); ?>" data-stat="99.9%">SMS / WhatsApp API</a></li>
                                                <li><a href="<?php echo home_url('/services#apis'); ?>" data-stat="AUTH">Email Systems</a></li>
                                                <li><a href="<?php echo home_url('/services#apis'); ?>" data-stat="SECURE">OTP Systems</a></li>
                                                <li><a href="<?php echo home_url('/services#apis'); ?>" data-stat="DATA">Webhooks</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="mega-column-premium">
                                            <h6 class="column-title-premium text-primary"><i class="fas fa-brain me-2"></i> Strategy</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#strategy'); ?>" data-stat="CORE">AI Consulting</a></li>
                                                <li><a href="<?php echo home_url('/services#strategy'); ?>" data-stat="PLAN">Digital Transform</a></li>
                                                <li><a href="<?php echo home_url('/services#strategy'); ?>" data-stat="HUB">Tech Advisory</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mega-menu-footer-ops p-2 d-flex justify-content-between align-items-center bg-dark border-top border-secondary border-opacity-10 px-4">
                                <a href="<?php echo home_url('/services'); ?>" class="small text-decoration-none fw-bold text-white-50">VIEW_EVOLUTION_DIRECTORY <i class="fas fa-arrow-right ms-2 text-primary"></i></a>
                                <div class="ops-metadata d-none d-md-flex gap-3">
                                    <span class="meta-tag"><i class="fas fa-shield-alt me-1"></i> NODE_SECURE</span>
                                    <span class="meta-tag"><i class="fas fa-signal me-1"></i> SIG_STABLE</span>
                                </div>
                            </div>
                        </div>
                    </li>
                    <div class="nav-separator"></div>
                    <li class="nav-item dropdown mega-menu d-none d-xl-block">
                        <a class="nav-link nav-link-custom nav-accent-purple dropdown-toggle" href="<?php echo home_url('/services#development'); ?>" id="devDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-code me-1 small"></i> Web Dev
                        </a>
                        </a>
                        <div class="dropdown-menu mega-menu-content shadow-lg border-0" aria-labelledby="devDropdown">
                            <div class="mega-menu-body p-4 bg-dark">
                                <div class="row justify-content-center g-4">
                                    <div class="col-lg-3">
                                        <div class="mega-column-premium">
                                            <h6 class="column-title-premium text-purple-custom"><i class="fas fa-code me-2"></i> Development</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#development'); ?>" data-stat="JS_V8">Custom Web Dev <span class="badge-tech">PRO</span></a></li>
                                                <li><a href="<?php echo home_url('/services#development'); ?>" data-stat="PHP_8">WordPress Themes</a></li>
                                                <li><a href="<?php echo home_url('/services#development'); ?>" data-stat="API">Shopify Dev</a></li>
                                                <li><a href="<?php echo home_url('/services#development'); ?>" data-stat="CLOUD">Web Applications</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="mega-column-premium">
                                            <h6 class="column-title-premium text-info"><i class="fas fa-cloud me-2"></i> Infrastructure</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#cloud'); ?>" data-stat="AWS">AWS / Azure</a></li>
                                                <li><a href="<?php echo home_url('/services#cloud'); ?>" data-stat="CDN">Cloud Migration</a></li>
                                                <li><a href="<?php echo home_url('/services#cloud'); ?>" data-stat="CI/CD">CI/CD Pipelines</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="mega-column-premium">
                                            <h6 class="column-title-premium text-primary"><i class="fas fa-layer-group me-2"></i> Platforms</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#saas'); ?>" data-stat="CORE">Product Dev</a></li>
                                                <li><a href="<?php echo home_url('/services#saas'); ?>" data-stat="DB">SaaS Billing</a></li>
                                                <li><a href="<?php echo home_url('/services#saas'); ?>" data-stat="AUTH">User Management</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <div class="nav-separator"></div>
                    <li class="nav-item dropdown mega-menu d-none d-xl-block">
                        <a class="nav-link nav-link-custom nav-accent-success dropdown-toggle" href="<?php echo home_url('/services#growth'); ?>" id="growthDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-rocket me-1 small"></i> SEO Strategy
                        </a>
                        <div class="dropdown-menu mega-menu-content shadow-lg border-0" aria-labelledby="growthDropdown">
                            <div class="mega-menu-body p-4 bg-dark">
                                <div class="row justify-content-center g-4">
                                    <div class="col-lg-3">
                                        <div class="mega-column-premium">
                                            <h6 class="column-title-premium text-primary"><i class="fas fa-rocket me-2"></i> Growth Engine</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#growth'); ?>" data-stat="SERP">SEO Strategy <span class="badge-tech">MAX</span></a></li>
                                                <li><a href="<?php echo home_url('/services#growth'); ?>" data-stat="IDX">Technical SEO</a></li>
                                                <li><a href="<?php echo home_url('/services#growth'); ?>" data-stat="GEO">Local SEO</a></li>
                                                <li><a href="<?php echo home_url('/services#growth'); ?>" data-stat="PPC">Google Ads (PPC)</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="mega-column-premium">
                                            <h6 class="column-title-premium text-warning"><i class="fas fa-chart-pie me-2"></i> Analytics</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#analytics'); ?>" data-stat="BI">Business Intel</a></li>
                                                <li><a href="<?php echo home_url('/services#analytics'); ?>" data-stat="DATA">Data Dashboards</a></li>
                                                <li><a href="<?php echo home_url('/services#analytics'); ?>" data-stat="REAL">Real-Time Data</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="mega-column-premium">
                                            <h6 class="column-title-premium text-danger"><i class="fas fa-shopping-cart me-2"></i> E-commerce</h6>
                                            <ul class="list-unstyled mega-links">
                                                <li><a href="<?php echo home_url('/services#ecommerce'); ?>" data-stat="CART">Shopify / Woo</a></li>
                                                <li><a href="<?php echo home_url('/services#ecommerce'); ?>" data-stat="SKU">Marketplace Dev</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <div class="nav-separator"></div>

                    <li class="nav-item"><a class="nav-link nav-link-custom" href="#blog">Blog</a></li>
                    <div class="nav-separator"></div>
                    <li class="nav-item"><a class="nav-link nav-link-custom" href="<?php echo home_url('/contact'); ?>">Contact Us</a></li>
                    <li class="nav-item d-none d-xxl-block">
                        <!-- Vitals Removed -->
                    </li>

                    

                    <li class="nav-item">
                        <div class="search-trigger-container">
                            <button class="search-trigger-btn" onclick="toggleSearch()">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </li>

                    <!-- <li class="nav-item">
                        <a href="<?php //echo home_url('/contact'); ?>" class="btn btn-primary-glow btn-sm px-4 btn-plasma">
                            <span class="plasma-shine"></span>
                            <span>Get Started <i class="fas fa-chevron-right ms-2 small"></i></span>
                        </a>
                    </li> -->
                </ul>
            </div>
        </div>
    </nav>

    <!-- Neural Search Overlay -->
    <div id="neural-search" class="neural-search-overlay">
        <div class="search-container glass-card">
            <div class="search-header d-flex justify-content-between align-items-center mb-4">
                <span class="text-info fs-6 fw-bold"><i class="fas fa-network-wired me-2"></i> NEURAL_SEARCH_v2.0</span>
                <button class="btn-close btn-close-white" onclick="toggleSearch()"></button>
            </div>
            <div class="search-input-wrapper">
                <input type="text" class="search-input" placeholder="Query the Neural Core..." autofocus>
                <div class="input-glow"></div>
            </div>
            <div class="search-suggestions mt-4">
                <p class="small text-white-50">FREQUENT QUERIES:</p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge-tech cursor-pointer">AI_AUTOMATION</span>
                    <span class="badge-tech cursor-pointer">WEB_SYSTEMS</span>
                    <span class="badge-tech cursor-pointer">GROWTH_ALGO</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSearch() {
            const search = document.getElementById('neural-search');
            search.classList.toggle('active');
        }

        // Random Latency Generator for immersion
        setInterval(() => {
            const val = document.getElementById('latency-val');
            if(val) val.innerText = Math.floor(Math.random() * (18 - 8 + 1) + 8) + 'ms';
        }, 3000);

        // Navbar Scroll Logic
        window.addEventListener('scroll', function() {
            var navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });
    </script>
</body>
