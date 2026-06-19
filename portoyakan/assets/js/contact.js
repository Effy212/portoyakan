(function () {
  'use strict';

  var form = document.getElementById('contactForm');
  if (!form) return;

  var btn = document.getElementById('submitBtn');
  var status = document.getElementById('formStatus');

  // Localized strings are injected via data attributes on button/status.
  var STR = {
    sending: btn ? btn.dataset.sending || 'Sending...' : 'Sending...',
    submit: btn ? btn.dataset.label || 'Send Message' : 'Send Message',
    success: status ? status.dataset.success || 'Message sent!' : 'Message sent!',
    error: status ? status.dataset.error || 'Something went wrong.' : 'Something went wrong.'
  };

  function setError(field, msg) {
    var errEl = document.getElementById('err-' + field);
    var wrap = form.querySelector('[name="' + field + '"]');
    if (errEl) { errEl.textContent = msg || ''; }
    if (wrap && wrap.parentElement) {
      if (msg) { wrap.parentElement.classList.add('invalid'); }
      else { wrap.parentElement.classList.remove('invalid'); }
    }
  }

  function clearErrors() {
    ['name', 'email', 'subject', 'message'].forEach(function (f) { setError(f, ''); });
  }

  function validate() {
    var ok = true;
    clearErrors();
    var name = form.name.value.trim();
    var email = form.email.value.trim();
    var subject = form.subject.value.trim();
    var message = form.message.value.trim();
    var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!name) { setError('name', '!'); ok = false; }
    if (!email || !emailRe.test(email)) { setError('email', '!'); ok = false; }
    if (!subject) { setError('subject', '!'); ok = false; }
    if (!message) { setError('message', '!'); ok = false; }
    return ok;
  }

  // Live clearing of error on input
  ['name', 'email', 'subject', 'message'].forEach(function (f) {
    var el = form[f];
    if (el) { el.addEventListener('input', function () { setError(f, ''); }); }
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    status.textContent = '';
    status.className = 'form-status';
    if (!validate()) {
      status.textContent = STR.error;
      status.className = 'form-status err';
      return;
    }

    btn.disabled = true;
    btn.dataset.orig = btn.textContent;
    btn.textContent = STR.sending;

    var payload = {
      name: form.name.value.trim(),
      email: form.email.value.trim(),
      subject: form.subject.value.trim(),
      message: form.message.value.trim()
    };

    fetch('api/contact.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    })
      .then(function (r) { return r.json().then(function (body) { return { ok: r.ok, body: body }; }); })
      .then(function (res) {
        if (res.ok && res.body && res.body.ok === true) {
          form.reset();
          status.textContent = STR.success;
          status.className = 'form-status ok';
        } else {
          if (res.body && res.body.errors) {
            Object.keys(res.body.errors).forEach(function (f) { setError(f, '!'); });
          }
          status.textContent = STR.error;
          status.className = 'form-status err';
        }
      })
      .catch(function () {
        status.textContent = STR.error;
        status.className = 'form-status err';
      })
      .finally(function () {
        btn.disabled = false;
        btn.textContent = STR.submit;
      });
  });
})();
