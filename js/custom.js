/**
 * custom.js
 * Common interactions & Quote/Demo Modal AJAX Handler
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

  // Quote / Demo Modal AJAX Form Submission
  const quoteForm = document.getElementById("quoteModalForm");
  if (!quoteForm) return;

  const submitBtn = document.getElementById("quoteModalSubmitBtn");
  const statusBox = document.getElementById("quoteModalStatus");

  const NAME_RE = /^[a-zA-Z\s'-]{2,50}$/;
  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const PHONE_RE = /^[+]?[\d\s\-().]{7,20}$/;

  function showFieldError(input, isError) {
    if (!input) return;
    input.classList.toggle("is-invalid", isError);
    const feedback = input.parentElement.querySelector(".invalid-feedback");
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

    const message = quoteForm.querySelector("#quote_message");
    if (message) {
      const val = message.value.trim();
      const err = val.length < 10;
      showFieldError(message, err);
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
      if (statusBox) {
        statusBox.innerHTML = '<div class="alert alert-success py-2 px-3">Thanks! Your request has been received.</div>';
      }
      quoteForm.reset();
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
          if (statusBox) {
            statusBox.innerHTML = `<div class="alert alert-success py-2 px-3 small">${data.message || "Thank you! Your quote request has been sent successfully."}</div>`;
          }
          quoteForm.reset();
          setTimeout(() => {
            // Close Bootstrap modal
            const modalEl = document.getElementById("banner_demo1");
            if (modalEl && typeof bootstrap !== "undefined" && bootstrap.Modal) {
              const modalInstance = bootstrap.Modal.getInstance(modalEl);
              if (modalInstance) modalInstance.hide();
            }
            if (statusBox) statusBox.innerHTML = "";
          }, 2500);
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
          submitBtn.innerText = "Submit Request";
        }
      });
  });
});
