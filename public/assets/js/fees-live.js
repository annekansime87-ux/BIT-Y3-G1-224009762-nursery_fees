const search = document.querySelector('#fee-search');
const status = document.querySelector('#fee-status');
const grid = document.querySelector('#fee-grid');
const count = document.querySelector('#fee-count');
const statusMessage = document.querySelector('#async-status');
const basePath = document.body.dataset.basePath || '';

function escapeHtml(value) {
  return String(value).replace(/[&<>"']/g, character => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  })[character]);
}

function feeCard(fee) {
  return `
    <article class="card fee-card" data-fee-id="${fee.fee_id}">
      <span class="eyebrow">${escapeHtml(fee.status)}</span>
      <h2>${escapeHtml(fee.pupil_name)}</h2>
      <p>${escapeHtml(fee.term)} · ${escapeHtml(fee.class_name)}</p>
      <p class="meta">
        <strong>Due:</strong> ${Number(fee.amount_due).toLocaleString()}<br>
        <strong>Paid:</strong> ${Number(fee.amount_paid).toLocaleString()}
      </p>
      <div class="card-actions">
        <a class="button-ghost" href="${basePath}/fees/edit?id=${fee.fee_id}">Edit</a>
      </div>
    </article>`;
}

let timer;
async function loadFees() {
  const params = new URLSearchParams({
    q: search.value,
    status: status.value
  });
  try {
    const response = await fetch(basePath + '/api/fees?' + params, {
      headers: { Accept: 'application/json' }
    });
    const payload = await response.json();
    if (!response.ok || !payload.ok) throw new Error(payload.error || 'Request failed');
    const fees = payload.data.fees;
    grid.innerHTML = fees.map(feeCard).join('') || '<p>No fee records match.</p>';
    count.textContent = fees.length;
    statusMessage.textContent = '';
  } catch (error) {
    statusMessage.textContent = error.message;
  }
}

search.addEventListener('input', () => {
  clearTimeout(timer);
  timer = setTimeout(loadFees, 220);
});
status.addEventListener('change', loadFees);
