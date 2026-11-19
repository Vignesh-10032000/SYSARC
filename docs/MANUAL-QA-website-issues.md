# Manual QA - SysArc website issues (SysArc-website-Issues.odp)

Test site: https://sysarkinfomatrix.gminedev.org/ (after this branch is deployed).
Hard-refresh first (Ctrl+F5). CSS/JS are cache-busted, but old tabs may hold the old files.

Automated checks: `python -m pytest tests -q` (see `tests/test_site_issues_regression.py`
and `tests/test_mailer_failure.py`).

## 1. Contact form - style and alignment
Page: https://sysarkinfomatrix.gminedev.org/contact-us.html
1. Open the page on desktop. Click **SEND MESSAGE** with every field empty.
2. Expect: each required field shows "This is a required field." directly under it, small (13px),
   red, left-aligned with the field edge; the field gets a thin red ring.
3. Expect: "Please enter required fields and submit" is red and centred under the button. The same wording is used on the Get Quote form.
4. Type in First Name -> its error disappears immediately; the others stay.
5. Before clicking Send, no blank gaps/messages should be visible between fields.
6. Repeat at tablet (768px) and phone (390px) widths using browser dev tools.

## 2. Get Quote - "message could not be sent"
Pages: any page footer -> **Get Quote** (e.g. https://sysarkinfomatrix.gminedev.org/index.html)
1. Click **Get Quote**. Fill First/Last name, e-mail, phone (e.g. +919999999999), company.
2. Tick a few LENDperfect / Other Products / Services boxes. Click **Get Quote**.
3. Expect: redirect to the "form submission success" page. The red "Sorry, the message could not
   be sent" must no longer appear.
4. Leave fields empty and submit: expect red messages and one centred line under the button
   (not squeezed into the Services column).
5. Server side (needs access to the hosting file manager / SSH):
   - The submission is recorded in `lead-backups/leads-YYYY-MM.php` (JSON lines) when MySQL is not
     configured, and `mail.log` shows `LEAD BACKUP`.
   - Opening https://sysarkinfomatrix.gminedev.org/lead-backups/ must return 403/404.
   - **To get the e-mail delivered**: the server has no `smtp_config.php` / `db_config.php`
     (both 404 today), so SMTP logs in with an empty password. Copy `smtp_config.sample.php` to
     `smtp_config.php`, set `SMTP_USER`, `SMTP_PASS` (app password), `CONTACT_RECIPIENT_EMAIL`.
     `mail.log` says "SMTP_PASS is empty" while this is missing.

## 3. Responsive menu and toggle
Page: https://sysarkinfomatrix.gminedev.org/index.html (also /contact-us.html, /safe.html)
1. Narrow the browser to <= 991px wide (or use device mode, e.g. iPhone 12 = 390px).
2. Expect: transparent raspberry hamburger, 40x40, inside the white header (no green square).
3. Tap it: it becomes an X (still inside the header). Panel is white, starts right under the header,
   no dark bands, rows Home / Products / About Us / Resources, full-width **Let's Connect** pill fully visible.
4. Tap the arrow next to Products: submenu opens below, arrow flips. Arrows are centred in their rows,
   not blue blocks. Open "Loan Origination Solutions" too. Tap again to collapse.
5. Tap X to close. Repeat at 768px. Desktop (>= 1200px) menu should look unchanged.

## 4. Back to top
Pages: https://sysarkinfomatrix.gminedev.org/index.html, /safe.html, /careers.html
1. Scroll down ~2 screens: the round arrow button appears bottom-centre.
2. Click it: the page must begin scrolling up immediately and reach the top in about a second
   (before the fix nothing moved for ~2s, then it jumped).
3. At the top the button disappears. Try on phone width, and with Tab + Enter on the button.
