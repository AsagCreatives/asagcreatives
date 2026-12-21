# ASAG Creatives: WordPress theme

A single-page theme. The whole site (home, services, work, case studies) is one template that switches views in the browser.

## Install on WordPress
1. Download `asag-creatives.zip` (GitHub → Actions → latest run → Artifacts, or zip the `asag-creatives/` folder yourself so `style.css` is at the top of the zip).
2. WordPress admin → Appearance → Themes → Add New → Upload Theme → choose the zip → Activate.
3. Settings → General: set the Site Title to "ASAG Creatives".
4. Settings → Reading: any setting works. The theme shows the site on every URL.

## Layout
```
asag-creatives/
  style.css                theme header only
  functions.php            enqueues fonts, CSS and the script parts in order
  header.php / footer.php / front-page.php / index.php
  template-parts/app.php   all page markup
  assets/css/site.css      all styling
  assets/js/parts/         behaviour, split into ordered files
  assets/img/              images used by the case studies
  assets/case/vip-numbers.html   VIP Numbers case study (loaded in a frame)
```

## If the intro or hero animation does not play
- Turn off JavaScript delay, minify or combine for this theme in your cache or optimisation plugin, then clear its cache.
- Open the browser console (F12) and check that every file under `assets/js/parts/` loads.
- Make sure no old `assets/js/site.js` is being loaded by a cached page.

## Known limits
- One URL for the whole site: no back-button or deep links yet, and search engines see a single page.
- Contact details and forms are placeholders. Wire them to your real email or a form plugin.
