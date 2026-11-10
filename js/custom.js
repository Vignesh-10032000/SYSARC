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

      fetch("mailer.php", {
        method: "POST",
        body: formData,
        headers: { "X-Requested-With": "XMLHttpRequest" }
      })
        .then((res) => res.json().catch(() => { throw new Error("Unexpected response from server."); }))
        .then((data) => {
          if (data.success) {
            window.location.href = "form-submission-success-page.html";
          } else {
            if (statusBox) {
              statusBox.innerHTML = `<div class="alert alert-danger py-2 px-3 small">${data.message || "Something went wrong. Please try again."}</div>`;
            }
          }
        })
        .catch((err) => {
          if (statusBox) {
            statusBox.innerHTML = '<div class="alert alert-danger py-2 px-3 small">Could not connect to server. Please try again later.</div>';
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
        const val = msg.value.trim();
        const err = val.length < 10;
        showContactError(msg, err);
        if (err) isValid = false;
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

      fetch("mailer.php", {
        method: "POST",
        body: formData,
        headers: { "X-Requested-With": "XMLHttpRequest" }
      })
        .then((res) => res.json().catch(() => { throw new Error("Unexpected response from server."); }))
        .then((data) => {
          if (data.success) {
            window.location.href = "form-submission-success-page.html";
          } else {
            if (contactStatusBox) {
              contactStatusBox.innerHTML = `<div class="alert alert-danger py-2 px-3 small mt-2">${data.message || "Something went wrong. Please try again."}</div>`;
            }
          }
        })
        .catch((err) => {
          if (contactStatusBox) {
            contactStatusBox.innerHTML = '<div class="alert alert-danger py-2 px-3 small mt-2">Could not connect to server. Please try again later.</div>';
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
