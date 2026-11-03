<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sysarc Infomatix – Fundperfect</title>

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
          <a class="navbar-brand header_logo" href="index.php#">
            <img src="images/sysarcnewlogo.jpg" alt="sysarcnewlogo">
          </a>

          <!-- Hamburger -->
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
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

    <!-- <section class="subpage_banner">
    <div class="banner_content">
        <h1>We make sure your business grows by leaps and bounds.</h1>
        <p>We make sure your business grows by leaps and bounds.</p>
    </div>
    <div class="subpage_banner_bottom"></div>
</section> -->

    <section class="subpage_banner_retail subpage_banner_fundperfect">
      <div class="subpage_banner_retail_inner">
        <div class="container">
          <div class="subpage_banner_content">
            <h1 class="subpage_banner_content_heading">Expect higher ROI with SysArc's <br>turnkey solution for all
              your<br> merchant funding needs</h1>
            <p class="subpage_banner_content_para">Streamline, automate, and elevate your lending operations with our
              end-to-end loan management solution.</p>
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
          <h2 class="section-title text-center"><span>FUND<em>perfect</em></span></h2>
          <p class="text-center">An agile end-to-end system uniting Merchants, Funders and Brokers on one platform,
            FUNDperfect, is a highly configurable solution with an exceptional capacity to adapt and function based on
            diverse organizational needs.</p>
        </div>
        <div class="row">
          <div class="col-md-8">
            <div class="retail_los_left msme_los_left">
              <div id="slideCarousel" class="carousel slide px-4 slider_border_block" data-bs-ride="false">

                <div class="carousel_bg">
                  <div class="carousel-inner">
                    <div class="carousel-item active">
                      <img src="images/Group-Financials.png" alt="Group Financials">
                    </div>
                    <div class="carousel-item">
                      <img src="images/Share-Holding-Pattern.png" alt="Share-Holding-Pattern">
                    </div>
                  </div><!-- /.carousel-inner -->
                  <button class="carousel-control-prev" type="button" data-bs-target="#slideCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#slideCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                  </button>
                </div>


              </div>
            </div>

          </div>
          <div class="col-md-4">
            <div class="retail_los_right">
              <!-- <h2 class="section-title"><span>LEND<em>perfect</em></span> - Agri Loan Origination System</h2>
                <p><b>LEND<em>perfect</em></b> Agri is a comprehensive loan origination software enhanced with an agile workflow which has ability to append any new industry rules on the same day!</p> -->
              <div class="text-center fundPerfectImg">
                <img src="images/piggi-bank-img.png" alt="piggi-bank-img">
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <section id="loanProducts" class="loanProducts_section">
      <div class="container">
        <div class="text-center">
          <span class="section-label">SysArc Benefits</span>
          <h2 class="section-title">Business <span>Benefits</span></h2>
          <p class="sec-sub">We bring years of hands-on media tech expertise to every stream. let us help you deliver
            seamless, high-quality content every time.</p>
        </div>

        <ul class="Benefits_list">
          <li>
            <div class="Benefits_icon">
              <img src="images/loan-lifecycle-icon.svg" alt="loan-lifecycle-icon">
            </div>
            <p class="Benefits_text">Significant cost saving</p>
          </li>
          <li>
            <div class="Benefits_icon">
              <img src="images/paperless_process_icon.svg" alt="paperless_process_icon">
            </div>
            <p class="Benefits_text">Reduction in Application Processing Timelines</p>
          </li>
          <li>
            <div class="Benefits_icon">
              <img src="images/timer_icon.svg" alt="timer_icon">
            </div>
            <p class="Benefits_text">Decreases Bad Debt due to Intelligent Risk Assessments</p>
          </li>
        </ul>

      </div>
    </section>

    <section id="featureHighlights" class="featureHighlights_section featureHighlights_section_bglines">
      <div class="container">
        <div class="row">

          <!-- LEFT: heading + 2-column strips -->
          <div class="col-lg-5">
            <div class="text-start">
              <span class="section-label">Our Key Features</span>
              <h2 class="section-title"><b>Feature</b> Highlights</h2>
              <p class="sec-sub">FUND<em>perfect</em> is an agile and efficient loan management software that automates
                the post-disbursement activities of a loan life cycle to cater the needs of lending institutions.</p>

            </div>
            <div class="feature_left">
              <img src="images/feature_highlight_left_img.svg" alt="feature_highlight_left_img">
            </div>

          </div>

          <!-- RIGHT: 2×2 feature cards -->
          <div class="col-lg-7 fu d3">
            <div class="feature_right_animation">
              <div class="fh-grid feature_right">
                <!-- LEFT COLUMN WITH ARROWS -->
                <div class="feature_column_viewport feature_scroll_left">
                  <!-- Fixed Arrow Up for Left Column -->
                  <div class="feature_nav_arrow_fixed feature_nav_arrow_up">
                    <button class="feature_nav_btn" aria-label="Navigate Up">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="18 15 12 9 6 15"></polyline>
                      </svg>
                    </button>
                  </div>

                  <!-- Fixed Arrow Down for Left Column -->
                  <div class="feature_nav_arrow_fixed feature_nav_arrow_down">
                    <button class="feature_nav_btn" aria-label="Navigate Down">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                      </svg>
                    </button>
                  </div>

                  <ul class="feature_right_ul_left">
                  <li>
                    <div class="fh-card-icon">
                      <img src="images/dynamic_finanace.svg" alt="dynamic_finanace">
                    </div>
                    <p>Quick Application through Online enabled ISO module.</p>
                  </li>
                  <li>
                    <div class="fh-card-icon">
                      <img src="images/api_integration.svg" alt="api_integration">
                    </div>
                    <p>Available on Mobile and Tab.</p>
                  </li>
                  <li>
                    <div class="fh-card-icon">
                      <img src="images/document_workflow.svg" alt="document_workflow">
                    </div>
                    <p>Enables collections on a daily basis through multiple methods - Split, Lock Box, ACH and Direct Payment.</p>
                  </li>
                  <li>
                    <div class="fh-card-icon">
                      <img src="images/dynamic_finanace.svg" alt="dynamic_finanace">
                    </div>
                    <p>Quick Application through Online enabled ISO module.</p>
                  </li>
                </ul>
                </div>

                <!-- RIGHT COLUMN WITH ARROWS -->
                <div class="feature_column_viewport feature_scroll_right">
                  <!-- Fixed Arrow Up for Right Column -->
                  <div class="feature_nav_arrow_fixed feature_nav_arrow_up">
                    <button class="feature_nav_btn" aria-label="Navigate Up">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="18 15 12 9 6 15"></polyline>
                      </svg>
                    </button>
                  </div>

                  <!-- Fixed Arrow Down for Right Column -->
                  <div class="feature_nav_arrow_fixed feature_nav_arrow_down">
                    <button class="feature_nav_btn" aria-label="Navigate Down">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                      </svg>
                    </button>
                  </div>

                <ul class="feature_right_ul_right">
                  <li>
                    <div class="fh-card-icon">
                      <img src="images/bussiness_framework.svg" alt="bussiness_framework">
                    </div>
                    <p>Designed and developed using the latest hardware and software technologies</p>
                  </li>
                  <li>
                    <div class="fh-card-icon">
                      <img src="images/reports_icon.svg" alt="reports_icon">
                    </div>
                    <p>Tightly integrated with the most efficient CRM solution - Salesforce</p>
                  </li>
                  <li>
                    <div class="fh-card-icon">
                      <img src="images/document_workflow.svg" alt="document_workflow">
                    </div>
                    <p>Highly effective tranche management.</p>
                  </li>
                  <li>
                    <div class="fh-card-icon">
                      <img src="images/bussiness_framework.svg" alt="bussiness_framework">
                    </div>
                    <p>Designed and developed using the latest hardware and software technologies</p>
                  </li>
                </ul>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <section class="highlight-section">
      <div class="container">
        <div class="row g-5">
          <div class="col-12 col-md-6 left-col">
            <span class="section-label">Product Highlight</span>
            <h2 class="section-title mb-3">
              What Makes<br>
              <b>FUND<em>perfect</em></b>
              Stand Out
            </h2>
    
            <p class="section-desc">
              FUND<em>perfect</em> combines automation, compliance, and flexibility to simplify loan operations and deliver
              a seamless lending experience.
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
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#highlight_1" aria-expanded="false" aria-controls="highlight_1">
                    Quick application
                  </button>
                </h2>
                <div id="highlight_1" class="accordion-collapse collapse" aria-labelledby="headingMobility"
                  data-bs-parent="#highlight_featuresAccordion">
                  <div class="accordion-body">
                    Save substantial time with uncompromised efficiency to capture merchant and owner details in a single
                    page user-friendly format.
                    Sales representative and customers can create deals using the online forms where the merchant is
                    pre-qualified and made eligible
                    by pre-defining business rules in <b>FUND</b><em>perfect</em>. If the application is accepted, documents
                    are signed
                    online and stored in the archive for easy reporting.
                  </div>
                </div>
              </div>
    
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingMobility">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#highlight_2" aria-expanded="false" aria-controls="highlight_2">
                    Risk evaluation
                  </button>
                </h2>
                <div id="highlight_2" class="accordion-collapse collapse" aria-labelledby="headingMobility"
                  data-bs-parent="#highlight_featuresAccordion">
                  <div class="accordion-body">
                    <b>FUND</b><em>perfect</em> provides a comprehensive and easy to use funding calculator that assists in
                    making informed decisions based on the merchant’s profile. Funding calculators determine the optimal
                    loan amount and term, to ensure the business will remain healthy and repay the loan
                    without the risk of damaging the merchant’s ability to stay in business.
                  </div>
                </div>
              </div>
    
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingMobility">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#highlight_3" aria-expanded="false" aria-controls="highlight_3">
                    Document Management
                  </button>
                </h2>
                <div id="highlight_3" class="accordion-collapse collapse" aria-labelledby="headingMobility"
                  data-bs-parent="#highlight_featuresAccordion">
                  <div class="accordion-body">
                    Avoid the physical movement of papers by attaching, signing, and reviewing documents online required for
                    the application.
                  </div>
                </div>
              </div>
    
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingMobility">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#highlight_4" aria-expanded="false" aria-controls="highlight_4">
                    Syndication
                  </button>
                </h2>
                <div id="highlight_4" class="accordion-collapse collapse" aria-labelledby="headingMobility"
                  data-bs-parent="#highlight_featuresAccordion">
                  <div class="accordion-body">
                    <b>FUND</b><em>perfect</em> enables option to involve multiple lenders to fund for the merchant if the
                    advance requested
                    is beyond the funders risk exposure levels. Funder can define the syndication partner information
                    including
                    management fee that can be charged for every deal. The funding company can attach multiple syndication
                    partners to any deal and based on the share percentage of each syndication partner,
                    <b>FUND</b><em>perfect</em> will
                    automatically apportion the amount received from the merchants once the deal is funded.
                  </div>
                </div>
              </div>
    
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingMobility">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#highlight_5" aria-expanded="false" aria-controls="highlight_5">
                    Workflow management
                  </button>
                </h2>
                <div id="highlight_5" class="accordion-collapse collapse" aria-labelledby="headingMobility"
                  data-bs-parent="#highlight_featuresAccordion">
                  <div class="accordion-body">
                    After underwriting is complete, the merchant’s application continues down the processing
                    chain and is approved by the lender. This streamlined approach through a series of “flow points”
                    ensures the application approvals are completed with considerable time and accuracy. Merchants often
                    repeat business with funders due to the incredible simplicity of applying, approving, and releasing
                    funds in a timely manner.
                  </div>
                </div>
              </div>
    
              <div class="accordion-item">
                <h2 class="accordion-header" id="headingMobility">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#highlight_6" aria-expanded="false" aria-controls="highlight_6">
                    Automated collections
                  </button>
                </h2>
                <div id="highlight_6" class="accordion-collapse collapse" aria-labelledby="headingMobility"
                  data-bs-parent="#highlight_featuresAccordion">
                  <div class="accordion-body">
                    FUNDperfect enables collection of the repayment amounts on a daily basis in multiple methods.
                    Through Credit Card Processors (split batch), Lock Box Operators (fed by the Processors),
                    ACH Transfers, or Direct Payment by the merchants, funds are collected instantaneously, to help ensure
                    timely repayment and to reduce bad debt.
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
          <h2 class="section-title">Our Customers Feedback</h2>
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
                          <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26"
                            fill="none">
                            <path
                              d="M23.1993 10.1974C21.9186 10.1974 20.8366 11.0616 20.5039 12.2372H16.9175V13.7606H20.5039C21.4361 16.8467 25.9294 16.2577 26.0007 12.9989C26.0007 11.4542 24.744 10.1974 23.1993 10.1974ZM23.1993 17.9485C21.9186 17.9485 20.8366 18.8126 20.5039 19.9882H19.5006L17.2815 17.0293C17.1894 16.9069 17.0626 16.8151 16.9175 16.766V19.0831L18.5104 21.207C18.6543 21.3988 18.88 21.5117 19.1198 21.5117H20.5039C21.4361 24.5977 25.9294 24.0087 26.0007 20.7499C26.0007 19.2052 24.744 17.9485 23.1993 17.9485ZM7.64305 12.9989C7.59084 16.925 11.9262 19.5904 15.3941 17.791V8.20681C11.9256 6.40704 7.59064 9.07366 7.64305 12.9989ZM17.2815 8.96854L19.5006 6.00957H20.5039C21.4356 9.09519 25.9294 8.50698 26.0007 5.24779C25.9291 1.98809 21.4351 1.40105 20.5039 4.48611H19.1198C19.0015 4.48612 18.8849 4.51365 18.7791 4.56653C18.6734 4.61942 18.5814 4.6962 18.5104 4.7908L16.9175 6.91466V9.23184C17.0626 9.18269 17.1894 9.09092 17.2815 8.96854Z"
                              fill="#2670A7"></path>
                            <path
                              d="M14.632 0H11.3684C11.1827 2.98358e-06 11.0035 0.0678201 10.8643 0.190705C10.7251 0.313591 10.6355 0.483083 10.6125 0.667326L10.3481 2.78438C9.40195 3.02896 8.4949 3.40526 7.65351 3.90224L5.96775 2.59105C5.82121 2.47705 5.63807 2.4205 5.45276 2.43203C5.26745 2.44356 5.09273 2.52237 4.96145 2.65366L2.65366 4.9614C2.52239 5.09268 2.44358 5.26738 2.43204 5.45267C2.4205 5.63797 2.47703 5.8211 2.591 5.96765L3.90224 7.65351C3.40537 8.49494 3.02908 9.40196 2.78438 10.348L0.667276 10.6125C0.483041 10.6355 0.313561 10.725 0.190686 10.8642C0.0678114 11.0034 1.43644e-06 11.1827 0 11.3684L0 14.632C2.98358e-06 14.8177 0.0678201 14.997 0.190705 15.1362C0.313591 15.2754 0.483083 15.3649 0.667326 15.3879L2.78443 15.6524C3.02914 16.5984 3.40543 17.5054 3.90229 18.3469L2.59105 20.0327C2.47706 20.1793 2.42052 20.3624 2.43206 20.5477C2.4436 20.733 2.52242 20.9077 2.65372 21.039L4.96145 23.3467C5.09272 23.478 5.26744 23.5569 5.45276 23.5684C5.63807 23.5799 5.82121 23.5234 5.96775 23.4093L7.65351 22.0981C8.4949 22.5951 9.40195 22.9714 10.3481 23.216L10.6125 25.3331C10.6355 25.5173 10.7251 25.6868 10.8643 25.8097C11.0034 25.9326 11.1827 26.0004 11.3684 26.0004H14.632C15.0527 26.0004 15.3937 25.6593 15.3937 25.2387V19.4531C11.0078 21.1506 6.04793 17.7228 6.11928 13.0001C6.04768 8.27843 11.0085 4.84892 15.3937 6.54722V0.76173C15.3937 0.341052 15.0527 0 14.632 0Z"
                              fill="#2670A7"></path>
                          </svg>
                        </div>
                        <div class="impact-content">
                          <div class="impact-label">Impact</div>
                          <div class="impact-value">Digital Lending Transformation</div>
                        </div>
                      </div>
                    </div>
                    <div class="impact_text">
                      <p class="quote">We were looking to move away from fragmented, manual processes—and SysArc made
                        that transition seamless. Today, over 95% of our retail and MSME loan applications are processed
                        digitally.

                        The improvement in turnaround time and customer experience has been immediate and measurable.
                      </p>
                    </div>

                    <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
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
                      <p class="quote">Managing grant processing across 800+ banks used to be slow and difficult to
                        control. With SysArc
                        Infomatix, what once took weeks is now completed within hours.
                        More importantly, we now have complete visibility and control across the entire network.</p>
                    </div>

                    <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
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
                      <p class="quote">Speed was important for us—but not at the cost of governance. SysArc delivered
                        both. We’ve significantly reduced processing time while strengthening audit trails, compliance,
                        and operational transparency across all our lending workflows.</p>
                    </div>

                    <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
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
                      <p class="quote">Over 96% of all Retail, Micro, Small, Medium & Enterprise loan applications are
                        processed through LAPS.</p>
                    </div>

                    <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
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
                      <p class="quote">LAPS reduced the first time Home Buyer Grant processing from several weeks to few
                        hours. Thanks to LAPS, we have complete control over the grant program that spans across a
                        network of 800 commercial banks.</p>
                    </div>

                    <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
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
                          <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26"
                            fill="none">
                            <path
                              d="M23.1993 10.1974C21.9186 10.1974 20.8366 11.0616 20.5039 12.2372H16.9175V13.7606H20.5039C21.4361 16.8467 25.9294 16.2577 26.0007 12.9989C26.0007 11.4542 24.744 10.1974 23.1993 10.1974ZM23.1993 17.9485C21.9186 17.9485 20.8366 18.8126 20.5039 19.9882H19.5006L17.2815 17.0293C17.1894 16.9069 17.0626 16.8151 16.9175 16.766V19.0831L18.5104 21.207C18.6543 21.3988 18.88 21.5117 19.1198 21.5117H20.5039C21.4361 24.5977 25.9294 24.0087 26.0007 20.7499C26.0007 19.2052 24.744 17.9485 23.1993 17.9485ZM7.64305 12.9989C7.59084 16.925 11.9262 19.5904 15.3941 17.791V8.20681C11.9256 6.40704 7.59064 9.07366 7.64305 12.9989ZM17.2815 8.96854L19.5006 6.00957H20.5039C21.4356 9.09519 25.9294 8.50698 26.0007 5.24779C25.9291 1.98809 21.4351 1.40105 20.5039 4.48611H19.1198C19.0015 4.48612 18.8849 4.51365 18.7791 4.56653C18.6734 4.61942 18.5814 4.6962 18.5104 4.7908L16.9175 6.91466V9.23184C17.0626 9.18269 17.1894 9.09092 17.2815 8.96854Z"
                              fill="#2670A7"></path>
                            <path
                              d="M14.632 0H11.3684C11.1827 2.98358e-06 11.0035 0.0678201 10.8643 0.190705C10.7251 0.313591 10.6355 0.483083 10.6125 0.667326L10.3481 2.78438C9.40195 3.02896 8.4949 3.40526 7.65351 3.90224L5.96775 2.59105C5.82121 2.47705 5.63807 2.4205 5.45276 2.43203C5.26745 2.44356 5.09273 2.52237 4.96145 2.65366L2.65366 4.9614C2.52239 5.09268 2.44358 5.26738 2.43204 5.45267C2.4205 5.63797 2.47703 5.8211 2.591 5.96765L3.90224 7.65351C3.40537 8.49494 3.02908 9.40196 2.78438 10.348L0.667276 10.6125C0.483041 10.6355 0.313561 10.725 0.190686 10.8642C0.0678114 11.0034 1.43644e-06 11.1827 0 11.3684L0 14.632C2.98358e-06 14.8177 0.0678201 14.997 0.190705 15.1362C0.313591 15.2754 0.483083 15.3649 0.667326 15.3879L2.78443 15.6524C3.02914 16.5984 3.40543 17.5054 3.90229 18.3469L2.59105 20.0327C2.47706 20.1793 2.42052 20.3624 2.43206 20.5477C2.4436 20.733 2.52242 20.9077 2.65372 21.039L4.96145 23.3467C5.09272 23.478 5.26744 23.5569 5.45276 23.5684C5.63807 23.5799 5.82121 23.5234 5.96775 23.4093L7.65351 22.0981C8.4949 22.5951 9.40195 22.9714 10.3481 23.216L10.6125 25.3331C10.6355 25.5173 10.7251 25.6868 10.8643 25.8097C11.0034 25.9326 11.1827 26.0004 11.3684 26.0004H14.632C15.0527 26.0004 15.3937 25.6593 15.3937 25.2387V19.4531C11.0078 21.1506 6.04793 17.7228 6.11928 13.0001C6.04768 8.27843 11.0085 4.84892 15.3937 6.54722V0.76173C15.3937 0.341052 15.0527 0 14.632 0Z"
                              fill="#2670A7"></path>
                          </svg>
                        </div>
                        <div class="impact-content">
                          <div class="impact-label">Impact</div>
                          <div class="impact-value">Digital Lending Transformation</div>
                        </div>
                      </div>
                    </div>
                    <div class="impact_text">
                      <p class="quote">We were looking to move away from fragmented, manual processes—and SysArc made
                        that transition seamless. Today, over 95% of our retail and MSME loan applications are processed
                        digitally.

                        The improvement in turnaround time and customer experience has been immediate and measurable.
                      </p>
                    </div>

                    <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                  </div>
                </div>
              </div>
            </div><!-- /slide 2 -->

          </div>
          <!-- Prev -->
          <button class="carousel-control-prev" type="button" data-bs-target="#testiCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>

          <!-- Next -->
          <button class="carousel-control-next" type="button" data-bs-target="#testiCarousel" data-bs-slide="next">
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
            <h2 class="section-title mb-1">Case <span>Study</span></h2>
            <p style="font-size:0.85rem;color:var(--muted);margin:0;">Explore real-world success stories showcasing how
              our solutions delivered measurable results for clients.</p>
          </div>
          <a href="https://sysarcinfomatix.com/case-studies/" class="btn btn-see-all">See All</a>
        </div>

        <div class="row g-4">

          <div class="col-sm-6 col-lg-4 col-md-6">
            <div class="blog-card blog-card-height-auto">
              <img src="images/loan-approved.jpg" alt="Blog 1" />
              <div class="blog-meta">
                <h3 class="blog-card-header"><a class="title"
                    href="post-lendperfect-retail-case-study.html">LEND<i>perfect</i> Suite – Case Study</a></h3>
              </div>
            </div>
          </div>

          <!-- <div class="col-lg-4 col-md-6">
            <div class="blog-card blog-card-height-auto">
              <img src="images/img1.jpg" alt="Blog 1" />
              <div class="blog-meta">
                <h3 class="blog-card-header"><a class="title"
                    href="post-lendperfect-retail-case-study.html">LEND<i>perfect</i> Retail – Case Study</a></h3>
              </div>
            </div>
          </div> -->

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
                  <label for="exampleFormControlInput1" class="form-label">FIRST NAME <sup
                      class="mandatory">*</sup></label>
                  <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="" aria-label="" aria-describedby="">
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="exampleFormControlInput1" class="form-label">LAST NAME <sup
                      class="mandatory">*</sup></label>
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
                  <label for="exampleFormControlInput1" class="form-label">PHONE NUMBER <sup
                      class="mandatory">*</sup></label>
                  <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="" aria-label="" aria-describedby="">
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="exampleFormControlInput1" class="form-label">EMAIL ADDRESS <sup
                      class="mandatory">*</sup></label>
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
                  <label for="exampleFormControlInput1" class="form-label">COMPANY NAME <sup
                      class="mandatory">*</sup></label>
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
                  <label for="exampleFormControlInput1" class="form-label">COMMENT <sup
                      class="mandatory">*</sup></label>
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

<!-- Functions Card Navigation Script -->
<script>
(function() {
  const CARD_HEIGHT = 158; // Card height + gap
  const TOTAL_CARDS = 4;
  
  document.querySelectorAll('.functions_cards_viewport').forEach((viewport) => {
    const track = viewport.querySelector('.functions_cards_track, .functions_cards_track_reverse');
    const upBtn = viewport.querySelector('.functions_nav_arrow_up .functions_nav_btn');
    const downBtn = viewport.querySelector('.functions_nav_arrow_down .functions_nav_btn');
    const cards = track.querySelectorAll('.functions_card');
    const isScrollUp = viewport.classList.contains('functions_scroll_up');
    
    let currentIndex = 0;
    
    // Navigate to specific card index
    function goToCard(index) {
      // Stop CSS animation
      track.style.animation = 'none';
      
      // Calculate target position
      const targetPos = -(index * CARD_HEIGHT);
      
      // Apply smooth transition
      track.style.transition = 'transform 0.4s ease-out';
      track.style.transform = `translateY(${targetPos}px)`;
      
      currentIndex = index;
      
      // Resume CSS animation after 2.5 seconds
      setTimeout(() => {
        track.style.transition = 'none';
        track.style.transform = '';
        
        // Resume with correct animation
        if (isScrollUp) {
          track.style.animation = 'verticalScrollUp 24s linear infinite';
        } else {
          track.style.animation = 'verticalScrollDown 24s linear infinite';
        }
      }, 2500);
    }
    
    // Navigate up (show previous card)
    function navigateUp() {
      currentIndex = (currentIndex - 1 + TOTAL_CARDS) % TOTAL_CARDS;
      goToCard(currentIndex);
    }
    
    // Navigate down (show next card)
    function navigateDown() {
      currentIndex = (currentIndex + 1) % TOTAL_CARDS;
      goToCard(currentIndex);
    }
    
    // Arrow click handlers
    upBtn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      navigateUp();
    });
    
    downBtn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      navigateDown();
    });
    
    // Pause animation on card hover
    cards.forEach((card) => {
      card.addEventListener('mouseenter', () => {
        track.style.animationPlayState = 'paused';
      });
      card.addEventListener('mouseleave', () => {
        track.style.animationPlayState = 'running';
      });
    });
  });
})();
</script>

<!-- Bootstrap 5 JS -->
<script src="js/carousel-logo.js"></script>

<script>
  AOS.init();
</script>