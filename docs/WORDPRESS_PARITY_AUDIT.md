# WordPress / local parity audit

Reference: https://sysarcinfomatix.com/  |  Preview: http://localhost:8000/index.html

Compared the published WordPress site with the Git checkout on localhost. The Hostinger HTML preview was excluded. Changes are prepared for review on `codex/full-home-fix`; merging into `main` and deployment are deferred.

## Implemented

- Reconstructed 33 public pages as static HTML using the current published layout, CSS, fonts, graphics, icons and frontend interaction assets. WordPress PHP and its form APIs are not needed to serve these pages.
- Preserved the original local client-logo selections. `data/client-logo-policy.json` records the 14 homepage ticker logos, five homepage client brands, and the original 37 customer/partner logos. WordPress-only additions are intentionally excluded. Logo gallery density and downstream spacing are therefore approved exceptions to reference parity.
- Blog listing and legacy blog-detail entry points redirect to WordPress. Homepage post titles, thumbnails and Learn More links retain their individual WordPress article destinations. No blog publishing system was added.
- Replaced WordPress form runtime with standalone handlers for quote, demo, contact, career and webinar flows. Preserved the required fields and configured destinations. WordPress admin was inspected read-only to verify redirect settings.
- Kept the original gallery, carousel, accordion, hover and entrance animation assets. Added the reference emoji sizing rule to prevent enlarged icons from increasing video-card heights on mobile.
- Added a PHP local preview router with extensionless routes, legacy aliases, private-file protection, and form dry-run handling. Run `start-server.bat` or `powershell -File tools/start-preview.ps1`.

## Verified

- Playwright compared all 33 page pairs at desktop 1440 × 1000 and mobile 390 × 844. Chrome DevTools was used to inspect computed styles and visual layout.
- Heading text, font family, size, weight, line height, color, dimensions and document layout positions were measured. Mobile heading metrics matched before the approved logo selection exception. Animated homepage counters can have different instantaneous bounding boxes while their final text and font styles agree.
- No local page overflow, broken loaded images or uncaught application JavaScript exceptions were found in the final page sweeps. This is not a claim that third-party services have no network warnings.
- The regression suite verifies all static local anchor destinations and HTML-referenced assets, canonical/legacy routes, blog redirects, client-logo membership, private-file blocking, form validation, and offline mail failure handling.
- Ten regression tests passed. Python compilation, JavaScript syntax checks, PHP syntax checks and `git diff --check` passed.
- Click checks covered desktop and mobile navigation, product accordion expansion, demo-to-contact navigation, quote modal validation/success, contact success/failure/retry, job application with a synthetic attachment, and both webinar registration redirects.

## Form outcomes

| Flow | WordPress configuration / observed behavior | Local result |
|---|---|---|
| Get Quote | `/form-submission-success-page/` | Corresponding local thank-you page after dry-run success |
| Request a Demo | Contact-page link; demo form action redirects to thank-you | Local contact link; demo form uses corresponding thank-you page |
| Contact | `/form-submission-success-page/` | Local thank-you; last name remains optional |
| Career application | Inline success message | Remains on careers page; attachment accepted by local dry-run |
| NPA webinar | Configured YouTube recording | Same YouTube URL, verified with navigation intercepted during testing |
| MCA webinar | Configured YouTube recording | Same configured YouTube URL, verified with navigation intercepted during testing |
| Server failure | No successful submission | Error remains on form and retry is enabled; backend failure tests reject false success |

## Verification limits and deployment requirements

- Real business emails, lead database writes, mailing-list subscriptions and live-agent chat messages were not sent. All successful localhost form tests used `X-Sysarc-Preview: dry-run`; production email/CRM delivery remains **NOT VERIFIED**.
- The Semgrep scan **FAILED to run** because the installed Windows `semgrep-core` RPC process exited during rule validation. It did not produce a completed security scan. This tooling failure is separate from the passing syntax and regression tests.
- The active mailer no longer contains its old hardcoded SMTP password fallback. A local ignored `smtp_config.php` retains existing local configuration; production must supply `SMTP_USER`, `SMTP_PASS` and the recipient settings through environment variables or an ignored server configuration file. Historical Git commits were not rewritten.
- Third-party chat, social sharing, video providers and analytics can behave differently by domain, consent and provider availability. Their external service operation was not certified. Local internal links map to their corresponding `.html` pages; intended external destinations remain external.
- This audit verifies structural/style metrics and the listed interaction flows. It does not assert pixel equality for every frame of animated content or every possible third-party response.

## Page checklist

| Local page | WordPress reference | Desktop | Mobile |
|---|---|---|---|
| [careers.html](http://localhost:8000/careers.html) | [Reference](https://sysarcinfomatix.com/careers/) | Checked | Checked |
| [case-studies.html](http://localhost:8000/case-studies.html) | [Reference](https://sysarcinfomatix.com/case-studies/) | Checked | Checked |
| [company.html](http://localhost:8000/company.html) | [Reference](https://sysarcinfomatix.com/company/) | Checked | Checked |
| [contact-us.html](http://localhost:8000/contact-us.html) | [Reference](https://sysarcinfomatix.com/contact-us/) | Checked | Checked |
| [customers-partners.html](http://localhost:8000/customers-partners.html) | [Reference](https://sysarcinfomatix.com/customers-partners/) | Checked (logo selection preserved) | Checked (logo selection preserved) |
| [dlp-online-stp-and-semi-stp.html](http://localhost:8000/dlp-online-stp-and-semi-stp.html) | [Reference](https://sysarcinfomatix.com/dlp-online-stp-and-semi-stp/) | Checked | Checked |
| [early-warning-system-ews.html](http://localhost:8000/early-warning-system-ews.html) | [Reference](https://sysarcinfomatix.com/early-warning-system-ews/) | Checked | Checked |
| [form-submission-success-page.html](http://localhost:8000/form-submission-success-page.html) | [Reference](https://sysarcinfomatix.com/form-submission-success-page/) | Checked | Checked |
| [fundperfect.html](http://localhost:8000/fundperfect.html) | [Reference](https://sysarcinfomatix.com/fundperfect/) | Checked | Checked |
| [index.html](http://localhost:8000/index.html) | [Reference](https://sysarcinfomatix.com/) | Checked (logo selection preserved) | Checked (logo selection preserved) |
| [isoperfect.html](http://localhost:8000/isoperfect.html) | [Reference](https://sysarcinfomatix.com/isoperfect/) | Checked | Checked |
| [key-ingredients-to-reduce-npa.html](http://localhost:8000/key-ingredients-to-reduce-npa.html) | [Reference](https://sysarcinfomatix.com/key-ingredients-to-reduce-npa/) | Checked | Checked |
| [lendperfect-loan-origination-software.html](http://localhost:8000/lendperfect-loan-origination-software.html) | [Reference](https://sysarcinfomatix.com/lendperfect-loan-origination-software/) | Checked | Checked |
| [lendperfect-los-agri.html](http://localhost:8000/lendperfect-los-agri.html) | [Reference](https://sysarcinfomatix.com/lendperfect-los-agri/) | Checked | Checked |
| [lendperfect-los-corporate-msme.html](http://localhost:8000/lendperfect-los-corporate-msme.html) | [Reference](https://sysarcinfomatix.com/lendperfect-los-corporate-msme/) | Checked | Checked |
| [lendperfect-los-retail.html](http://localhost:8000/lendperfect-los-retail.html) | [Reference](https://sysarcinfomatix.com/lendperfect-los-retail/) | Checked | Checked |
| [lendperfect-suite.html](http://localhost:8000/lendperfect-suite.html) | [Reference](https://sysarcinfomatix.com/lendperfect-suite/) | Checked | Checked |
| [life-at-sysarc.html](http://localhost:8000/life-at-sysarc.html) | [Reference](https://sysarcinfomatix.com/life-at-sysarc/) | Checked | Checked |
| [loan-management-system.html](http://localhost:8000/loan-management-system.html) | [Reference](https://sysarcinfomatix.com/loan-management-system/) | Checked | Checked |
| [management-team.html](http://localhost:8000/management-team.html) | [Reference](https://sysarcinfomatix.com/management-team/) | Checked | Checked |
| [mca-pos-based-lending.html](http://localhost:8000/mca-pos-based-lending.html) | [Reference](https://sysarcinfomatix.com/mca-pos-based-lending/) | Checked | Checked |
| [mobile-and-tab-solutions.html](http://localhost:8000/mobile-and-tab-solutions.html) | [Reference](https://sysarcinfomatix.com/mobile-and-tab-solutions/) | Checked | Checked |
| [npa-and-credit-monitoring.html](http://localhost:8000/npa-and-credit-monitoring.html) | [Reference](https://sysarcinfomatix.com/npa-and-credit-monitoring/) | Checked | Checked |
| [npa-management-solution.html](http://localhost:8000/npa-management-solution.html) | [Reference](https://sysarcinfomatix.com/npa-management-solution/) | Checked | Checked |
| [online-solution.html](http://localhost:8000/online-solution.html) | [Reference](https://sysarcinfomatix.com/online-solution/) | Checked | Checked |
| [papl.html](http://localhost:8000/papl.html) | [Reference](https://sysarcinfomatix.com/papl/) | Checked | Checked |
| [privacy-policy.html](http://localhost:8000/privacy-policy.html) | [Reference](https://sysarcinfomatix.com/privacy-policy/) | Checked | Checked |
| [qa_testing.html](http://localhost:8000/qa_testing.html) | [Reference](https://sysarcinfomatix.com/qa-testing/) | Checked | Checked |
| [responsible-disclosure.html](http://localhost:8000/responsible-disclosure.html) | [Reference](https://sysarcinfomatix.com/responsible-disclosure/) | Checked | Checked |
| [safe.html](http://localhost:8000/safe.html) | [Reference](https://sysarcinfomatix.com/safe/) | Checked | Checked |
| [services_channel_sales.html](http://localhost:8000/services_channel_sales.html) | [Reference](https://sysarcinfomatix.com/services-channel-sales/) | Checked | Checked |
| [terms-and-conditions.html](http://localhost:8000/terms-and-conditions.html) | [Reference](https://sysarcinfomatix.com/terms-and-conditions/) | Checked | Checked |
| [webinars.html](http://localhost:8000/webinars.html) | [Reference](https://sysarcinfomatix.com/webinars/) | Checked | Checked |

## Re-run checks

```powershell
python -m pip install -r tools/requirements.txt
python -m unittest discover -s tests -v
node --check js/static-site.js
git diff --check
```

Detailed public snapshots and browser measurements are retained locally under the ignored `scratch/parity/` directory. `docs/parity-results.json` records the compact page results.


## Footer follow-up

- **IMPLEMENTED / VERIFIED:** Restored Products and Solutions as parallel desktop columns using footer-scoped block layout rules. No content-grid rules were added outside the footer.
- **IMPLEMENTED / VERIFIED:** Restored the reference responsive-menu stylesheet so the mobile navigation is a fixed overlay and does not appear beneath the footer.
- **IMPLEMENTED / VERIFIED:** Fixed the HTML5 exporter to read stylesheet text through `.string`; a new regression test prevents inline layout CSS from being erased again.
- **VERIFIED:** All 33 pages retain their non-footer heading positions, widths and heights when the new footer/menu rules are toggled. Desktop columns align, and no menu is left in normal flow after the footer.
- **VERIFIED:** Agriculture page checked at 320, 390, 768, 1024, 1440, 2560 and 5120 CSS pixels. Desktop footer height is 409 px, matching the reference. Mobile menu opens and closes as an overlay.
- Some narrow desktop viewport checks expose pre-existing page-content gutter overflow. Removing the footer fix produces the same widths; the footer itself does not overflow. These content grids were left unchanged for this footer-only request.
- **VERIFIED:** Ten regression tests and `git diff --check` pass. Changes are retained on the review branch; no main merge or deployment is included.
