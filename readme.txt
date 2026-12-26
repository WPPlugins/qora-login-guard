=== Qora Login Guard ===
Contributors: IceDesign
Donate link: https://qoracrm.com/donate
Tags: login security, hide login, brute force, two factor, limit login attempts
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

WordPress login security: Brute Force, Hide Login, 2FA, Social Login, Country Block, Magic Link, Turnstile, reCAPTCHA & Hardening (free).

== Description ==

**Qora Login Guard** is an all-in-one WordPress login security, brute-force protection, 2FA, Social Login, Captcha, and hardening plugin — with **zero paid upsells, zero SaaS accounts, and all Pro features included 100% free**.

Qora Login Guard brings together Rename Login URL, Country Blocking, 2FA, Social Login, Captcha, and login activity logging in one lightweight plugin that keeps your WordPress admin fast and clean.

=== Key Features ===

= Brute Force Protection & IP Access Control =

* **Brute Force Lockouts:** Limit failed login attempts per IP, trigger automatic temporary lockouts, and escalate to extended lockouts after repeated offenses.
* **IP Blacklist & Whitelist:** Block or allow single IP addresses, CIDR ranges (e.g. `192.168.1.0/24`), and `Start–End` IPv4/IPv6 ranges with structured management and CSV import/export.
* **Allow Only Trusted IPs:** Optionally restrict login access exclusively to whitelisted IPs.
* **Username Auto-Blacklist:** Automatically ban IPs that attempt to log in using common bot usernames (`admin`, `administrator`, `root`, or custom targets).
* **Limit Concurrent Sessions:** Restrict how many active sessions a user can hold simultaneously across devices.

= Hide Login & WordPress Hardening =

* **Hide / Rename Login URL:** Move `/wp-login.php` to a custom secret slug (e.g. `/my-portal`) and redirect unauthorized `GET wp-login.php` requests.
* **Login Secretly Only Mode:** Keep standard login URLs hidden on the frontend while still allowing password reset and registration flows on your secret portal.
* **Block Unauthenticated `/wp-admin`:** Optionally redirect non-logged-in visitors away from `/wp-admin`.
* **Core Hardening:** Disable XML-RPC, disable Pingbacks, and block User Enumeration (`/?author=1` and unauthenticated `/wp-json/wp/v2/users`).
* **Login Page Branding:** Customize the WordPress login screen with your own logo, accent color, and background color.

= Two-Factor Authentication (2FA) & Passwordless =

* **TOTP Authenticator App:** Built-in support for Google Authenticator, Authy, 1Password, and any standard TOTP app with a 100% local pure-PHP SVG QR code generator.
* **Email OTP (6-Digit Code):** Send one-time 6-digit verification codes via email on login.
* **Role Enforcement & Shortcode:** Enforce 2FA for Administrators or specific roles, manage 2FA from the WordPress User Profile, or embed `[qora_2fa_settings]` on any frontend page.
* **Passwordless Magic Link:** Let users sign in securely via a hashed, expiring one-time link sent to their email.

= Social Login (9 OAuth 2.0 Providers) =

* **Zero External SaaS:** Pure WordPress OAuth 2.0 integration supporting **Google**, **Facebook**, **GitHub**, **Discord**, **LinkedIn**, **Microsoft**, **WordPress.com**, **X (Twitter)**, and **Twitch**.
* **Customizable UI & Placement:** Configure button layout, shape, alignment, and display on WordPress Login, Registration, Comments, WooCommerce forms, or anywhere via `[qora_social_login]`.

= Country Blocking (GeoIP) =

* **GeoIP Country Rules:** Block or allow login/admin access by country code using `CF-IPCountry` (Cloudflare) or cached GeoIP lookups (`ipapi.co`, `ip-api.com`, or a custom endpoint).

= Anti-Bot & Captcha Protection =

* **Multiple Captcha Engines:** Choose between **Math Captcha** (100% local), **Google reCAPTCHA** (`v2` Checkbox, `v2` Invisible, `v3` Score Threshold), **hCaptcha**, and **Cloudflare Turnstile** (Light/Dark/Auto, Normal/Compact/Flexible).
* **Honeypot Trap:** Lightweight hidden field protection with zero user friction.
* **Broad Form Coverage:** Protect Login, Registration, Lost Password, Comments, and WooCommerce Login/Checkout forms.

= Dashboard Activity Widget, Logs & Instant Alerts =

* **Login Activity Dashboard Widget:** Monitor recent login attempts, lockouts, and security events directly from the WordPress Dashboard with live search/filtering.
* **Full Local Logs & CSV Export:** Inspect failed attempts, lockouts, and successful logins locally and export CSV reports anytime.
* **Telegram & Email Alerts:** Receive instant lockout and login notifications via Telegram Bot (sent first so slow mail servers never delay alerts) and/or Email.

== External services ==

This plugin runs locally on your WordPress server and connects to external services **only** when you explicitly enable an optional integration or voluntarily submit deactivation feedback:

* **QoraCRM Deactivation Feedback API (`https://services.qoracrm.com/api/v1/deactivate`):** Sent **only** when an administrator selects a reason and clicks **Submit & Deactivate** on the Plugins screen. Sends the plugin identifier (`qora-login-guard`), selected reason, optional comments, site URL (`home_url()`), and plugin version. Clicking **Skip & Deactivate** sends no data. [Terms of Service](https://qoracrm.com/terms/) | [Privacy Policy](https://qoracrm.com/privacy-policy/)
* **GeoIP Country Lookup:** Used **only** when Country Blocking is enabled and no `CF-IPCountry` header is present. Sends the visitor's public IP address (cached for 24 hours) to resolve the two-letter country code via your selected provider:
  * **ipapi.co (`https://ipapi.co/`):** [Terms of Service](https://ipapi.co/terms/) | [Privacy Policy](https://ipapi.co/privacy/)
  * **ip-api.com (`http://ip-api.com/`):** [Terms & Legal](https://ip-api.com/docs/legal)
* **CAPTCHA Providers:** Loaded and verified **only** when enabled by the administrator on login, registration, lost password, comment, or WooCommerce forms (sends the CAPTCHA token and visitor IP for verification):
  * **Cloudflare Turnstile (`https://challenges.cloudflare.com/`):** [Terms of Use](https://www.cloudflare.com/website-terms/) | [Privacy Policy](https://www.cloudflare.com/privacypolicy/)
  * **Google reCAPTCHA (`https://www.google.com/recaptcha/`, `https://www.recaptcha.net/recaptcha/`):** [Terms of Service](https://policies.google.com/terms) | [Privacy Policy](https://policies.google.com/privacy)
  * **hCaptcha (`https://hcaptcha.com/`, `https://api.hcaptcha.com/`):** [Terms of Service](https://www.hcaptcha.com/terms) | [Privacy Policy](https://www.hcaptcha.com/privacy)
* **Social Login OAuth 2.0 Providers:** Contacted **only** when a user clicks an enabled social login button to authenticate (exchanges the OAuth authorization code and fetches the user's profile/email):
  * **Google:** [Terms of Service](https://policies.google.com/terms) | [Privacy Policy](https://policies.google.com/privacy)
  * **Facebook (Meta):** [Terms of Service](https://www.facebook.com/legal/terms) | [Privacy Policy](https://www.facebook.com/privacy/policy/)
  * **GitHub:** [Terms of Service](https://docs.github.com/site-policy/github-terms/github-terms-of-service) | [Privacy Statement](https://docs.github.com/site-policy/privacy-policies/github-general-privacy-statement)
  * **Discord:** [Terms of Service](https://discord.com/terms) | [Privacy Policy](https://discord.com/privacy)
  * **LinkedIn:** [User Agreement](https://www.linkedin.com/legal/user-agreement) | [Privacy Policy](https://www.linkedin.com/legal/privacy-policy)
  * **Microsoft:** [Services Agreement](https://www.microsoft.com/servicesagreement) | [Privacy Statement](https://privacy.microsoft.com/privacystatement)
  * **WordPress.com (Automattic):** [Terms of Service](https://wordpress.com/tos/) | [Privacy Policy](https://automattic.com/privacy/)
  * **X (Twitter):** [Terms of Service](https://x.com/tos) | [Privacy Policy](https://x.com/privacy)
  * **Twitch:** [Terms of Service](https://www.twitch.tv/p/legal/terms-of-service/) | [Privacy Notice](https://www.twitch.tv/p/legal/privacy-notice/)
* **Telegram Bot API (`https://api.telegram.org/`):** Used **only** if an administrator configures a Telegram Bot Token and Chat ID to send security alert messages (IP, username, event). [Terms of Service](https://telegram.org/tos) | [Privacy Policy](https://telegram.org/privacy)

== Related Plugins ==

* [QoraCRM – WordPress CRM, Form Builder & Automations](https://qoracrm.com): Build high-converting forms, capture leads into a Kanban CRM, automate follow-ups with a visual workflow builder, and chat with customers across Live Chat, Telegram, WhatsApp, Viber, and Meta Messenger — all inside WordPress.
* [Qora Accessibility & Cookie – Usability Widget, Site Scanner, GDPR Consent](https://wordpress.org/plugins/qora-accessibility-cookie/): 100% local, zero-SaaS WCAG/EAA Accessibility Widget and GDPR Cookie Consent plugin with local site scanner, consent logs, script/embed blocker, and 14+ languages.

== Installation ==

**Automatic Installation**

1. Go to **Plugins → Add New** in your WordPress dashboard.
2. Search for **Qora Login Guard**, install, and activate.
3. Open **Qora Login Guard** in the WordPress admin menu to configure your protection rules.

**Manual Installation**

1. Upload the `qora-login-guard` folder to `/wp-content/plugins/`.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Configure your settings under **Qora Login Guard**.

== Frequently Asked Questions ==

= Are Hide Login, 2FA, Social Login, and Country Blocking really free? =

Yes. All features in Qora Login Guard — including Brute Force protection, IP range rules, Country Blocking, Rename Login URL, TOTP & Email 2FA, Passwordless Magic Link, 9 Social Login providers, Turnstile/reCAPTCHA/hCaptcha, and Login Logs — are included for free with no paid add-ons.

= What happens if I forget my custom login URL? =

You can disable or change the custom login slug anytime via WP-CLI (`wp option get qora_lg_settings`), the database `qora_lg_settings` option, or by temporarily renaming the `qora-login-guard` plugin folder via FTP/SFTP.

= Does Qora Login Guard support Google reCAPTCHA v3 and Cloudflare Turnstile? =

Yes. You can select Cloudflare Turnstile, Google reCAPTCHA (`v2` Checkbox, `v2` Invisible, or `v3` with score threshold), hCaptcha, or the 100% local Math Captcha.

= Can users manage 2FA on the frontend? =

Yes. Users can configure their Authenticator App (TOTP) or Email 2FA from their WordPress User Profile, or on any frontend page using the `[qora_2fa_settings]` shortcode.

= What shortcodes are included? =

* `[qora_2fa_settings]` — Displays the Two-Factor Authentication setup and management panel for logged-in users.
* `[qora_social_login]` — Renders the enabled Social Login buttons anywhere on your site.

== Screenshots ==

1. Brute Force Protection, IP Blacklist/Whitelist ranges, and Country Blocking settings.
2. Hide Login URL, Hardening (XML-RPC, Pingbacks, User Enumeration), and Login Branding.
3. Two-Factor Authentication (TOTP QR & Email OTP) and Passwordless Magic Link configuration.
4. Social Login configuration for 9 OAuth 2.0 providers with live setup instructions.
5. Bot & Captcha settings (Cloudflare Turnstile, Google reCAPTCHA, hCaptcha, Math Captcha, Honeypot).
6. WordPress Dashboard Login Activity Logs widget and CSV export logs.
7. Branded WordPress Login Page with Social Login, Passwordless Magic Link, and Captcha protection.

== Changelog ==

= 1.0.0 =
* Initial release with Brute Force Protection, IP Blacklist/Whitelist (CIDR & Start–End ranges + CSV import/export), Username Auto-Blacklist, Concurrent Session Limiting, Country Blocking (GeoIP), Hide Login URL & WordPress Hardening, Login Branding, 2FA (TOTP App with local QR SVG & Email OTP), Passwordless Magic Link, Social Login (9 OAuth 2.0 providers), Cloudflare Turnstile / Google reCAPTCHA / hCaptcha / Math Captcha / Honeypot, Dashboard Activity Widget, Telegram & Email alerts, and CSV Login Logs.
