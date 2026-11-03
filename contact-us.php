<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sysarc Infomatix – Contact Us</title>
  
  <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="css/style.css">
  <link rel="stylesheet" type="text/css" href="css/header_menu.css">
   

  <script src="js/bootstrap.bundle.min.js"></script>
 
  <script src="js/aos.js"></script>
  <script src="js/custom.js"></script>
  <script src="js/aplicationMenu.js"></script>

</head>

<style>
  /* Optional: add this if your site doesn't already style .error-msg / form status.
   Skip it if equivalent rules already exist in your stylesheet. */

.error-msg {
    /* display:none is now set inline in the HTML by default;
       script.js toggles it to 'block' on validation failure */
    color: #d9534f;
    font-size: 0.85rem;
    margin-top: 4px;
}

.form-control.is-invalid {
    border-color: #d9534f;
}

.form-status {
    margin-top: 15px;
    font-weight: 600;
    text-align: center;
}
.form-status.success {
    color: #28a745;
}
.form-status.error {
    color: #d9534f;
}

#submitBtn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

</style>
<script>
.then(data => {
    if (data.success) {
        formStatus.innerHTML = data.message;
        formStatus.style.display = 'block';

        // Hide after 1 minute
        setTimeout(function () {
            formStatus.style.display = 'none';
        }, 60000);
    }
});
</script>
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

<!-- <section class="contactpage_banner">
    <iframe
        src="https://www.google.com/maps/embed?pb=YOUR_MAP_URL"
        allowfullscreen=""
        loading="lazy">
    </iframe>
</section> -->

<section class="subpage_banner job-sidebar-inner">
    <div class="banner_content">
        <h1>Contact Us</h1>
        <p>Have questions or need assistance? we're here to help you every step of the way.</p>
    </div>
    <div class="subpage_banner_bottom"></div>
</section>



<section class="contactpage_section">
    <div class="container">
        <!-- <h1>Contact Us</h1>
        <p>Have questions or need assistance? we're here to help you every step of the way.</p> -->
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-6">
                    <div class="contactpage_left">
                        <ul class="contactpage_tab" id="" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="indian-tab" data-bs-toggle="pill" href="#ind_office" role="tab" aria-controls="ind_office" aria-selected="true">
                                    India Office
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="global-tab" data-bs-toggle="pill" href="#usa_office" role="tab" aria-controls="usa_office" aria-selected="false" tabindex="-1">
                                    USA Office
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="uae-tab" data-bs-toggle="pill" href="#uae_office" role="tab" aria-controls="uae_office" aria-selected="false" tabindex="-1">
                                    UAE Office
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade active show" id="ind_office" role="tabpanel" aria-labelledby="ind_office-tab">
                                <div class="officeAddress_section">
                                    <h3><span>India</span> Office</h3>
                                    <div class="officeAddress">
                                        <div class="officeAddress_left">
                                            <img src="images/marker-icon-blue.svg" alt="marker-icon-blue">
                                        </div>
                                        <div class="officeAddress_right">
                                            4th floor, Tower B, TECCI PARK, 173, Rajiv Gandhi Salai, OMR, Sholinganallur, Chennai, Tamil Nadu 600119.
                                        </div>
                                    </div>

                                    <h4 class="officeAddress_smallheading">Sales</h4>
                                    <div class="officeAddress">
                                        <div class="officeAddress_left">
                                            <img src="images/phone-icon-blue.svg" alt="phone-icon-blue">
                                        </div>
                                        <div class="officeAddress_right">
                                            <a href="tel:+917200369162">+91-7200369162</a>
                                        </div>
                                    </div>
                                    <div class="officeAddress">
                                        <div class="officeAddress_left">
                                            <img src="images/email-icon-blue.svg" alt="email-icon-blue">
                                        </div>
                                        <div class="officeAddress_right">
                                            <a href="mailto:sales@sysarcinfomatix.com">sales@sysarcinfomatix.com</a>
                                        </div>
                                    </div>

                                    <h4 class="officeAddress_smallheading">HR</h4>
                                    <div class="officeAddress">
                                        <div class="officeAddress_left">
                                            <img src="images/phone-icon-blue.svg" alt="phone-icon-blue">
                                        </div>
                                        <div class="officeAddress_right">
                                            <a href="tel:+917824055808">+91-7824055808</a>
                                        </div>
                                    </div>
                                    <div class="officeAddress">
                                        <div class="officeAddress_left">
                                            <img src="images/email-icon-blue.svg" alt="email-icon-blue">
                                        </div>
                                        <div class="officeAddress_right">
                                            <a href="mailto:hr@sysarcinfomatix.com">hr@sysarcinfomatix.com</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="usa_office" role="tabpanel" aria-labelledby="usa_office-tab">
                                <div class="officeAddress_section">
                                    <h3><span>USA</span> Office</h3>
                                    <div class="officeAddress">
                                        <div class="officeAddress_left">
                                            <img src="images/marker-icon-blue.svg" alt="marker-icon-blue">
                                        </div>
                                        <div class="officeAddress_right">
                                            2150, S Central Expressway Suite 200, McKinney, TX 75070
                                        </div>
                                    </div>
                                    <div class="officeAddress">
                                        <div class="officeAddress_left">
                                            <img src="images/phone-icon-blue.svg" alt="phone-icon-blue">
                                        </div>
                                        <div class="officeAddress_right">
                                            <a href="tel:+16787791718">+1 (678) 779 - 1718</a>
                                        </div>
                                    </div>
                                    <div class="officeAddress">
                                        <div class="officeAddress_left">
                                            <img src="images/email-icon-blue.svg" alt="email-icon-blue">
                                        </div>
                                        <div class="officeAddress_right">
                                            <a href="mailto:sysarc-marketing@sysarcinfomatix.com">sysarc-marketing@sysarcinfomatix.com</a>
                                        </div>
                                    </div>             
                                </div>
                            </div>
                            <div class="tab-pane fade" id="uae_office" role="tabpanel" aria-labelledby="uae_office-tab">
                                <div class="officeAddress_section">
                                    <h3><span>UAE</span> Office</h3>
                                    <div class="officeAddress">
                                        <div class="officeAddress_left">
                                            <img src="images/marker-icon-blue.svg" alt="marker-icon-blue">
                                        </div>
                                        <div class="officeAddress_right">
                                            Abu Dhabi - Zayed International Airport<br>Business Center 01, Flexi Desk
                                        </div>
                                    </div>
                                    <div class="officeAddress">
                                        <div class="officeAddress_left">
                                            <img src="images/phone-icon-blue.svg" alt="phone-icon-blue">
                                        </div>
                                        <div class="officeAddress_right">
                                            <a href="tel:+917823941313">+91-7823941313</a>
                                        </div>
                                    </div>
                                    <div class="officeAddress">
                                        <div class="officeAddress_left">
                                            <img src="images/email-icon-blue.svg" alt="email-icon-blue">
                                        </div>
                                        <div class="officeAddress_right">
                                            <a href="mailto:sysarc-marketing@sysarcinfomatix.com">sales@sysarcinfomatix.com</a>
                                        </div>
                                    </div>             
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="contactpage_right">
                        <form id="contactForm" novalidate>
                            <h3>Send us a message</h3>
                        
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input type="text" id="first_name" class="form-control" name="first_name" placeholder="First Name *" autocomplete="given-name">
                                            </div>
                                            <span class="error-msg" style="display:none;">Please enter your first name.</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input type="text" id="last_name" class="form-control" name="last_name" placeholder="Last Name" autocomplete="family-name">
                                            </div>
                                            <span class="error-msg" style="display:none;">Please enter your last name.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input type="text" id="email" name="email" class="form-control" placeholder="Email *" aria-label="Email">
                                            </div>
                                            <span class="error-msg" style="display:none;">Please enter a valid email address.</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input type="text" id="phone" name="phone" class="form-control" placeholder="Phone *" aria-label="Phone" aria-describedby="">
                                            </div>
                                            <span class="error-msg" style="display:none;">Please enter a valid phone number.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <input type="text" id="company" name="company" class="form-control" placeholder="Company *" aria-label="Company" aria-describedby="">
                                            </div>
                                            <span class="error-msg" style="display:none;">Please enter your company name.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <textarea id="message" name="message" class="form-control" placeholder="Message *" rows="8"></textarea>
                                            </div>
                                            <span class="error-msg" style="display:none;">Please enter a message (at least 10 characters).</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                            <!-- Honeypot: hidden from real users via CSS, bots tend to fill every field they see -->
                            <div style="position:absolute; left:-9999px; top:-9999px;" aria-hidden="true">
                                <label for="website">Website</label>
                                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                            </div>
                        
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12 text-center">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-hero-primary" id="submitBtn">SEND MESSAGE</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                            <div id="formStatus" class="form-status" role="status" aria-live="polite"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="contactpage_banner">
    <iframe
        src="https://www.google.com/maps/embed?pb=YOUR_MAP_URL"
        allowfullscreen=""
        loading="lazy">
    </iframe>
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

<script>
    /**
 * Contact form validation + AJAX submit to mailer.php
 * Requires the field ids/names from contact-form.html
 */
(function () {
  'use strict';

  const form = document.getElementById('contactForm');
  if (!form) return;

  const submitBtn = document.getElementById('submitBtn');
  const statusBox = document.getElementById('formStatus');

  // Rules: [fieldId, required, testFn, errorAlreadyInMarkup]
  const NAME_RE = /^[a-zA-Z\s'-]{2,50}$/;
  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const PHONE_RE = /^[+]?[\d\s\-().]{7,20}$/;

  const rules = {
    first_name: { required: true, test: v => NAME_RE.test(v) },
    last_name: { required: false, test: v => v === '' || NAME_RE.test(v) },
    email: { required: true, test: v => EMAIL_RE.test(v) },
    phone: { required: true, test: v => PHONE_RE.test(v) },
    company: { required: true, test: v => v.length >= 2 },
    message: { required: true, test: v => v.length >= 10 },
	
  };

  function fieldEl(name) {
    return form.querySelector('#' + name);
	
  }

  function showError(name, show) {
    const input = fieldEl(name);
    if (!input) return;
    const group = input.closest('.form-group');
    const errorSpan = group ? group.querySelector('.error-msg') : null;
    input.classList.toggle('is-invalid', show);
    if (errorSpan) errorSpan.style.display = show ? 'block' : 'none';
  }

  function validateField(name) {
    const input = fieldEl(name);
    const rule = rules[name];
    if (!input || !rule) return true;

    const value = input.value.trim();
    const empty = value === '';

    if (rule.required && empty) {
      showError(name, true);
      return false;
    }
    if (!rule.test(value)) {
      showError(name, true);
      return false;
    }
    showError(name, false);
    return true;
  }

  function validateAll() {
    let valid = true;
    Object.keys(rules).forEach((name) => {
      if (!validateField(name)) valid = false;
    });
    return valid;
  }

  // Validate on blur, clear error as the user fixes it
  Object.keys(rules).forEach((name) => {
    const input = fieldEl(name);
    if (!input) return;
    input.addEventListener('blur', () => validateField(name));
    input.addEventListener('input', () => {
      if (input.classList.contains('is-invalid')) validateField(name);
    });
  });

  function setStatus(message, type) {
    statusBox.textContent = message;
    statusBox.className = 'form-status ' + (type || '');
  }

  function setLoading(isLoading) {
    submitBtn.disabled = isLoading;
    submitBtn.textContent = isLoading ? 'SENDING...' : 'SEND MESSAGE';
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    setStatus('', '');

    // Honeypot: if it's filled, silently pretend success and stop (likely a bot)
    const honeypot = form.querySelector('#website');
    if (honeypot && honeypot.value.trim() !== '') {
      setStatus('Thanks! Your message has been sent.', 'success');
      form.reset();
      return;
    }

    if (!validateAll()) {
      setStatus('Please fix the highlighted fields.', 'error');
      return;
    }

    const formData = new FormData(form);
    setLoading(true);

    fetch('mailer.php', {
      method: 'POST',
      body: formData,
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
    })
      .then((res) => res.json().catch(() => {
        throw new Error('Unexpected server response.');
      }))
      .then((data) => {
        if (data.success) {
          setStatus(data.message || 'Thanks! Your message has been sent.', 'success');
          form.reset();
            setTimeout(function () {
                setStatus('', '');
            }, 3000);

          
        } else {
          setStatus(data.message || 'Something went wrong. Please try again.', 'error');
        }
      })
      .catch(() => {
        setStatus('Could not send your message. Please try again later.', 'error');
      })
      .finally(() => setLoading(false));
  });
})();

</script>

</body>
</html>

<!-- Bootstrap 5 JS -->
 <script src="js/carousel-logo.js"></script>

<script>
  AOS.init();
</script>