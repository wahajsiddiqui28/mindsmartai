<?php
/**
 * Template Part: neural-lead-form-cta
 * Description: High-conversion lead generation section with separate text and form columns.
 */
?>
<section class="py-6 position-relative overflow-hidden z-1">
    <div class="container position-relative py-5">
        <div class="service-card-neural p-5 text-white position-relative overflow-hidden glow-cyan" style="background: #020617 !important; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 25px 60px -12px rgba(0, 0, 0, 0.6);">
            <!-- Background FX -->
            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: radial-gradient(circle at top right, rgba(59, 130, 246, 0.15), transparent 60%) !important;"></div>
            
            <div class="position-relative z-1 row align-items-center g-5">
                <!-- Left Content -->
                <div class="col-lg-6 text-start">
                    <h2 class="display-4 fw-bold mb-4">Ready to Build the <span class="text-gradient">Future?</span></h2>
                    <p class="lead text-white-75 mb-5">
                        Join the rank of high-performing businesses that have automated their growth with MindSmart AI.
                        <br><br>
                        Stop guessing. Start engineering.
                    </p>
                    <div class="d-flex flex-column gap-3">
                         <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: rgba(59, 130, 246, 0.2) !important;"><i class="fas fa-check text-primary small"></i></div>
                            <span class="text-white-75 small text-uppercase ls-1 fw-bold">Free AI Readiness Audit</span>
                         </div>
                         <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: rgba(59, 130, 246, 0.2) !important;"><i class="fas fa-check text-primary small"></i></div>
                            <span class="text-white-75 small text-uppercase ls-1 fw-bold">Custom Implementation Roadmap</span>
                         </div>
                         <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: rgba(59, 130, 246, 0.2) !important;"><i class="fas fa-check text-primary small"></i></div>
                            <span class="text-white-75 small text-uppercase ls-1 fw-bold">ROI Projections</span>
                         </div>
                    </div>
                </div>
                
                <!-- Right Form -->
                <div class="col-lg-6">
                    <div class="p-4 rounded-4 position-relative" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(5px);">
                        <div class="mb-4">
                            <h5 class="fw-bold text-white mb-1">Request Access</h5>
                            <p class="text-white-50 extra-small mb-0">Priority processing for enterprise inquiries.</p>
                        </div>
                        <form action="#" method="POST">
                           <div class="row g-3">
                               <div class="col-md-6">
                                   <div class="form-floating-neural">
                                       <input type="text" class="form-control neural-input" placeholder="Name" required>
                                   </div>
                               </div>
                               <div class="col-md-6">
                                   <div class="form-floating-neural">
                                       <input type="email" class="form-control neural-input" placeholder="Email" required>
                                   </div>
                               </div>
                               <div class="col-12">
                                   <select class="form-select neural-input text-muted">
                                       <option selected>Select Service Interest</option>
                                       <option value="AI">AI & Automation</option>
                                       <option value="Dev">Web Development</option>
                                       <option value="Growth">Digital Growth</option>
                                       <option value="Other">Other Inquiry</option>
                                   </select>
                               </div>
                               <div class="col-12">
                                   <textarea class="form-control neural-input" rows="3" placeholder="Brief details about your project..."></textarea>
                               </div>
                               <div class="col-12">
                                   <button type="submit" class="btn btn-primary-glow w-100 py-3 rounded-pill fw-bold">
                                       Launch Request <i class="fas fa-rocket ms-2"></i>
                                   </button>
                               </div>
                           </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
