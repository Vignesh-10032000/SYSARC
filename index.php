
<?php
//require_once 'D:/xampp-new/htdocs/sysarcinfomatix_local/wp-load.php';
  //require_once '/public_html/wp-load.php';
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
  <title>Sysarc Infomatix – World-Class Lending Solutions</title>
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
     HERO BANNER CAROUSEL
================================================================ -->
<section id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators" style="bottom:-2px">
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
  </div>

  <div class="carousel-inner">

  

    <!-- Slide 2 -->
    <div class="carousel-item active">
      <div class="hero-slide">
        <div class="container">
          <div class="row ">
            <div class="col-lg-6 col-md-7">
              <div class="banner_left">
                  <h1>The Next-Gen Al-Driven Digital Lending Suite</h1>
                  <h5 class="mb-3">Future-Ready | Compliant | Scalable</h5>
                  <p>Enhancing, your customer experience with next generation lending solutions</p>
                  <div class="d-flex flex-wrap gap-2">
                    <a href="contact-us.html" class="btn btn-hero-primary dance-btn">Get a Demo</a>
                    
                    <a href="lendperfect-suite.html" class="btn btn-hero-outline dance-btn">Know More</a>
                  </div>
              </div>
            </div>
            <div class="col-lg-6 col-md-5 mt-4 mt-md-0" style="position:relative;">

              <div class="banner_round">
                <div class="banner_round_BG">
                  <img src="images/banner_round_1.svg" alt="banner_round_1" />
                </div>
              
                <div class="badge-orbit">
                    <div class="badge badge-1"><b>55</b> Clients</div>
                    <div class="badge badge-2"><b>90%</b> PSU Banks</div>
                    <div class="badge badge-3"><b>28 Yrs.</b> Experience</div>
                    <div class="badge badge-4"><b>Global</b> Presence</div>
                </div>
                
              </div>

         
            </div>
          </div>
        </div>
      </div>
    </div><!-- /slide 2 -->

    <!-- Slide 3 -->
    <div class="carousel-item">
      <div class="hero-slide">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-lg-6 col-md-7">
              <span class="hero-badge">Loan Monitoring</span>
              <h2>Smart <span>NPA Monitoring</span> &amp; Credit Surveillance</h2>
              <p>Proactive monitoring with real-time alerts, NPI tracking, and early warning signals to mitigate risk effectively.</p>
              <div class="d-flex flex-wrap gap-2">
                <!-- <a href="#" class="btn btn-hero-primary dance-btn" banner_demo>Get a Demo</a> -->
                <button onclick="window.location.href='contact-us.html'" type="button" class="btn btn-hero-primary dance-btn" data-bs-toggle="modal" >
                  Open Popup
                </button>
                
                <a href="lendperfect-suite.html" class="btn btn-hero-outline dance-btn">Know More</a>
              </div>
            </div>
            <div class="col-lg-6 col-md-5 mt-4 mt-md-0" style="position:relative;">
              <div class="hero-img-wrap">
                <div class="ring ring-1"></div>
                <div class="ring ring-2"></div>
                <img src="images/banner_right_1.jpg" alt="banner_right_1" />
              </div>
              <span class="stat-pill pill-exp"><i class="bi bi-shield-check si-icon"></i>100k+ Daily Apps</span>
              <span class="stat-pill pill-clients"><i class="bi bi-graph-up si-icon"></i>2500+ Man Years</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /slide 3 -->

  </div>

 
</section>


<!-- ================================================================
     LOGO TICKER (partner banks)
================================================================ -->
<div class="logo-ticker-section">

    <div id="logoCarousel" class="logo-carousel ">

      <!-- Prev -->
      <button class="carousel-control-prev" type="button" aria-label="Previous">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      </button>

      <!-- Viewport + Track -->
      <div class="logos-viewport">
        <div class="logos-track home_logo_list" id="logosTrack">
          <span class="logo-item" aria-label="lexioCapital_logo">
            <img src="images/logos/lexioCapital_logo.png" alt="lexioCapital_logo" />
          </span>
          <span class="logo-item" aria-label="adcb_logo">
            <img src="images/logos/adcb_logo.jpg" alt="adcb_logo" />
          </span>
          <span class="logo-item" aria-label="almasraf_logo">
            <img src="images/logos/almasraf_logo.jpg" alt="almasraf_logo" />
          </span>
          <span class="logo-item" aria-label="axis-bank-logo">
            <img src="images/logos/axis-bank-logo.jpg" alt="axis-bank-logo" />
          </span>
          <span class="logo-item" aria-label="canara-bank">
            <img src="images/logos/canara-bank.jpg" alt="canara-bank" />
          </span>
          <span class="logo-item" aria-label="capitalMerchants_logo">
            <img src="images/logos/capitalMerchants_logo.jpg" alt="capitalMerchants_logo" />
          </span>
          <span class="logo-item" aria-label="central-bank-of-india">
            <img src="images/logos/central-bank-of-india.jpg" alt="central-bank-of-india" />
          </span>
          <span class="logo-item" aria-label="Corpository_logo">
            <img src="images/logos/Corpository_logo.png" alt="Corpository_logo" />
          </span>
          <span class="logo-item" aria-label="Crime-check_logo">
            <img src="images/logos/Crime-check_logo.png" alt="Crime-check_logo" />
          </span>
          <span class="logo-item" aria-label="csbbank">
            <img src="images/logos/csbbank.jpg" alt="csbbank" />
          </span>

          <span class="logo-item" aria-label="cube-logo">
            <img src="images/logos/cube-logo.jpg" alt="cube-logo" />
          </span>
          <span class="logo-item" aria-label="dhanlaxmi-bank">
            <img src="images/logos/dhanlaxmi-bank.jpg" alt="dhanlaxmi-bank" />
          </span>
          <span class="logo-item" aria-label="easternbank_logo">
            <img src="images/logos/easternbank_logo.jpg" alt="easternbank_logo" />
          </span>
          <span class="logo-item" aria-label="Federal_bank_India">
            <img src="images/logos/Federal_bank_India.svg" alt="Federal_bank_India" />
          </span>
          
          <span class="logo-item" aria-label="fhlbank_atlanta">
            <img src="images/logos/fhlbank_atlanta.png" alt="fhlbank_atlanta" />
          </span>
          <span class="logo-item" aria-label="fhlbank_indianapolis">
            <img src="images/logos/fhlbank_indianapolis.jpg" alt="fhlbank_indianapolis" />
          </span>
          <span class="logo-item" aria-label="highPoint_logo">
            <img src="images/logos/highPoint_logo.jpg" alt="highPoint_logo" />
          </span>
          <span class="logo-item" aria-label="idbi_logo">
            <img src="images/logos/idbi_logo.jpeg" alt="idbi_logo" />
          </span>
          <span class="logo-item" aria-label="janasmall">
            <img src="images/logos/janasmall.jpg" alt="janasmall" />
          </span>
          <span class="logo-item" aria-label="kgb-logo">
            <img src="images/logos/kgb-logo.jpg" alt="kgb-logo" />
          </span>
        </div>
      </div>

      <!-- Next -->
      <button class="carousel-control-next" type="button" aria-label="Next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
      </button>
    </div>

</div>


<!-- ================================================================
     OUR SOLUTIONS
================================================================ -->
<section class="solutions-section">
  <div class="container">
    <div class="">
      <span class="section-label">Our Solutions</span>
      <h2 class="section-title">Smart <b>Solutions</b> for Smarter <b>Lending</b></h2>
    </div>

    <div class="row g-4">

      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6" data-scroll="" data-aos="fade-up" data-aos-delay="0">
        <div class="sol-card">
          <div class="sol-icon">
            <img src="images/sol-icon1.svg" alt="sol-icon1">
          </div>
          <h5>Loan Origination</h5>
          <h6>Retail | Agri | MSME | Corporate</h6>
          <p>End-to-end unified digital loan origination across Retail, Agri, MSME, and Corporate for faster streamlined approvals.</p>
          <a href="lendperfect-loan-origination-software.html">Read More →</a>
        </div>
      </div>

      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6" data-scroll="" data-aos="fade-up" data-aos-delay="20">
        <div class="sol-card">
          <div class="sol-icon">
            <img src="images/sol-icon4.svg" alt="sol-icon4">
          </div>
          <h5>Digital Lending</h5>
          <h6>Online & Mobility Lending</h6>
          <p>Zero-touch digital lending with paperless processing via web and mobile platforms.</p>
          <a href="digital_lending_platform--Online.html">Read More →</a>
        </div>
      </div>

      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6" data-scroll="" data-aos="fade-up" data-aos-delay="30">
        <div class="sol-card">
          <div class="sol-icon">
            <img src="images/sol-icon5.svg" alt="sol-icon5">
          </div>
          <h5>Loan Monitoring</h5>
          <h6>NPA | EWS | Credit Monitoring</h6>
          <p>Proactive monitoring with real-time alerts, NPA tracking, and early warning signals to mitigate risk.</p>
          <a href="loan_monitoring_solutions--credit-monitoring.html">Read More →</a>
        </div>
      </div>

      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6" data-scroll="" data-aos="fade-up" data-aos-delay="40">
        <div class="sol-card">
          <div class="sol-icon">
            <img src="images/sol-icon2.svg" alt="sol-icon2">
          </div>
          <h5>Standard LMS</h5>
          <h6>Loan Management</h6>
          <p>Comprehensive loan servicing platform ensuring simplified operations, compliance, and customer satisfaction.</p>
          <a href="standard--loan-management-system.html">Read More →</a>
        </div>
      </div>

      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6"  data-scroll="" data-aos="fade-up" data-aos-delay="50">
        <div class="sol-card">
          <div class="sol-icon">
            <img src="images/sol-icon7.svg" alt="sol-icon7">
          </div>
          <h5>API BUS</h5>
          <h6>Integration Across Platforms</h6>
          <p>Seamless connectivity across core banking, third-party, and digital platforms through robust APIs.</p>
          <a href="https://connectperfect.io/">Read More →</a>
        </div>
      </div>

      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6"  data-scroll="" data-aos="fade-up" data-aos-delay="60">
        <div class="sol-card">
          <div class="sol-icon">
            <img src="images/sol-icon8.svg" alt="sol-icon8">
          </div>
          <h5>Dealer Management</h5>
          <h6></h6>
          <p>Digitized dealer onboarding, loan initiation, and credit management for faster financing decisions.</p>
          <a href="javascript:void();">Read More →</a>
        </div>
      </div>

      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6"  data-scroll="" data-aos="fade-up" data-aos-delay="70">
        <div class="sol-card">
          <div class="sol-icon">
            <img src="images/sol-icon3.svg" alt="sol-icon3">
          </div>
          <h5>Locker Management</h5>
          <h6></h6>
          <p>Smart, secure, automated locker management for banks and customer convenience.</p>
          <a href="safe.html">Read More →</a>
        </div>
      </div>

      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6"  data-scroll="" data-aos="fade-up" data-aos-delay="80">
        <div class="sol-card">
          <div class="sol-icon">
            <img src="images/sol-icon6.svg" alt="sol-icon6">
          </div>
          <h5>Merchant Cash Advance</h5>
          <h6></h6>
          <p>Fast, flexible working capital finance designed to empower merchants and small businesses.</p>
          <a href="fundperfect.html">Read More →</a>
        </div>
      </div>

    </div>
  </div>
</section>

 



<!-- ================================================================
     WHY CHOOSE US
================================================================ -->
<section class="why-section">
  <div class="whyChooseUs">
    <div class="container">
      <div class="row align-items-start g-5">

        <!-- Left text -->
        <div class="col-lg-6">
          <span class="section-label">Why Sysarc</span>
          <h2 class="section-title mb-3">Why <b>55+</b> Banks and Financial Institutions <b>Choose SysArc</b></h2>
          <p class="why_left_content">
            When banks choose a lending technology partner, they're not just buying software — they're betting their credit operations on it. SysArc has earned the trust of India's leading PSU banks, private banks, cooperative banks, and international financial institutions since 1997.
          </p>
          <p class="why_left_content" >
            Our focus has always been singular: make lending faster, safer, and more profitable for the institutions that depend on it.
          </p>
          <a href="company.html" class="btn btn-hero-primary">Know More About Us</a>
        </div>

        <!-- Right items -->
        <div class="col-lg-6">
          <div class="ChooseUsScrollbar">
            <div class="whyChooseUsCard">
              <div class="whyChooseUsCard_left">
                <img src="images/domain-expertise.svg" alt="domain-expertise">
              </div>
              <div class="whyChooseUsCard_right">
                <h5>Domain Expertise</h5>
                <p>Over two decades of proven domain expertise in banking solutions.</p>
              </div>
            </div>

            <div class="whyChooseUsCard">
              <div class="whyChooseUsCard_left">
                <img src="images/loyality.svg" alt="loyality">
              </div>
              <div class="whyChooseUsCard_right">
                <h5>Loyalty</h5>
                <p>95% customer retention rate.</p>
              </div>
            </div>

            <div class="whyChooseUsCard">
              <div class="whyChooseUsCard_left">
                <img src="images/valued-workculture.svg" alt="valued-workculture">
              </div>
              <div class="whyChooseUsCard_right">
                <h5>Valued Work Culture</h5>
                <p>Befitting work environment to promote extensive learning, research and development programs.</p>
              </div>
            </div>

            <div class="whyChooseUsCard">
              <div class="whyChooseUsCard_left">
                <img src="images/empowered.svg" alt="empowered">
              </div>
              <div class="whyChooseUsCard_right">
                <h5>Empowered Workforce</h5>
                <p>Employs highly skilled workforce and gets the job done.</p>
              </div>
            </div>

            <div class="whyChooseUsCard">
              <div class="whyChooseUsCard_left">
                <img src="images/reliability.svg" alt="reliability">
              </div>
              <div class="whyChooseUsCard_right">
                <h5>Reliability</h5>
                <p>Timely and stringent adherence to SLAs.</p>
              </div>
            </div>
          </div>
          
        </div>

      </div>
    </div>
  </div>
</section>


<!-- ================================================================
     STATS BAND
================================================================ -->
<section class="stats-band">
  <div class="our-growth">
    <div class="container">
      <div class="text-center">
        <h3 class="our-growth-heading">
          Established and Growing
        </h3>
      </div>
      <div class="row g-4 text-center">
        <div class="col-xs-6 col-sm-6 col-md-4 col-lg-3 ">
          <div class="experience-card">
            <img src="images/experience.svg" alt="experience">
            <h2 class="count" data-target="27">27</h2>
            <p>Years of Expertise</p>
          </div>
        </div>
        <div class="col-xs-6 col-sm-6 col-md-4 col-lg-3 ">
          <div class="experience-card">
            <img src="images/target-icon.svg" alt="target-icon">
            <h2 class="count" data-target="2500">2500+</h2>
            <p>Man Years</p>
          </div>
        </div>
        <div class="col-xs-6 col-sm-6 col-md-4 col-lg-3 ">
          <div class="experience-card">
            <img src="images/implementations-icon.svg" alt="implementations-icon">
            
            <h2 class="count" data-target="350">350+</h2>
            <p>Implementations</p>
          </div>
        </div>
        <div class="col-xs-6 col-sm-6 col-md-4 col-lg-3 ">
          <div class="experience-card">
            <img src="images/app-landed.svg" alt="app-landed">
            <h2 class="count" data-target="300">300K+</h2>
            <p>Applications Processed Daily</p>
          </div>
        </div>
        <div class="col-xs-6 col-sm-6 col-md-4 col-lg-3 ">
          <div class="experience-card">
            <img src="images/happy-customer.svg" alt="happy-customer">
            
            <h2 class="count" data-target="2500">2500+</h2>
            <p>Satisfied Customers</p>
          </div>
        </div>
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
                      <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 44 44" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M11.1599 0C11.5975 0 12.0171 0.17384 12.3265 0.483278C12.636 0.792716 12.8098 1.2124 12.8098 1.65001V2.75002H24.0269V1.65001C24.0269 1.2124 24.2007 0.792716 24.5101 0.483278C24.8195 0.17384 25.2392 0 25.6768 0C26.1143 0 26.534 0.17384 26.8434 0.483278C27.1528 0.792716 27.3267 1.2124 27.3267 1.65001V2.75002H28.5982C30.7861 2.75002 32.8844 3.61923 34.4314 5.16641C35.9785 6.7136 36.8476 8.81204 36.8476 11.0001V19.5032C38.66 20.4083 40.2344 21.7268 41.4437 23.3522C42.653 24.9775 43.4635 26.8644 43.8098 28.8606C44.156 30.8567 44.0284 32.9063 43.4371 34.8441C42.8458 36.7819 41.8075 38.5536 40.4059 40.0163C39.0042 41.4791 37.2785 42.5919 35.3678 43.2652C33.4571 43.9385 31.4149 44.1533 29.406 43.8923C27.397 43.6313 25.4775 42.9018 23.8022 41.7627C22.1269 40.6236 20.7428 39.1067 19.7613 37.3343H8.24947C6.06158 37.3343 3.96329 36.4651 2.41621 34.9179C0.869138 33.3708 0 31.2723 0 29.0843V11.0001C0 8.81204 0.869138 6.7136 2.41621 5.16641C3.96329 3.61923 6.06158 2.75002 8.24947 2.75002H9.50999V1.65001C9.50999 1.2124 9.68382 0.792716 9.99324 0.483278C10.3027 0.17384 10.7223 0 11.1599 0ZM9.50999 6.05005H8.24947C6.9375 6.05005 5.67919 6.57097 4.75107 7.49833C3.82295 8.42569 3.30096 9.68363 3.29979 10.9957H33.5479C33.5467 9.68363 33.0247 8.42569 32.0966 7.49833C31.1685 6.57097 29.9102 6.05005 28.5982 6.05005H27.3267V6.60006C27.3267 7.03767 27.1528 7.45736 26.8434 7.76679C26.534 8.07623 26.1143 8.25007 25.6768 8.25007C25.2392 8.25007 24.8195 8.07623 24.5101 7.76679C24.2007 7.45736 24.0269 7.03767 24.0269 6.60006V6.05005H12.8098V6.60006C12.8098 7.03767 12.636 7.45736 12.3265 7.76679C12.0171 8.07623 11.5975 8.25007 11.1599 8.25007C10.7223 8.25007 10.3027 8.07623 9.99324 7.76679C9.68382 7.45736 9.50999 7.03767 9.50999 6.60006V6.05005ZM33.5479 14.2957H3.29979V29.0865C3.29979 30.3993 3.82127 31.6584 4.74952 32.5867C5.67776 33.515 6.93674 34.0365 8.24947 34.0365H18.4898C17.9954 31.934 18.0355 29.741 18.6065 27.658C19.1775 25.5749 20.2612 23.6681 21.7587 22.1117C23.2562 20.5552 25.1197 19.3988 27.179 18.7479C29.2384 18.097 31.428 17.9724 33.5479 18.3856V14.2957ZM31.0774 21.4502C29.8008 21.4309 28.5332 21.6657 27.3482 22.1409C26.1632 22.6161 25.0845 23.3222 24.175 24.2182C23.2654 25.1142 22.5431 26.1822 22.05 27.3599C21.557 28.5377 21.3031 29.8018 21.3031 31.0786C21.3031 32.3554 21.557 33.6194 22.05 34.7972C22.5431 35.975 23.2654 37.0429 24.175 37.9389C25.0845 38.8349 26.1632 39.541 27.3482 40.0163C28.5332 40.4915 29.8008 40.7263 31.0774 40.707C33.6056 40.6687 36.0174 39.6375 37.7917 37.836C39.5661 36.0345 40.5607 33.6073 40.5607 31.0786C40.5607 28.5499 39.5661 26.1227 37.7917 24.3212C36.0174 22.5196 33.6056 21.4884 31.0774 21.4502ZM31.0774 25.5202C31.515 25.5202 31.9347 25.6941 32.2441 26.0035C32.5535 26.3129 32.7273 26.7326 32.7273 27.1702V30.4571L35.6487 33.3787C35.9494 33.6897 36.1159 34.1065 36.1124 34.5391C36.1088 34.9717 35.9355 35.3857 35.6297 35.6917C35.324 35.9978 34.9102 36.1715 34.4776 36.1755C34.045 36.1795 33.6282 36.0133 33.3169 35.7129L30.2327 32.6307C29.9773 32.3753 29.7748 32.0721 29.6367 31.7384C29.4985 31.4047 29.4275 31.047 29.4275 30.6859V27.1702C29.4275 26.7326 29.6014 26.3129 29.9108 26.0035C30.2202 25.6941 30.6398 25.5202 31.0774 25.5202Z" fill="#2670A7"></path></svg>
                    </div>
                    <div class="impact-content">
                        <div class="impact-label">Impact</div>
                        <div class="impact-value">From Weeks to Hours at Scale</div>
                    </div>
                  </div>
                </div>
                <div class="impact_text">
                  <p class="quote">Managing grant processing across 800+ banks used to be slow and difficult to control. With SysArc Infomatix, what once took weeks is now completed within hours. 
                                   More importantly, we now have complete visibility and control across the entire network.</p>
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
                      <img src="images/feedback-icon3.png" alt="feedback-icon3">
                    </div>
                    <div class="tl-info">
                      <div class="name">Chief Risk Officer, Financial Institution</div>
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
                      <svg xmlns="http://www.w3.org/2000/svg" width="47" height="47" viewBox="0 0 47 47" fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M23.4995 0.902344L34.7976 8.87012L46.0945 16.837H46.0962V20.2148H0.90332V16.837H0.904601L12.2014 8.87012L23.4995 0.902344ZM23.4995 8.7497C25.097 8.7497 26.3922 10.0449 26.3922 11.6423C26.3922 13.2398 25.097 14.535 23.4995 14.535C21.902 14.535 20.6069 13.2398 20.6069 11.6423C20.6069 10.0449 21.902 8.7497 23.4995 8.7497Z" fill="#2670A7"></path><path d="M24.0186 0.164169L35.3167 8.13194L46.5589 16.0604C46.8232 16.2184 47 16.5071 47 16.8368V20.2145C47 20.7132 46.5952 21.1181 46.0964 21.1181H0.903575C0.404815 21.1181 0 20.7132 0 20.2145V16.8368C0 16.5079 0.175932 16.2197 0.43855 16.0617L11.6829 8.13194L22.981 0.164169C23.3008 -0.0608709 23.7163 -0.0484874 24.0186 0.164169ZM34.2791 9.60773L23.4998 2.00591L12.7205 9.60773L1.80715 17.3043V19.3109H45.1928V17.3043L34.2791 9.60773Z" fill="#2670A7"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M0.90332 41.209H46.0962V46.3725H0.90332V41.209Z" fill="#2670A7"></path><path fill-rule="evenodd" clip-rule="evenodd" d="M4.59642 23.1895H8.69411C9.09337 23.1895 9.41748 23.4777 9.41748 23.833V37.6607C9.41748 38.016 9.09337 38.3043 8.69411 38.3043H4.59642C4.19716 38.3043 3.87305 38.016 3.87305 37.6607V23.833C3.87305 23.4777 4.19716 23.1895 4.59642 23.1895ZM27.0692 23.1895H31.1669C31.5662 23.1895 31.8903 23.4777 31.8903 23.833V37.6607C31.8903 38.016 31.5662 38.3043 31.1669 38.3043H27.0692C26.67 38.3043 26.3458 38.016 26.3458 37.6607V23.833C26.3458 23.4777 26.67 23.1895 27.0692 23.1895ZM38.3058 23.1895H42.4035C42.8028 23.1895 43.1269 23.4777 43.1269 23.833V37.6607C43.1269 38.016 42.8028 38.3043 42.4035 38.3043H38.3058C37.9066 38.3043 37.5825 38.016 37.5825 37.6607V23.833C37.5825 23.4777 37.9066 23.1895 38.3058 23.1895ZM15.8326 23.1895H19.9303C20.3296 23.1895 20.6537 23.4777 20.6537 23.833V37.6607C20.6537 38.016 20.3296 38.3043 19.9303 38.3043H15.8326C15.4333 38.3043 15.1092 38.016 15.1092 37.6607V23.833C15.1092 23.4777 15.4333 23.1895 15.8326 23.1895Z" fill="#2670A7"></path></svg> 
                    </div>
                    <div class="impact-content">
                        <div class="impact-label">Impact</div>
                        <div class="impact-value">Faster Credit Decisions with Full Control</div>
                    </div>
                  </div>
                </div>
                <div class="impact_text">
                  <p class="quote">Speed was important for us—but not at the cost of governance. SysArc delivered both. We’ve significantly reduced processing time while strengthening audit trails, compliance, and operational transparency across all our lending workflows.
                </div>
                
                <div class="stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
              </div>
            </div>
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
                  <!-- <div class="testi-logo impact-box">
                    <div class="impact-icon">
                      <img src="images/ubi-logo-icon.jpg" alt="">
                    </div>
                    <div class="impact-content">
                        <div class="impact-label">Impact</div>
                        <div class="impact-value">Faster Credit Decisions with Full Control</div>
                    </div>
                  </div> -->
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
                  <!-- <div class="testi-logo impact-box">
                    <div class="impact-icon">
                      <img src="images/ubi-logo-icon.jpg" alt="">
                    </div>
                    <div class="impact-content">
                        <div class="impact-label">Impact</div>
                        <div class="impact-value">Faster Credit Decisions with Full Control</div>
                    </div>
                  </div> -->
                </div>
                <div class="impact_text">
                  <p class="quote">LAPS reduced the first time Home Buyer Grant processing from several weeks to few hours. Thanks to LAPS, we have complete control over the grant program that spans across a network of 800 commercial banks.</p>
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
     OUR CLIENTS AUTO-SLIDER
================================================================ -->

<section class="OurClients_section">
  <div class="">
    <div class="text-center mb-4">
       <h2 class="section-title">Our <span>Clients</span></h2>
      <p class="subtitle">Chosen by 100+ organizations to transform their lending journey.</p>
    </div>

    <div id="clientCarousel" class="carousel slide position-relative" data-bs-ride="carousel" data-bs-interval="2500" data-bs-pause="hover">
      <div class="carousel-inner">

        <!-- Slide 1 -->
        <div class="carousel-item active">
            <div class="carousel_item_inner">
              <div class="client-card"><img src="images/logos_slider/adcb-1.jpg" alt="ADCB"></div>
              <div class="client-card"><img src="images/logos_slider/almasraf.jpg" alt="Al Masraf"></div>
              <div class="client-card"><img src="images/logos_slider/canara-bank.jpg" alt="Canara Bank"></div>
              <div class="client-card"><img src="images/logos_slider/capitalMerchants.jpg" alt="Capital for Merchants"></div>
              <div class="client-card"><img src="images/logos_slider/dhanlaxmi-bank.jpg" alt="Dhanlaxmi Bank"></div>
              <div class="client-card"><img src="images/logos_slider/easternbank.jpg" alt="Eastern Bank"></div>
              <div class="client-card"><img src="images/logos_slider/fhl-bank.jpg" alt="FHL Bank"></div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
            <div class="carousel_item_inner">
              <div class="client-card"><img src="images/logos_slider/adcb-1.jpg" alt="ADCB"></div>
              <div class="client-card"><img src="images/logos_slider/almasraf.jpg" alt="Al Masraf"></div>
              <div class="client-card"><img src="images/logos_slider/canara-bank.jpg" alt="Canara Bank"></div>
              <div class="client-card"><img src="images/logos_slider/capitalMerchants.jpg" alt="Capital for Merchants"></div>
              <div class="client-card"><img src="images/logos_slider/dhanlaxmi-bank.jpg" alt="Dhanlaxmi Bank"></div>
              <div class="client-card"><img src="images/logos_slider/easternbank.jpg" alt="Eastern Bank"></div>
              <div class="client-card"><img src="images/logos_slider/fhl-bank.jpg" alt="FHL Bank"></div>
            </div>
        </div>

       

      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#clientCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#clientCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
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
        <h2 class="section-title mb-1">Company News &amp; Blog</h2>
        <p style="font-size:0.85rem;color:var(--muted);margin:0;">Stay updated with our latest news, product updates, and insights on the digital lending industry.</p>
      </div>
      <a href="https://sysarcinfomatix.com/blog/" class="btn btn-see-all">See All Posts</a>
    </div>

    <div class="row g-4">

	<?php
		$args = array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 3
		);

		$query = new WP_Query($args);

		if ($query->have_posts()) :

		while ($query->have_posts()) :
		$query->the_post();

		$image = get_the_post_thumbnail_url(get_the_ID(), 'full');
	?>

		<div class="col-sm-6 col-md-6 col-lg-4 col-xl-4">

			<a href="<?php the_permalink(); ?>">
				<div class="blog-card">

					<?php if ($image) { ?>
						<img src="<?php echo esc_url($image); ?>" alt="<?php the_title_attribute(); ?>"/>
					<?php } ?>

					<div class="blog-meta">

						<div class="d-flex align-items-center gap-3 mb-1">

							<span class="tag">
								<svg width="15px" height="15px" viewBox="0 0 24 24" fill="none">
									<path d="M5 21C5 17.134 8.13401 14 12 14C15.866 14 19 17.134 19 21M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z"
									stroke="#6b7280" stroke-width="2"/>
								</svg>

								<?php echo get_the_author(); ?>
							</span>


							<span class="date">
								<i class="bi bi-calendar3"></i>
								<?php echo get_the_date('d M Y'); ?>
							</span>

						</div>


						<h6>
							<?php the_title(); ?>
						</h6>


						<a href="<?php the_permalink(); ?>">
							Learn More →
						</a>


					</div>

				</div>
			</a>

		</div>


	<?php
		endwhile;

		wp_reset_postdata();

		endif;
	?>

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
                <a href="terms-and-conditions.html">Terms of Use</a>
              </li>
              <li>
                <a href="responsible-disclosure.html">Responsible disclosure</a>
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


<!-- Bootstrap 5 JS -->
 <script src="js/carousel-logo.js"></script>

<script>
  AOS.init();
</script>
</body>
</html>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const counters = document.querySelectorAll(".count");

  counters.forEach(counter => {
    const target = Number(counter.dataset.target);
    let current = 1;

    const duration = 4000; // 4 seconds
    const increment = (target - current) / (duration / 16);

    const updateCounter = () => {
      current += increment;

      if (current < target) {
        counter.textContent = Math.floor(current) + "+";
        requestAnimationFrame(updateCounter);
      } else {
        counter.textContent = target + "+";
      }
    };

    updateCounter();
  });
});
</script>

<!-- Button Trigger -->