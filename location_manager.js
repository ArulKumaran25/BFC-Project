// ============================================================
// location_manager.js — BFC Hotel Delivery Location Manager
// Features:
//   • Tamil Nadu district autocomplete (select-only, no free text)
//   • "Use Current Location" via browser GPS + reverse geocode
//   • Global applyCartUI() — swaps Add to Cart ↔ Coming Soon
//   • enforceServiceable() gate used by addToCart / proceedCheckout
// ============================================================

// ── Global State (declared first — referenced by all functions below) ──
let isServiceableGlobal = false;
let _selectedDistrict   = null;

// ── All 38 Tamil Nadu Districts ──
const TN_DISTRICTS = [
    "Ariyalur", "Chengalpattu", "Chennai", "Coimbatore", "Cuddalore",
    "Dharmapuri", "Dindigul", "Erode", "Kallakurichi", "Kancheepuram",
    "Karur", "Krishnagiri", "Madurai", "Mayiladuthurai", "Nagapattinam",
    "Namakkal", "Nilgiris", "Perambalur", "Pudukkottai", "Ramanathapuram",
    "Ranipet", "Salem", "Sivaganga", "Tenkasi", "Thanjavur", "Theni",
    "Thoothukudi", "Tiruchirappalli", "Tirunelveli", "Tirupattur",
    "Tiruppur", "Tiruvallur", "Tiruvannamalai", "Tiruvarur", "Vellore",
    "Viluppuram", "Virudhunagar", "Kanyakumari"
];

document.addEventListener('DOMContentLoaded', () => {

    // ── 1. Inject Location Button after logo in header ──
    const header = document.querySelector('header');
    if (header) {
        const logo = header.querySelector('.logo');
        if (logo) {
            logo.insertAdjacentHTML('afterend', `
                <div id="locationBtn" onclick="openLocationModal()"
                     style="margin-left:16px; display:inline-flex; align-items:center; gap:7px;
                            cursor:pointer; color:#d4af37; background:rgba(255,255,255,0.08);
                            padding:7px 14px; border-radius:20px; border:1px solid rgba(255,255,255,0.15);
                            transition:0.3s; font-weight:600; font-size:0.88rem; white-space:nowrap;">
                    <i class="fa-solid fa-location-dot"></i>
                    <span id="currentLocText">Select Location</span>
                    <i class="fa-solid fa-chevron-down" style="font-size:0.65rem; opacity:0.7;"></i>
                </div>
            `);
        }
    }

    // ── 2. Inject Modal + CSS ──
    document.body.insertAdjacentHTML('beforeend', buildModalHTML());

    // ── 3. Wire autocomplete input events ──
    wireAutocomplete();

    // ── 4. Init from localStorage ──
    initLocation();
});

// ============================================================
//  MODAL HTML builder
// ============================================================
function buildModalHTML() {
    return `
    <style>
        /* ── Overlay ── */
        .loc-overlay {
            position:fixed; inset:0;
            background:rgba(15,42,68,0.93); backdrop-filter:blur(8px);
            z-index:9999; display:none; align-items:center; justify-content:center;
        }
        /* ── Modal box ── */
        .loc-box {
            background:#0f2a44; border:1px solid rgba(255,255,255,0.14);
            border-radius:22px; padding:32px 28px; width:92%; max-width:440px;
            color:#fff; box-shadow:0 16px 60px rgba(0,0,0,0.65); position:relative;
            font-family:'Poppins',sans-serif;
        }
        .loc-box h3 {
            color:#d4af37; font-family:'Playfair Display',serif;
            font-size:1.45rem; margin-bottom:6px;
        }
        .loc-box .loc-subtitle {
            font-size:0.82rem; opacity:0.65; margin-bottom:20px;
        }
        .loc-close-btn {
            position:absolute; top:14px; right:16px;
            cursor:pointer; color:rgba(255,255,255,0.45); font-size:1.1rem;
            background:none; border:none; padding:4px;
            transition:color 0.2s;
        }
        .loc-close-btn:hover { color:#fff; }

        /* ── GPS button ── */
        .loc-gps-btn {
            width:100%; display:flex; align-items:center; justify-content:center;
            gap:9px; padding:12px 16px;
            background:rgba(78,195,255,0.1); border:1px solid rgba(78,195,255,0.35);
            border-radius:12px; color:#7dd8f8; font-weight:600; font-size:0.9rem;
            cursor:pointer; transition:0.25s; margin-bottom:16px;
            font-family:'Poppins',sans-serif;
        }
        .loc-gps-btn:hover { background:rgba(78,195,255,0.18); border-color:rgba(78,195,255,0.6); }
        .loc-gps-btn.loading { opacity:0.6; cursor:not-allowed; }

        /* ── Divider ── */
        .loc-divider {
            display:flex; align-items:center; gap:10px;
            margin-bottom:16px; font-size:0.78rem; opacity:0.45;
        }
        .loc-divider::before, .loc-divider::after {
            content:''; flex:1; height:1px; background:rgba(255,255,255,0.15);
        }

        /* ── Search wrapper ── */
        .loc-search-wrap { position:relative; margin-bottom:6px; }
        .loc-search-input {
            width:100%; padding:12px 40px 12px 14px;
            background:rgba(0,0,0,0.3); border:1px solid rgba(255,255,255,0.15);
            border-radius:12px; color:#fff; font-size:0.95rem; outline:none;
            font-family:'Poppins',sans-serif; transition:border-color 0.2s;
        }
        .loc-search-input:focus { border-color:#d4af37; }
        .loc-search-icon {
            position:absolute; right:13px; top:50%; transform:translateY(-50%);
            color:#d4af37; opacity:0.7; pointer-events:none; font-size:0.9rem;
        }

        /* ── Suggestions dropdown ── */
        .loc-suggestions {
            background:#0a1f33; border:1px solid rgba(255,255,255,0.12);
            border-radius:10px; max-height:200px; overflow-y:auto;
            margin-bottom:14px; display:none;
        }
        .loc-suggestions::-webkit-scrollbar { width:4px; }
        .loc-suggestions::-webkit-scrollbar-thumb { background:#d4af37; border-radius:4px; }
        .loc-sug-item {
            padding:11px 14px; cursor:pointer; font-size:0.9rem;
            border-bottom:1px solid rgba(255,255,255,0.05); transition:background 0.15s;
            display:flex; align-items:center; gap:8px;
        }
        .loc-sug-item:last-child { border-bottom:none; }
        .loc-sug-item:hover, .loc-sug-item.active { background:rgba(212,175,55,0.12); color:#d4af37; }
        .loc-sug-item i { font-size:0.78rem; opacity:0.5; }
        .loc-sug-empty { padding:14px; text-align:center; font-size:0.85rem; opacity:0.5; }

        /* ── Primary confirm button ── */
        .loc-confirm-btn {
            width:100%; padding:13px; margin-top:4px;
            background:linear-gradient(45deg,#d4af37,#f1c94b);
            color:#0f2a44; border:none; border-radius:12px;
            font-weight:800; font-size:1rem; cursor:pointer;
            font-family:'Poppins',sans-serif; transition:opacity 0.2s;
        }
        .loc-confirm-btn:disabled { opacity:0.4; cursor:not-allowed; }

        /* ── Error text ── */
        .loc-err { color:#ff6b6b; font-size:0.82rem; margin-bottom:10px; display:none; min-height:18px; }

        /* ── Status text ── */
        .loc-status { font-size:0.82rem; color:#7dd8f8; margin-bottom:10px; display:none; }

        /* ── Not Serviceable block ── */
        #locNotServBlock { display:none; margin-top:14px; }
        .loc-not-serv-badge {
            background:rgba(255,107,107,0.1); border:1px solid rgba(255,107,107,0.3);
            border-radius:12px; padding:16px; margin-bottom:14px; text-align:center;
        }
        .loc-not-serv-badge i { font-size:1.6rem; color:#ff6b6b; margin-bottom:8px; display:block; }
        .loc-not-serv-badge strong { display:block; margin-bottom:4px; font-size:1rem; }
        .loc-not-serv-badge span { font-size:0.8rem; opacity:0.65; }
        .loc-notify-input {
            width:100%; padding:11px 14px;
            background:rgba(0,0,0,0.3); border:1px solid rgba(255,255,255,0.15);
            border-radius:10px; color:#fff; font-size:0.9rem; outline:none;
            font-family:'Poppins',sans-serif; margin-bottom:10px;
        }
        .loc-notify-input:focus { border-color:#d4af37; }
        .loc-notify-btn {
            width:100%; padding:11px;
            background:rgba(212,175,55,0.15); border:1px solid rgba(212,175,55,0.4);
            border-radius:10px; color:#d4af37; font-weight:700; font-size:0.9rem;
            cursor:pointer; font-family:'Poppins',sans-serif; margin-bottom:8px; transition:0.2s;
        }
        .loc-notify-btn:hover { background:rgba(212,175,55,0.25); }
        .loc-change-btn {
            width:100%; padding:10px;
            background:rgba(255,255,255,0.07); border:1px solid rgba(255,255,255,0.12);
            border-radius:10px; color:rgba(255,255,255,0.7); font-size:0.88rem;
            cursor:pointer; font-family:'Poppins',sans-serif; transition:0.2s;
        }
        .loc-change-btn:hover { background:rgba(255,255,255,0.12); }

        /* ── Coming Soon product badge ── */
        .coming-soon-btn {
            width:100%; padding:11px; display:flex; align-items:center;
            justify-content:center; gap:6px;
            background:rgba(255,255,255,0.04);
            border:1px dashed rgba(212,175,55,0.35); border-radius:30px;
            color:rgba(212,175,55,0.7); font-weight:600; font-size:0.85rem;
            cursor:not-allowed; font-family:'Poppins',sans-serif;
        }
    </style>

    <!-- Location Modal -->
    <div class="loc-overlay" id="locOverlay">
      <div class="loc-box">
        <button class="loc-close-btn" onclick="closeLocationModal()" title="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <h3 id="locModalTitle"><i class="fa-solid fa-map-location-dot" style="margin-right:8px;"></i>Delivery Location</h3>
        <p class="loc-subtitle" id="locSubtitle">Select your area to check if we deliver there.</p>

        <!-- Main selection block -->
        <div id="locSelectBlock">
            <!-- GPS -->
            <button class="loc-gps-btn" id="locGpsBtn" onclick="useCurrentLocation()">
                <i class="fa-solid fa-location-crosshairs"></i> Use Current Location
            </button>

            <div class="loc-divider">OR SEARCH DISTRICT</div>

            <!-- Autocomplete -->
            <div class="loc-search-wrap">
                <input type="text" id="locSearchInput" class="loc-search-input"
                       placeholder="Type a Tamil Nadu district..." autocomplete="off">
                <i class="fa-solid fa-magnifying-glass loc-search-icon"></i>
            </div>
            <div id="locSuggestions" class="loc-suggestions"></div>

            <div class="loc-err" id="locErr"></div>
            <div class="loc-status" id="locStatus"></div>

            <button class="loc-confirm-btn" id="locConfirmBtn" onclick="confirmSelectedDistrict()" disabled>
                <i class="fa-solid fa-check" style="margin-right:6px;"></i>Confirm Location
            </button>
        </div>

        <!-- Not serviceable block -->
        <div id="locNotServBlock">
            <div class="loc-not-serv-badge">
                <i class="fa-solid fa-clock"></i>
                <strong>Coming Soon to <span id="locNotServCity"></span>!</strong>
                <span>We're not delivering there yet, but we're expanding fast.</span>
            </div>
            <input type="tel" id="locNotifyPhone" class="loc-notify-input" placeholder="Your Phone — we'll notify you!">
            <button class="loc-notify-btn" onclick="submitNotify()">
                <i class="fa-solid fa-bell"></i> Notify Me
            </button>
            <button class="loc-change-btn" onclick="showSelectBlock()">
                <i class="fa-solid fa-rotate-left"></i> Change Location
            </button>
        </div>
      </div>
    </div>`;
}

// ============================================================
// Autocomplete wiring
// ============================================================
// (_selectedDistrict is declared at the top of this file)

function wireAutocomplete() {
    // Wait for DOM elements to be available
    setTimeout(() => {
        const input = document.getElementById('locSearchInput');
        const list  = document.getElementById('locSuggestions');
        const btn   = document.getElementById('locConfirmBtn');
        if (!input) return;

        input.addEventListener('input', () => {
            _selectedDistrict = null;        // clear on any typing
            if (btn) btn.disabled = true;
            showLocError('');

            const q = input.value.trim().toLowerCase();
            if (q.length < 1) { hideSuggestions(); return; }

            const matches = TN_DISTRICTS.filter(d => d.toLowerCase().startsWith(q));
            if (matches.length === 0) {
                list.innerHTML = `<div class="loc-sug-empty"><i class="fa-solid fa-triangle-exclamation"></i> No Tamil Nadu district found</div>`;
                list.style.display = 'block';
                return;
            }
            list.innerHTML = matches.map(d => `
                <div class="loc-sug-item" onclick="selectDistrict('${d}')">
                    <i class="fa-solid fa-location-dot"></i> ${d}
                </div>`).join('');
            list.style.display = 'block';
        });

        // Prevent raw text submission on Enter
        input.addEventListener('keydown', e => {
            if (e.key === 'Enter') { e.preventDefault(); }
        });

        // Close suggestions on outside click
        document.addEventListener('click', e => {
            if (!e.target.closest('.loc-search-wrap') && !e.target.closest('.loc-suggestions')) {
                hideSuggestions();
            }
        });
    }, 200);
}

function hideSuggestions() {
    const list = document.getElementById('locSuggestions');
    if (list) list.style.display = 'none';
}

// Called when user clicks a suggestion item
window.selectDistrict = function(district) {
    _selectedDistrict = district;
    const input = document.getElementById('locSearchInput');
    const btn   = document.getElementById('locConfirmBtn');
    if (input) input.value = district;
    if (btn)   btn.disabled = false;
    hideSuggestions();
    showLocError('');
};

// ============================================================
// Confirm button handler
// ============================================================
window.confirmSelectedDistrict = async function() {
    if (!_selectedDistrict) {
        showLocError('Please select a district from the list.');
        return;
    }
    await checkAndApplyLocation(_selectedDistrict);
};

// ============================================================
// Use Current Location (GPS)
// ============================================================
window.useCurrentLocation = function() {
    if (!navigator.geolocation) {
        showLocError('Geolocation is not supported by your browser.');
        return;
    }
    // Clear any previous error (e.g. old "Location blocked" message from prior attempt)
    showLocError('');
    setGpsLoading(true);
    setLocStatus('Detecting your location...');

    navigator.geolocation.getCurrentPosition(
        async (pos) => {
            const { latitude, longitude } = pos.coords;
            setLocStatus('Identifying your district...');

            // AbortController gives the Nominatim fetch a hard 5s deadline
            const controller = new AbortController();
            const timeoutId  = setTimeout(() => controller.abort(), 5000);

            try {
                // FIX #1: Removed 'User-Agent' header — it is a forbidden browser header
                // and was triggering a CORS preflight that Nominatim does not support,
                // causing the fetch to hang indefinitely.
                const url = `https://nominatim.openstreetmap.org/reverse?lat=${latitude}&lon=${longitude}&format=json&accept-language=en`;
                const res = await fetch(url, { signal: controller.signal });
                const geo = await res.json();

                const addr     = geo.address || {};
                const district = addr.county || addr.state_district || addr.city || addr.town || addr.village || '';
                const cleaned  = district.replace(/\s*district\s*/i, '').trim();

                const matched = TN_DISTRICTS.find(d => d.toLowerCase() === cleaned.toLowerCase());

                if (matched) {
                    window.selectDistrict(matched);
                    setLocStatus('\uD83D\uDCCD Detected: ' + matched);
                    setTimeout(() => checkAndApplyLocation(matched), 800);
                } else {
                    const partial = TN_DISTRICTS.find(d =>
                        d.toLowerCase().includes(cleaned.toLowerCase()) ||
                        cleaned.toLowerCase().includes(d.toLowerCase())
                    );
                    if (partial) {
                        window.selectDistrict(partial);
                        setLocStatus('\uD83D\uDCCD Detected near: ' + partial);
                        setTimeout(() => checkAndApplyLocation(partial), 800);
                    } else {
                        const inp = document.getElementById('locSearchInput');
                        if (inp) inp.value = cleaned;
                        showLocError('Detected "' + cleaned + '" — please select your district from the list.');
                    }
                }
            } catch (e) {
                // Handles both network errors AND AbortController timeout
                const msg = e.name === 'AbortError'
                    ? 'Location lookup timed out. Please select manually.'
                    : 'Could not identify your district. Please select manually.';
                showLocError(msg);
            } finally {
                // FIX #2: Always stop the loading spinner — no matter what happens above
                clearTimeout(timeoutId);
                setGpsLoading(false);
                setLocStatus('');
            }
        },
        (err) => {
            // GPS error callback — always resets loading state
            setGpsLoading(false);
            setLocStatus('');
            if (err.code === 1) {
                // Permission denied — show inline step-by-step guide
                showGpsPermissionGuide();
            } else if (err.code === 3) {
                // Timeout — provide specific hardware/system troubleshooting
                showLocError(`
                    <strong style="color:#ff6b6b;display:block;margin-bottom:5px;">Location request timed out.</strong>
                    <p style="font-size:0.8rem;margin-bottom:8px;opacity:0.9;">Your device is taking too long to respond. This usually happens because:</p>
                    <ul style="font-size:0.78rem;margin-bottom:8px;padding-left:18px;opacity:0.8;">
                        <li><strong>System Location is OFF:</strong> Check Windows Settings > Privacy > Location.</li>
                        <li><strong>No GPS/Wi-Fi:</strong> Desktop PCs without Wi-Fi often can't detect location.</li>
                    </ul>
                    <p style="font-size:0.8rem;opacity:0.7;">Please select your district manually from the list below.</p>
                `);
            } else {
                const msgs = {
                    2: 'Your GPS location is currently unavailable. Please select your district manually.',
                };
                showLocError(msgs[err.code] || 'Could not get your location. Please select manually.');
            }
        },
        { 
            timeout: 15000, 
            enableHighAccuracy: false,
            maximumAge: 60000 
        }
    );
};

function setGpsLoading(on) {
    const btn = document.getElementById('locGpsBtn');
    if (!btn) return;
    if (on) {
        btn.classList.add('loading');
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Detecting...';
        btn.disabled = true;
    } else {
        btn.classList.remove('loading');
        btn.innerHTML = '<i class="fa-solid fa-location-crosshairs"></i> Use Current Location';
        btn.disabled = false;
    }
}

function showGpsPermissionGuide() {
    // Detect browser for specific steps
    const isFirefox = navigator.userAgent.toLowerCase().includes('firefox');
    const steps = isFirefox
        ? `<li>Click the <strong>lock icon</strong> in the address bar</li>
           <li>Click <strong>"Connection Secure" → "More Information"</strong></li>
           <li>Go to the <strong>Permissions</strong> tab</li>
           <li>Set <strong>"Access Your Location"</strong> → <strong>Allow</strong></li>
           <li>Refresh this page and try again</li>`
        : `<li>Click the <strong>🔒 lock icon</strong> in the address bar</li>
           <li>Click <strong>"Site settings"</strong> or <strong>"Permissions"</strong></li>
           <li>Find <strong>Location</strong> → change to <strong>Allow</strong></li>
           <li>Refresh this page and try again</li>`;

    const el = document.getElementById('locErr');
    if (!el) return;
    el.style.display = 'block';
    el.innerHTML = `
        <div style="display:flex;align-items:flex-start;gap:8px;margin-bottom:6px;">
            <i class="fa-solid fa-circle-exclamation" style="color:#ff6b6b;margin-top:2px;flex-shrink:0;"></i>
            <strong style="color:#ff6b6b;">Location access is blocked.</strong>
        </div>
        <p style="margin:0 0 8px;opacity:0.85;font-size:0.8rem;">To use GPS, allow location access in your browser:</p>
        <ol style="margin:0 0 8px;padding-left:18px;font-size:0.8rem;line-height:1.7;opacity:0.9;">
            ${steps}
        </ol>
        <p style="margin:0;font-size:0.78rem;opacity:0.6;">Or just type your district below.</p>
    `;
}

// ============================================================
// Core: check serviceability + apply everywhere
// ============================================================
async function checkAndApplyLocation(city) {
    setLocStatus('Checking serviceability...');
    showLocError('');

    try {
        const res  = await fetch('api/check_location.php', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify({ city_name: city })
        });
        const data = await res.json();
        setLocStatus('');

        if (data.serviceable) {
            // ── SERVICEABLE ──
            localStorage.setItem('delivery_location', data.city);
            localStorage.setItem('is_serviceable',   'true');
            isServiceableGlobal = true;

            updateHeaderText(data.city);
            closeLocationModal();
            applyCartUI();
            if (typeof onLocationUpdated === 'function') onLocationUpdated();

            // Pre-fill checkout address placeholder
            const addr = document.getElementById('address');
            if (addr) addr.placeholder = `House No, Street, ${data.city}...`;

        } else {
            // ── NOT SERVICEABLE ──
            localStorage.setItem('delivery_location', city);
            localStorage.setItem('is_serviceable',   'false');
            isServiceableGlobal = false;

            updateHeaderText(city);
            applyCartUI();
            showNotServBlock(city);
            if (typeof onLocationUpdated === 'function') onLocationUpdated();
        }
    } catch (e) {
        setLocStatus('');
        showLocError('Error checking availability. Please try again.');
    }
}

// ============================================================
// UI helpers
// ============================================================
function showLocError(msg) {
    const el = document.getElementById('locErr');
    if (!el) return;
    el.innerHTML     = msg;
    el.style.display  = msg ? 'block' : 'none';
}

function setLocStatus(msg) {
    const el = document.getElementById('locStatus');
    if (!el) return;
    el.textContent    = msg;
    el.style.display  = msg ? 'block' : 'none';
}

function updateHeaderText(city) {
    const el = document.getElementById('currentLocText');
    if (el) el.innerText = city;
}

function showNotServBlock(city) {
    document.getElementById('locSelectBlock').style.display    = 'none';
    document.getElementById('locNotServBlock').style.display   = 'block';
    document.getElementById('locModalTitle').innerHTML         = '<i class="fa-solid fa-clock" style="margin-right:8px;"></i>Coming Soon';
    document.getElementById('locSubtitle').textContent         = "We're working hard to reach you!";
    const cityEl = document.getElementById('locNotServCity');
    if (cityEl) cityEl.textContent = city;
}

window.showSelectBlock = function() {
    document.getElementById('locSelectBlock').style.display    = 'block';
    document.getElementById('locNotServBlock').style.display   = 'none';
    document.getElementById('locModalTitle').innerHTML         = '<i class="fa-solid fa-map-location-dot" style="margin-right:8px;"></i>Delivery Location';
    document.getElementById('locSubtitle').textContent         = 'Select your area to check if we deliver there.';
    _selectedDistrict = null;
    const input = document.getElementById('locSearchInput');
    const btn   = document.getElementById('locConfirmBtn');
    if (input) { input.value = ''; }
    if (btn)   { btn.disabled = true; }
    showLocError('');
    setLocStatus('');
};

// ============================================================
// Notify Me
// ============================================================
window.submitNotify = async function() {
    const phone = document.getElementById('locNotifyPhone').value.trim();
    const city  = localStorage.getItem('delivery_location') || '';
    if (!phone) { alert('Please enter your phone number.'); return; }

    try {
        await fetch('api/save_notify.php', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify({ phone, requested_location: city })
        });
        alert(`Got it! We'll notify you when we start delivering in ${city}.`);
        closeLocationModal();
    } catch (e) {
        alert('Failed to save. Please try again.');
    }
};

// ============================================================
// Modal open / close
// ============================================================
window.openLocationModal = function() {
    showSelectBlock();                           // always start fresh on open
    // Pre-fill if a district was previously selected
    const saved = localStorage.getItem('delivery_location');
    if (saved && TN_DISTRICTS.includes(saved)) {
        const input = document.getElementById('locSearchInput');
        if (input) { input.value = saved; _selectedDistrict = saved; }
        const btn = document.getElementById('locConfirmBtn');
        if (btn) btn.disabled = false;
        // If previous was not serviceable, show that block
        if (localStorage.getItem('is_serviceable') === 'false') {
            showNotServBlock(saved);
        }
    }
    document.getElementById('locOverlay').style.display = 'flex';
};

window.closeLocationModal = function() {
    document.getElementById('locOverlay').style.display = 'none';
};

// ============================================================
// initLocation — called on DOMContentLoaded
// ============================================================
function initLocation() {
    const savedLoc  = localStorage.getItem('delivery_location');
    const isServStr = localStorage.getItem('is_serviceable');

    if (savedLoc) {
        updateHeaderText(savedLoc);
        isServiceableGlobal = (isServStr === 'true');
    } else {
        isServiceableGlobal = false;
        openLocationModal();     // force modal on first visit
    }

    applyCartUI();
    setTimeout(applyCartUI, 700);  // re-run after dynamic menu render
}

// (isServiceableGlobal and _selectedDistrict are declared at the top of this file)

// ============================================================
// applyCartUI — THE single function controlling all CTAs
// ============================================================
function applyCartUI() {
    const addBtns = document.querySelectorAll('.add-btn');

    if (isServiceableGlobal) {
        addBtns.forEach(btn => { btn.style.display = ''; });
        document.querySelectorAll('.coming-soon-btn').forEach(el => el.remove());
    } else {
        addBtns.forEach(btn => {
            btn.style.display = 'none';
            const next = btn.nextElementSibling;
            if (!next || !next.classList.contains('coming-soon-btn')) {
                const badge = document.createElement('div');
                badge.className = 'coming-soon-btn';
                badge.innerHTML = '<i class="fa-solid fa-clock"></i> Coming Soon';
                btn.parentNode.insertBefore(badge, btn.nextSibling);
            }
        });
    }
}

// ============================================================
// enforceServiceable — gate for addToCart / proceedCheckout
// Returns true if allowed, false + opens modal if blocked.
// ============================================================
window.enforceServiceable = function() {
    if (!isServiceableGlobal) {
        openLocationModal();
        return false;
    }
    return true;
};
