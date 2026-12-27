# RokByte

Run PHP 8.2+ with sessions and OpenSSL. Run `composer install --no-dev` if vendor is missing. For a local preview, run `php -S 127.0.0.1:8140` and open http://127.0.0.1:8140/. Use index.php as the directory index in production.

## Content

On Apache, deploy .htaccess with mod_rewrite and AllowOverride All enabled. Public links use /services, /contact and /projects/flixoo relative to the installation directory. Old page URLs redirect permanently. Wamp preview is available at http://localhost/portfolio/rok/.

- Root index.php loads pages/site.php. All page templates and shared components are in pages/. pages/content.php reads JSON datasets from pages/content/. pages/content/projects.json holds six projects from the existing RokByte portfolio. Keep the array valid JSON, with unique slugs. Featured items appear on the homepage. A null liveUrl uses the local walkthrough. Restore HelpDX's URL when the external demo is online.
- Product walkthroughs contain fictional example records. The project role and technology fields describe the work listed in the original portfolio.
- Edit pages/content/questions.json for FAQs, pages/content/tools.json for tools and pages/content/content.json for services, process and stack. In config.php replace the empty testimonials array with approved entries containing quote and author. This removes all sample quotes. Review the public contact address and social profiles before launch.
- js/depth.js animates birds, water, moonlight and fireflies over assets/sky.jpg at night and assets/day.jpg in daylight. The optional landscape generator renders a PNG with Node 22.15+ using `node tools/landscape.cjs` or `node tools/landscape.cjs --day`.
- Edit the profile and career timeline in pages/sections.php. pages/product.php renders project details using modules (Lucide icon, feature name, description), audience, role, overview and demo steps from pages/content/projects.json. Extra gallery images follow the cover image.

## Contact delivery

Home, Contact and Start a Project share pages/form.php, inquiry.php and delivery.php. Service links preselect the service on /start-project. Project links preselect a portfolio reference. The visitor's email is the Reply-To address.

For local settings use config.local.php alongside config.php. This file is ignored by Git. On a new installation, create it with the following structure or use hosting environment variables, which take precedence. Keep credentials out of version control.

```php
<?php
return [
    'personal_email' => 'you@example.com',
    'personal_image' => 'assets/projects/roky.webp',
    'hero_image' => 'assets/roky-portrait.webp',
    'hero_image_light' => 'assets/roky-portrait.webp',
    'smtp' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'encryption' => 'tls',
        'username' => '',
        'password' => '',
    ],
];
```

| Variable | Purpose |
| --- | --- |
| ROKBYTE_EMAIL | Public email for direct links and fallback delivery |
| ROKBYTE_PERSONAL_EMAIL | Private recipient for all forms. Blank uses the public email |
| ROKBYTE_PERSONAL_IMAGE | Profile image on Home and About |
| ROKBYTE_HERO_IMAGE | Dark Professional Mode portrait |
| ROKBYTE_HERO_IMAGE_LIGHT | Transparent light Professional Mode portrait |
| ROKBYTE_SENDER | Verified sending address for the SMTP account |
| SMTP_HOST | Provider's SMTP server |
| SMTP_PORT | 587 for STARTTLS or 465 for implicit TLS |
| SMTP_ENCRYPTION | tls or ssl respectively |
| SMTP_USERNAME | Provider account or SMTP login |
| SMTP_PASSWORD | SMTP password or provider app password |

An empty host uses PHP mail() and requires a working server mail transport. Restart PHP after changing environment settings. Test actual inbox delivery before publishing. A server accepting mail does not guarantee inbox delivery. Use HTTPS and server rate limiting in addition to the session cooldown, honeypot and form token.

If deploying with Apache, keep the domain root set to this directory and disable directory listings. Set site_url in config.php or ROKBYTE_SITE_URL to the public HTTPS origin (default https://rokbyte.com). Keep the trailing slash off.

## Search launch checklist

- Publish the site at the domain root with .htaccess. Redirect HTTP and alternate hostnames to the preferred HTTPS host using your hosting panel.
- Apache routes /robots.txt and /sitemap.xml through index.php. If a CDN serves robots.txt directly, match its Sitemap line to the production domain.
- Check the public sitemap, project links, images and a nonexistent URL (HTTP 404). Verify that pages/ and config.local.php are inaccessible directly.
- Verify the domain in Google Search Console, submit sitemap.xml and inspect the home, about and project URLs. Test structured data on the production URLs with Google's Rich Results Test.
- Check mobile performance with PageSpeed Insights. Monitor indexing and search queries in Search Console. Replace sample testimonials with approved client quotes before launch.
- Edit page titles and structured data in pages/seo.php and descriptions in pages/site.php. Project pages and the sitemap read pages/content/projects.json.

## Byte chat

Set `chatbot_enabled` in config.php to `true` or `false`. Switching it off hides the right-hand chatbot and blocks chat.php, leaving the mode selector available.

OpenRouter settings are in config.php under openrouter_api_key and openrouter_model. The key defaults to the OPENROUTER_API_KEY environment variable. For local use set openrouter_api_key in the ignored config.local.php. Keep real keys out of Git. Enable PHP cURL and HTTPS certificate verification. openrouter_model lists up to three models, tried in order when one is busy. No messages go to OpenRouter until someone asks a question. The greeting and mode switch run locally.

The server sends the visitor's question, portfolio facts and up to six recent exchanges to OpenRouter. Successful AI conversations use the PHP session and lose context after 15 minutes of inactivity. Avoid submitting sensitive information. Without a key, cURL or a successful provider response, Byte uses the built-in answers in pages/byte-guide.php, which also holds its instructions. Direct, pricing and detailed queries get a button to the WhatsApp link set in config.php under profiles, with the visitor's last questions filled in for them to review and send. The chat endpoint accepts ten messages per minute per PHP session. Apply hosting-level request limits for public traffic.

The panel lives in pages/byte.php, css/chat.css and js/chat.js. chat.php also returns cards for the projects a reply names and up to three follow-up questions, both built in pages/byte-guide.php without the AI. The current page name is sent with each question so Byte knows which project is being viewed. "Can you help me plan my project?" asks four questions in the browser, without OpenRouter. Its brief opens in WhatsApp or fills the quote form, and nothing is sent until the visitor sends it. The conversation is kept in sessionStorage until the tab closes or the visitor starts a new chat.
