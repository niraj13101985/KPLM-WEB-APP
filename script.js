document.getElementById('yr').textContent = new Date().getFullYear();

// Scroll-reveal animation
const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { threshold: .12 });
document.querySelectorAll('.card,.vcard,.cust,.sol,.svc,.steps>div').forEach(el => { el.classList.add('reveal'); io.observe(el); });
document.querySelectorAll('nav a').forEach(a => a.addEventListener('click', () => document.body.classList.remove('open')));

document.querySelectorAll('form.ajax').forEach(form => {
  const status = form.querySelector('.status');
  form.addEventListener('submit', async e => {
    e.preventDefault();
    status.className = 'status';
    status.textContent = 'Sending...';
    try {
      const res = await fetch(form.action, { method: 'POST', body: new FormData(form) });
      const data = await res.json();
      status.className = 'status ' + (data.ok ? 'ok' : 'err');
      status.textContent = data.message;
      if (data.ok) form.reset();
    } catch (err) {
      status.className = 'status err';
      status.textContent = 'Could not send. Please email us directly.';
    }
  });
});
