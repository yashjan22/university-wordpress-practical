(function () {
  const modal = document.getElementById('interest-form');
  const form = document.getElementById('interestForm');
  if (!modal || !form) return;
  const feedback = document.getElementById('formFeedback');
  const thankYou = document.getElementById('thankYouPanel');
  const submitButton = form.querySelector('.submit-button');
  const formData = window.universityInterestFormData || {};
  const open = () => { modal.hidden = false; form.hidden = false; if (thankYou) thankYou.hidden = true; document.body.classList.add('interest-form-open'); modal.querySelector('select, input')?.focus(); };
  const close = () => { modal.hidden = true; document.body.classList.remove('interest-form-open'); };
  document.querySelectorAll('[data-open-interest-form]').forEach((button) => button.addEventListener('click', (event) => { event.preventDefault(); open(); }));
  modal.querySelectorAll('[data-close-interest-form]').forEach((button) => button.addEventListener('click', close));
  document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && !modal.hidden) close(); });
  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!form.reportValidity()) return;
    if (!formData.endpoint || !formData.nonce) return;
    submitButton.disabled = true;
    submitButton.textContent = 'Sending...';
    feedback.style.display = 'none';
    const payload = Object.fromEntries(new FormData(form).entries());
    payload.nonce = formData.nonce;
    try {
      const response = await fetch(formData.endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload), keepalive: true });
      const result = await response.json();
      if (!response.ok || !result.success) throw new Error(result.message || 'Unable to send enquiry.');
      form.hidden = true;
      if (thankYou) { thankYou.hidden = false; thankYou.querySelector('.close-button')?.focus(); }
    } catch (error) {
      feedback.textContent = error.message || 'We could not send your enquiry. Please try again later.';
      feedback.style.display = 'block';
    } finally {
      submitButton.disabled = false;
      submitButton.textContent = 'Submit';
    }
  });
})();
