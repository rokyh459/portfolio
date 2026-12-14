# Roky Hossain — Portfolio

Static, responsive portfolio for **Roky Hossain**, a Laravel / PHP software developer and SaaS builder based in Dhaka, Bangladesh.

**Live site:** https://rokyh459.github.io/portfolio/

**Brand / custom domain:** https://rokbyte.com/

## Stack

- HTML, Tailwind CSS Play CDN, custom CSS and vanilla JavaScript
- No frameworks, build step or animation libraries
- WebP profile and project images with lazy-loaded project screenshots
- Responsive navigation, reduced-motion support and accessible contact form

## Project structure

```text
portfolio/
├── CNAME
├── README.md
├── index.html
├── css/
│   └── style.css
├── js/
│   └── main.js
├── cv/
│   └── roky-hossain.pdf
└── img/
    ├── roky.webp
    ├── flixoo.webp
    ├── atlas.webp
    ├── lms.webp
    ├── crm.webp
    ├── neoflex3.webp
    └── helpdx.webp
```

## Run locally

Open `index.html` in a browser, or serve the folder with PHP:

```bash
php -S 127.0.0.1:8080
```

Visit http://127.0.0.1:8080.

## Configure the contact form

1. Create a form at [Formspree](https://formspree.io/).
2. Replace `YOUR_FORM_ID` in the `action` attribute in `index.html` with the form ID they provide.
3. Submit a test message and verify delivery in your Formspree account.

The form intentionally does not display a phone number. Until the form ID is configured, the page displays a setup message instead of submitting.

## Deploy to GitHub Pages

1. Push the repository to GitHub.
2. Open **Settings → Pages**, choose **Deploy from a branch**, select `main` and `/ (root)`, then save.
3. GitHub Pages will publish the site at `https://rokyh459.github.io/portfolio/`.
4. The `CNAME` file requests `rokbyte.com` as the custom domain. In your domain DNS settings, add the GitHub Pages apex A records:

   ```text
   185.199.108.153
   185.199.109.153
   185.199.110.153
   185.199.111.153
   ```

5. Optionally add `www` as a CNAME pointing to `rokyh459.github.io`.
6. In **Settings → Pages**, confirm `rokbyte.com` is selected and enable **Enforce HTTPS** after DNS verification.

DNS changes can take time to propagate. Confirm the domain is yours and registered before changing DNS.

## Content notes

- The six project cards and marketplace stats only use supplied details. Unprovided CodeCanyon counts, Fiverr ratings, and AuraPlay / PixelForge demos are not invented.
- AuraPlay and PixelForge are marked for product details; replace those notes and add live demo links when ready.
- Experience bullets are qualitative because outcome metrics were not provided. Add verified metrics before publishing if available.
- Testimonials are clearly labeled placeholders; replace them with approved real quotes.
