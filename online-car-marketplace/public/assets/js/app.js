/* ============================================================
   CLIENT-SIDE VALIDATION + LIVE SEARCH (Fetch API)
   ============================================================ */

// Login form
function validateLogin(event) {
    const email = document.getElementById('email');
    const pass  = document.getElementById('password');
    if (!email.value.includes('@')) { alert('Enter a valid email.'); event.preventDefault(); return false; }
    if (pass.value.length < 1)      { alert('Password is required.'); event.preventDefault(); return false; }
    return true;
}

// Register form
function validateRegister(event) {
    const email = document.getElementById('email');
    const pass  = document.getElementById('password');
    const conf  = document.getElementById('confirm_password');
    if (!email.value.includes('@'))   { alert('Enter a valid email.'); event.preventDefault(); return false; }
    if (pass.value.length < 8)        { alert('Password must be at least 8 characters.'); event.preventDefault(); return false; }
    if (pass.value !== conf.value)    { alert('Passwords do not match.'); event.preventDefault(); return false; }
    return true;
}

// Contact form
function validateContact(event) {
    const msg = document.getElementById('msg');
    if (msg.value.trim().length < 5) { alert('Please write a longer message.'); event.preventDefault(); return false; }
    return true;
}

// Car form
function validateCar(event) {
    const f = event.target;
    if ((f.make.value || '').trim() === '')  { alert('Make is required.'); event.preventDefault(); return false; }
    if ((f.model.value || '').trim() === '') { alert('Model is required.'); event.preventDefault(); return false; }
    const year = parseInt(f.year.value, 10);
    if (isNaN(year) || year < 1950)          { alert('Invalid year.'); event.preventDefault(); return false; }
    if (parseFloat(f.price.value) <= 0)      { alert('Price must be positive.'); event.preventDefault(); return false; }
    return true;
}

// Enquiry form
function validateEnquiry(event) {
    const f = event.target;
    if (f.buyer_name.value.trim() === '')  { alert('Your name is required.'); event.preventDefault(); return false; }
    if (!/^[0-9+\-\s]{7,20}$/.test(f.buyer_phone.value)) { alert('Valid phone required.'); event.preventDefault(); return false; }
    if (f.message.value.trim().length < 5) { alert('Message is too short.'); event.preventDefault(); return false; }
    return true;
}

// Report form
function validateReport(event) {
    const f = event.target;
    if (f.reason.value.trim().length < 5) { alert('Reason is too short.'); event.preventDefault(); return false; }
    return true;
}

// ---------- LIVE SEARCH using Fetch API ----------
function runLiveSearch() {
    const statusEl  = document.getElementById('search-status');
    const resultsEl = document.getElementById('car-results');
    if (!statusEl || !resultsEl) return;

    const params = new URLSearchParams({
        make:      document.getElementById('f-make').value,
        model:     document.getElementById('f-model').value,
        year:      document.getElementById('f-year').value,
        min_price: document.getElementById('f-min').value,
        max_price: document.getElementById('f-max').value,
    });

    statusEl.textContent = 'Searching…';

    // Path relative to /public/ — the API folder is a sibling of public/ (../api/)
    fetch('../api/cars_search.php?' + params.toString())
        .then(r => r.json())
        .then(data => {
            if (!data.ok) {
                statusEl.textContent = 'Error: ' + (data.error || 'unknown');
                resultsEl.innerHTML = '';
                return;
            }
            statusEl.textContent = data.count + ' result(s).';
            if (data.count === 0) {
                resultsEl.innerHTML = '<p class="muted">No cars matched your search.</p>';
                return;
            }
            // Build cards with DOM manipulation
            resultsEl.innerHTML = '';
            data.cars.forEach(car => {
                const card = document.createElement('article');
                card.className = 'car-card';
                card.innerHTML =
                    '<div class="car-image">' +
                        '<img src="assets/images/' + escapeHtml(car.image || 'nissan-xtrail.jpg') + '" onerror="this.onerror=null;this.src=\'assets/images/nissan-xtrail.jpg\'" alt="' + escapeHtml(car.make + ' ' + car.model) + '">' +
                    '</div>' +
                    '<div class="car-body">' +
                        '<h3>' + escapeHtml(car.make) + ' ' + escapeHtml(car.model) + '</h3>' +
                        '<p class="muted">' + car.year + ' · ' + Number(car.mileage).toLocaleString() + ' km</p>' +
                        '<p class="price">$' + Number(car.price).toLocaleString(undefined, {minimumFractionDigits:2}) + '</p>' +
                        '<a class="btn-outline" href="index.php?route=car_details&id=' + car.car_id + '">View Details</a>' +
                    '</div>';
                resultsEl.appendChild(card);
            });
        })
        .catch(err => {
            statusEl.textContent = 'Network error: ' + err.message;
        });
}

// Simple escaping helper for JS
function escapeHtml(s) {
    return String(s)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}