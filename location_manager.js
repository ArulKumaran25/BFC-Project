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

    // ── 1. Inject Location Button into new navbar ──
    // Try new navbar first (.bfc-nav), then fallback to old header
    const nav    = document.querySelector('.bfc-nav');
    const spacer = nav ? nav.querySelector('.nav-spacer') : null;
    if (nav && spacer) {
        spacer.insertAdjacentHTML('afterend', `
            <div id="locationBtn" onclick="openLocationModal()"
                 style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;
                        color:#374151;background:#F9FAFB;padding:7px 13px;
                        border-radius:999px;border:1.5px solid #E5E7EB;
                        transition:all 0.22s;font-weight:600;font-size:0.82rem;
                        white-space:nowrap;font-family:'Inter',sans-serif;"
                 onmouseover="this.style.borderColor='#FFC107';this.style.color='#D97706'"
                 onmouseout="this.style.borderColor='#E5E7EB';this.style.color='#374151'">
                <i class="fa-solid fa-location-dot" style="color:#FFC107;font-size:0.85rem"></i>
                <span id="currentLocText">Select Location</span>
                <i class="fa-solid fa-chevron-down" style="font-size:0.6rem;opacity:0.5"></i>
            </div>
        `);
    } else {
        // Fallback: old header structure
        const header = document.querySelector('header');
        if (header) {
            const logo = header.querySelector('.logo');
            if (logo) {
                logo.insertAdjacentHTML('afterend', `
                    <div id="locationBtn" onclick="openLocationModal()"
                         style="margin-left:16px;display:inline-flex;align-items:center;gap:7px;
                                cursor:pointer;color:#D97706;background:#FFF8E1;padding:7px 14px;
                                border-radius:20px;border:1.5px solid #FFC107;
                                transition:0.3s;font-weight:600;font-size:0.88rem;white-space:nowrap;
                                font-family:'Inter',sans-serif;">
                        <i class="fa-solid fa-location-dot"></i>
                        <span id="currentLocText">Select Location</span>
                        <i class="fa-solid fa-chevron-down" style="font-size:0.65rem;opacity:0.7"></i>
                    </div>
                `);
            }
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
            /* translateZ(0) creates a GPU compositing layer, escaping any
               ancestor containing-block created by CSS transform animations
               (e.g. the food-strip scrolling animation on the home page). */
            position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(0,0,0,0.55); backdrop-filter:blur(6px);
            z-index:99999; display:none; align-items:center; justify-content:center;
            padding:12px;
            transform:translateZ(0); -webkit-transform:translateZ(0);
        }
        @keyframes locFadeIn { from{opacity:0} to{opacity:1} }
        /* ── Modal box ── */
        .loc-box {
            background:var(--bg-card,#ffffff); border:1px solid var(--border-color,#E5E7EB);
            border-radius:16px; padding:16px 18px 14px; width:100%; max-width:380px;
            max-height:calc(100vh - 24px); overflow-y:auto;
            color:var(--text-primary,#111827); box-shadow:0 20px 60px rgba(0,0,0,0.22); position:relative;
            font-family:'Inter',-apple-system,sans-serif;
            animation:locSlideUp .25s cubic-bezier(.34,1.2,.64,1);
        }
        @keyframes locSlideUp { from{opacity:0;transform:translateY(18px)} to{opacity:1;transform:translateY(0)} }
        .loc-box::-webkit-scrollbar { width:4px; }
        .loc-box::-webkit-scrollbar-thumb { background:var(--yellow,#FFC107); border-radius:4px; }
        .loc-header { display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:10px; }
        .loc-header-text h3 {
            color:var(--text-primary,#111827); font-family:'Inter',sans-serif; font-weight:800;
            font-size:0.95rem; margin:0 1px;
        }
        .loc-header-text h3 i { color:#D97706; margin-right:5px; }
        .loc-header-text p { font-size:0.72rem; color:var(--text-secondary,#6B7280); margin:0; }
        .loc-close-btn {
            cursor:pointer; color:var(--text-muted,#9CA3AF); font-size:0.82rem;
            background:var(--grey-100,#F3F4F6); border:none; border-radius:50%;
            width:28px; height:28px; min-width:28px; display:flex; align-items:center; justify-content:center;
            transition:all 0.18s; flex-shrink:0;
        }
        .loc-close-btn:hover { background:var(--grey-200,#E5E7EB); color:var(--text-primary,#111827); }

        .loc-gps-btn {
            width:100%; display:flex; align-items:center; justify-content:center;
            gap:7px; padding:8px 12px;
            background:#EFF6FF; border:1.5px solid #BFDBFE;
            border-radius:9px; color:#1D4ED8; font-weight:600; font-size:0.8rem;
            cursor:pointer; transition:0.18s; margin-bottom:7px;
            font-family:'Inter',sans-serif;
        }
        .loc-gps-btn:hover { background:#DBEAFE; border-color:#93C5FD; }
        .loc-gps-btn.loading { opacity:0.6; cursor:not-allowed; }
        [data-theme="dark"] .loc-gps-btn { background:rgba(29,78,216,.12); border-color:rgba(147,197,253,.3); color:#93C5FD; }

        .loc-divider {
            display:flex; align-items:center; gap:7px;
            margin-bottom:7px; font-size:0.64rem; color:var(--text-muted,#9CA3AF);
            font-weight:700; letter-spacing:0.5px; text-transform:uppercase;
        }
        .loc-divider::before, .loc-divider::after {
            content:''; flex:1; height:1px; background:var(--border-color,#E5E7EB);
        }

        .loc-search-wrap { position:relative; margin-bottom:5px; }
        .loc-search-input {
            width:100%; padding:8px 34px 8px 11px;
            background:var(--bg-input,#F9FAFB); border:1.5px solid var(--border-color,#E5E7EB);
            border-radius:9px; color:var(--text-primary,#111827); font-size:0.82rem; outline:none;
            font-family:'Inter',sans-serif; transition:border-color 0.18s;
        }
        .loc-search-input:focus { border-color:#FFC107; box-shadow:0 0 0 3px rgba(255,193,7,0.12); background:var(--bg-card,#fff); }
        .loc-search-input::placeholder { color:var(--text-muted,#D1D5DB); }
        .loc-search-icon {
            position:absolute; right:12px; top:50%; transform:translateY(-50%);
            color:#FFC107; pointer-events:none; font-size:0.82rem;
        }

        .loc-suggestions {
            background:var(--bg-card,#fff); border:1px solid var(--border-color,#E5E7EB);
            border-radius:9px; max-height:140px; overflow-y:auto;
            margin-bottom:7px; display:none; box-shadow:0 4px 16px rgba(0,0,0,0.1);
        }
        .loc-suggestions::-webkit-scrollbar { width:4px; }
        .loc-suggestions::-webkit-scrollbar-thumb { background:#FFC107; border-radius:4px; }
        .loc-sug-item {
            padding:8px 11px; cursor:pointer; font-size:0.8rem; color:var(--text-secondary,#374151);
            border-bottom:1px solid var(--border-color,#F3F4F6); transition:background 0.12s;
            display:flex; align-items:center; gap:6px; font-family:'Inter',sans-serif;
        }
        .loc-sug-item:last-child { border-bottom:none; }
        .loc-sug-item:hover, .loc-sug-item.active { background:var(--yellow-light,#FFF8E1); color:#D97706; }
        .loc-sug-item i { font-size:0.7rem; color:#FFC107; }
        .loc-sug-empty { padding:12px; text-align:center; font-size:0.82rem; color:var(--text-muted,#9CA3AF); }

        /* ── Primary confirm button ── */
        .loc-confirm-btn {
            width:100%; padding:9px; margin-top:2px;
            background:#FFC107; color:#111827; border:none; border-radius:999px;
            font-weight:800; font-size:0.85rem; cursor:pointer;
            font-family:'Inter',sans-serif; transition:all 0.18s;
        }
        .loc-confirm-btn:hover:not(:disabled) { background:#F59E0B; color:#fff; transform:translateY(-1px); box-shadow:0 4px 16px rgba(255,193,7,.4); }
        .loc-confirm-btn:disabled { opacity:0.38; cursor:not-allowed; }
        .loc-err { color:#DC2626; font-size:0.72rem; margin-bottom:6px; display:none;
            background:#FEF2F2; padding:6px 9px; border-radius:7px; border-left:3px solid #DC2626; }
        [data-theme="dark"] .loc-err { background:rgba(220,38,38,.12); }
        .loc-status { font-size:0.72rem; color:#1D4ED8; margin-bottom:6px;
            display:none; background:#EFF6FF; padding:5px 9px; border-radius:7px; }
        [data-theme="dark"] .loc-status { background:rgba(29,78,216,.12); color:#93C5FD; }

        #locNotServBlock { display:none; margin-top:4px; }
        .loc-not-serv-badge {
            background:#FEF2F2; border:1px solid #FECACA;
            border-radius:9px; padding:10px 12px; margin-bottom:8px; text-align:center;
        }
        [data-theme="dark"] .loc-not-serv-badge { background:rgba(220,38,38,.1); border-color:rgba(220,38,38,.25); }
        .loc-not-serv-badge i { font-size:1.1rem; color:#DC2626; margin-bottom:4px; display:block; }
        .loc-not-serv-badge strong { display:block; margin-bottom:2px; font-size:0.82rem; color:var(--text-primary,#111827); }
        .loc-not-serv-badge span { font-size:0.7rem; color:var(--text-secondary,#6B7280); }
        .loc-notify-input {
            width:100%; padding:8px 11px;
            background:var(--bg-input,#F9FAFB); border:1.5px solid var(--border-color,#E5E7EB);
            border-radius:8px; color:var(--text-primary,#111827); font-size:0.8rem; outline:none;
            font-family:'Inter',sans-serif; margin-bottom:6px; transition:border-color 0.18s;
        }
        .loc-notify-input:focus { border-color:#FFC107; }
        .loc-notify-input::placeholder { color:var(--text-muted,#D1D5DB); }
        .loc-notify-btn {
            width:100%; padding:8px; background:#FFF8E1; border:1.5px solid #FFC107;
            border-radius:999px; color:#D97706; font-weight:700; font-size:0.78rem;
            cursor:pointer; font-family:'Inter',sans-serif; margin-bottom:6px; transition:0.18s;
        }
        .loc-notify-btn:hover { background:#FFC107; color:#111827; }
        .loc-change-btn {
            width:100%; padding:7px; background:var(--grey-50,#F9FAFB);
            border:1px solid var(--border-color,#E5E7EB); border-radius:999px;
            color:var(--text-secondary,#6B7280); font-size:0.76rem;
            cursor:pointer; font-family:'Inter',sans-serif; transition:0.18s;
        }
        .loc-change-btn:hover { background:var(--grey-100,#F3F4F6); color:var(--text-primary,#374151); }

        /* ── Coming Soon product badge ── */
        .coming-soon-btn {
            display:inline-flex; align-items:center; justify-content:center;
            gap:5px; padding:7px 16px;
            background:#F9FAFB; border:1.5px dashed #D1D5DB;
            border-radius:999px; color:#9CA3AF; font-weight:600; font-size:0.76rem;
            cursor:not-allowed; font-family:'Inter',sans-serif; white-space:nowrap;
        }
    </style>

    <!-- Location Modal -->
    <div class="loc-overlay" id="locOverlay" onclick="if(event.target===this)closeLocationModal()">
      <div class="loc-box">
        <!-- Header -->
        <div class="loc-header">
          <div class="loc-header-text">
            <h3 id="locModalTitle"><i class="fa-solid fa-map-location-dot"></i>Delivery Location</h3>
            <p id="locSubtitle">Select your area to check if we deliver there.</p>
          </div>
          <button class="loc-close-btn" onclick="closeLocationModal()" title="Close">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <!-- Main selection block -->
        <div id="locSelectBlock">
            <button class="loc-gps-btn" id="locGpsBtn" onclick="useCurrentLocation()">
                <i class="fa-solid fa-location-crosshairs"></i> Use Current Location
            </button>
            <div class="loc-divider">or search district</div>
            <div class="loc-search-wrap">
                <input type="text" id="locSearchInput" class="loc-search-input"
                       placeholder="Type a Tamil Nadu district..." autocomplete="off">
                <i class="fa-solid fa-magnifying-glass loc-search-icon"></i>
            </div>
            <div id="locSuggestions" class="loc-suggestions"></div>
            <div class="loc-err" id="locErr"></div>
            <div class="loc-status" id="locStatus"></div>
            <button class="loc-confirm-btn" id="locConfirmBtn" onclick="confirmSelectedDistrict()" disabled>
                <i class="fa-solid fa-check" style="margin-right:5px"></i>Confirm Location
            </button>
        </div>
        <!-- Not serviceable block -->
        <div id="locNotServBlock">
            <div class="loc-not-serv-badge">
                <i class="fa-solid fa-clock"></i>
                <strong>Coming Soon to <span id="locNotServCity"></span>!</strong>
                <span>We're not delivering there yet — expanding fast!</span>
            </div>
            <input type="tel" id="locNotifyPhone" class="loc-notify-input" placeholder="Your phone — we'll notify you!">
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
    if (!phone) { BFCAlert.toast('Please enter your phone number.','warning'); return; }

    try {
        await fetch('api/save_notify.php', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify({ phone, requested_location: city })
        });
        BFCAlert.toast(`We'll notify you when we start delivering in ${city}! 😊`,'success',4000);
        closeLocationModal();
    } catch (e) {
        BFCAlert.toast('Failed to save. Please try again.','error');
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
    // Set overlay to exact viewport dimensions via JS to guarantee correct
    // positioning even when ancestor CSS transforms create a new containing block.
    const overlay = document.getElementById('locOverlay');
    overlay.style.top    = '0px';
    overlay.style.left   = '0px';
    overlay.style.width  = window.innerWidth  + 'px';
    overlay.style.height = window.innerHeight + 'px';
    overlay.style.display = 'flex';
    // Prevent background from scrolling while modal is open
    document.documentElement.style.overflow = 'hidden';
};

window.closeLocationModal = function() {
    const overlay = document.getElementById('locOverlay');
    overlay.style.display = 'none';
    // Restore scroll
    document.documentElement.style.overflow = '';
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
