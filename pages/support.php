<?php
// pages/support.php
session_start();
include('../includes/db_connect.php'); 
include('../includes/header.php'); 
?>

<div class="container my-5">
    <h2 class="mb-4 text-primary-linkedin"><i class="fas fa-headset"></i> Support & Legal Center</h2>
    <p class="lead">Find answers to frequently asked questions and review our legal policies.</p>

    <div class="row g-4 mt-3">
        
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-question-circle"></i> Help Center / FAQ</h5>
                    <p class="card-text">Get immediate assistance and browse our knowledge base for solutions related to using the platform as a student or employer.</p>
                    <a href="#faq" class="btn btn-sm btn-outline-primary-linkedin">View FAQs</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-file-contract"></i> Terms of Service</h5>
                    <p class="card-text">Read the rules and agreements governing your use of the Career Platform.</p>
                    <a href="terms_of_service.php" class="btn btn-sm btn-outline-secondary">Read Terms</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-user-lock"></i> Privacy Policy</h5>
                    <p class="card-text">Learn how your personal data is collected, used, and protected while using our service.</p>
                    <a href="privacy_policy.php" class="btn btn-sm btn-outline-secondary">Read Policy</a>
                </div>
            </div>
        </div>

    </div>

    <h3 class="mt-5" id="faq">Frequently Asked Questions</h3>
    <div class="accordion" id="faqAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    Q: How do I apply for a job?
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    A: Ensure your CV is uploaded on your Profile page, then navigate to 'Browse Jobs' and click the 'Apply' button on the listing you are interested in.
                </div>
            </div>
        </div>
        </div>
</div>

<?php include('../includes/footer.php'); ?>
