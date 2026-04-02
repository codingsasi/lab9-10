/**
 * Real-time check: password and confirm password must match (signup form).
 */
(function () {
  'use strict';

  const form = document.getElementById('signupForm');
  const pw = document.getElementById('password');
  const confirm = document.getElementById('confirm_password');
  const feedback = document.getElementById('pwMatchFeedback');
  if (!form || !pw || !confirm) return;

  function validate() {
    const ok = pw.value === confirm.value && confirm.value.length > 0;
    confirm.classList.toggle('is-invalid', confirm.value.length > 0 && !ok);
    confirm.classList.toggle('is-valid', confirm.value.length > 0 && ok);
    if (feedback) feedback.style.display = confirm.value.length > 0 && !ok ? 'block' : 'none';
    return ok;
  }

  pw.addEventListener('input', validate);
  confirm.addEventListener('input', validate);
  form.addEventListener('submit', function (e) {
    if (!validate() || pw.value !== confirm.value) {
      e.preventDefault();
    }
  });
})();
