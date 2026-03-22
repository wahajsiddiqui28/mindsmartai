    <footer class="footer-premium py-5 mt-5">
        <div class="container pb-5 pt-4">
            <div class="row g-5">
                <div class="col-lg-4">
                    <div class="footer-brand mb-4">
                        <h3 class="text-white fw-bold mb-3">MindSmart <span class="text-gradient">AI</span></h3>
                    </div>
                    <p class="text-white-50 mb-4 pe-lg-4">
                        We bridge the gap between complex AI technology and real-world business growth, engineering intelligent systems that scale.
                    </p>
                    <div class="social-links d-flex gap-3">
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-github"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4 col-6">
                    <h5 class="text-white fw-bold mb-4">Solutions</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="<?php echo home_url('/services#ai-automation'); ?>">AI Automation</a></li>
                        <li><a href="<?php echo home_url('/services#digital-marketing'); ?>">Lead Generation</a></li>
                        <li><a href="<?php echo home_url('/services#development'); ?>">Custom Dev</a></li>
                        <li><a href="<?php echo home_url('/services#digital-marketing'); ?>">Smart Analytics</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-4 col-6">
                    <h5 class="text-white fw-bold mb-4">Company</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="<?php echo home_url('/about'); ?>">About Our Story</a></li>
                        <li><a href="#">Intelligence Blog</a></li>
                        <li><a href="#">Our Careers</a></li>
                        <li><a href="#">Privacy Protocol</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-4 col-md-4">
                    <h5 class="text-white fw-bold mb-4">The Intelligence Feed</h5>
                    <p class="text-white-50 small mb-4">Get the latest AI insights and business growth strategies directly to your inbox.</p>
                    <form class="newsletter-form position-relative">
                        <input type="email" class="form-control footer-input py-3" placeholder="email@company.com" style="background: rgba(30, 41, 59, 0.4); border: 1px solid rgba(255, 255, 255, 0.08); color: white; border-radius: 50px; padding-right: 60px;">
                        <button type="submit" class="btn btn-primary-glow position-absolute end-0 top-0 h-100 rounded-pill px-4 border-0" style="margin: 2px;">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom py-4 mt-5 border-top border-secondary border-opacity-10">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="text-white-50 opacity-75 extra-small mb-0">&copy; <?php echo date('Y'); ?> MindSmart AI. Engineered for Scalable Success.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                        <div class="d-flex justify-content-center justify-content-md-end gap-3 extra-small text-white-50 opacity-75">
                            <span class="d-flex align-items-center"><i class="fas fa-signal text-success me-2"></i> Systems Operational</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <style>
    .footer-premium {
        background: radial-gradient(circle at 10% 20%, #050510 0%, #020617 100%);
        border-top: 1px solid rgba(124, 58, 237, 0.1);
        position: relative;
        overflow: hidden;
    }

    .footer-premium::before {
        content: '';
        position: absolute;
        top: 0;
        left: 10%;
        width: 300px;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--primary-purple), transparent);
    }

    .footer-links li {
        margin-bottom: 12px;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.6);
        text-decoration: none;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .footer-links a:hover {
        color: var(--primary-purple);
        padding-left: 5px;
    }

    .social-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255, 255, 255, 0.6);
        text-decoration: none;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .social-icon:hover {
        background: var(--primary-purple);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(124, 58, 237, 0.4);
    }

    .footer-input:focus {
        border-color: var(--primary-purple) !important;
        box-shadow: none !important;
        background: rgba(30, 41, 59, 0.6) !important;
    }

    .extra-small {
        font-size: 0.8rem;
    }
    </style>

    <?php wp_footer(); ?>
</body>
</html>
