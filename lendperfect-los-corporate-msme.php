<?php
//require_once 'D:/xampp-new/htdocs/sysarcinfomatix_local/wp-load.php';
 // require_once '/public_html/wp-load.php';
  if (file_exists(__DIR__ . '/wp-load.php')) {
    require_once __DIR__ . '/wp-load.php';
} elseif (file_exists(dirname(__DIR__) . '/wp-load.php')) {
    require_once dirname(__DIR__) . '/wp-load.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sysarc Infomatix – World-Class Lending Solutions - MSME</title>
  <link rel="icon" type="image/x-icon" href="images/favicon.ico">
  
  <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="css/style.css">
  <link rel="stylesheet" type="text/css" href="css/header_menu.css">
   

  <script src="js/bootstrap.bundle.min.js"></script>
 
  <script src="js/aos.js"></script>
  <script src="js/custom.js"></script>
  <script src="js/aplicationMenu.js"></script>

</head>
<body>



<div class="main">

<header>
  <nav class="navbar navbar-expand-lg sticky-top">
  <div class="container-xl d-flex align-items-center justify-content-between">

    <!-- LOGO -->
    <a class="navbar-brand header_logo" href="index.php">
      <img src="images/sysarcnewlogo.jpg" alt="sysarcnewlogo">
    </a>

    <!-- Hamburger -->
    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MAIN NAV -->
    <!-- <div class="collapse navbar-collapse justify-content-end" id="mainNav"> -->
      <div class="">
        <nav id="mainNav">
          <div class="nav-inner">
            <!-- Brand -->
            <!-- <a class="brand" href="#"><span>loan</span>perfect</a> -->

            <!-- Desktop nav list (rendered by JS) -->
            <ul class="nav-list" id="desktopNav"></ul>

            <!-- Desktop CTA (rendered by JS) -->
            <div class="nav-cta-wrap" id="desktopCta"></div>

            <!-- Hamburger (mobile) -->
            <button class="hamburger" id="hamburger" aria-label="Toggle menu">
              <span></span>
              <span></span>
              <span></span>
            </button>
          </div>

          <!-- Mobile menu (rendered by JS) -->
          <div class="mob-menu" id="mobileNav"></div>
        </nav>
     
    </div><!-- /navbar-collapse -->
  </div>
</nav>
</header>

<!-- AOS Animation JS -->

<!-- ================================================================
      Sub Page Banner Start
================================================================ -->

<section class="subpage_banner_retail subpage_banner_msme">
  <div class="subpage_banner_retail_inner">
    <div class="container">
      <div class="subpage_banner_content">
        <h1 class="subpage_banner_content_heading">LENDperfect Corporate <br> Redefining corporate/MSME Loans</h1>
        <p class="subpage_banner_content_para">Streamline, automate, and elevate your lending operations with our end-to-end loan management solution.</p>
         <a href="contact-us.php" class="btn btn-hero-primary dance-btn">Request a Demo</a>
        <!-- <button type="button" class="btn btn-hero-primary dance-btn banner_btn" data-bs-toggle="modal" data-bs-target="#banner_demo1"> Request a Demo</button> -->
      </div>
    </div>
  </div>
</section>

<!-- ================================================================
      Sub Page Banner End
================================================================ -->

<section class="retail_section">
    <div class="container">
        <div class="">
            <h2 class="section-title text-center"><span>LEND<em>perfect</em></span> Corporate/MSME Loan Origination System</h2>
        </div>
     <div class="row">
         <div class="col-md-4">
            <div class="retail_los_right">
                <!-- <h2 class="section-title"><span>LEND<em>perfect</em></span> - Agri Loan Origination System</h2>
                <p><b>LEND<em>perfect</em></b> Agri is a comprehensive loan origination software enhanced with an agile workflow which has ability to append any new industry rules on the same day!</p> -->
                <p class="section-desc">Refine your competitive advantage in the fast-moving corporate/MSME loan market through process automation & STPs.</p>
                <p class="section-desc">Our robust banking software understands the intricate needs of various lending institution!</p>
                <p class="section-desc"><b>LEND<em>perfect</em></b> for <b>MSME/SME/Corporate</b> is an agile loan origination software that incorporates changing business requirements to support your loan origination process.</p>
                <p class="section-desc">We provide solution for <b>Online, Mobile and Tablet</b> platform as well.</p>
              </div>
              <div class="text-end">
                <img src="images/msme-loan-img.png" alt="MSME Loan">
              </div>
        </div>
        <div class="col-md-8">
            <div class="retail_los_left msme_los_left">
                 <div id="slideCarousel" class="carousel slide px-4" data-bs-ride="false">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="images/Group-Financials.png" alt="Group Financials">
                        </div>
                        <div class="carousel-item">
                            <img src="images/Share-Holding-Pattern.png" alt="Share-Holding-Pattern">
                        </div>
                       
                    </div><!-- /.carousel-inner -->

                    <button class="carousel-control-prev" type="button" data-bs-target="#slideCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#slideCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                    </div>
            </div>
        </div>
       
     </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     §3  LOAN PRODUCTS
═══════════════════════════════════════════════ -->
<section id="loanProducts" class="loanProducts_section">
  <div class="container">
    <div class="text-center">
      <span class="section-label">Our Offerings</span>
      <h2 class="section-title">Some of <b>our Loan Products</b> include</h2>
      <p class="sec-sub">We provide a comprehensive range of loan products tailored to diverse borrower needs. From retail to agriculture, each solution is designed to simplify processes and maximise efficiency at every stage of the lending lifecycle.</p>
    </div>

    <div class="products-wrap fu d2">
      <div id="loanCarousel2" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3200">
        <div class="carousel-inner">

          <!-- Slide 1 -->
          <div class="carousel-item active">
            <div class="c-row">
                <div class="c-col">
                    <div class="product-card">
                        <div class="prod-icon"><img src="images/term-loan-icon.svg" alt="term-loan-icon"></div>
                        <div class="prod-name">Term Loan</div>
                    </div>
                </div>
                <div class="c-col">
                    <div class="product-card">
                        <div class="prod-icon"><img src="images/real-estate.svg" alt="real-estate"></div>
                        <div class="prod-name">Real Estate</div>
                    </div>
                </div>
                <div class="c-col">
                    <div class="product-card">
                        <div class="prod-icon"><img src="images/project-finance-icon.svg" alt="project-finance-icon"></div>
                        <div class="prod-name">Project Finance</div>
                    </div>
                </div>
                <div class="c-col">
                    <div class="product-card">
                        <div class="prod-icon"><img src="images/working-capital-loan-icon.svg" alt="working-capital-loan-icon"></div>
                        <div class="prod-name">Working Capital - Fund-based and Non-fund based</div>
                    </div>
                </div>
                <div class="c-col">
                    <div class="product-card">
                        <div class="prod-icon"><img src="images/trade-finance-icon.svg" alt="trade-finance-icon"></div>
                        <div class="prod-name">Trade Finance</div>
                    </div>
                </div>
                <div class="c-col">
                    <div class="product-card">
                        <div class="prod-icon"><img src="images/bank-guarantee-icon.svg" alt="bank-guarantee-icon"></div>
                        <div class="prod-name">Letter of Credit and Bank Guarantee</div>
                    </div>
                </div>
                
             
            </div>
          </div>

          <!-- Slide 2 -->
          <div class="carousel-item">
            <div class="c-row">
                <div class="c-col">
                    <div class="product-card">
                        <div class="prod-icon"><img src="images/term-loan-icon.svg" alt="term-loan-icon"></div>
                        <div class="prod-name">Term Loan</div>
                    </div>
                </div>
                <div class="c-col">
                    <div class="product-card">
                        <div class="prod-icon"><img src="images/real-estate.svg" alt="real-estate"></div>
                        <div class="prod-name">Real Estate</div>
                    </div>
                </div>
                <div class="c-col">
                    <div class="product-card">
                        <div class="prod-icon"><img src="images/project-finance-icon.svg" alt="project-finance-icon"></div>
                        <div class="prod-name">Project Finance</div>
                    </div>
                </div>
                <div class="c-col">
                    <div class="product-card">
                        <div class="prod-icon"><img src="images/working-capital-loan-icon.svg" alt="working-capital-loan-icon"></div>
                        <div class="prod-name">Working Capital - Fund-based and Non-fund based</div>
                    </div>
                </div>
                <div class="c-col">
                    <div class="product-card">
                        <div class="prod-icon"><img src="images/trade-finance-icon.svg" alt="trade-finance-icon"></div>
                        <div class="prod-name">Trade Finance</div>
                    </div>
                </div>
                <div class="c-col">
                    <div class="product-card">
                        <div class="prod-icon"><img src="images/bank-guarantee-icon.svg" alt="bank-guarantee-icon"></div>
                        <div class="prod-name">Letter of Credit and Bank Guarantee</div>
                    </div>
                </div>
                
             
            </div>
          </div>

        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#loanCarousel2" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#loanCarousel2" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
      </div>
    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════════════
     §4  FEATURE HIGHLIGHTS
═══════════════════════════════════════════════ -->

<section class="highlight-section">
    <div class="container">
        <div class="row g-5">
            <div class="col-12 col-md-6 left-col">
                <span class="section-label">Product Highlight</span>
                <h2 class="section-title mb-3">
                What Makes<br>
                <b>LEND<em>perfect</em> Corporate</b><br>
                Stand Out
                </h2>

                <p class="section-desc">
                LEND<em>perfect</em> Corporate combines automation, compliance, and flexibility to simplify loan operations and deliver a seamless lending experience.
                </p>
                <a href="contact-us.php" class="btn btn-hero-primary dance-btn">Request a Demo</a>
                    <!-- <button type="button" class="btn btn-hero-primary dance-btn" data-bs-toggle="modal" data-bs-target="#banner_demo1">
                      Open Popup
                    </button> -->
            </div>

            <div class="col-12 col-md-6 left-col">
                <div class="highlight_accordion" id="highlight_featuresAccordion">


                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMobility">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_1" aria-expanded="false" aria-controls="highlight_1">
                        Mobility
                    </button>
                    </h2>
                    <div id="highlight_1" class="accordion-collapse collapse" aria-labelledby="headingMobility" data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                            Top-grade Mobile/Tablet module for effective lead generation system with precise data capturing (with financials), third-party interfacing, on-spot document scanning and eligibility check (based on assessment in-principle sanction letter).<br>
The fully-digitized door-step banking system enables you to process applications on-the-go!
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMobility">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_2" aria-expanded="false" aria-controls="highlight_2">
                        MUDRA Loan Scheme
                    </button>
                    </h2>
                    <div id="highlight_2" class="accordion-collapse collapse" aria-labelledby="headingMobility" data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                           Maximize your MUDRA loan portfolio using an agile solution with exclusive features for processing MUDRA loans. Although integrate with our corporate module, MUDRA loan origination software is also available as a stand-alone solution.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMobility">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_3" aria-expanded="false" aria-controls="highlight_3">
                         Assessment & Underwriting
                    </button>
                    </h2>
                    <div id="highlight_3" class="accordion-collapse collapse" aria-labelledby="headingMobility" data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                            LEND<em>perfect</em> is an agile loan processing software with a comprehensive framework to assess and process corporate loans effortlessly. With an in-built risk engine, it ensures quality corporate/commercial/MSME/JLG loan disbursements and increases operational efficiency.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMobility">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_4" aria-expanded="false" aria-controls="highlight_4">
                         Group Proposal Management
                    </button>
                    </h2>
                    <div id="highlight_4" class="accordion-collapse collapse" aria-labelledby="headingMobility" data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                            Conduct bulk-processing of multiple interlinked applications together under the same collateral/security offered without compromising on business efficiency.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMobility">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_5" aria-expanded="false" aria-controls="highlight_5">
                        Rule-based Engine
                    </button>
                    </h2>
                    <div id="highlight_5" class="accordion-collapse collapse" aria-labelledby="headingMobility" data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                            Backed with the ability to configure multiple business rules for MSME/ JLG loans (Priority sectors) upon RBI circular. Any rule can be regulated in the system without disrupting the entire process.                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMobility">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_6" aria-expanded="false" aria-controls="highlight_6">
                        Risk Analysis
                    </button>
                    </h2>
                    <div id="highlight_6" class="accordion-collapse collapse" aria-labelledby="headingMobility" data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                            The loan origination software is equipped with an in-built risk engine and the capability to integrate with multiple credit bureau agencies, for conducting comprehensive risk analysis.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMobility">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_7" aria-expanded="false" aria-controls="highlight_7">
                         Financial Analysis
                    </button>
                    </h2>
                    <div id="highlight_7" class="accordion-collapse collapse" aria-labelledby="headingMobility" data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                            Enables the facility to auto-calculate and analyses from the given financial statements submitted to identify credit worthy of the borrower. Minimizes your data entry with the bulk upload provision.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMobility">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_8" aria-expanded="false" aria-controls="highlight_8">
                        Fraud Check
                    </button>
                    </h2>
                    <div id="highlight_8" class="accordion-collapse collapse" aria-labelledby="headingMobility" data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                           Conduct efficient Fraud Check analysis to combat fraud, forgery and counterfeit documents; amongst other de-dupe checks.
With the help of third-party interfaces, our LEND<em>perfect</em> loan processing software conducts various credit checks to assess an applicant effectively.
                    </div>
                </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMobility">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_9" aria-expanded="false" aria-controls="highlight_9">
                        Pricing module
                    </button>
                    </h2>
                    <div id="highlight_9" class="accordion-collapse collapse" aria-labelledby="headingMobility" data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                            Our loan origination software measures the underlying risk involved in a loan application by conducting pricing analysis before disbursement. This allows the institution to decide a pricing that will ensure profitability.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMobility">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_10" aria-expanded="false" aria-controls="highlight_10">
                        Dynamic Workflow System
                    </button>
                    </h2>
                    <div id="highlight_10" class="accordion-collapse collapse" aria-labelledby="headingMobility" data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                            Streamlining your business operations in our system to achieve optimal operational efficiency.<br>
Each workflow action can be configured both Product & Limit wise based on specifications which expedites the flow of loan applications electronically through various stages within a defined time-frame.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMobility">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_11" aria-expanded="false" aria-controls="highlight_11">
                         Loan Tracking
                    </button>
                    </h2>
                    <div id="highlight_11" class="accordion-collapse collapse" aria-labelledby="headingMobility" data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                            Real-time monitoring of loan process at every stage offering transparency to ensure complete control and increase business efficiency.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMobility">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_12" aria-expanded="false" aria-controls="highlight_12">
                        Document Management System
                    </button>
                    </h2>
                    <div id="highlight_12" class="accordion-collapse collapse" aria-labelledby="headingMobility" data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                           A comprehensive system to track, manage & store all documents electronically and providing access from anywhere to rightful users.
                        </div>
                    </div>
                </div>

                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingMobility">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_13"
                          aria-expanded="false" aria-controls="highlight_13">
                          User-friendly
                        </button>
                      </h2>
                      <div id="highlight_13" class="accordion-collapse collapse" aria-labelledby="headingMobility"
                        data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                          For the best user experience, our loan processing software comes with an intuitive design focused in reducing
                          manual efforts and facilitates ease of approval (via e-mail notifications).
                        </div>
                      </div>
                    </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMobility">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#highlight_14" aria-expanded="false" aria-controls="highlight_14">
                        Reports, Analytics & Dashboard
                    </button>
                    </h2>
                    <div id="highlight_14" class="accordion-collapse collapse" aria-labelledby="headingMobility" data-bs-parent="#highlight_featuresAccordion">
                        <div class="accordion-body">
                           Generate a variety of MIS, Audit, Data and FAIR (Facts, Analysis, Inference and Recommendation) Reports amongst numerous other analytics.
                        </div>
                    </div>
                </div>


                </div>
            </div>
        </div>
    </div>
</section>


<section class="contentPanel_banner contactCta">
    <div class="contentPanel_banner_outer">
        <div class="container">
            <div class="contentPanel_banner_inner">
                <h3 class="mt-3">Ready to start your journey to High-value Services?</h3>
                 <a href="contact-us.php" class="btn btn-hero-primary dance-btn">Contact Us</a>
                <!-- <button class="btn btn-primary btn-contactus">Contact Us</button> -->
            </div>
        </div>
    </div>
</section>


<!-- ================================================================
     CLIENT TESTIMONIALS
================================================================ -->
<section class="testimonials-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Client Testimonials</span>
      <h2 class="section-title">Trusted by Leading Banks & Financial Institutions</h2>
    </div>

    <div id="testiCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4500">
      <!-- <div class="carousel-indicators" style="position:relative;margin-top:24px;bottom:auto;">
        <button type="button" data-bs-target="#testiCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#testiCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#testiCarousel" data-bs-slide-to="2"></button>
      </div> -->
    
       
      <div class="carousel-inner">

        <div class="carousel-item active">
          <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
              <div class="testi-card">
                <div class="impact_section">
                  <div class="testi-logo">
                    <div class="logo-box">
                      <img src="images/feedback-icon1.png" alt="feedback-icon1">
                    </div>
                    <div class="tl-info">
                      <div class="name">Senior Executive, Leading Public Sector Bank</div>
                      <!-- <div class="role">Senior Executive, Leading Public Sector Bank</div> -->
                      <div class="rating">
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>                        
                      </div>
                    </div>
                  </div>
                  <div class="testi-logo impact-box">
                    <div class="impact-icon">
                      <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none"><path d="M23.1993 10.1974C21.9186 10.1974 20.8366 11.0616 20.5039 12.2372H16.9175V13.7606H20.5039C21.4361 16.8467 25.9294 16.2577 26.0007 12.9989C26.0007 11.4542 24.744 10.1974 23.1993 10.1974ZM23.1993 17.9485C21.9186 17.9485 20.8366 18.8126 20.5039 19.9882H19.5006L17.2815 17.0293C17.1894 16.9069 17.0626 16.8151 16.9175 16.766V19.0831L18.5104 21.207C18.6543 21.3988 18.88 21.5117 19.1198 21.5117H20.5039C21.4361 24.5977 25.9294 24.0087 26.0007 20.7499C26.0007 19.2052 24.744 17.9485 23.1993 17.9485ZM7.64305 12.9989C7.59084 16.925 11.9262 19.5904 15.3941 17.791V8.20681C11.9256 6.40704 7.59064 9.07366 7.64305 12.9989ZM17.2815 8.96854L19.5006 6.00957H20.5039C21.4356 9.09519 25.9294 8.50698 26.0007 5.24779C25.9291 1.98809 21.4351 1.40105 20.5039 4.48611H19.1198C19.0015 4.48612 18.8849 4.51365 18.7791 4.56653C18.6734 4.61942 18.5814 4.6962 18.5104 4.7908L16.9175 6.91466V9.23184C17.0626 9.18269 17.1894 9.09092 17.2815 8.96854Z" fill="#2670A7"></path><path d="M14.632 0H11.3684C11.1827 2.98358e-06 11.0035 0.0678201 10.8643 0.190705C10.7251 0.313591 10.6355 0.483083 10.6125 0.667326L10.3481 2.78438C9.40195 3.02896 8.4949 3.40526 7.65351 3.90224L5.96775 2.59105C5.82121 2.47705 5.63807 2.4205 5.45276 2.43203C5.26745 2.44356 5.09273 2.52237 4.96145 2.65366L2.65366 4.9614C2.52239 5.09268 2.44358 5.26738 2.43204 5.45267C2.4205 5.63797 2.47703 5.8211 2.591 5.96765L3.90224 7.65351C3.40537 8.49494 3.02908 9.40196 2.78438 10.348L0.667276 10.6125C0.483041 10.6355 0.313561 10.725 0.190686 10.8642C0.0678114 11.0034 1.43644e-06 11.1827 0 11.3684L0 14.632C2.98358e-06 14.8177 0.0678201 14.997 0.190705 15.1362C0.313591 15.2754 0.483083 15.3649 0.667326 15.3879L2.78443 15.6524C3.02914 16.5984 3.40543 17.5054 3.90229 18.3469L2.59105 20.0327C2.47706 20.1793 2.42052 20.3624 2.43206 20.5477C2.4436 20.733 2.52242 20.9077 2.65372 21.039L4.96145 23.3467C5.09272 23.478 5.26744 23.5569 5.45276 23.5684C5.63807 23.5799 5.82121 23.5234 5.96775 23.4093L7.65351 22.0981C8.4949 22.5951 9.40195 22.9714 10.3481 23.216L10.6125 25.3331C10.6355 25.5173 10.7251 25.6868 10.8643 25.8097C11.0034 25.9326 11.1827 26.0004 11.3684 26.0004H14.632C15.0527 26.0004 15.3937 25.6593 15.3937 25.2387V19.4531C11.0078 21.1506 6.04793 17.7228 6.11928 13.0001C6.04768 8.27843 11.0085 4.84892 15.3937 6.54722V0.76173C15.3937 0.341052 15.0527 0 14.632 0Z" fill="#2670A7"></path></svg> 
                    </div>
                    <div class="impact-content">
                        <div class="impact-label">Impact</div>
                        <div class="impact-value">Digital Lending Transformation</div>
                    </div>
                  </div>
                </div>
                <div class="impact_text">
                  <p class="quote">We were looking to move away from fragmented, manual processes—and SysArc made that transition seamless. Today, over 95% of our retail and MSME loan applications are processed digitally. 

The improvement in turnaround time and customer experience has been immediate and measurable.</p>
                </div>
                
                <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="testi-card">
                <div class="impact_section">
                  <div class="testi-logo">
                    <div class="logo-box">
                       <img src="images/feedback-icon2.png" alt="feedback-icon2">
                    </div>
                    <div class="tl-info">
                      <div class="name">Program Head, Housing Finance Agency (USA)</div>
                      <!-- <div class="role">Senior Executive, Leading Public Sector Bank</div> -->
                      <div class="rating">
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>                        
                      </div>
                    </div>
                  </div>
                  <div class="testi-logo impact-box">
                    <div class="impact-icon">
                      <img src="images/weeks-hours-icon.svg" alt="weeks-hours-icon">
                      <!-- <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none"><path d="M23.1993 10.1974C21.9186 10.1974 20.8366 11.0616 20.5039 12.2372H16.9175V13.7606H20.5039C21.4361 16.8467 25.9294 16.2577 26.0007 12.9989C26.0007 11.4542 24.744 10.1974 23.1993 10.1974ZM23.1993 17.9485C21.9186 17.9485 20.8366 18.8126 20.5039 19.9882H19.5006L17.2815 17.0293C17.1894 16.9069 17.0626 16.8151 16.9175 16.766V19.0831L18.5104 21.207C18.6543 21.3988 18.88 21.5117 19.1198 21.5117H20.5039C21.4361 24.5977 25.9294 24.0087 26.0007 20.7499C26.0007 19.2052 24.744 17.9485 23.1993 17.9485ZM7.64305 12.9989C7.59084 16.925 11.9262 19.5904 15.3941 17.791V8.20681C11.9256 6.40704 7.59064 9.07366 7.64305 12.9989ZM17.2815 8.96854L19.5006 6.00957H20.5039C21.4356 9.09519 25.9294 8.50698 26.0007 5.24779C25.9291 1.98809 21.4351 1.40105 20.5039 4.48611H19.1198C19.0015 4.48612 18.8849 4.51365 18.7791 4.56653C18.6734 4.61942 18.5814 4.6962 18.5104 4.7908L16.9175 6.91466V9.23184C17.0626 9.18269 17.1894 9.09092 17.2815 8.96854Z" fill="#2670A7"></path><path d="M14.632 0H11.3684C11.1827 2.98358e-06 11.0035 0.0678201 10.8643 0.190705C10.7251 0.313591 10.6355 0.483083 10.6125 0.667326L10.3481 2.78438C9.40195 3.02896 8.4949 3.40526 7.65351 3.90224L5.96775 2.59105C5.82121 2.47705 5.63807 2.4205 5.45276 2.43203C5.26745 2.44356 5.09273 2.52237 4.96145 2.65366L2.65366 4.9614C2.52239 5.09268 2.44358 5.26738 2.43204 5.45267C2.4205 5.63797 2.47703 5.8211 2.591 5.96765L3.90224 7.65351C3.40537 8.49494 3.02908 9.40196 2.78438 10.348L0.667276 10.6125C0.483041 10.6355 0.313561 10.725 0.190686 10.8642C0.0678114 11.0034 1.43644e-06 11.1827 0 11.3684L0 14.632C2.98358e-06 14.8177 0.0678201 14.997 0.190705 15.1362C0.313591 15.2754 0.483083 15.3649 0.667326 15.3879L2.78443 15.6524C3.02914 16.5984 3.40543 17.5054 3.90229 18.3469L2.59105 20.0327C2.47706 20.1793 2.42052 20.3624 2.43206 20.5477C2.4436 20.733 2.52242 20.9077 2.65372 21.039L4.96145 23.3467C5.09272 23.478 5.26744 23.5569 5.45276 23.5684C5.63807 23.5799 5.82121 23.5234 5.96775 23.4093L7.65351 22.0981C8.4949 22.5951 9.40195 22.9714 10.3481 23.216L10.6125 25.3331C10.6355 25.5173 10.7251 25.6868 10.8643 25.8097C11.0034 25.9326 11.1827 26.0004 11.3684 26.0004H14.632C15.0527 26.0004 15.3937 25.6593 15.3937 25.2387V19.4531C11.0078 21.1506 6.04793 17.7228 6.11928 13.0001C6.04768 8.27843 11.0085 4.84892 15.3937 6.54722V0.76173C15.3937 0.341052 15.0527 0 14.632 0Z" fill="#2670A7"></path></svg>  -->
                    </div>
                    <div class="impact-content">
                        <div class="impact-label">Impact</div>
                        <div class="impact-value">From Weeks to Hours at Scale</div>
                    </div>
                  </div>
                </div>
                <div class="impact_text">
                  <p class="quote">Managing grant processing across 800+ banks used to be slow and difficult to control. With SysArc
                    Infomatix, what once took weeks is now completed within hours.
                    More importantly, we now have complete visibility and control across the entire network.</p>
                </div>
                
                <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="testi-card">
                <div class="impact_section">
                  <div class="testi-logo">
                    <div class="logo-box">
                      <img src="images/feedback-icon3.png" alt="feedback-icon3">
                    </div>
                    <div class="tl-info">
                      <div class="name">Chief Risk Officer, Financial Institution</div>
                      <div class="role">Faster Credit Decisions with Full Control</div>
                      <div class="rating">
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>                        
                      </div>
                    </div>
                  </div>
                  <div class="testi-logo impact-box">
                    <div class="impact-icon">
                      <img src="images/financial-institution-icon.svg" alt="financial-institution-icon">
                    </div>
                    <div class="impact-content">
                        <div class="impact-label">Impact</div>
                        <div class="impact-value">Faster Credit Decisions with Full Control</div>
                    </div>
                  </div>
                </div>
                <div class="impact_text">
                  <p class="quote">Speed was important for us—but not at the cost of governance. SysArc delivered both. We’ve significantly reduced processing time while strengthening audit trails, compliance, and operational transparency across all our lending workflows.</p>
                </div>
                
                <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              </div>
            </div>
          </div>
        </div><!-- /slide 1 -->

        <div class="carousel-item">
          <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
              <div class="testi-card">
                <div class="impact_section">
                  <div class="testi-logo">
                    <div class="logo-box">
                      <img src="images/ubi-logo-icon.jpg" alt="ubi-logo-icon">
                    </div>
                    <div class="tl-info">
                      <div class="name">Union Bank of India</div>
                      <div class="role">A Government of India Bank</div>
                      <div class="rating">
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>                        
                      </div>
                    </div>
                  
                  </div>
                </div>
                <div class="impact_text">
                  <p class="quote">Over 96% of all Retail, Micro, Small, Medium & Enterprise loan applications are processed through LAPS.</p>
                </div>
                
                <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="testi-card">
                <div class="impact_section">
                  <div class="testi-logo">
                    <div class="logo-box">
                      <img src="images/fhl-bank-logo.png" alt="fhl-bank-logo">
                    </div>
                    <div class="tl-info">
                      <div class="name">FHL Bank</div>
                      <div class="role">Federal Home Loan Banks</div>
                      <div class="rating">
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>                        
                      </div>
                    </div>
                  
                  </div>
                </div>
                <div class="impact_text">
                  <p class="quote">LAPS reduced the first time Home Buyer Grant processing from several weeks to few hours. Thanks to LAPS, we have complete control over the grant program that spans across a network of 800 commercial banks.</p>
                </div>
                
                <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              </div>
            </div>
            <div class="col-lg-4 col-md-6">
              <div class="testi-card">
                <div class="impact_section">
                  <div class="testi-logo">
                    <div class="logo-box">
                      <img src="images/feedback-icon1.png" alt="feedback-icon1">
                    </div>
                    <div class="tl-info">
                      <div class="name">Senior Executive, Leading Public Sector Bank</div>
                      <!-- <div class="role">Senior Executive, Leading Public Sector Bank</div> -->
                      <div class="rating">
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>
                        <span class="filled starIcon"></span>                        
                      </div>
                    </div>
                  </div>
                  <div class="testi-logo impact-box">
                    <div class="impact-icon">
                      <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none"><path d="M23.1993 10.1974C21.9186 10.1974 20.8366 11.0616 20.5039 12.2372H16.9175V13.7606H20.5039C21.4361 16.8467 25.9294 16.2577 26.0007 12.9989C26.0007 11.4542 24.744 10.1974 23.1993 10.1974ZM23.1993 17.9485C21.9186 17.9485 20.8366 18.8126 20.5039 19.9882H19.5006L17.2815 17.0293C17.1894 16.9069 17.0626 16.8151 16.9175 16.766V19.0831L18.5104 21.207C18.6543 21.3988 18.88 21.5117 19.1198 21.5117H20.5039C21.4361 24.5977 25.9294 24.0087 26.0007 20.7499C26.0007 19.2052 24.744 17.9485 23.1993 17.9485ZM7.64305 12.9989C7.59084 16.925 11.9262 19.5904 15.3941 17.791V8.20681C11.9256 6.40704 7.59064 9.07366 7.64305 12.9989ZM17.2815 8.96854L19.5006 6.00957H20.5039C21.4356 9.09519 25.9294 8.50698 26.0007 5.24779C25.9291 1.98809 21.4351 1.40105 20.5039 4.48611H19.1198C19.0015 4.48612 18.8849 4.51365 18.7791 4.56653C18.6734 4.61942 18.5814 4.6962 18.5104 4.7908L16.9175 6.91466V9.23184C17.0626 9.18269 17.1894 9.09092 17.2815 8.96854Z" fill="#2670A7"></path><path d="M14.632 0H11.3684C11.1827 2.98358e-06 11.0035 0.0678201 10.8643 0.190705C10.7251 0.313591 10.6355 0.483083 10.6125 0.667326L10.3481 2.78438C9.40195 3.02896 8.4949 3.40526 7.65351 3.90224L5.96775 2.59105C5.82121 2.47705 5.63807 2.4205 5.45276 2.43203C5.26745 2.44356 5.09273 2.52237 4.96145 2.65366L2.65366 4.9614C2.52239 5.09268 2.44358 5.26738 2.43204 5.45267C2.4205 5.63797 2.47703 5.8211 2.591 5.96765L3.90224 7.65351C3.40537 8.49494 3.02908 9.40196 2.78438 10.348L0.667276 10.6125C0.483041 10.6355 0.313561 10.725 0.190686 10.8642C0.0678114 11.0034 1.43644e-06 11.1827 0 11.3684L0 14.632C2.98358e-06 14.8177 0.0678201 14.997 0.190705 15.1362C0.313591 15.2754 0.483083 15.3649 0.667326 15.3879L2.78443 15.6524C3.02914 16.5984 3.40543 17.5054 3.90229 18.3469L2.59105 20.0327C2.47706 20.1793 2.42052 20.3624 2.43206 20.5477C2.4436 20.733 2.52242 20.9077 2.65372 21.039L4.96145 23.3467C5.09272 23.478 5.26744 23.5569 5.45276 23.5684C5.63807 23.5799 5.82121 23.5234 5.96775 23.4093L7.65351 22.0981C8.4949 22.5951 9.40195 22.9714 10.3481 23.216L10.6125 25.3331C10.6355 25.5173 10.7251 25.6868 10.8643 25.8097C11.0034 25.9326 11.1827 26.0004 11.3684 26.0004H14.632C15.0527 26.0004 15.3937 25.6593 15.3937 25.2387V19.4531C11.0078 21.1506 6.04793 17.7228 6.11928 13.0001C6.04768 8.27843 11.0085 4.84892 15.3937 6.54722V0.76173C15.3937 0.341052 15.0527 0 14.632 0Z" fill="#2670A7"></path></svg> 
                    </div>
                    <div class="impact-content">
                        <div class="impact-label">Impact</div>
                        <div class="impact-value">Digital Lending Transformation</div>
                    </div>
                  </div>
                </div>
                <div class="impact_text">
                  <p class="quote">We were looking to move away from fragmented, manual processes—and SysArc made that transition seamless. Today, over 95% of our retail and MSME loan applications are processed digitally. 

The improvement in turnaround time and customer experience has been immediate and measurable.</p>
                </div>
                
                <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              </div>
            </div>
          </div>
        </div><!-- /slide 2 -->

      </div>
        <!-- Prev -->
    <button class="carousel-control-prev"
            type="button"
            data-bs-target="#testiCarousel"
            data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <!-- Next -->
    <button class="carousel-control-next"
            type="button"
            data-bs-target="#testiCarousel"
            data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
    </div>

  </div>
</section>

<!-- ================================================================
     BLOG / COMPANY NEWS
================================================================ -->
<section class="blog-section">
    <div class="container">

        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
            <div>
                <h2 class="section-title mb-1">
                    Case <span>Study</span>
                </h2>

                <p style="font-size:0.85rem;color:var(--muted);margin:0;">
                    Explore real-world success stories showcasing how our solutions delivered measurable results for clients.
                </p>
            </div>

            <a href="https://sysarcinfomatix.com/case-studies/" class="btn btn-see-all">
                See All
            </a>
        </div>


        <div class="row g-4">

            <?php

            // Category names
            $category_names = array(
                
               'Case Study',
               //'Corporate',
               //'LendPerfect Suite',
               //'Loan Management',
               //'Mobile and Tab Solutions',
               //'NPA Credit',
               //'Online Solutions',
               //'Other Products',
               //'Retail',
               //'SAFE',
                
            );

            // Convert category names to category IDs
            $category_ids = array();

            foreach ($category_names as $category_name) {

                $category = get_category_by_slug(
                    sanitize_title($category_name)
                );

                if ($category) {
                    $category_ids[] = $category->term_id;
                }
            }


            // Get posts from all selected categories
            $query = new WP_Query(array(
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'posts_per_page' => 1,
                'category__in'   => $category_ids,
                'orderby'        => 'date',
                'order'          => 'DESC'
            ));


            if ($query->have_posts()) :

                while ($query->have_posts()) :
                    $query->the_post();

                    $image = get_the_post_thumbnail_url(
                        get_the_ID(),
                        'full'
                    );
            ?>

                    <div class="col-sm-6 col-lg-4 col-md-6">

                        <div class="blog-card blog-card-height-auto">

                            <?php if ($image) : ?>

                                <img
                                    src="<?php echo esc_url($image); ?>"
                                    alt="<?php the_title_attribute(); ?>"
                                >

                            <?php endif; ?>

                            <div class="blog-meta">

                                <h3 class="blog-card-header">

                                    <a
                                        class="title"
                                        href="<?php the_permalink(); ?>"
                                    >
                                        <?php the_title(); ?>
                                    </a>

                                </h3>

                            </div>

                        </div>

                    </div>

            <?php
                endwhile;

                wp_reset_postdata();

            else :
            ?>

                <p>No posts found.</p>

            <?php endif; ?>

        </div>

    </div>
</section>



<!-- ================================================================
     FOOTER
================================================================ -->
<footer>
  <div class="footer_top">
    <div class="container">
      <div class="footer_top_inner">
        <div class="footer_top_left">
          <div class="footer_top_left_text">
            <div class="footer_top_logo">
              <img src="images/sysarc_footer_logo.jpg" alt="sysarc_footer_logo">
            </div>
            <p>SysArc Infomatix provides smart digital lending solutions that automate processes, digitize workflows, and connect you with modern FinTech services.</p>
            <button class="btn btn-primary">Get Quote</button>
          </div>
          <div class="socialMediaLink">
            <h5>Connect on social network</h5>
            <ul class="">
              <li>
                <a href="https://www.facebook.com/SysArcInfomatix/"><img src="images/facebook-icon.svg" alt="facebook-icon"></a>
              </li>
              <li>
                <a href="https://twitter.com/Sysarcinfomatix"><img src="images/x-icon.svg" alt="x-icon"></a>
              </li>
              <li>
                <a href="https://www.linkedin.com/company/sysarc-infomatix"><img src="images/linkedin-icon.svg" alt="linkedin-icon"></a>
              </li>
              <li>
                <a href="https://www.instagram.com/sysarcinfomatix/"><img src="images/instagram-icon.svg" alt="instagram-icon"></a>
              </li>
            </ul>
          </div>
        </div>
        <div class="footer_top_center">
          <div class="row">
            <div class="col-sm-6 col-md-4 col-lg-6 col-xl-4">
              <div class="footer_center">
                <h6>Company</h6>
                <ul>
                  <li>
                    <a href="company.php">About US</a>
                  </li>
                  <li>
                    <a href="management.php">Management Team</a>
                  </li>
                  <li>
                    <a href="careers.php">Career</a>
                  </li>
                  <li>
                    <a href="https://sysarcinfomatix.com/blog/">Blog</a>
                  </li>
                  <li>
                    <a href="https://sysarcinfomatix.com/case-studies/">Case Studies</a>
                  </li>
                  <li>
                    <a href="contact.php">Contact Us</a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-6 col-xl-4">
              <div class="footer_center">
                <h6>Our Products</h6>
                <ul>
                  <li>
                    <a href="lendperfect-suite.php">LEND<em>perfect</em> Suite</a>
                  </li>
                  <li>
                    <a href="fundperfect.php">FUND<em>perfect</em></a>
                  </li>
                  <li>
                    <a href="connectperfect.php">CONNECT<em>perfect</em></a>
                  </li>
                  <li>
                    <a href="isoperfect.php">ISO<em>perfect</em></a>
                  </li>
                  <li>
                    <a href="safe.php">SAFE</a>
                  </li>
                  <li>
                    <a href="papl.php">PAPL</a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-6 col-xl-4">
              <div class="footer_center">
                <h6>Company</h6>
                <ul>
                  <li>
                    <a href="lendperfect-loan-origination-software.php">Loan Origination</a>
                  </li>
                  <li>
                    <a href="lendperfect-loan-management.php">Loan Management</a>
                  </li>
                  <li>
                    <a href="safe.php">Locker Management</a>
                  </li>
                  <li>
                    <a href="online-solution.php">Online & Mobility Solution</a>
                  </li>
                  <li>
                    <a href="fundperfect.php">Merchant Cash Advance</a>
                  </li>
                  <li>
                    <a href="https://connectperfect.io">API Bus</a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <div class="footer_top_right">
          <h6>For Business</h6>
          <div class="footer_top_right_flex">
            <div class="footer_top_right_box">
            <label for="">Phone</label>
            <ul>
              <li>
                <div class="footer_L">
                  <img src="images/phone-icon-red.svg" alt="phone-icon-red">
                </div>
                <div class="footer_R">
                  <a href="tel:+917200369162">+91-7200369162 </a><span>(Sales)</span>
                </div>
              </li>
              <li>
                <div class="footer_L">
                  <img src="images/phone-icon-red.svg" alt="phone-icon-red">
                </div>
                <div class="footer_R">
                  <a href="tel:+917200369162">+91-7200369162</a> <span>(HR)</span>
                </div>
              </li>
            </ul>
            </div>
            <div class="footer_top_right_box">
            <label for="">Email</label>
            <ul>
              <li>
                <div class="footer_L">
                  <img src="images/phone-icon-red.svg" alt="phone-icon-red">
                </div>
                <div class="footer_R">
                  <a href="mailto:sales@sysarcinfomatix.com">sales@sysarcinfomatix.com</a> <span>(Sales)</span>
                </div>
              </li>
              <li>
                <div class="footer_L">
                  <img src="images/phone-icon-red.svg" alt="phone-icon-red">
                </div>
                <div class="footer_R">
                  <a href="mailto:hr@sysarcinfomatix.com">hr@sysarcinfomatix.com</a> <span>(HR)</span>
                </div>
              </li>
            </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="footer_bottom">
    <div class="container">
      <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-6 col-xl-6">
          <div class="footer_bottom_left">© 2025 SysArc Infomatix. All rights reserved.</div>
        </div>
        <div class="col-sm-12 col-md-12 col-lg-6 col-xl-6">
          <div class="footer_bottom_right">
            <ul>
              <li>
                <a href="customers-partners.php">Customers & Partners</a>
              </li>
              <li>
                <a href="privacy-policy.php">Privacy Policy</a>
              </li>
              <li>
                <a href="terms-and-conditions.php">Terms of Use</a>
              </li>
              <li>
                <a href="responsible-disclosure.php">Responsible disclosure</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>

</div>


<!-- Modal Popup -->
<div class="modal" id="banner_demo1" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Fields marked with an * are required</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleFormControlInput1" class="form-label">FIRST NAME <sup class="mandatory">*</sup></label>
                <div class="input-group mb-3">
                  <input type="text" class="form-control" placeholder="" aria-label="" aria-describedby="">
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleFormControlInput1" class="form-label">LAST NAME <sup class="mandatory">*</sup></label>
                <div class="input-group mb-3">
                  <input type="text" class="form-control" placeholder="" aria-label="" aria-describedby="">
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-12">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleFormControlInput1" class="form-label">PHONE NUMBER <sup class="mandatory">*</sup></label>
                <div class="input-group mb-3">
                  <input type="text" class="form-control" placeholder="" aria-label="" aria-describedby="">
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label for="exampleFormControlInput1" class="form-label">EMAIL ADDRESS <sup class="mandatory">*</sup></label>
                <div class="input-group mb-3">
                  <input type="text" class="form-control" placeholder="" aria-label="" aria-describedby="">
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-12">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label for="exampleFormControlInput1" class="form-label">COMPANY NAME <sup class="mandatory">*</sup></label>
                <div class="input-group mb-3">
                  <input type="text" class="form-control" placeholder="" aria-label="" aria-describedby="">
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-12">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group">
                <label for="exampleFormControlInput1" class="form-label">COMMENT <sup class="mandatory">*</sup></label>
                <div class="input-group mb-3">
                  <textarea name="" class="form-control" id=""></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-hero-primary" data-bs-dismiss="modal">Submit</button>
      </div>
    </div>
  </div>
</div>
</body>
</html>

<!-- Bootstrap 5 JS -->
 <script src="js/carousel-logo.js"></script>

<script>
  AOS.init();
</script>
<!-- <script>
        const dot = document.getElementById('cursor-dot');
        const outline = document.getElementById('cursor-outline');
        const hoverTargets = document.querySelectorAll('.hover-target');

        let mouseX = 0;
        let mouseY = 0;
        let outlineX = 0;
        let outlineY = 0;

        // Smooth movement logic
        const animate = () => {
            // Lerp formula: current + (target - current) * speed
            outlineX += (mouseX - outlineX) * 0.15;
            outlineY += (mouseY - outlineY) * 0.15;

            dot.style.transform = `translate(${mouseX}px, ${mouseY}px)`;
            outline.style.left = `${outlineX}px`;
            outline.style.top = `${outlineY}px`;

            requestAnimationFrame(animate);
        };

        window.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;

            // Create trail particle occasionally
            if (Math.random() > 0.8) {
                createParticle(e.clientX, e.clientY);
            }
        });

        // Click effects
        window.addEventListener('mousedown', () => document.body.classList.add('cursor-active'));
        window.addEventListener('mouseup', () => document.body.classList.remove('cursor-active'));

        // Hover target detection
        hoverTargets.forEach(target => {
            target.addEventListener('mouseenter', () => document.body.classList.add('cursor-hover'));
            target.addEventListener('mouseleave', () => document.body.classList.remove('cursor-hover'));
        });

        // Particle System
        function createParticle(x, y) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            
            const size = Math.random() * 6 + 2;
            particle.style.width = `${size}px`;
            particle.style.height = `${size}px`;
            particle.style.left = `${x}px`;
            particle.style.top = `${y}px`;

            document.body.appendChild(particle);

            const destinationX = x + (Math.random() - 0.5) * 50;
            const destinationY = y + (Math.random() - 0.5) * 50;

            const animation = particle.animate([
                { transform: 'translate(0, 0) scale(1)', opacity: 0.6 },
                { transform: `translate(${destinationX - x}px, ${destinationY - y}px) scale(0)`, opacity: 0 }
            ], {
                duration: 1000,
                easing: 'cubic-bezier(0, .9, .57, 1)'
            });

            animation.onfinish = () => particle.remove();
        }

        // Start the loop
        requestAnimationFrame(animate);
</script> -->