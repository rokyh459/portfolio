# Roky Hossain — Portfolio

Static, responsive portfolio for **Roky Hossain**, a full stack developer based in Dhaka, Bangladesh.

**Live site:** https://rokyh459.github.io/portfolio/

**RokByte (projects and contact):** https://rokbyte.com/

## Stack

- HTML, custom CSS and vanilla JavaScript, with no build step
- Funnel Display and Funnel Sans from Google Fonts, skill logos from Simple Icons
- Light and dark themes, responsive navigation and reduced-motion support

## Project structure

```text
portfolio/
├── README.md
├── index.html
├── css/
│   └── style.css
├── js/
│   └── main.js
├── cv/
│   └── Roky-Hossain-CV.pdf
└── img/
    ├── screens/          (captures of the products)
    ├── roky.webp
    ├── roky-portrait.webp
    ├── flixoo.webp
    ├── atlas.webp
    ├── lms.webp
    ├── crm.webp
    ├── neoflex3.webp
    ├── helpdx.webp
    ├── devflow.webp
    └── zealous-law.webp
```

## Run locally

Open `index.html` in a browser, or serve the folder with PHP:

```bash
php -S 127.0.0.1:8080
```

Visit http://127.0.0.1:8080.

## Projects and contact

Project cards open `https://rokbyte.com/projects/<slug>` and the contact buttons open `https://rokbyte.com/contact`, both in the same tab. Live demos, employers and social profiles open in a new tab. If a slug changes in the RokByte site, update the matching link in `index.html`.

## Deploy to GitHub Pages

1. Push the repository to GitHub.
2. Open **Settings → Pages**, choose **Deploy from a branch**, select `main` and `/ (root)`, then save.
3. GitHub Pages will publish the site at `https://rokyh459.github.io/portfolio/`.

## Content notes

Experience, education, skills and projects match the content of the RokByte site, which lives in its own folder. Update both when something changes.
