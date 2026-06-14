/*
  performance.js — Experimental client-side improvements for usability, security, and efficiency.
  These features are designed to degrade gracefully if certain elements are not present.
*/
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', init);

  function init() {
    try { enhanceAuthForms(); } catch (e) { /* no-op */ }
    try { networkStatusBanner(); } catch (e) { /* no-op */ }
    try { enhanceDashboard(); } catch (e) { /* no-op */ }
  }

  // ---------- Utilities ----------
  function $(sel, root) { return (root || document).querySelector(sel); }
  function $all(sel, root) { return Array.from((root || document).querySelectorAll(sel)); }

  function parseMoney(str) {
    // Parse currency strings like "K 12,345" or "12,345.67" to number
    if (str == null) return 0;
    const num = String(str).replace(/[^0-9.-]+/g, '');
    const val = parseFloat(num);
    return isFinite(val) ? val : 0;
  }

  function createEl(tag, props) {
    const el = document.createElement(tag);
    if (props) Object.assign(el, props);
    return el;
  }

  // ---------- 1) Auth form enhancements (index.html / index.php) ----------
  function enhanceAuthForms() {
    const loginForm = $('#login');
    const registerForm = $('#register');

    if (!loginForm && !registerForm) return; // Not on auth page

    // Show/Hide password toggles
    [loginForm, registerForm].filter(Boolean).forEach(form => {
      const pwdInputs = $all('input[type="password"]', form);
      pwdInputs.forEach(input => addPasswordToggle(input));
      preventDoubleSubmit(form);
    });

    // Remember email (login form only) — stores email in localStorage if the checkbox is ticked
    if (loginForm) {
      const emailInput = loginForm.querySelector('input[type="email"]');
      const rememberCheckbox = loginForm.querySelector('input.check-box');
      if (rememberCheckbox) rememberCheckbox.title = 'Remember your email on this device';

      const savedEmail = localStorage.getItem('wb_email');
      if (savedEmail && emailInput) {
        emailInput.value = savedEmail;
        if (rememberCheckbox) rememberCheckbox.checked = true;
      }

      loginForm.addEventListener('submit', () => {
        if (emailInput && rememberCheckbox) {
          if (rememberCheckbox.checked) {
            localStorage.setItem('wb_email', emailInput.value.trim());
          } else {
            localStorage.removeItem('wb_email');
          }
        }
      });
    }

    // Password strength meter for Register form
    if (registerForm) {
      const pwd = registerForm.querySelector('input[type="password"]');
      if (pwd) attachStrengthMeter(pwd);
    }
  }

  function addPasswordToggle(input) {
    const wrapper = document.createElement('div');
    wrapper.style.position = 'relative';
    input.parentNode.insertBefore(wrapper, input);
    wrapper.appendChild(input);

    const btn = createEl('button', {
      type: 'button',
      textContent: 'Show',
      className: 'pwd-toggle'
    });
    btn.setAttribute('aria-label', 'Show or hide password');
    Object.assign(btn.style, {
      position: 'absolute', right: '8px', top: '50%', transform: 'translateY(-50%)',
      padding: '4px 8px', cursor: 'pointer', border: '1px solid #ccc', background: '#fff'
    });
    wrapper.style.display = 'inline-block';
    wrapper.style.width = '100%';

    // Ensure input stretches full width within wrapper
    input.style.width = '100%';

    wrapper.appendChild(btn);

    btn.addEventListener('click', () => {
      const isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      btn.textContent = isPassword ? 'Hide' : 'Show';
    });
  }

  function preventDoubleSubmit(form) {
    form.addEventListener('submit', () => {
      const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.setAttribute('aria-busy', 'true');
        const orig = submitBtn.textContent;
        submitBtn.textContent = 'Please wait…';
        // In case navigation doesn’t happen, re-enable after 8s
        setTimeout(() => {
          submitBtn.disabled = false;
          submitBtn.removeAttribute('aria-busy');
          submitBtn.textContent = orig;
        }, 8000);
      }
    }, { once: true });
  }

  function attachStrengthMeter(input) {
    const meter = createEl('div');
    meter.setAttribute('aria-live', 'polite');
    Object.assign(meter.style, {
      fontSize: '12px', marginTop: '6px',
    });
    input.insertAdjacentElement('afterend', meter);

    function score(pwd) {
      let s = 0;
      if (pwd.length >= 8) s += 1;
      if (/[a-z]/.test(pwd) && /[A-Z]/.test(pwd)) s += 1;
      if (/\d/.test(pwd)) s += 1;
      if (/[^A-Za-z0-9]/.test(pwd)) s += 1;
      if (pwd.length >= 12) s += 1;
      return Math.min(s, 4); // 0..4
    }

    function render(val) {
      const labels = ['Very weak', 'Weak', 'Fair', 'Strong', 'Very strong'];
      const colors = ['#b71c1c', '#e53935', '#fbc02d', '#43a047', '#2e7d32'];
      meter.textContent = 'Password strength: ' + labels[val];
      meter.style.color = colors[val];
    }

    input.addEventListener('input', () => render(score(input.value)));
    render(0);
  }

  // ---------- 2) Network status banner (all pages) ----------
  function networkStatusBanner() {
    const banner = createEl('div', { id: 'netStatusBanner' });
    Object.assign(banner.style, {
      position: 'fixed', top: '0', left: '0', right: '0', zIndex: '10000',
      background: '#c62828', color: '#fff', textAlign: 'center', padding: '6px 10px',
      display: 'none', fontSize: '14px'
    });
    banner.textContent = 'You appear to be offline. Some actions may not work.';
    banner.setAttribute('role', 'status');
    document.body.appendChild(banner);

    function show() { banner.style.display = ''; }
    function hide() { banner.style.display = 'none'; }

    function update() { (navigator.onLine ? hide : show)(); }
    window.addEventListener('online', update);
    window.addEventListener('offline', update);
    update();
  }

  // ---------- 3) Dashboard-only enhancements ----------
  function enhanceDashboard() {
    // Run only if the services table is present
    const servicesTable = document.querySelector('.service .usage table');
    const isDashboard = !!servicesTable || /dashboard\.php(\?|$)/.test(location.pathname);
    if (!isDashboard) return;

    // Ensure Logout links navigate to server logout endpoint
    Array.from(document.querySelectorAll('a'))
      .filter(a => a.textContent && a.textContent.trim() === 'Logout' && (!a.getAttribute('href') || a.getAttribute('href') === ''))
      .forEach(a => { a.setAttribute('href', 'logout.php'); });

    idleAutoLogout({ idleMs: 15 * 60 * 1000, warnMs: 30 * 1000 });

    if (servicesTable) {
      makeTableSortable(servicesTable);
      addCsvExportButton(servicesTable);
    }
  }

  function idleAutoLogout(opts) {
    const idleMs = opts.idleMs || 900000; // default 15 min
    const warnMs = opts.warnMs || 30000;  // default 30 sec

    let idleTimer = null;
    let warnTimer = null;
    let warnEl = null;

    function startTimers() {
      clearTimers();
      idleTimer = setTimeout(() => {
        showWarning();
        warnTimer = setTimeout(() => {
          window.location.href = 'logout.php?reason=idle';
        }, warnMs);
        startCountdown(warnMs);
      }, idleMs - warnMs);
    }

    function clearTimers() {
      if (idleTimer) clearTimeout(idleTimer);
      if (warnTimer) clearTimeout(warnTimer);
      idleTimer = warnTimer = null;
    }

    function resetIdle() {
      hideWarning();
      startTimers();
    }

    function showWarning() {
      if (!warnEl) {
        warnEl = createEl('div');
        Object.assign(warnEl.style, {
          position: 'fixed', bottom: '16px', right: '16px', zIndex: '10001',
          background: '#263238', color: '#fff', padding: '12px 14px', borderRadius: '6px',
          boxShadow: '0 4px 12px rgba(0,0,0,.2)', fontSize: '14px'
        });
        const msg = createEl('span', { textContent: 'You will be logged out in ' });
        const countdown = createEl('strong', { id: 'idleCountdown', textContent: '30' });
        const stayBtn = createEl('button', { type: 'button', textContent: 'Stay signed in' });
        Object.assign(stayBtn.style, { marginLeft: '10px', padding: '6px 10px', cursor: 'pointer' });
        stayBtn.addEventListener('click', resetIdle);

        warnEl.appendChild(msg);
        warnEl.appendChild(countdown);
        warnEl.appendChild(document.createTextNode(' seconds due to inactivity.'));
        warnEl.appendChild(stayBtn);
        document.body.appendChild(warnEl);
      }
      warnEl.style.display = '';
    }

    function hideWarning() {
      if (warnEl) warnEl.style.display = 'none';
    }

    function startCountdown(ms) {
      const el = $('#idleCountdown');
      if (!el) return;
      const end = Date.now() + ms;
      const int = setInterval(() => {
        const remain = Math.max(0, Math.ceil((end - Date.now()) / 1000));
        el.textContent = String(remain);
        if (remain <= 0) clearInterval(int);
      }, 250);
    }

    ['mousemove', 'keydown', 'scroll', 'click', 'touchstart'].forEach(ev =>
      document.addEventListener(ev, resetIdle, { passive: true })
    );

    startTimers();
  }

  function makeTableSortable(table) {
    const ths = $all('thead th', table);
    ths.forEach((th, idx) => {
      th.style.cursor = 'pointer';
      th.title = 'Click to sort';
      th.addEventListener('click', () => sortBy(idx, th));
    });

    let sortState = { index: -1, dir: 1 };

    function sortBy(index, th) {
      const tbody = $('tbody', table);
      const rows = $all('tr', tbody);
      const isNumericCol = /Monthly Limit|Used|Remaining/i.test(th.textContent);

      const dir = (sortState.index === index) ? -sortState.dir : 1; // toggle
      sortState = { index, dir };

      rows.sort((a, b) => {
        const aText = a.children[index]?.textContent || '';
        const bText = b.children[index]?.textContent || '';
        const aVal = isNumericCol ? parseMoney(aText) : aText.toLowerCase();
        const bVal = isNumericCol ? parseMoney(bText) : bText.toLowerCase();
        if (aVal < bVal) return -1 * dir;
        if (aVal > bVal) return 1 * dir;
        return 0;
      });

      // Update aria-sort
      ths.forEach(h => h.removeAttribute('aria-sort'));
      th.setAttribute('aria-sort', dir === 1 ? 'ascending' : 'descending');

      // Rebuild tbody
      const frag = document.createDocumentFragment();
      rows.forEach(r => frag.appendChild(r));
      tbody.appendChild(frag);
    }
  }

  function addCsvExportButton(table) {
    const btn = createEl('button', { type: 'button', textContent: 'Export CSV' });
    Object.assign(btn.style, { margin: '10px 0', padding: '6px 10px', cursor: 'pointer' });

    table.parentNode.insertBefore(btn, table);

    btn.addEventListener('click', () => {
      const headers = $all('thead th', table).map(th => th.textContent.trim());
      const rows = $all('tbody tr', table).map(tr => $all('td', tr).map(td => td.textContent.trim()));
      const csv = [headers, ...rows].map(r => r.map(cell => '"' + cell.replace(/"/g, '""') + '"').join(',')).join('\n');
      const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'services.csv';
      document.body.appendChild(a);
      a.click();
      URL.revokeObjectURL(url);
      a.remove();
    });
  }
})();
