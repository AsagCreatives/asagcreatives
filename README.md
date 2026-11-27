# ASAG Creatives: WordPress theme

A single-page theme. The whole site (home, services, work, case studies) is one template that switches views in the browser.

## Install on WordPress
1. Download `asag-creatives.zip` (from the Actions tab → latest run → Artifacts, or zip the `asag-creatives/` folder yourself).
2. WordPress admin → Appearance → Themes → Add New → Upload Theme → choose the zip → Activate.
3. Settings → General: set the Site Title to "ASAG Creatives".
4. Settings → Reading: leave on "Your latest posts" or pick any page. The theme shows the site on every URL.

## Layout
```
asag-creatives/
  style.css            theme header only
  functions.php        enqueues fonts, CSS and JS
  header.php / footer.php / front-page.php / index.php
  template-parts/app.php   all page markup
  assets/css/site.css      all styling
  assets/js/site.js        all behaviour
  assets/img/              images used by the case studies
  assets/case/vip-numbers.html   VIP Numbers case study (loaded in a frame)
```

## Push to GitHub
```
cd asagcreatives
git init -b main
git add .
git commit -m "ASAG Creatives WordPress theme"
git remote add origin https://github.com/AsagCreatives/asagcreatives.git
git push -u origin main
```
Every push to `main` builds a fresh theme zip you can download from the Actions tab. To deploy straight to your host instead, add an SSH or SFTP deploy step to `.github/workflows` using secrets from your host.

## Known limits
- One URL for the whole site: there is no back-button or deep-link support yet, and search engines see a single page.
- Contact details and forms are placeholders, so wire them to your real email or a form plugin.
- Not yet tested on a live WordPress install.
