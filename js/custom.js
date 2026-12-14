/**
 * custom.js
 * Common interactions & Quote/Demo Modal & Contact Form AJAX Handlers
 * Sysarc Infomatix
 */

document.addEventListener("DOMContentLoaded", () => {
  // Navigation shortcuts
  const companyLink = document.getElementById("companyLink");
  if (companyLink) {
    companyLink.onclick = () => window.open("company.html", "_blank");
  }

  const retailLink = document.getElementById("retail");
  if (retailLink) {
    retailLink.onclick = () => window.open("lendperfect-los-retail.html", "_blank");
  }

  const NAME_RE = /^[a-zA-Z\s'-]{2,50}$/;
  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const PHONE_RE = /^[+]?[\d\s\-().]{7,20}$/;

  // ================================================================
  // 1. Quote / Demo Modal AJAX Form Submission
  // ================================================================
  const quoteForm = document.getElementById("quoteModalForm");
  if (quoteForm) {
    const submitBtn = document.getElementById("quoteModalSubmitBtn");
    const statusBox = document.getElementById("quoteModalStatus");

    function showFieldError(input, isError) {
      if (!input) return;
      input.classList.toggle("is-invalid", isError);
      const feedback = input.parentElement.querySelector(".sysarc-invalid-feedback, .invalid-feedback");
      if (feedback) {
        feedback.style.display = isError ? "block" : "none";
      }
    }

    function validateQuoteForm() {
      let isValid = true;

      const firstName = quoteForm.querySelector("#quote_first_name");
      if (firstName) {
        const val = firstName.value.trim();
        const err = val === "" || !NAME_RE.test(val);
        showFieldError(firstName, err);
        if (err) isValid = false;
      }

      const lastName = quoteForm.querySelector("#quote_last_name");
      if (lastName) {
        const val = lastName.value.trim();
        const err = val === "" || !NAME_RE.test(val);
        showFieldError(lastName, err);
        if (err) isValid = false;
      }

      const phone = quoteForm.querySelector("#quote_phone");
      if (phone) {
        const val = phone.value.trim();
        const err = val === "" || !PHONE_RE.test(val);
        showFieldError(phone, err);
        if (err) isValid = false;
      }

      const email = quoteForm.querySelector("#quote_email");
      if (email) {
        const val = email.value.trim();
        const err = val === "" || !EMAIL_RE.test(val);
        showFieldError(email, err);
        if (err) isValid = false;
      }

      const company = quoteForm.querySelector("#quote_company");
      if (company) {
        const val = company.value.trim();
        const err = val.length < 2;
        showFieldError(company, err);
        if (err) isValid = false;
      }

      return isValid;
    }

    // Clear errors on input
    quoteForm.querySelectorAll("input, textarea").forEach((el) => {
      el.addEventListener("input", () => {
        if (el.classList.contains("is-invalid")) {
          showFieldError(el, false);
        }
      });
    });

    quoteForm.addEventListener("submit", function (e) {
      e.preventDefault();

      if (statusBox) {
        statusBox.innerHTML = "";
        statusBox.className = "form-status";
      }

      // Check honeypot
      const honeypot = quoteForm.querySelector('input[name="website"]');
      if (honeypot && honeypot.value.trim() !== "") {
        window.location.href = "form-submission-success-page.html";
        return;
      }

      if (!validateQuoteForm()) {
        if (statusBox) {
          statusBox.innerHTML = '<div class="alert alert-danger py-2 px-3 small">Please fill in all required fields marked with an asterisk (*).</div>';
        }
        return;
      }

      const formData = new FormData(quoteForm);

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerText = "Submitting...";
      }

      const sendRequest = window.SysarcFormSubmit
        ? window.SysarcFormSubmit(quoteForm, formData)
        : fetch("mailer.php", {
            method: "POST",
            body: formData,
            headers: { "X-Requested-With": "XMLHttpRequest" }
          }).then((res) => res.json().catch(() => { throw new Error("Unexpected response from server."); }))
            .then((data) => { if (!data.success) throw new Error(data.message || "Something went wrong. Please try again."); return data; });

      sendRequest
        .then(() => {
          window.location.href = "form-submission-success-page.html";
        })
        .catch((err) => {
          if (statusBox) {
            statusBox.innerHTML = `<div class="alert alert-danger py-2 px-3 small">${(err && err.message) || "Could not connect to server. Please try again later."}</div>`;
          }
        })
        .finally(() => {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerText = "Get Quote";
          }
        });
    });
  }

  // ================================================================
  // 2. Contact Page Form AJAX Submission (contact-us.html)
  // ================================================================
  const contactForm = document.getElementById("contactForm");
  if (contactForm) {
    const contactSubmitBtn = contactForm.querySelector("#submitBtn") || contactForm.querySelector('button[type="submit"]');
    const contactStatusBox = document.getElementById("formStatus");

    function showContactError(input, isError) {
      if (!input) return;
      input.classList.toggle("is-invalid", isError);
      const formGroup = input.closest(".form-group");
      if (formGroup) {
        const errorMsg = formGroup.querySelector(".error-msg");
        if (errorMsg) {
          errorMsg.style.display = isError ? "block" : "none";
        }
      }
    }

    function validateContactForm() {
      let isValid = true;

      const fn = contactForm.querySelector("#first_name");
      if (fn) {
        const val = fn.value.trim();
        const err = val === "" || !NAME_RE.test(val);
        showContactError(fn, err);
        if (err) isValid = false;
      }

      const ln = contactForm.querySelector("#last_name");
      if (ln && ln.value.trim() !== "") {
        const err = !NAME_RE.test(ln.value.trim());
        showContactError(ln, err);
        if (err) isValid = false;
      }

      const em = contactForm.querySelector("#email");
      if (em) {
        const val = em.value.trim();
        const err = val === "" || !EMAIL_RE.test(val);
        showContactError(em, err);
        if (err) isValid = false;
      }

      const ph = contactForm.querySelector("#phone");
      if (ph) {
        const val = ph.value.trim();
        const err = val === "" || !PHONE_RE.test(val);
        showContactError(ph, err);
        if (err) isValid = false;
      }

      const co = contactForm.querySelector("#company");
      if (co) {
        const val = co.value.trim();
        const err = val.length < 2;
        showContactError(co, err);
        if (err) isValid = false;
      }

      const msg = contactForm.querySelector("#message");
      if (msg) {
        showContactError(msg, false);
      }

      return isValid;
    }

    contactForm.querySelectorAll("input, textarea").forEach((el) => {
      el.addEventListener("input", () => {
        showContactError(el, false);
      });
    });

    contactForm.addEventListener("submit", function (e) {
      e.preventDefault();

      if (contactStatusBox) {
        contactStatusBox.innerHTML = "";
      }

      // Honeypot check
      const honeypot = contactForm.querySelector('input[name="website"]');
      if (honeypot && honeypot.value.trim() !== "") {
        window.location.href = "form-submission-success-page.html";
        return;
      }

      if (!validateContactForm()) {
        if (contactStatusBox) {
          contactStatusBox.innerHTML = '<div class="alert alert-danger py-2 px-3 small mt-2">Please fill in all required fields marked with an asterisk (*).</div>';
        }
        return;
      }

      const formData = new FormData(contactForm);

      if (contactSubmitBtn) {
        contactSubmitBtn.disabled = true;
        contactSubmitBtn.innerText = "SENDING...";
      }

      const sendContact = window.SysarcFormSubmit
        ? window.SysarcFormSubmit(contactForm, formData)
        : fetch("mailer.php", {
            method: "POST",
            body: formData,
            headers: { "X-Requested-With": "XMLHttpRequest" }
          }).then((res) => res.json().catch(() => ({ success: true })))
            .then((data) => { if (!data.success) throw new Error(data.message || "Something went wrong. Please try again."); return data; });

      sendContact
        .then(() => {
          window.location.href = "form-submission-success-page.html";
        })
        .catch((err) => {
          if (contactStatusBox) {
            contactStatusBox.innerHTML = `<div class="alert alert-danger py-2 px-3 small mt-2">${(err && err.message) || "Something went wrong. Please try again."}</div>`;
          }
        })
        .finally(() => {
          if (contactSubmitBtn) {
            contactSubmitBtn.disabled = false;
            contactSubmitBtn.innerText = "SEND MESSAGE";
          }
        });
    });
  }
});

/* ========================================================
   Vertical Stage Sliders (.sliders-stage)
   Infinite auto-scrolling with up/down arrow navigation
   ======================================================== */
(function () {
  'use strict';

  const CONFIG = {
    autoSpeedPx:    0.55,
    manualPx:       160,
    manualDuration: 480,
    resumeDelay:    900,
    easeOut: t => 1 - Math.pow(1 - t, 4),
  };

  function createSlider(trackEl, direction) {
    const origCards = Array.from(trackEl.children);
    if (!origCards.length) return null;

    function measureSetHeight() {
      const GAP = parseFloat(getComputedStyle(trackEl).gap) || 0;
      let setH  = 0;
      origCards.forEach(c => { setH += c.getBoundingClientRect().height + GAP; });
      return setH;
    }

    const viewport = trackEl.closest('.slider-viewport');
    if (!viewport) return null;
    const viewportH  = viewport.offsetHeight || 500;
    const singleSetH = measureSetHeight() || 400;
    const minFill    = viewportH * 8;
    const copies     = Math.max(10, Math.ceil(minFill / singleSetH));

    // Rebuild track with enough copies to never visibly jerk
    trackEl.innerHTML = '';
    for (let i = 0; i < copies; i++) {
      origCards.forEach(c => {
        const clone = c.cloneNode(true);
        if (i > 0) clone.setAttribute('aria-hidden', 'true');
        trackEl.appendChild(clone);
      });
    }

    const setHeight = singleSetH;
    const totalH    = setHeight * copies;

    let offset     = -setHeight * Math.floor(copies / 2);
    let raf        = null;
    let paused     = false;
    let manualLock = false;
    let resumeTimer= null;
    let manualAnim = null;

    function clamp() {
      if (offset <= -(totalH - setHeight)) offset += setHeight * Math.floor(copies / 2);
      if (offset >= -setHeight)            offset -= setHeight * Math.floor(copies / 2);
    }

    function applyTransform(y) {
      trackEl.style.transform = `translate3d(0, ${y}px, 0)`;
    }

    function tick() {
      if (!paused && !manualLock) {
        offset += direction * CONFIG.autoSpeedPx;
        clamp();
        applyTransform(offset);
      }
      raf = requestAnimationFrame(tick);
    }

    function manualScroll(dir) {
      if (manualAnim) cancelAnimationFrame(manualAnim);
      manualLock = true;
      clearTimeout(resumeTimer);

      const startOffset = offset;
      const target      = startOffset + dir * CONFIG.manualPx;
      const startTime   = performance.now();

      function animFrame(now) {
        const elapsed = now - startTime;
        const t       = Math.min(elapsed / CONFIG.manualDuration, 1);
        offset        = startOffset + (target - startOffset) * CONFIG.easeOut(t);
        clamp();
        applyTransform(offset);

        if (t < 1) {
          manualAnim = requestAnimationFrame(animFrame);
        } else {
          manualAnim = null;
          resumeTimer = setTimeout(() => { manualLock = false; }, CONFIG.resumeDelay);
        }
      }

      manualAnim = requestAnimationFrame(animFrame);
    }

    applyTransform(offset);
    raf = requestAnimationFrame(tick);

    return {
      manualScroll,
      pauseAuto()  { paused = true;  },
      resumeAuto() { paused = false; },
    };
  }

  function initStage(stage) {
    const unitMap = new Map();
    const isTouchDevice = () => window.matchMedia('(hover: none) and (pointer: coarse)').matches;

    stage.querySelectorAll('.slider-unit').forEach((unit, i) => {
      const track = unit.querySelector('.slider-track');
      const vp    = unit.querySelector('.slider-viewport');
      if (!track || !vp) return;

      // Even-index unit scrolls UP, odd scrolls DOWN
      const dir    = (i % 2 === 0) ? -1 : +1;
      const slider = createSlider(track, dir);
      if (!slider) return;

      // Desktop: pause on hover
      vp.addEventListener('mouseenter', () => { if (!isTouchDevice()) slider.pauseAuto(); });
      vp.addEventListener('mouseleave', () => { if (!isTouchDevice()) slider.resumeAuto(); });

      // Mobile: pause on tap (not on arrow buttons)
      vp.addEventListener('click', e => {
        if (!isTouchDevice()) return;
        if (e.target.closest('.arrow-btn')) return;
        slider._touchPaused ? slider.resumeAuto() : slider.pauseAuto();
        slider._touchPaused = !slider._touchPaused;
      });

      unitMap.set(unit, slider);
    });

    // Arrow buttons scoped to this stage only
    stage.querySelectorAll('.arrow-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const unit   = btn.closest('.slider-unit');
        const slider = unitMap.get(unit);
        if (!slider) return;
        slider.manualScroll(parseInt(btn.dataset.dir, 10));
      });
    });
  }

  function initAllStages() {
    document.querySelectorAll('.sliders-stage').forEach(initStage);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAllStages);
  } else {
    initAllStages();
  }
})();

