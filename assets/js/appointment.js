document.getElementById('appt').addEventListener('submit', e => {
  e.preventDefault();
  const f = new FormData(e.target);
  const t = `Hello, I would like to book an appointment.\nName: ${f.get('n')}\nPhone: ${f.get('p')}\nClinic: ${f.get('c')}\nDate: ${f.get('d')}\nConcern: ${f.get('k')}\nNotes: ${f.get('m') || '-'}`;
  window.open('https://wa.me/' + (window.NEUROCARE ? NEUROCARE.wa : '') + '?text=' + encodeURIComponent(t), '_blank', 'noopener');
});
