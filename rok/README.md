# RokByte

Run PHP 8.2+ with sessions and OpenSSL. Run `composer install --no-dev` if vendor is missing. For a local preview, run `php -S 127.0.0.1:8140` and open http://127.0.0.1:8140/. Use index.php as the directory index in production.

## Content

On Apache, deploy .htaccess with mod_rewrite and AllowOverride All enabled. Public links use /services, /contact and /projects/flixoo relative to the installation directory. Old page URLs redirect permanently. Wamp preview is available at http://localhost/portfolio/rok/.

- The PHP pages share site.php. sections.php contains homepage components and product walkthroughs. js/projects.js holds six projects from the existing RokByte portfolio. Keep the array valid JSON, with unique slugs. Featured items appear on the homepage. A null liveUrl uses the local walkthrough. Restore HelpDX's URL when the external demo is online.
- Product walkthroughs contain fictional example records. The project role and technology fields describe the work listed in the original portfolio.
- Edit questions.json for FAQ content and content.json for services, process and stack. In config.php replace the empty testimonials array with approved entries containing quote and author. This removes all sample quotes. Review the public contact address and social profiles before launch.
- js/depth.js animates birds, water, moonlight and fireflies over assets/sky.jpg at night and assets/day.jpg in daylight. The optional landscape generator renders a PNG with Node 22.15+ using `node tools/landscape.cjs` or `node tools/landscape.cjs --day`.
- Edit the profile and career timeline in sections.php. product.php renders project details using modules (Lucide icon, feature name, description), audience, role, overview and demo steps from js/projects.js. Extra gallery images follow the cover image.

## Contact delivery

Both forms use form.php, inquiry.php and delivery.php with PHPMailer. The recipient defaults to the public address from the earlier RokByte portfolio. Configure config.php through your hosting environment. Do not commit passwords.

| Variable | Purpose |
| --- | --- |
| ROKBYTE_EMAIL | Recipient inbox |
| ROKBYTE_SENDER | Verified sending address for the SMTP account |
| SMTP_HOST | Provider's SMTP server |
| SMTP_PORT | 587 for STARTTLS or 465 for implicit TLS |
| SMTP_ENCRYPTION | tls or ssl respectively |
| SMTP_USERNAME | Provider account or SMTP login |
| SMTP_PASSWORD | SMTP password or provider app password |

An empty host uses PHP mail() and requires a working server mail transport. Restart PHP after changing environment settings. Test actual inbox delivery before publishing. A server accepting mail does not guarantee inbox delivery. Use HTTPS and server rate limiting in addition to the session cooldown, honeypot and form token.

If deploying with Apache, keep the domain root set to this directory and disable directory listings. The canonical URLs assume https://rokbyte.com/.
