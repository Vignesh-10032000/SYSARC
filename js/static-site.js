/* Standalone form behavior for the statically rendered site. No WordPress API. */
(() => {
  'use strict';
  const successPage = '/form-submission-success-page.html';

  function setFieldError(input, invalid) {
    input.setAttribute('aria-invalid', String(invalid));
    const field = input.closest('.nf-field-container');
    const box = field?.querySelector('.nf-error-wrap');
    if (box) box.textContent = invalid ? (input.validity.valueMissing ? 'This is a required field.' : 'Please enter a valid value.') : '';
    field?.classList.toggle('nf-error', invalid);
    const subscribeField = input.closest('.fl-form-field');
    if (subscribeField) {
      input.classList.toggle('fl-form-error', invalid);
      const error = subscribeField.querySelector('.fl-form-error-message');
      if (error) error.style.display = invalid ? 'block' : 'none';
    }
    const careerField = input.closest('.wpcf7-form-control-wrap');
    if (careerField) {
      input.classList.toggle('wpcf7-not-valid', invalid);
      let tip = careerField.querySelector('.wpcf7-not-valid-tip');
      if (invalid && !tip) {
        tip = document.createElement('span');
        tip.className = 'wpcf7-not-valid-tip';
        careerField.append(tip);
      }
      if (tip) {
        tip.textContent = input.validity.valueMissing ? 'Please fill out this field.' : 'Please enter a valid value.';
        tip.hidden = !invalid;
      }
    }
  }

  document.querySelectorAll('form[data-static-form]').forEach(form => {
    const isWebinar = form.dataset.formType === 'webinar';
    form.noValidate = true;
    // Prevent history navigation from restoring a completed registration's fields.
    if (isWebinar) form.autocomplete = 'off';
    form.addEventListener('click', event => {
      if (event.target.closest('.fl-form-button a')) {
        event.preventDefault();
        event.stopImmediatePropagation();
        form.requestSubmit();
      }
    }, true);
    for (const checkbox of form.querySelectorAll('.listcheckbox-wrap input[type=checkbox]')) {
      const label = checkbox.labels[0];
      if (!label) continue;
      const syncCheckbox = () => label.classList.toggle('nf-checked-label', checkbox.checked);
      checkbox.addEventListener('change', syncCheckbox);
      syncCheckbox();
      if (checkbox.value === 'qa-and-amp-amp-testing') {
        label.textContent = 'QA & Testing';
        checkbox.value = 'qa-and-testing';
      }
    }
    form.addEventListener('input', event => setFieldError(event.target, false));
    form.addEventListener('keydown', event => {
      if (form.classList.contains('fl-subscribe-form') && event.key === 'Enter' && event.target.matches('input')) {
        event.preventDefault();
        event.stopImmediatePropagation();
        form.requestSubmit();
      }
    }, true);
    form.addEventListener('submit', async event => {
      event.preventDefault();
      if (form.dataset.submitting === 'true') return;
      const inputs = [...form.querySelectorAll('input,textarea,select')];
      const invalid = inputs.filter(input => !input.checkValidity());
      inputs.forEach(input => setFieldError(input, !input.checkValidity()));
      const status = form.querySelector('.static-form-status');
      status?.removeAttribute('data-error');
      if (invalid.length) {
        if (status) {
          status.setAttribute('data-error', '');
          status.textContent = 'Please correct the errors before submitting this form.';
        }
        invalid[0].focus();
        return;
      }
      const data = new FormData(form);
      data.set('form_type', form.dataset.formType || 'quote');
      if (isWebinar) data.set('webinar_title', document.title);
      const submit = form.querySelector('[type=submit]');
      form.dataset.submitting = 'true';
      if (submit) submit.disabled = true;
      if (status) status.textContent = 'Submitting…';
      let redirect;
      try {
        const response = await fetch(form.action, {
          method: 'POST', body: data,
          headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'},
          signal: AbortSignal.timeout(20000),
        });
        let result;
        try { result = await response.json(); }
        catch { throw new Error('The server returned an unexpected response. Please try again.'); }
        if (!response.ok || !result.success) throw new Error(result.message || 'Your message could not be sent. Please try again.');
        if (form.dataset.successAction === 'message') {
          const success = form.querySelector('.fl-form-success-message');
          const careerSuccess = form.querySelector('.wpcf7-response-output');
          if (success) success.style.display = 'block';
          if (careerSuccess) {
            form.classList.remove('init', 'invalid');
            form.classList.add('sent');
            form.dataset.status = 'sent';
            careerSuccess.textContent = 'Thank you for your message. It has been sent.';
            careerSuccess.setAttribute('aria-hidden', 'false');
          }
          if (status) status.textContent = success || careerSuccess ? '' : 'Thank you for your message. It has been sent.';
        } else {
          if (isWebinar) form.reset();
          if (status) status.textContent = '';
          redirect = form.dataset.redirect || successPage;
        }
      } catch (error) {
        if (status) {
          status.setAttribute('data-error', '');
          status.textContent = error.name === 'TimeoutError'
            ? 'The request timed out. Please try again.'
            : error.message;
        }
      } finally {
        form.dataset.submitting = 'false';
        if (submit) submit.disabled = false;
      }
      if (redirect) window.location.assign(redirect);
    });
  });
})();
