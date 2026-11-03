/* ═══════════════════════════════════════════════
   SINGLE SOURCE OF TRUTH — edit only this object
   ═══════════════════════════════════════════════ */
const MENU_DATA = {
  brand: { label: '<span>loan</span>perfect', href: '#' },

  items: [
    { id: 'home', label: 'Home', href: 'index.html' },

    {
      id: 'products',
      label: 'Products',
      mega: true,
      tabs: [
        {
          id: 'loan', label: 'Loan Origination Solutions',
          links: [
            { label: 'Retail',      href: 'lendperfect-los-retail.html' },
            { label: 'Agriculture', href: 'lendperfect-los-agri.html' },
            { label: 'MSME',        href: 'lendperfect-los-corporate-msme.html' },
            { label: 'Corporate',   href: 'papl.html' },
          ]
        },
        {
          id: 'digital', label: 'Digital Lending Platform',
          links: [
            { label: 'Online',   href: 'online-solution.html' },
            { label: 'Mobility', href: 'mobile-and-tab-solutions.html' },
            { label: 'DLP Online STP and Semi STP', href: 'dlp-online-stp-and-semi-stp.html' },
          ]
        },
        {
          id: 'monitoring', label: 'Loan Monitoring Solutions',
          links: [
            { label: 'NPA',               href: 'npa-management-solution.html' },
            { label: 'EWS',               href: 'early-warning-system-ews.html' },
            { label: 'Credit Monitoring', href: 'npa-and-credit-monitoring.html' },
          ]
        },
        { id: 'lms',    label: 'Standard LMS',           plain: true, href: 'loan-management-system.html' },
        {
          id: 'connect', label: 'CONNECTperfect', labelHtml: 'CONNECT<em>perfect</em>',
          links: [{ label: 'API BUS', href: 'https://connectperfect.io/' }]
        },
        { id: 'dealer', label: 'Dealerperfect',           plain: true, href: 'coming-soon.html', labelHtml: 'Dealer<em>perfect</em>' },
        { id: 'fund',   label: 'FUNDperfect (MCA) SAFE',  plain: true, href: 'fundperfect.html', labelHtml: 'FUND<em>perfect</em> (MCA) SAFE' },
        { id: 'safe',   label: 'SAFE',                    plain: true, href: 'safe.html' },
      ]
    },

    {
      id: 'about',
      label: 'About Us',
      links: [
        { label: 'Company',         href: 'company.html' },
        { label: 'Management Team', href: 'management-team.html' },
        { label: 'Life@SysArc', href: 'life-at-sysarc.html' },
        { label: 'Customers',       href: 'customers-partners.html' },
        { label: 'Careers',         href: 'careers.html' },
      ]
    },

    {
      id: 'resources',
      label: 'Resources',
      links: [
        { label: 'Blog',         href: 'https://sysarcinfomatix.com/blog/' },
        { label: 'Case Studies', href: 'https://sysarcinfomatix.com/case-studies/' },
        { label: 'Webinars',     href: 'webinars.html' },
      ]
    },
  ],

  cta: { label: "Let's Connect", href: 'contact-us.html', icon: 'phone' }
};

/* ═══════════════════════════════════════════════
   ICON HELPERS
   ═══════════════════════════════════════════════ */
const SVG = {
  chevronDown:  `<svg class="chevron" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>`,
  chevronRight: `<svg class="tc" viewBox="0 0 24 24"><polyline points="9 6 15 12 9 18"/></svg>`,
  phone: `<svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.8a19.79 19.79 0 01-3.07-8.63A2 2 0 012 0h3a2 2 0 012 1.72 12.84 12.84 0 00.7 2.81 2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45 12.84 12.84 0 002.81.7A2 2 0 0122 14.92z"/></svg>`,
};

/* ═══════════════════════════════════════════════
   BUILD DESKTOP NAV
   ═══════════════════════════════════════════════ */
function buildDesktop() {
  const ul = document.getElementById('desktopNav');
  ul.innerHTML = '';

  MENU_DATA.items.forEach(item => {
    const li = document.createElement('li');
    li.className = 'nav-item';
    li.dataset.id = item.id;

    if (!item.links && !item.mega) {
      // Plain link
      li.innerHTML = `<a class="nav-link" href="${item.href}">${item.label}</a>`;

    } else if (item.mega) {
      // Mega menu with sidebar tabs
      li.innerHTML = `
        <button class="nav-link">${item.label} ${SVG.chevronDown}</button>
        <div class="dropdown-wrap mega-drop">
          <div class="mega-inner">
            <ul class="mega-tabs">
              ${item.tabs.map((t, i) => t.plain
                ? `<li><a class="tab-plain" href="${t.href}">${t.labelHtml || t.label}</a></li>`
                : `<li>
                     <button class="tab-btn${i === item.tabs.findIndex(x => !x.plain) ? ' active' : ''}"
                             data-target="mega-${t.id}" type="button">
                       ${t.labelHtml || t.label} ${SVG.chevronRight}
                     </button>
                   </li>`
              ).join('')}
            </ul>
            <div class="mega-panels" style="flex:1">
              ${item.tabs.filter(t => !t.plain).map((t, i) => `
                <div class="mega-panel${i === 0 ? ' active' : ''}" id="mega-${t.id}">
                  <div class="mega-panel-title">${t.label}</div>
                  <ul>${t.links.map(l => `<li><a href="${l.href}">${l.label}</a></li>`).join('')}</ul>
                </div>`).join('')}
            </div>
          </div>
        </div>`;

    } else {
      // Simple dropdown
      li.innerHTML = `
        <button class="nav-link">${item.label} ${SVG.chevronDown}</button>
        <div class="dropdown-wrap simple-drop">
          ${item.links.map(l => `<a href="${l.href}">${l.label}</a>`).join('')}
        </div>`;
    }

    ul.appendChild(li);
  });

  // Render CTA button
  const ctaWrap = document.getElementById('desktopCta');
  const c = MENU_DATA.cta;
  ctaWrap.innerHTML = `<a class="cta-btn" href="${c.href}">${SVG[c.icon] || ''}${c.label}</a>`;

  attachDesktopEvents();
}

/* ── Desktop event listeners ── */
function attachDesktopEvents() {
  document.querySelectorAll('.nav-item').forEach(item => {
    const trigger = item.querySelector('.nav-link');
    if (!trigger || trigger.tagName === 'A') return;
    trigger.addEventListener('click', e => {
      e.stopPropagation();
      const wasOpen = item.classList.contains('open');
      closeAll();
      if (!wasOpen) item.classList.add('open');
    });
  });

  // Mega menu tab switching
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', e => {
      e.stopPropagation();
      const panel = document.getElementById(btn.dataset.target);
      if (!panel) return;
      const wrap = btn.closest('.mega-inner');
      wrap.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      wrap.querySelectorAll('.mega-panel').forEach(p => p.classList.remove('active'));
      btn.classList.add('active');
      panel.classList.add('active');
    });
  });

  document.addEventListener('click', closeAll);
}

function closeAll() {
  document.querySelectorAll('.nav-item.open').forEach(i => i.classList.remove('open'));
}

/* ═══════════════════════════════════════════════
   BUILD MOBILE NAV
   ═══════════════════════════════════════════════ */
function buildMobile() {
  const nav = document.getElementById('mobileNav');
  nav.innerHTML = '';

  MENU_DATA.items.forEach(item => {
    // Plain link — no children
    if (!item.links && !item.mega) {
      const a = document.createElement('a');
      a.className = 'mob-plain-link';
      a.href = item.href || '#';
      a.textContent = item.label;
      nav.appendChild(a);
      return;
    }

    // Flatten mega tabs into a single link list for mobile
    const allLinks = item.mega
      ? item.tabs.flatMap(t =>
          t.plain
            ? [{ label: t.labelHtml || t.label, href: t.href }]
            : (t.links || [])
        )
      : item.links;

    const sec = document.createElement('div');
    sec.className = 'mob-section';
    sec.innerHTML = `
      <button class="mob-trigger" type="button">
        ${item.label}
        <svg class="chevron" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
      </button>
      <div class="mob-sub">
        ${allLinks.map(l => `<a href="${l.href || '#'}">${l.label}</a>`).join('')}
      </div>`;

    sec.querySelector('.mob-trigger').addEventListener('click', function () {
      const sub = this.nextElementSibling;
      const open = sub.classList.toggle('open');
      this.classList.toggle('open', open);
    });

    nav.appendChild(sec);
  });

  // Mobile CTA
  const c = MENU_DATA.cta;
  const ctaEl = document.createElement('a');
  ctaEl.className = 'mob-cta';
  ctaEl.href = c.href;
  ctaEl.innerHTML = `${SVG[c.icon] || ''}${c.label}`;
  nav.appendChild(ctaEl);
}

/* ═══════════════════════════════════════════════
   INIT — wait for DOM to be ready
   ═══════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', function () {

  /* Hamburger toggle */
  const hamburger = document.getElementById('hamburger');
  if (hamburger) {
    hamburger.addEventListener('click', function () {
      this.classList.toggle('open');
      document.getElementById('mobileNav').classList.toggle('open');
    });
  }


  

  buildDesktop();
  buildMobile();
});