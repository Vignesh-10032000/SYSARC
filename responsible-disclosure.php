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
  <title>Sysarc Infomatix – Responsible Disclosure</title>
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

<section class="subpage_banner">
    <div class="banner_content">
        <h1>Responsible Disclosure</h1>
        <p>We value security and encourage ethical reporting of vulnerabilities to help keep our systems safe and trustworthy for everyone.</p>
    </div>
    <div class="subpage_banner_bottom"></div>
</section>

<!-- ================================================================
      Sub Page Banner End
================================================================ -->

<section class="policy_section">
    <div class="container">
        <div class="policy_content">
            <p>At SysArc, we consider the security of our systems - our network and our products - extremely important. Despite our efforts for effective security of our systems, a weak spot is possible. If you have found a weak spot in one of our systems, please let us know straightaway so we can take appropriate measures as quickly as possible.</p>
            <p><b>Weak spots can be discovered in two ways:</b> coincidently as part of the regular use of the digital environment or intentionally by looking for a security vulnerability (with automated tools). Our responsible disclosure policy is not an invitation to actively scan our corporate network to discover vulnerabilities. We would like to work with you to better protect our customers and our systems.</p>
            <h2>We ask you to</h2>
            <ul>
                <li>Email your findings as soon as possible to itsupport@sysarcinfomatix.com not to abuse the problem by, for example, downloading more data than is necessary to demonstrate the leak or to view, delete or modify data from third parties.</li>
                <li>Not share the problem with others until it is resolved and promptly delete any confidential information which may have been obtained through the leak.</li>
                <li>Not to use hacking tools that adversely affect the availability of our systems such as SPAM or DDOS tools; provide sufficient information to reproduce the problem to ensure we can resolve it as quickly as possible. Usually, the IP address or URL of the affected system and a description of the  vulnerability is sufficient, but more complex vulnerabilities may require more.</li>
                <li>We will respond to your report within 30 business days with our assessment of the report and an expected resolution date; if you have adhered to the above conditions, we will not take legal action against you regarding the report.</li>
                <li>We will treat your report confidentially and will not share your personal information with third parties without your permission unless this is necessary to comply with a legal obligation. Reporting under a pseudonym is possible.</li>
                <li>We will keep you informed of the progress of solving the problem; however, we cannot offer any reward for the report of an unknown security issue. We strive to resolve all issues as quickly as possible.</li>
            </ul>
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



</body>
</html>

<!-- Bootstrap 5 JS -->
 <script src="js/carousel-logo.js"></script>

<script>
  AOS.init();
</script>