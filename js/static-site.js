/* Standalone form behavior for the statically rendered site. Supports /mailer.php and Web3Forms (GitHub Pages). */
(() => {
  'use strict';
  const successPage = '/SYSARC/form-submission-success-page.html';
  const WEB3FORMS_ENDPOINT = 'https://api.web3forms.com/submit';

  let formConfigPromise = null;
  function loadFormConfig() {
    if (window.SYSARC_FORM_CONFIG) {
      return Promise.resolve(window.SYSARC_FORM_CONFIG);
    }
    if (formConfigPromise) return formConfigPromise;
    formConfigPromise = new Promise((resolve) => {
      const s = document.createElement('script');
      s.src = '/SYSARC/js/form-config.js';
      s.async = true;
      s.onload = () => resolve(window.SYSARC_FORM_CONFIG || {});
      s.onerror = () => resolve({});
      document.head.appendChild(s);
    });
    return formConfigPromise;
  }

  async function submitViaWeb3Forms(form, data, cfg) {
    const accessKey = String(cfg.web3formsAccessKey || '').trim();
    if (!accessKey) {
      throw new Error('Form endpoint unavailable. Add your Web3Forms access key in /js/form-config.js.');
    }

    const payload = {};
    const multi = {};
    for (const [k, v] of data.entries()) {
      if (k === 'website') continue; // Honeypot handled separately
      if (v instanceof File) {
        if (v.name) payload.resume_filename = `${v.name} (${v.size} bytes)`;
        continue;
      }
      if (Object.prototype.hasOwnProperty.call(payload, k)) {
        if (!multi[k]) multi[k] = [payload[k]];
        multi[k].push(v);
        payload[k] = multi[k].join(', ');
      } else {
        payload[k] = v;
      }
    }

    const formType = String(payload.form_type || form.dataset.formType || 'contact').toUpperCase();
    const senderName = `${payload.first_name || ''} ${payload.last_name || ''}`.trim() || 'Website Visitor';
    payload.access_key = accessKey;
    payload.from_name = cfg.fromName || 'SysArc Infomatix Website';
    payload.subject = `${cfg.subjectPrefix || 'SysArc Inquiry'} [${formType}] from ${senderName}`;
    payload.botcheck = '';

    const response = await fetch(WEB3FORMS_ENDPOINT, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify(payload),
      signal: AbortSignal.timeout(12000),
    });
    const result = await response.json().catch(() => {
      throw new Error('The form service returned an unexpected response.');
    });
    if (!response.ok || !result.success) {
      throw new Error(result.message || 'Your message could not be sent. Please try again.');
    }
    return result;
  }

  async function submitStaticForm(form, data) {
    const cfg = await loadFormConfig();
    const provider = String(cfg.provider || 'auto').toLowerCase();
    const hasW3Key = Boolean(String(cfg.web3formsAccessKey || '').trim());
    const isGitHubPages = /\.github\.io$/i.test(window.location.hostname || '');

    if (provider === 'web3forms' || (provider === 'auto' && isGitHubPages && hasW3Key)) {
      return submitViaWeb3Forms(form, data, cfg);
    }

    const actionUrl = form.getAttribute('action') || '/SYSARC/mailer.php';
    const response = await fetch(actionUrl, {
      method: 'POST',
      body: data,
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      signal: AbortSignal.timeout(12000),
    });

    if (provider === 'auto' && (response.status === 404 || response.status === 405) && hasW3Key) {
      return submitViaWeb3Forms(form, data, cfg);
    }

    let result;
    try { result = await response.json(); }
    catch {
      if (provider === 'auto' && hasW3Key) {
        return submitViaWeb3Forms(form, data, cfg);
      }
      throw new Error('The server returned an unexpected response. Please try again.');
    }
    if (!response.ok || !result.success) {
      throw new Error(result.message || 'Your message could not be sent. Please try again.');
    }
    return result;
  }

  window.SysarcFormSubmit = submitStaticForm;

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
          status.textContent = 'Please enter required fields and submit';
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
      try {
        await submitStaticForm(form, data);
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
          form.dataset.submitting = 'false';
          if (submit) submit.disabled = false;
        } else {
          if (isWebinar) form.reset();
          if (status) status.textContent = 'Redirecting…';
          // replace() avoids a back-button return to a mid-submit form and navigates immediately.
          window.location.replace(form.dataset.redirect || successPage);
          return;
        }
      } catch (error) {
        if (status) {
          status.setAttribute('data-error', '');
          status.textContent = error.name === 'TimeoutError'
            ? 'The request timed out. Please try again.'
            : error.message;
        }
        form.dataset.submitting = 'false';
        if (submit) submit.disabled = false;
      }
    });
  });
})();

{
  const chatIcon = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 4h14a2 2 0 0 1 2 2v14l-4-3H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z M7 8h10 M7 12h6"/></svg>';
  const homeIcon = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m3 10 9-7 9 7v10h-6v-6H9v6H3z"/></svg>';
  const closeIcon = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 6 12 12M18 6 6 18"/></svg>';
  const support = document.createElement('aside');
  support.className = 'site-support';
  support.setAttribute('aria-label', 'Site support');
  support.innerHTML = `
    <button type="button" class="site-support-trigger" popovertarget="site-support-panel" aria-label="Open support chat">
      <span class="site-support-prompt" aria-hidden="true">
        <strong>Need Assistance?</strong>
        We're here to help.
      </span>
      <span class="site-support-chat-icon">${chatIcon}</span>
      <span class="site-support-close-icon">${closeIcon}</span>
    </button>
    <section id="site-support-panel" class="site-support-panel" popover aria-label="SysArc Support">
      <div class="site-support-home">
        <div class="site-support-hero">
          <h2>Hi there!</h2>
          <p>Start a conversation with our team.</p>
        </div>
        <div class="site-support-cards">
          <button type="button" class="site-support-card site-support-start">
            <span class="site-support-start-icon">${chatIcon}</span>
            <span>Chat with us now <small>Local preview</small></span>
          </button>
          <div class="site-support-card site-support-history">
            <h3>${chatIcon} Previous conversations</h3>
            <p>No previous conversation</p>
            <button type="button" hidden>Continue conversation</button>
          </div>
        </div>
      </div>
      <div class="site-support-conversation" hidden>
        <header>
          <button type="button" class="site-support-back" aria-label="Back to Home">&larr;</button>
          <h2>Conversation</h2>
        </header>
        <div class="site-support-messages" role="log" aria-label="Preview messages"></div>
        <p class="site-support-notice">Messages stay in this tab. <a href="/contact-us.html">Contact Us</a> to reach our team.</p>
        <form class="site-support-compose">
          <textarea rows="1" maxlength="1000" placeholder="Type a message…" aria-label="Message" required></textarea>
          <button type="submit" aria-label="Save preview message">Send</button>
        </form>
      </div>
      <nav class="site-support-navigation" aria-label="Support views">
        <button type="button" aria-pressed="true">${homeIcon} Home</button>
        <button type="button" aria-pressed="false">${chatIcon} Conversation</button>
      </nav>
      <footer class="site-support-footer">Chat preview · Live chat pending</footer>
    </section>
  `;
  document.body.append(support);

  const panel = support.querySelector('.site-support-panel');
  const trigger = support.querySelector('.site-support-trigger');
  const home = support.querySelector('.site-support-home');
  const conversation = support.querySelector('.site-support-conversation');
  const history = support.querySelector('.site-support-history');
  const resume = history.querySelector('button');
  const log = support.querySelector('.site-support-messages');
  const compose = support.querySelector('.site-support-compose');
  const input = compose.querySelector('textarea');
  const [homeButton, conversationButton] = support.querySelectorAll('.site-support-navigation button');
  const storageKey = 'sysarc-support-preview-messages';
  let messages = [];

  try {
    const saved = JSON.parse(sessionStorage.getItem(storageKey) || '[]');
    if (Array.isArray(saved)) messages = saved.filter(message => typeof message === 'string');
  } catch {
    // The preview can still run when browser storage is unavailable.
  }

  function renderMessages() {
    log.replaceChildren();
    if (!messages.length) {
      const empty = document.createElement('p');
      empty.textContent = 'Start with a message.';
      log.append(empty);
    }
    for (const message of messages) {
      const bubble = document.createElement('p');
      bubble.className = 'site-support-message';
      bubble.textContent = message;
      log.append(bubble);
    }
    history.querySelector('p').hidden = messages.length > 0;
    resume.hidden = !messages.length;
    log.scrollTop = log.scrollHeight;
  }

  function showConversation(active) {
    home.hidden = active;
    conversation.hidden = !active;
    homeButton.setAttribute('aria-pressed', String(!active));
    conversationButton.setAttribute('aria-pressed', String(active));
    if (active) {
      log.scrollTop = log.scrollHeight;
      input.focus();
    } else {
      homeButton.focus();
    }
  }

  panel.addEventListener('toggle', () => {
    const open = panel.matches(':popover-open');
    trigger.setAttribute('aria-label', open ? 'Close support chat' : 'Open support chat');
  });
  homeButton.addEventListener('click', () => showConversation(false));
  support.querySelector('.site-support-back').addEventListener('click', () => showConversation(false));
  for (const button of [conversationButton, resume, support.querySelector('.site-support-start')]) {
    button.addEventListener('click', () => showConversation(true));
  }
  compose.addEventListener('submit', event => {
    event.preventDefault();
    const message = input.value.trim();
    if (!message) return;
    messages.push(message);
    try {
      sessionStorage.setItem(storageKey, JSON.stringify(messages));
    } catch {
      // Keep the messages visible in this page if storage is unavailable.
    }
    input.value = '';
    renderMessages();
    input.focus();
  });
  renderMessages();
}

/* Back-to-top button (#backTwoTop, styled .bacto_top).
   The theme's custom.js animated scrollTop with jQuery over 2.5s while the stylesheet also sets
   `html { scroll-behavior: smooth }`. The two fought each other, so after a click the page sat
   still for ~2s (or stalled part-way) before jumping to the top, which looked broken. Handle the
   click once, natively, in the capture phase so the jQuery handler never runs. */
{
  const selector = '#backTwoTop';
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const button = document.querySelector(selector);
  if (button) {
    // `javascript:void();` is a syntax error and gives screen readers no usable name.
    button.setAttribute('href', '#top');
    button.setAttribute('role', 'button');
    button.setAttribute('aria-label', 'Back to top');
    button.setAttribute('title', 'Back to top');
  }
  document.addEventListener('click', event => {
    if (!event.target.closest(selector)) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    window.scrollTo({ top: 0, left: 0, behavior: reduceMotion.matches ? 'instant' : 'smooth' });
  }, true);
}