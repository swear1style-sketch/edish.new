(() => {
  document.querySelectorAll('form[data-edish-form]').forEach(form => {
    const status = form.querySelector('.ct-status');
    const button = form.querySelector('button[type="submit"]');
    // Hidden from people; bots that fill every field reveal themselves.
    const trap = document.createElement('input');
    Object.assign(trap, { name: 'edish_hp', type: 'text', tabIndex: -1, autocomplete: 'off', className: 'edish-hp' });
    trap.setAttribute('aria-hidden', 'true');
    form.append(trap);
    form.addEventListener('submit', async event => {
      event.preventDefault();
      if (button.disabled) return;
      if (!form.checkValidity()) { status.textContent = status.dataset.error; return; }
      button.disabled = true;
      status.textContent = 'Sending…';
      try {
        const body = { ...Object.fromEntries(new FormData(form)), type: form.dataset.edishForm };
        const response = await fetch(window.edishForms.url, {
          method: 'POST', credentials: 'omit',
          headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body)
        });
        const data = await response.json().catch(() => ({}));
        if (response.ok && data.saved === true) { status.textContent = status.dataset.ok; form.reset(); }
        else if (response.status === 429) status.textContent = 'Too many messages. Please try again later.';
        else if (response.status === 400) status.textContent = status.dataset.error;
        else throw new Error('not saved');
      } catch {
        status.textContent = 'Sorry, that could not be sent. Please email hello@edishconnect.com.';
      } finally { button.disabled = false; }
    });
  });
})();
