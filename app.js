const form = document.querySelector('#booking');
const msg = document.querySelector('#msg');

const to12h = (hhmm) =>
  new Date(`1970-01-01T${hhmm}`).toLocaleTimeString('en-PH', { hour: 'numeric', minute: '2-digit' });

function say(text, ok = false) {
  msg.textContent = text;
  msg.className = ok ? 'ok' : 'err';
}

async function loadSlots() {
  const select = form.time;
  select.innerHTML = '<option value="">Loading…</option>';
  try {
    const res = await fetch('api.php?date=' + encodeURIComponent(form.date.value));
    const { slots } = await res.json();
    select.innerHTML = slots.length
      ? '<option value="">Pick a time</option>' + slots.map((s) => `<option value="${s}">${to12h(s)}</option>`).join('')
      : '<option value="">No free times that day</option>';
  } catch {
    select.innerHTML = '<option value="">Could not load times</option>';
  }
}

form.date.addEventListener('change', loadSlots);

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const button = form.querySelector('button');
  button.disabled = true; // stops double-taps sending two bookings
  try {
    const res = await fetch('api.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(Object.fromEntries(new FormData(form))),
    });
    const data = await res.json();
    if (res.ok) {
      const when = `${form.date.value} at ${to12h(form.time.value)}`;
      form.reset();
      form.time.innerHTML = '<option value="">Pick a date first</option>';
      say(`Booked for ${when}. See you!`, true);
    } else {
      say(data.error || Object.values(data.errors).join(' '));
      if (res.status === 409) loadSlots(); // slot was taken, refresh the list
    }
  } catch {
    say('No connection. Please try again or message us.');
  } finally {
    button.disabled = false;
  }
});
