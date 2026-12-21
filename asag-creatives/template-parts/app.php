<div id="intro"><div class="in-bg"></div><div class="in-scan"></div>
<div class="in-c"><div class="in-w gl" id="in-w" data-t="//">//</div><div class="in-sub" id="in-sub"></div></div>
<div class="in-f"><span id="in-n">000</span><span id="in-l">Booting studio</span><span>London</span></div><div class="in-bar"><i id="in-b"></i></div><div class="in-s" id="in-s"></div></div>
<!-- CURSOR -->
<div id="cur-d"></div><div id="cur-r"></div>

<!-- MOBILE NAV -->
<div class="mob-nav" id="mobnav">
  <button class="mob-x" onclick="closeMob()">✕</button>
  <a href="#" onclick="go('home');closeMob()">Home</a>
  <a href="#" onclick="go('services');closeMob()">Services</a>
  <a href="#" onclick="go('work');closeMob()">Work</a>
  <a href="#" onclick="go('about');closeMob()">About</a>
  <a href="#" onclick="go('process');closeMob()">Process</a>
  <a href="#" onclick="go('blog');closeMob()">Blog</a>
  <a href="#" onclick="go('contact');closeMob()">Contact</a>
</div>

<!-- NAV -->
<nav id="nav">
  <a href="#" class="n-logo" onclick="go('home')">
    <div class="n-orb">ASAG</div>ASAG CREATIVES
  </a>
  <ul class="n-links">
    <li>
      <a href="#" onclick="go('services')" data-pg="services">Services <span class="arr"></span></a>
      <div class="ndrop">
        <a href="#" onclick="go('svc-brand')"><span style="width:18px;height:18px;background:rgba(197,212,0,.12);border:1px solid rgba(197,212,0,.2);border-radius:2px;display:inline-flex;align-items:center;justify-content:center;font-family:var(--fd);font-size:7px;font-weight:700;color:var(--lm);flex-shrink:0">01</span>Brand &amp; Identity</a>
        <a href="#" onclick="go('svc-mkt')"><span style="width:18px;height:18px;background:rgba(197,212,0,.12);border:1px solid rgba(197,212,0,.2);border-radius:2px;display:inline-flex;align-items:center;justify-content:center;font-family:var(--fd);font-size:7px;font-weight:700;color:var(--lm);flex-shrink:0">02</span>Digital Marketing</a>
        <a href="#" onclick="go('svc-dev')"><span style="width:18px;height:18px;background:rgba(197,212,0,.12);border:1px solid rgba(197,212,0,.2);border-radius:2px;display:inline-flex;align-items:center;justify-content:center;font-family:var(--fd);font-size:7px;font-weight:700;color:var(--lm);flex-shrink:0">03</span>Web Development</a>
        <a href="#" onclick="go('svc-growth')"><span style="width:18px;height:18px;background:rgba(197,212,0,.12);border:1px solid rgba(197,212,0,.2);border-radius:2px;display:inline-flex;align-items:center;justify-content:center;font-family:var(--fd);font-size:7px;font-weight:700;color:var(--lm);flex-shrink:0">04</span>Growth &amp; Analytics</a>
      </div>
    </li>
    <li><a href="#" onclick="go('work')" data-pg="work">Work</a></li>
    <li>
      <a href="#" onclick="go('about')" data-pg="about">Studio <span class="arr"></span></a>
      <div class="ndrop">
        <a href="#" onclick="go('about')">About Us</a>
        <a href="#" onclick="go('process')">Our Process</a>
        <a href="#" onclick="go('careers')">Careers</a>
      </div>
    </li>
    <li><a href="#" onclick="go('blog')" data-pg="blog">Blog</a></li>
    <li><a href="#" onclick="go('contact')" data-pg="contact">Contact</a></li>
  </ul>
  <div class="n-r">
    
    <a href="#" class="n-cta" onclick="go('contact')">Start a Project</a>
  </div>
  <button class="hambg" onclick="openMob()"><span></span><span></span><span></span></button>
</nav>

<div id="app">
<!-- ═══ HOME ═══ -->
<div class="pg on" id="pg-home">
  <section class="hero-sec">
    <canvas id="hero-canvas"></canvas>
    <canvas id="rings-cvs"></canvas>
    <div class="hero-bg-grid" aria-hidden="true"></div>
    <div class="hero-orb-a" aria-hidden="true"></div>
    <div class="hero-orb-b" aria-hidden="true"></div>
<canvas id="hv-dots"></canvas>
    <div class="hero-badge">ASAG Creatives · London</div>
    <h1 class="hero-h1">
      <div class="ln"><span>We design the brand,</span></div>
      <div class="ln"><span>build the website,</span></div>
      <div class="ln"><span>and <em>get you found.</em></span></div>
    </h1>
    <div class="hero-row">
      <p class="hero-desc rv">Brand identity, web development, SEO and paid marketing. Recent work: a bilingual B2B site in Baghdad, a luxury car-rental brand in Dubai, and an online store for a London phone retailer.</p>
      <div class="hero-ctas rv d1">
        <a href="#" class="btn btn-lm" onclick="go('contact')">Start a Project <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
        <a href="#" class="btn btn-ot" onclick="go('work')">View Work</a>
      </div>
      <div class="hero-sts rv d2">
        <div><div class="hsn"><span class="cu" data-t="6">0</span></div><div class="hsl">Client case studies</div></div>
        <div><div class="hsn"><span class="cu" data-t="4">0</span></div><div class="hsl">Countries worked in</div></div>
      </div>
    </div>
  <div class="hv-chips"><span>What we do:</span><a href="#" onclick="openSvc('brand');return false">Brand &amp; identity</a><a href="#" onclick="openSvc('mkt');return false">Digital marketing</a><a href="#" onclick="openSvc('dev');return false">Web development</a><a href="#" onclick="openSvc('growth');return false">Growth &amp; analytics</a></div>
</section>

  <div class="mqw" aria-hidden="true">
    <div class="mqt">
      <span class="mqi">Brand Identity <span class="d">✦</span></span><span class="mqi">Web Development <span class="d">✦</span></span><span class="mqi">Digital Campaigns <span class="d">✦</span></span><span class="mqi">UI/UX Design <span class="d">✦</span></span><span class="mqi">SEO & Growth <span class="d">✦</span></span><span class="mqi">Social Media <span class="d">✦</span></span><span class="mqi">E-Commerce <span class="d">✦</span></span><span class="mqi">Motion & Video <span class="d">✦</span></span>
      <span class="mqi">Brand Identity <span class="d">✦</span></span><span class="mqi">Web Development <span class="d">✦</span></span><span class="mqi">Digital Campaigns <span class="d">✦</span></span><span class="mqi">UI/UX Design <span class="d">✦</span></span><span class="mqi">SEO & Growth <span class="d">✦</span></span><span class="mqi">Social Media <span class="d">✦</span></span><span class="mqi">E-Commerce <span class="d">✦</span></span><span class="mqi">Motion & Video <span class="d">✦</span></span>
    </div>
  </div>

  <section class="sec wk-sec" id="wk-home">

<div class="wk-head"><span class="wk-lbl">S-1 ↘</span><h2 class="wk-h">Selected work</h2>
<div class="wk-meta"><span>6 projects</span><span id="wk-clock">London</span><span>51°30′26″N 0°07′39″W</span><button id="wk-snd" type="button">Sound: Off</button></div></div>
<div class="wk-cols"><span></span><span>Project</span><span>What we did</span><span>Where</span></div>
<ul class="wk-list">
<li><a href="#" onclick="go('case-peak');return false" data-bg="#131313" data-fg="#e8d100"><span class="wk-i">01</span><span class="wk-n">Peak Innovations</span><span class="wk-t">Web design, development</span><span class="wk-w">Iraq</span></a></li>
<li><a href="#" onclick="go('case-nano');return false" data-bg="#ffffff" data-fg="#0a0a0a"><span class="wk-i">02</span><span class="wk-n">Nano Tech</span><span class="wk-t">E-commerce, design</span><span class="wk-w">UK</span></a></li>
<li><a href="#" onclick="go('case-7gate');return false" data-bg="#0d0b08" data-fg="#d4af37"><span class="wk-i">03</span><span class="wk-n">7 Gate Car Rental</span><span class="wk-t">Branding, web, marketing</span><span class="wk-w">UAE</span></a></li>
<li><a href="#" onclick="go('case-vann');return false" data-bg="#0a1a0c" data-fg="#52b788"><span class="wk-i">04</span><span class="wk-n">VannTrails</span><span class="wk-t">Branding, WordPress</span><span class="wk-w">India</span></a></li>
<li><a href="#" onclick="go('case-asha');return false" data-bg="#120c08" data-fg="#c4833a"><span class="wk-i">05</span><span class="wk-n">Asha Lava</span><span class="wk-t">WordPress, SEO</span><span class="wk-w">Global</span></a></li>
<li><a href="#" onclick="go('case-vip');return false" data-bg="#141414" data-fg="#d4c16c"><span class="wk-i">06</span><span class="wk-n">VIP Numbers</span><span class="wk-t">Figma design, Shopify</span><span class="wk-w">UK</span></a></li>
</ul>
<div id="wk-prev"><div id="wk-prev-in"></div></div>
</section>
<section class="sv-sec" id="sv-home">

<div class="sv-top"><span class="sv-k">S-2 ↘</span><h2 class="sv-h">What we do</h2><p class="sv-p">Four services. Pick a card and its section opens right here.</p></div>
<div class="sv-fan" id="sv-fan"><button type="button" class="sv-card k-bl" data-k="brand" style="--r:-11deg;--i:-1.5"><span class="sv-n">01</span><span class="g g1"><b></b><b></b></span><span class="sv-t">Brand &amp; identity</span><span class="sv-d">Logos, systems, strategy.</span><span class="sv-o">Open here ↓</span></button><button type="button" class="sv-card k-lm" data-k="mkt" style="--r:-4deg;--i:-0.5"><span class="sv-n">02</span><span class="g g2"><b></b><b></b><b></b></span><span class="sv-t">Digital marketing</span><span class="sv-d">Campaigns with a result.</span><span class="sv-o">Open here ↓</span></button><button type="button" class="sv-card k-cr" data-k="dev" style="--r:4deg;--i:0.5"><span class="sv-n">03</span><span class="g g3">&lt;/&gt;</span><span class="sv-t">Web development</span><span class="sv-d">WordPress, e-commerce, custom code.</span><span class="sv-o">Open here ↓</span></button><button type="button" class="sv-card k-ink" data-k="growth" style="--r:11deg;--i:1.5"><span class="sv-n">04</span><span class="g g4"><b></b><b></b><b></b><b></b></span><span class="sv-t">Growth &amp; analytics</span><span class="sv-d">SEO, analytics, conversion.</span><span class="sv-o">Open here ↓</span></button></div>
<div class="sv-open" id="sv-open" hidden><div class="sv-tabs" id="sv-tabs"></div><div class="sv-body" id="sv-body"></div></div>
</section>
</div>

<!-- ═══ SERVICES ═══ -->
<div class="pg" id="pg-services">
  <div class="svc-hero"><div class="svc-hero-bg" aria-hidden="true"></div><div style="position:relative;z-index:1;max-width:740px"><div class="TAG rv">Our Services</div><h1 class="H1 rv d1">Everything<br>you need.<br><em>Nothing</em> you don't.</h1><p class="LEAD rv d2" style="margin-top:20px">Four disciplines. One integrated studio. We handle your entire brand and digital lifecycle — from first sketch to ongoing growth.</p></div></div>
  <div class="svc-g">
    <div class="svc-c rv"><div class="svc-num">01 / Brand & Identity</div>
    <div class="svc-gallery">
      <div class="sg-item" style="background:linear-gradient(135deg,#0D0B08,#1A1400);border:1px solid rgba(212,175,55,.1)"><div class="pt-deco" style="width:60px;height:60px;background:radial-gradient(circle,rgba(212,175,55,.18) 0%,transparent 70%);top:-15px;right:-15px"></div><div class="sg-label" style="color:#D4AF37">7 Gate Car Rental</div><div class="sg-sub" style="color:rgba(212,175,55,.5)">Dubai — Full Brand Identity</div></div>
      <div class="sg-item" style="background:linear-gradient(135deg,#0A1A0C,#162810);border:1px solid rgba(82,183,136,.1)"><div class="pt-deco" style="width:60px;height:60px;background:radial-gradient(circle,rgba(82,183,136,.15) 0%,transparent 70%);top:-15px;right:-15px"></div><div class="sg-label" style="color:#52B788">VannTrails</div><div class="sg-sub" style="color:rgba(82,183,136,.5)">India — Logo + Brand System</div></div>
      <div class="sg-item" style="background:linear-gradient(135deg,#030A18,#060F20);border:1px solid rgba(0,155,58,.1)"><div class="pt-deco" style="width:60px;height:60px;background:radial-gradient(circle,rgba(0,155,58,.15) 0%,transparent 70%);top:-15px;right:-15px"></div><div class="sg-label" style="color:#009B3A">Peak Innovations</div><div class="sg-sub" style="color:rgba(0,155,58,.5)">Iraq — Design System</div></div>
      <div class="sg-item" style="background:linear-gradient(135deg,#120C08,#1A1008);border:1px solid rgba(196,131,58,.1)"><div class="pt-deco" style="width:60px;height:60px;background:radial-gradient(circle,rgba(196,131,58,.12) 0%,transparent 70%);top:-15px;right:-15px"></div><div class="sg-label" style="color:#C4833A">Asha Lava</div><div class="sg-sub" style="color:rgba(196,131,58,.5)">Global — Creative Identity</div></div>
    </div>
    <h3 class="H3">Brand Strategy & Identity Design</h3><p style="font-size:14px;line-height:1.75;color:var(--mu);font-weight:300;margin:14px 0 28px">Your brand is your most valuable business asset. We build brands from the inside out — strategy first, system last.</p><ul class="svc-dl"><li>Brand strategy & positioning</li><li>Logo & visual identity design</li><li>Brand guidelines & system</li><li>Tone of voice & messaging</li><li>Rebranding & refresh</li><li>Marketing collateral design</li></ul><a href="#" class="btn btn-lm" style="align-self:flex-start;margin-top:auto" onclick="go('svc-brand')">Explore Branding</a></div>
    <div class="svc-c rv d1"><div class="svc-num">02 / Digital Marketing</div>
    <div class="svc-gallery">
      <div class="sg-item" style="background:linear-gradient(135deg,#0D0B08,#1A1400);border:1px solid rgba(212,175,55,.1)"><div class="sg-label" style="color:#D4AF37">7 Gate Car Rental</div><div class="sg-sub" style="color:rgba(212,175,55,.5)">Meta & Google Ads · UAE</div><div style="position:absolute;top:10px;right:10px;font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;color:rgba(212,175,55,.35)">ADS</div></div>
      <div class="sg-item" style="background:#0A0A0A;border:1px solid rgba(255,255,255,.07)"><div class="sg-label" style="color:rgba(255,255,255,.7)">Nano-Tech UK</div><div class="sg-sub" style="color:rgba(255,255,255,.35)">Social Media · @nanotechlondon</div><div style="position:absolute;top:10px;right:10px;font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;color:rgba(255,255,255,.2)">IGR</div></div>
      <div class="sg-item" style="background:linear-gradient(135deg,#0A1A0C,#162810);border:1px solid rgba(82,183,136,.1)"><div class="sg-label" style="color:#52B788">VannTrails</div><div class="sg-sub" style="color:rgba(82,183,136,.5)">Content Strategy · India</div><div style="position:absolute;top:10px;right:10px;font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;color:rgba(82,183,136,.25)">SEO</div></div>
      <div class="sg-item" style="background:linear-gradient(135deg,#030A18,#060F20);border:1px solid rgba(0,155,58,.1)"><div class="sg-label" style="color:#009B3A">Peak Innovations</div><div class="sg-sub" style="color:rgba(0,155,58,.5)">EN + AR Campaign · Iraq</div><div style="position:absolute;top:10px;right:10px;font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;color:rgba(0,155,58,.25)">B2B</div></div>
    </div>
    <h3 class="H3">Digital Marketing & Campaigns</h3><p style="font-size:14px;line-height:1.75;color:var(--mu);font-weight:300;margin:14px 0 28px">Marketing that moves. Every campaign starts with an objective and ends with a measurable result. Strategy first, always.</p><ul class="svc-dl"><li>Social media strategy & management</li><li>Meta & Google Ads</li><li>Email marketing & automation</li><li>Content strategy & production</li><li>Influencer & PR campaigns</li><li>Campaign creative & production</li></ul><a href="#" class="btn btn-lm" style="align-self:flex-start;margin-top:auto" onclick="go('svc-mkt')">Explore Marketing</a></div>
    <div class="svc-c rv d2"><div class="svc-num">03 / Web Development</div>
    <div class="svc-gallery">
      <div class="sg-item" style="background:#F8F8FA;border:1px solid rgba(10,10,10,.1)"><div style="background:#0A0A0A;height:14px;display:flex;align-items:center;padding:0 7px;margin:-10px -10px 7px;gap:3px"><div style="width:5px;height:5px;border-radius:50%;background:#FF5F57"></div><div style="width:5px;height:5px;border-radius:50%;background:#FEBC2E"></div><div style="width:5px;height:5px;border-radius:50%;background:#28C840"></div></div><div class="sg-label" style="color:#0A0A0A">Nano-Tech UK</div><div class="sg-sub" style="color:rgba(10,10,10,.4)">Lightspeed / Ecwid Theme</div></div>
      <div class="sg-item" style="background:linear-gradient(135deg,#030A18,#060F20);border:1px solid rgba(0,155,58,.1)"><div style="background:rgba(0,0,0,.4);height:13px;display:flex;align-items:center;padding:0 6px;margin:-10px -10px 7px;gap:3px"><div style="width:4px;height:4px;border-radius:50%;background:#FF5F57"></div><div style="width:4px;height:4px;border-radius:50%;background:#FEBC2E"></div><div style="width:4px;height:4px;border-radius:50%;background:#28C840"></div></div><div class="sg-label" style="color:#009B3A">Peak Innovations</div><div class="sg-sub" style="color:rgba(0,155,58,.4)">WordPress · Custom Code</div></div>
      <div class="sg-item" style="background:linear-gradient(135deg,#0A1A0C,#162810);border:1px solid rgba(82,183,136,.1)"><div style="background:rgba(0,0,0,.4);height:13px;display:flex;align-items:center;padding:0 6px;margin:-10px -10px 7px;gap:3px"><div style="width:4px;height:4px;border-radius:50%;background:#FF5F57"></div><div style="width:4px;height:4px;border-radius:50%;background:#FEBC2E"></div><div style="width:4px;height:4px;border-radius:50%;background:#28C840"></div></div><div class="sg-label" style="color:#52B788">VannTrails</div><div class="sg-sub" style="color:rgba(82,183,136,.4)">WP Travel Engine</div></div>
      <div class="sg-item" style="background:linear-gradient(135deg,#0D0B08,#1A1400);border:1px solid rgba(212,175,55,.1)"><div style="background:rgba(0,0,0,.45);height:13px;display:flex;align-items:center;padding:0 6px;margin:-10px -10px 7px;gap:3px"><div style="width:4px;height:4px;border-radius:50%;background:#FF5F57"></div><div style="width:4px;height:4px;border-radius:50%;background:#FEBC2E"></div><div style="width:4px;height:4px;border-radius:50%;background:#28C840"></div></div><div class="sg-label" style="color:#D4AF37">7 Gate Car Rental</div><div class="sg-sub" style="color:rgba(212,175,55,.4)">WordPress · WooCommerce</div></div>
    </div>
    <h3 class="H3">Web Design & Development</h3><p style="font-size:14px;line-height:1.75;color:var(--mu);font-weight:300;margin:14px 0 28px">We design and build digital products that load fast, convert visitors, and grow with your business — no handoff headaches.</p><ul class="svc-dl"><li>WordPress custom themes & plugins</li><li>WooCommerce & Shopify</li><li>React & Next.js applications</li><li>UI/UX design & prototyping</li><li>Performance optimisation</li><li>Hosting setup & maintenance</li></ul><a href="#" class="btn btn-lm" style="align-self:flex-start;margin-top:auto" onclick="go('svc-dev')">Explore Development</a></div>
    <div class="svc-c rv d3"><div class="svc-num">04 / Growth & Analytics</div>
    <div class="svc-gallery">
      <div class="sg-item" style="background:linear-gradient(135deg,#030A18,#060F20);border:1px solid rgba(197,212,0,.1)"><div style="display:flex;flex-direction:column;gap:4px;margin-bottom:8px"><div style="display:flex;align-items:center;gap:4px"><div style="width:6px;height:6px;border-radius:1px;background:rgba(197,212,0,.8)"></div><div style="height:4px;background:rgba(197,212,0,.5);border-radius:1px;flex:1"></div></div><div style="display:flex;align-items:center;gap:4px"><div style="width:6px;height:6px;border-radius:1px;background:rgba(197,212,0,.5)"></div><div style="height:4px;background:rgba(197,212,0,.3);border-radius:1px;width:60%"></div></div><div style="display:flex;align-items:center;gap:4px"><div style="width:6px;height:6px;border-radius:1px;background:rgba(197,212,0,.3)"></div><div style="height:4px;background:rgba(197,212,0,.2);border-radius:1px;width:80%"></div></div></div><div class="sg-label" style="color:var(--lm)">Peak Innovations</div><div class="sg-sub" style="color:rgba(197,212,0,.45)">Bilingual SEO · Iraq</div></div>
      <div class="sg-item" style="background:#F8F8FA;border:1px solid rgba(10,10,10,.1)"><div style="display:flex;flex-direction:column;gap:4px;margin-bottom:8px"><div style="display:flex;align-items:center;gap:4px"><div style="width:6px;height:6px;border-radius:1px;background:#0D1440"></div><div style="height:4px;background:rgba(13,20,64,.45);border-radius:1px;flex:1"></div></div><div style="display:flex;align-items:center;gap:4px"><div style="width:6px;height:6px;border-radius:1px;background:rgba(13,20,64,.5)"></div><div style="height:4px;background:rgba(13,20,64,.25);border-radius:1px;width:70%"></div></div><div style="display:flex;align-items:center;gap:4px"><div style="width:6px;height:6px;border-radius:1px;background:rgba(13,20,64,.3)"></div><div style="height:4px;background:rgba(13,20,64,.15);border-radius:1px;width:55%"></div></div></div><div class="sg-label" style="color:#0D1440">Nano-Tech UK</div><div class="sg-sub" style="color:rgba(13,20,64,.45)">Local SEO · London</div></div>
      <div class="sg-item" style="background:linear-gradient(135deg,#0D0B08,#1A1400);border:1px solid rgba(212,175,55,.1)"><div style="display:flex;flex-direction:column;gap:4px;margin-bottom:8px"><div style="display:flex;align-items:center;gap:4px"><div style="width:6px;height:6px;border-radius:1px;background:#D4AF37"></div><div style="height:4px;background:rgba(212,175,55,.5);border-radius:1px;flex:1"></div></div><div style="display:flex;align-items:center;gap:4px"><div style="width:6px;height:6px;border-radius:1px;background:rgba(212,175,55,.5)"></div><div style="height:4px;background:rgba(212,175,55,.3);border-radius:1px;width:65%"></div></div></div><div class="sg-label" style="color:#D4AF37">7 Gate Car Rental</div><div class="sg-sub" style="color:rgba(212,175,55,.45)">Google Ads · UAE</div></div>
      <div class="sg-item" style="background:linear-gradient(135deg,#0A1A0C,#162810);border:1px solid rgba(82,183,136,.1)"><div style="display:flex;flex-direction:column;gap:4px;margin-bottom:8px"><div style="display:flex;align-items:center;gap:4px"><div style="width:6px;height:6px;border-radius:1px;background:#52B788"></div><div style="height:4px;background:rgba(82,183,136,.5);border-radius:1px;flex:1"></div></div><div style="display:flex;align-items:center;gap:4px"><div style="width:6px;height:6px;border-radius:1px;background:rgba(82,183,136,.5)"></div><div style="height:4px;background:rgba(82,183,136,.3);border-radius:1px;width:75%"></div></div></div><div class="sg-label" style="color:#52B788">VannTrails</div><div class="sg-sub" style="color:rgba(82,183,136,.45)">WP SEO · India</div></div>
    </div>
    <h3 class="H3">Growth Strategy & Analytics</h3><p style="font-size:14px;line-height:1.75;color:var(--mu);font-weight:300;margin:14px 0 28px">Data shouldn't live in a dashboard nobody reads. We set up analytics that inform decisions and build systems that compound.</p><ul class="svc-dl"><li>SEO strategy & implementation</li><li>Conversion rate optimisation</li><li>Analytics setup (GA4, Hotjar)</li><li>A/B testing programmes</li><li>Monthly reporting & insight</li><li>Growth roadmap consulting</li></ul><a href="#" class="btn btn-lm" style="align-self:flex-start;margin-top:auto" onclick="go('svc-growth')">Explore Growth</a></div>
  </div>
  <div class="cta-sec"><div class="cta-in rv"><div class="TAG" style="justify-content:center">Not Sure Where to Start?</div><h2 class="H2">Let's <em class="lm">talk</em> it through.</h2><p class="LEAD" style="margin-top:18px">Every project starts with a free discovery call. Tell us what you're building.</p><div class="cta-btns"><a href="#" class="btn btn-lm" onclick="go('contact')">Book Discovery Call</a></div></div></div>
</div>

<!-- ═══ SVC: BRAND ═══ -->
<div class="pg" id="pg-svc-brand">
  <div class="bcr"><a href="#" onclick="go('home')">Home</a><span>/</span><a href="#" onclick="go('services')">Services</a><span>/</span>Brand &amp; Identity</div>

  <!-- HERO -->
  <div class="svc-hero-lrg" style="background:var(--bg)">
    <div class="svc-abstract-hero" style="background:linear-gradient(150deg,#04040A 0%,#060816 55%,#080B1E 100%)">
      <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(197,212,0,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(197,212,0,.04) 1px,transparent 1px);background-size:64px 64px"></div>
      <!-- Abstract brand composition -->
      <div style="position:absolute;right:60px;top:50%;transform:translateY(-50%);display:flex;flex-direction:column;gap:10px;opacity:.15">
        <div style="display:flex;gap:8px"><div style="width:60px;height:60px;border-radius:50%;border:2px solid var(--lm)"></div><div style="width:60px;height:60px;border-radius:2px;border:2px solid var(--bl)"></div></div>
        <div style="display:flex;gap:8px"><div style="width:128px;height:20px;background:var(--lm);border-radius:2px;opacity:.5"></div></div>
        <div style="display:flex;gap:4px"><div style="width:30px;height:30px;border-radius:2px;background:var(--bl)"></div><div style="width:30px;height:30px;border-radius:2px;background:var(--lm)"></div><div style="width:30px;height:30px;border-radius:2px;background:rgba(242,240,234,.2)"></div><div style="width:30px;height:30px;border-radius:2px;background:rgba(31,79,255,.2)"></div></div>
        <div style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:80px;letter-spacing:-.06em;color:rgba(242,240,234,.03);line-height:1">Aa</div>
      </div>
    </div>
    <div class="svc-page-content">
      <div class="TAG rv">Brand &amp; Identity</div>
      <h1 class="H1 rv d1">Your brand is the<br>foundation of <em class="lm">everything.</em></h1>
      <p class="LEAD rv d2" style="max-width:560px;margin-top:22px">We build brands from the inside out — starting with strategy, ending with a scalable system your whole organisation can use with confidence. Not decoration. Architecture.</p>
      <div class="svc-stat-row rv d3">
        <div class="svc-stat-chip"><div class="svc-chip-v">4+</div><div class="svc-chip-l">Brands Built</div></div>
        <div class="svc-stat-chip"><div class="svc-chip-v">48</div><div class="svc-chip-l">Avg. Components</div></div>
        <div class="svc-stat-chip"><div class="svc-chip-v">6W</div><div class="svc-chip-l">Avg. Timeline</div></div>
        <div class="svc-stat-chip"><div class="svc-chip-v">150+</div><div class="svc-chip-l">Guideline Pages</div></div>
      </div>
    </div>
  </div>

  <!-- WHAT WE DELIVER -->
  <section class="sec" style="background:var(--bg2)">
    <div class="con">
      <div class="TAG rv">What We Deliver</div>
      <h2 class="H2 rv d1">Every component your brand<br>needs to <em class="lm">function at scale.</em></h2>
      <div class="svc-del-grid rv d2">
        <div class="svc-del-card">
          <div class="svc-del-num">01</div>
          <div class="svc-del-title">Brand Strategy &amp; Positioning</div>
          <p class="svc-del-desc">Before any visual work begins, we define where your brand stands in the market, who it speaks to, and what it uniquely stands for. This is the brief that guides every design decision downstream.</p>
          <ul class="svc-del-list"><li>Stakeholder discovery workshops</li><li>Competitor &amp; market landscape analysis</li><li>Brand positioning statement</li><li>Target audience personas</li><li>Core messaging hierarchy</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">02</div>
          <div class="svc-del-title">Logo &amp; Visual Identity</div>
          <p class="svc-del-desc">Three distinct creative directions. You choose, we refine. The logo is just the beginning — we design the full visual system that surrounds it, from wordmarks to sub-brand treatments.</p>
          <ul class="svc-del-list"><li>Primary logo + wordmark variants</li><li>Icon / symbol mark</li><li>Responsive logo suite (all sizes)</li><li>Colour palette (primary + extended)</li><li>Typography system (display + body)</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">03</div>
          <div class="svc-del-title">Brand Guidelines Document</div>
          <p class="svc-del-desc">A 150+ page living brand bible that covers every possible application of the identity — so every designer, developer, and printer uses it exactly right, every time.</p>
          <ul class="svc-del-list"><li>Colour specifications (CMYK, RGB, HEX, Pantone)</li><li>Typography rules &amp; specimen</li><li>Logo clear space &amp; minimum sizes</li><li>Do &amp; don't usage examples</li><li>Photography &amp; illustration direction</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">04</div>
          <div class="svc-del-title">Tone of Voice &amp; Messaging</div>
          <p class="svc-del-desc">The words your brand uses are as important as how it looks. We define the vocabulary, sentence structures, and personality traits that make your copy instantly recognisable.</p>
          <ul class="svc-del-list"><li>Brand personality definition</li><li>Tone of voice guidelines</li><li>Core tagline + supporting copy</li><li>Messaging frameworks by audience</li><li>Social media voice guide</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">05</div>
          <div class="svc-del-title">Figma Design System</div>
          <p class="svc-del-desc">A full component library in Figma — colour tokens, type styles, spacing scales, icon sets, button variants, card patterns, and form elements. Everything your designers and developers need.</p>
          <ul class="svc-del-list"><li>Design token library</li><li>48+ reusable components</li><li>Auto-layout &amp; responsive frames</li><li>Icon set (custom or adapted)</li><li>Handover documentation</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">06</div>
          <div class="svc-del-title">Brand Collateral</div>
          <p class="svc-del-desc">The physical and digital materials that bring your brand to life in the real world — business cards, letterheads, email signatures, social media kits, and presentation templates.</p>
          <ul class="svc-del-list"><li>Business cards &amp; stationery</li><li>Email signature template</li><li>Social media kit (all formats)</li><li>PowerPoint / Keynote template</li><li>Print-ready PDF assets</li></ul>
        </div>
      </div>
    </div>
  </section>

  <!-- PROCESS -->
  <section class="sec" style="background:var(--bg)">
    <div class="con">
      <div class="TAG rv">Our Process</div>
      <h2 class="H2 rv d1">How we build brands<br>that <em class="lm">actually stick.</em></h2>
      <div class="svc-process-timeline rv d2">
        <div class="svc-pt-step"><div class="svc-pt-num">01</div><h4 class="svc-pt-title">Discovery</h4><p class="svc-pt-desc">Deep-dive into your business, competitors, audience, and ambition. We ask the uncomfortable questions first — so the work answers them.</p></div>
        <div class="svc-pt-step"><div class="svc-pt-num">02</div><h4 class="svc-pt-title">Strategy</h4><p class="svc-pt-desc">Positioning, messaging, and creative direction locked in writing. Every subsequent design decision traces back to this document.</p></div>
        <div class="svc-pt-step"><div class="svc-pt-num">03</div><h4 class="svc-pt-title">Design</h4><p class="svc-pt-desc">Three creative directions. Structured feedback rounds (maximum three). We're decisive by design — no endless iterations.</p></div>
        <div class="svc-pt-step"><div class="svc-pt-num">04</div><h4 class="svc-pt-title">System + Handover</h4><p class="svc-pt-desc">Guidelines, Figma library, asset export, and a live Q&amp;A session with your team. We don't disappear after delivery.</p></div>
      </div>
    </div>
  </section>

  <!-- PROJECT EXAMPLES -->
  <section class="sec" style="background:var(--bg2);padding-top:0;padding-bottom:0">
    <div class="con" style="padding-top:88px;padding-bottom:88px">
      <div class="TAG rv">From Our Portfolio</div>
      <h2 class="H2 rv d1">Brand projects we've<br>delivered for <em class="lm">real clients.</em></h2>
      <div class="svc-proj-strip rv d2">
        <div class="svc-proj-ex" onclick="go('case-7gate')">
          <div class="svc-proj-thumb" style="background:linear-gradient(135deg,#0D0B08,#1A1400)"><div style="position:absolute;inset:0;background:radial-gradient(circle at 30% 50%,rgba(212,175,55,.12) 0%,transparent 60%)"></div><div style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:28px;letter-spacing:.02em;color:#D4AF37;position:relative;z-index:1">7GATE</div><div style="font-family:'Unbounded',sans-serif;font-size:9px;color:rgba(212,175,55,.4);letter-spacing:.08em;position:relative;z-index:1;margin-top:3px">CAR RENTAL</div></div>
          <div class="svc-proj-client">7 Gate Car Rental</div>
          <div class="svc-proj-scope">Full Brand Identity · Dubai, UAE</div>
          <div class="svc-proj-link">View Case Study</div>
        </div>
        <div class="svc-proj-ex" onclick="go('case-vann')">
          <div class="svc-proj-thumb" style="background:linear-gradient(135deg,#0A1A0C,#162810)"><div style="position:absolute;inset:0;background:radial-gradient(circle at 30% 50%,rgba(82,183,136,.12) 0%,transparent 60%)"></div><div style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:22px;letter-spacing:-.02em;color:#52B788;position:relative;z-index:1">VANN<span style="color:rgba(216,243,220,.45)">TRAILS</span></div><div style="font-family:'Unbounded',sans-serif;font-size:8px;color:rgba(82,183,136,.45);letter-spacing:.08em;position:relative;z-index:1;margin-top:3px;font-style:italic">Where the wild leads</div></div>
          <div class="svc-proj-client">VannTrails</div>
          <div class="svc-proj-scope">Logo + Brand System · Dehradun, India</div>
          <div class="svc-proj-link">View Case Study</div>
        </div>
        <div class="svc-proj-ex" onclick="go('case-peak')">
          <div class="svc-proj-thumb" style="background:linear-gradient(135deg,#030A18,#060F20)"><div style="position:absolute;inset:0;background:radial-gradient(circle at 30% 50%,rgba(0,155,58,.1) 0%,transparent 60%)"></div><div style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:22px;letter-spacing:-.02em;color:#009B3A;position:relative;z-index:1">PEAK</div><div style="font-family:'Unbounded',sans-serif;font-size:8px;color:rgba(0,155,58,.5);letter-spacing:.06em;position:relative;z-index:1;margin-top:3px">INNOVATIONS</div></div>
          <div class="svc-proj-client">Peak Innovations</div>
          <div class="svc-proj-scope">Design System · Iraq</div>
          <div class="svc-proj-link">View Case Study</div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="sec" style="background:var(--bg)">
    <div class="con" style="max-width:860px">
      <div class="TAG rv">Common Questions</div>
      <h2 class="H2 rv d1">What clients<br>ask us <em class="lm">most.</em></h2>
      <div class="svc-faq-list rv d2">
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">How long does a full brand identity project take?</div><div class="svc-faq-a">A full brand identity — from discovery to delivered guidelines — typically takes 5–8 weeks. Timelines vary based on the number of feedback rounds and how quickly your team can review work. We always agree a schedule upfront and stick to it.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">Do you offer rebrand or refresh services for existing brands?</div><div class="svc-faq-a">Yes — and we do a lot of them. Rebrands and brand refreshes have a slightly different starting point: we begin with a brand audit, assessing what's working and what's not. From there we build a strategy that either evolves or replaces the existing identity. We've taken brands from outdated to world-class.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">How many logo concepts will we see?</div><div class="svc-faq-a">Three distinct creative directions — each fully developed with rationale, colour, and typography. You'll never see a half-baked sketch. You choose one direction, we refine it through up to two structured feedback rounds, then we build the complete system.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">What formats do you deliver the final assets in?</div><div class="svc-faq-a">Everything you'll ever need: SVG, AI, EPS, PDF (vector/print-ready), PNG (all sizes, transparent backgrounds), JPG, and a Figma component library. Colour specifications in HEX, RGB, CMYK, and Pantone where applicable.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">Can you also build our website once the brand is done?</div><div class="svc-faq-a">Absolutely — and this is where we shine. Moving straight from brand into web design means there's no handoff friction, no brief-to-brief translation. The website inherits the brand system perfectly. Many of our clients brief us on both simultaneously.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">What's the typical investment for a full brand identity?</div><div class="svc-faq-a">Brand projects range from £5,000 for a focused identity (logo + basic guidelines) to £25,000+ for enterprise-level brand systems with full design system, multiple sub-brands, and collateral production. We provide a detailed scope and fixed quote after a discovery call — no surprises.</div></div>
      </div>
    </div>
  </section>

  <div class="cta-sec"><div class="cta-in rv"><div class="TAG" style="justify-content:center">Ready to Build Your Brand?</div><h2 class="H2">Let's create an identity<br>built to <em class="lm">last.</em></h2><p class="LEAD" style="margin-top:18px">Book a free 30-minute discovery call. We'll give you honest thoughts on your brand before you spend a pound.</p><div class="cta-btns"><a href="#" class="btn btn-lm" onclick="go('contact')">Book Discovery Call</a><a href="#" class="btn btn-ot" onclick="go('work')">See Brand Work</a></div></div></div>
</div>
<div class="pg" id="pg-svc-mkt">
  <div class="bcr"><a href="#" onclick="go('home')">Home</a><span>/</span><a href="#" onclick="go('services')">Services</a><span>/</span>Digital Marketing</div>

  <div class="svc-hero-lrg" style="background:var(--bg)">
    <div class="svc-abstract-hero" style="background:linear-gradient(150deg,#04040A 0%,#060818 55%,#080B22 100%)">
      <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(31,79,255,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(31,79,255,.04) 1px,transparent 1px);background-size:64px 64px"></div>
      <!-- Abstract: social grid + funnel -->
      <div style="position:absolute;right:60px;top:50%;transform:translateY(-50%);display:grid;grid-template-columns:repeat(3,44px);gap:6px;opacity:.12">
        <div style="height:44px;border-radius:3px;background:var(--lm)"></div>
        <div style="height:44px;border-radius:3px;background:rgba(197,212,0,.5)"></div>
        <div style="height:44px;border-radius:3px;background:rgba(31,79,255,.6)"></div>
        <div style="height:44px;border-radius:3px;background:rgba(31,79,255,.4)"></div>
        <div style="height:44px;border-radius:3px;background:var(--lm);opacity:.7"></div>
        <div style="height:44px;border-radius:3px;background:rgba(197,212,0,.3)"></div>
        <div style="height:44px;border-radius:3px;background:rgba(197,212,0,.4)"></div>
        <div style="height:44px;border-radius:3px;background:rgba(31,79,255,.5)"></div>
        <div style="height:44px;border-radius:3px;background:rgba(197,212,0,.6)"></div>
      </div>
    </div>
    <div class="svc-page-content">
      <div class="TAG rv">Digital Marketing</div>
      <h1 class="H1 rv d1">Marketing that <em class="lm">moves.</em><br>Results that prove it.</h1>
      <p class="LEAD rv d2" style="max-width:560px;margin-top:22px">We don't spray and pray. Every campaign starts with a clear objective, a defined audience, and a strategy built around the numbers that actually matter to your business.</p>
      <div class="svc-stat-row rv d3">
        <div class="svc-stat-chip"><div class="svc-chip-v">3+</div><div class="svc-chip-l">Active Campaigns</div></div>
        <div class="svc-stat-chip"><div class="svc-chip-v">5</div><div class="svc-chip-l">Channels Managed</div></div>
        <div class="svc-stat-chip"><div class="svc-chip-v">7/7</div><div class="svc-chip-l">Campaign Monitoring</div></div>
        <div class="svc-stat-chip"><div class="svc-chip-v">30D</div><div class="svc-chip-l">First Results Report</div></div>
      </div>
    </div>
  </div>

  <!-- SERVICES BREAKDOWN -->
  <section class="sec" style="background:var(--bg2)">
    <div class="con">
      <div class="TAG rv">Channel Breakdown</div>
      <h2 class="H2 rv d1">Every channel.<br>Fully <em class="lm">integrated.</em></h2>
      <div class="svc-del-grid rv d2">
        <div class="svc-del-card">
          <div class="svc-del-num">01</div>
          <div class="svc-del-title">Social Media Strategy &amp; Management</div>
          <p class="svc-del-desc">We manage your brand's presence on Instagram, Facebook, TikTok, and LinkedIn — from content strategy and calendar planning to post creation, community management, and performance reporting.</p>
          <ul class="svc-del-list"><li>Monthly content calendar &amp; production</li><li>Branded post, Reel &amp; Story templates</li><li>Community management &amp; DM handling</li><li>Hashtag &amp; SEO optimisation</li><li>Monthly analytics report</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">02</div>
          <div class="svc-del-title">Paid Advertising — Meta &amp; Google</div>
          <p class="svc-del-desc">Full-funnel paid campaigns across Meta (Facebook + Instagram) and Google (Search, Shopping, Display, YouTube). Every pound tracked to a result — enquiry, sale, or footfall visit.</p>
          <ul class="svc-del-list"><li>Audience research &amp; segmentation</li><li>Campaign architecture &amp; setup</li><li>Ad creative design &amp; copywriting</li><li>A/B testing of ads &amp; audiences</li><li>Weekly optimisation &amp; monthly reporting</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">03</div>
          <div class="svc-del-title">Email Marketing &amp; Automation</div>
          <p class="svc-del-desc">We build, write, and automate your email programme — from welcome sequences and abandoned cart flows to newsletters and promotional campaigns. Using Klaviyo, HubSpot, or Mailchimp.</p>
          <ul class="svc-del-list"><li>Email template design (on-brand)</li><li>Welcome &amp; nurture sequence setup</li><li>Segmentation &amp; list management</li><li>A/B testing subject lines &amp; content</li><li>Open rate &amp; revenue attribution tracking</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">04</div>
          <div class="svc-del-title">Content Strategy &amp; Production</div>
          <p class="svc-del-desc">Content that earns attention and builds authority. We plan and produce blog posts, case studies, long-form guides, and video scripts — all mapped to your search and conversion strategy.</p>
          <ul class="svc-del-list"><li>Content audit &amp; gap analysis</li><li>Keyword-informed editorial calendar</li><li>Blog, article &amp; guide writing</li><li>Video script &amp; social caption copywriting</li><li>Content distribution planning</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">05</div>
          <div class="svc-del-title">Campaign Creative &amp; Production</div>
          <p class="svc-del-desc">The work that stops the scroll. We design and produce all creative assets in-house — static ads, animated display, video ads, landing page designs — built to perform, not just look good.</p>
          <ul class="svc-del-list"><li>Static &amp; animated ad creative (all formats)</li><li>Landing page design &amp; copywriting</li><li>Seasonal campaign creative (Ramadan, Christmas, etc.)</li><li>Video ad scripting &amp; storyboarding</li><li>Ad copy variants for testing</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">06</div>
          <div class="svc-del-title">Influencer &amp; PR Campaigns</div>
          <p class="svc-del-desc">The right voice in the right community moves faster than any ad. We identify and manage influencer partnerships aligned to your brand values and target audience, handling everything from outreach to reporting.</p>
          <ul class="svc-del-list"><li>Influencer identification &amp; vetting</li><li>Brief creation &amp; outreach</li><li>Contract &amp; deliverable management</li><li>Content approval &amp; amplification</li><li>ROI measurement &amp; reporting</li></ul>
        </div>
      </div>
    </div>
  </section>

  <!-- PROCESS -->
  <section class="sec" style="background:var(--bg)">
    <div class="con">
      <div class="TAG rv">Our Approach</div>
      <h2 class="H2 rv d1">Strategy before<br><em class="lm">every spend.</em></h2>
      <div class="svc-process-timeline rv d2">
        <div class="svc-pt-step"><div class="svc-pt-num">01</div><h4 class="svc-pt-title">Audit &amp; Objectives</h4><p class="svc-pt-desc">We audit every existing channel — what's working, what's wasted, and where the opportunity is. Then we define what success looks like in numbers, not vanity metrics.</p></div>
        <div class="svc-pt-step"><div class="svc-pt-num">02</div><h4 class="svc-pt-title">Audience &amp; Channel Strategy</h4><p class="svc-pt-desc">We map your customer journey, identify where they live online, and decide which channels to own first — before spending a single pound.</p></div>
        <div class="svc-pt-step"><div class="svc-pt-num">03</div><h4 class="svc-pt-title">Creative &amp; Launch</h4><p class="svc-pt-desc">All creative produced in-house and approved before launch. Campaign architecture built for testing — never one ad, always a structured framework.</p></div>
        <div class="svc-pt-step"><div class="svc-pt-num">04</div><h4 class="svc-pt-title">Optimise &amp; Report</h4><p class="svc-pt-desc">Daily monitoring, weekly optimisation, monthly strategy review. We send plain-English reports that show exactly what's happening to your money.</p></div>
      </div>
      <!-- PLATFORMS -->
      <div style="margin-top:56px">
        <div class="TAG rv d3">Platforms We Work With</div>
        <div class="svc-tools rv d4">
          <span class="svc-tool">Meta Ads</span><span class="svc-tool">Google Ads</span><span class="svc-tool">TikTok Ads</span><span class="svc-tool">LinkedIn Ads</span><span class="svc-tool">Klaviyo</span><span class="svc-tool">HubSpot</span><span class="svc-tool">Mailchimp</span><span class="svc-tool">Google Analytics 4</span><span class="svc-tool">Meta Business Suite</span><span class="svc-tool">Hootsuite</span><span class="svc-tool">Canva Pro</span><span class="svc-tool">Google Merchant Center</span>
        </div>
      </div>
    </div>
  </section>

  <!-- PROJECT EXAMPLES -->
  <section class="sec" style="background:var(--bg2);padding-top:0;padding-bottom:0">
    <div class="con" style="padding-top:88px;padding-bottom:88px">
      <div class="TAG rv">Client Campaigns</div>
      <h2 class="H2 rv d1">Marketing we've delivered<br>for <em class="lm">real businesses.</em></h2>
      <div class="svc-proj-strip rv d2">
        <div class="svc-proj-ex" onclick="go('case-7gate')">
          <div class="svc-proj-thumb" style="background:linear-gradient(135deg,#0D0B08,#1A1400)">
            <div style="position:absolute;inset:0;background:radial-gradient(circle at 30% 50%,rgba(212,175,55,.1) 0%,transparent 60%)"></div>
            <div style="position:relative;z-index:1;text-align:center">
              <div style="font-family:'Unbounded',sans-serif;font-size:9px;font-weight:700;color:#D4AF37;letter-spacing:.08em;margin-bottom:4px">RAMADAN SPECIAL</div>
              <div style="font-family:'Unbounded',sans-serif;font-size:22px;font-weight:900;color:#D4AF37;letter-spacing:-.03em">10% OFF</div>
              <div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(212,175,55,.45);letter-spacing:.06em;margin-top:3px">ALL LUXURY CARS</div>
            </div>
          </div>
          <div class="svc-proj-client">7 Gate Car Rental</div>
          <div class="svc-proj-scope">Social Media + Meta &amp; Google Ads · UAE</div>
          <div class="svc-proj-link">View Case Study</div>
        </div>
        <div class="svc-proj-ex" onclick="go('case-nano')">
          <div class="svc-proj-thumb" style="background:#0A0A0A">
            <div style="position:relative;z-index:1;text-align:center">
              <div style="font-family:'Unbounded',sans-serif;font-size:10px;font-weight:900;color:#fff;letter-spacing:-.02em;margin-bottom:4px">NANO<span style="color:rgba(255,255,255,.3)">TECH</span></div>
              <div style="font-family:'Unbounded',sans-serif;font-size:8px;color:rgba(255,255,255,.4);letter-spacing:.06em;margin-bottom:8px">@nanotechlondon</div>
              <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:3px;width:80px;margin:0 auto">
                <div style="aspect-ratio:1;background:rgba(255,255,255,.08);border-radius:1px"></div>
                <div style="aspect-ratio:1;background:rgba(255,255,255,.12);border-radius:1px"></div>
                <div style="aspect-ratio:1;background:rgba(255,255,255,.06);border-radius:1px"></div>
              </div>
            </div>
          </div>
          <div class="svc-proj-client">Nano-Tech UK</div>
          <div class="svc-proj-scope">Social Media Content + Paid Ads · London</div>
          <div class="svc-proj-link">View Case Study</div>
        </div>
        <div class="svc-proj-ex" onclick="go('case-vann')">
          <div class="svc-proj-thumb" style="background:linear-gradient(135deg,#0A1A0C,#162810)">
            <div style="position:absolute;inset:0;background:radial-gradient(circle at 30% 50%,rgba(82,183,136,.1) 0%,transparent 60%)"></div>
            <div style="position:relative;z-index:1;text-align:center">
              <div style="font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;color:rgba(82,183,136,.65);letter-spacing:.1em;margin-bottom:6px">WHERE THE WILD LEADS</div>
              <div style="font-family:'Unbounded',sans-serif;font-size:16px;font-weight:900;color:#D8F3DC;letter-spacing:-.02em">VannTrails</div>
              <div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(82,183,136,.4);letter-spacing:.06em;margin-top:3px">Content Strategy · India</div>
            </div>
          </div>
          <div class="svc-proj-client">VannTrails</div>
          <div class="svc-proj-scope">Content Strategy + SEO · Dehradun, India</div>
          <div class="svc-proj-link">View Case Study</div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="sec" style="background:var(--bg)">
    <div class="con" style="max-width:860px">
      <div class="TAG rv">Common Questions</div>
      <h2 class="H2 rv d1">Marketing FAQs<br>answered <em class="lm">honestly.</em></h2>
      <div class="svc-faq-list rv d2">
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">What's the minimum budget for paid advertising?</div><div class="svc-faq-a">We recommend a minimum ad spend of £1,500/month for Meta or Google campaigns to generate meaningful data for optimisation. Our management fee is charged separately. Smaller budgets can work for very targeted local campaigns — we'll tell you honestly whether it makes sense for your goals.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">How long until we see results from paid ads?</div><div class="svc-faq-a">Most campaigns show meaningful data within 2–4 weeks. Paid search (Google) typically moves faster than paid social. We set realistic expectations upfront — the first 30 days is about learning and optimising, not just spending. We never promise results we can't control.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">Do you create the ad creative or just manage the campaigns?</div><div class="svc-faq-a">Both — and this is a major advantage of working with ASAG Creatives. Our in-house design team produces all creative assets: static ads, animated formats, video concepts, landing pages, and copy variants. You get strategy AND execution under one roof.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">Can you manage our social media if we don't run paid ads?</div><div class="svc-faq-a">Absolutely. Organic social media management is a standalone service. We handle content strategy, calendar, production, posting, and community management. Paid ads can be added later when you're ready to scale.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">How do you report on performance?</div><div class="svc-faq-a">Monthly written reports in plain English — no spreadsheet dumps. We cover key metrics relevant to your objectives (CPL, ROAS, reach, conversions), explain what happened and why, and outline what we're changing next month. You also get access to live dashboards if you want day-to-day visibility.</div></div>
      </div>
    </div>
  </section>

  <div class="cta-sec"><div class="cta-in rv"><div class="TAG" style="justify-content:center">Ready to Start?</div><h2 class="H2">Let's build your growth <em class="lm">engine.</em></h2><p class="LEAD" style="margin-top:18px">Book a free strategy call. We'll audit your current channels and tell you exactly where the opportunity is.</p><div class="cta-btns"><a href="#" class="btn btn-lm" onclick="go('contact')">Book Strategy Call</a><a href="#" class="btn btn-ot" onclick="go('work')">See Campaign Work</a></div></div></div>
</div>
<div class="pg" id="pg-svc-dev">
  <div class="bcr"><a href="#" onclick="go('home')">Home</a><span>/</span><a href="#" onclick="go('services')">Services</a><span>/</span>Web Development</div>

  <div class="svc-hero-lrg" style="background:var(--bg)">
    <div class="svc-abstract-hero" style="background:linear-gradient(150deg,#04040A 0%,#060B18 55%,#080E22 100%)">
      <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(31,79,255,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(31,79,255,.04) 1px,transparent 1px);background-size:64px 64px"></div>
      <!-- Abstract: browser + code composition -->
      <div style="position:absolute;right:60px;top:50%;transform:translateY(-50%);width:220px;opacity:.12">
        <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06);border-radius:4px;overflow:hidden">
          <div style="height:16px;background:rgba(255,255,255,.04);display:flex;align-items:center;gap:4px;padding:0 8px"><div style="width:6px;height:6px;border-radius:50%;background:#FF5F57"></div><div style="width:6px;height:6px;border-radius:50%;background:#FEBC2E"></div><div style="width:6px;height:6px;border-radius:50%;background:#28C840"></div></div>
          <div style="padding:10px;display:flex;flex-direction:column;gap:5px">
            <div style="height:4px;background:rgba(197,212,0,.4);border-radius:1px;width:55%"></div>
            <div style="height:4px;background:rgba(31,79,255,.3);border-radius:1px;width:78%;margin-left:14px"></div>
            <div style="height:4px;background:rgba(197,212,0,.25);border-radius:1px;width:62%;margin-left:28px"></div>
            <div style="height:4px;background:rgba(242,240,234,.1);border-radius:1px;width:85%;margin-left:28px"></div>
            <div style="height:4px;background:rgba(31,79,255,.2);border-radius:1px;width:48%;margin-left:14px"></div>
            <div style="height:4px;background:rgba(197,212,0,.3);border-radius:1px;width:35%"></div>
          </div>
        </div>
      </div>
    </div>
    <div class="svc-page-content">
      <div class="TAG rv">Web Development</div>
      <h1 class="H1 rv d1">Built fast.<br>Built <em class="lm">beautifully.</em><br>Built to scale.</h1>
      <p class="LEAD rv d2" style="max-width:560px;margin-top:22px">We design and develop websites and web applications that load in milliseconds, convert visitors into customers, and grow alongside your business — without the handoff headaches.</p>
      <div class="svc-stat-row rv d3">
        <div class="svc-stat-chip"><div class="svc-chip-v">5+</div><div class="svc-chip-l">Sites Launched</div></div>
        <div class="svc-stat-chip"><div class="svc-chip-v">&lt;2s</div><div class="svc-chip-l">Target Load Time</div></div>
        <div class="svc-stat-chip"><div class="svc-chip-v">100</div><div class="svc-chip-l">Lighthouse Score Target</div></div>
        <div class="svc-stat-chip"><div class="svc-chip-v">WCAG</div><div class="svc-chip-l">2.1 AA Accessible</div></div>
      </div>
    </div>
  </div>

  <!-- WHAT WE BUILD -->
  <section class="sec" style="background:var(--bg2)">
    <div class="con">
      <div class="TAG rv">What We Build</div>
      <h2 class="H2 rv d1">Every type of digital product<br>your business <em class="lm">could need.</em></h2>
      <div class="svc-del-grid rv d2">
        <div class="svc-del-card">
          <div class="svc-del-num">01</div>
          <div class="svc-del-title">WordPress Websites</div>
          <p class="svc-del-desc">Custom WordPress builds — not template-drag-and-drop. We write clean, custom theme code or build precisely in Elementor with full performance engineering. The result is a site your team can manage without touching code.</p>
          <ul class="svc-del-list"><li>Custom PHP theme development</li><li>Elementor Pro builds</li><li>Advanced Custom Fields (ACF) data architecture</li><li>WooCommerce integration</li><li>Multi-language (WPML/Polylang)</li><li>SEO-optimised structure &amp; markup</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">02</div>
          <div class="svc-del-title">E-Commerce Stores</div>
          <p class="svc-del-desc">WooCommerce and Lightspeed/Ecwid stores built for conversion — product catalogue architecture, brand-filtered browsing, checkout optimisation, and custom payment integrations. Including theme builds on existing platforms.</p>
          <ul class="svc-del-list"><li>WooCommerce custom builds</li><li>Lightspeed / Ecwid theme development</li><li>Product catalogue architecture</li><li>Payment gateway integration</li><li>Abandoned cart &amp; recovery flows</li><li>Inventory &amp; order management setup</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">03</div>
          <div class="svc-del-title">UI/UX Design</div>
          <p class="svc-del-desc">Every project starts with high-fidelity Figma designs — reviewed and signed off before a line of code is written. You see every page, every state, every interaction before we build. No surprises.</p>
          <ul class="svc-del-list"><li>User journey mapping</li><li>Wireframing &amp; information architecture</li><li>High-fidelity Figma prototypes</li><li>Responsive design (mobile-first)</li><li>Interaction &amp; animation design</li><li>Design system handover</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">04</div>
          <div class="svc-del-title">Custom Web Applications</div>
          <p class="svc-del-desc">Beyond websites — we build web applications using React and Next.js for client-facing tools, dashboards, booking systems, and platforms that require dynamic data and complex logic.</p>
          <ul class="svc-del-list"><li>React / Next.js application development</li><li>REST API &amp; third-party integrations</li><li>Custom booking &amp; reservation systems</li><li>Headless CMS (Contentful, Sanity)</li><li>Authentication &amp; user management</li><li>Performance engineering</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">05</div>
          <div class="svc-del-title">Performance Optimisation</div>
          <p class="svc-del-desc">Slow websites cost you money. We audit and optimise existing sites for Core Web Vitals, Google PageSpeed, and real-world performance — including image optimisation, caching, CDN setup, and code minification.</p>
          <ul class="svc-del-list"><li>Core Web Vitals audit &amp; fix</li><li>Google PageSpeed optimisation</li><li>Image compression &amp; lazy loading</li><li>CDN configuration</li><li>Database &amp; query optimisation</li><li>Caching strategy implementation</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">06</div>
          <div class="svc-del-title">Hosting, Maintenance &amp; Support</div>
          <p class="svc-del-desc">We host, maintain, and support every site we build on ASAG's managed infrastructure — SSL certificates, daily backups, security monitoring, plugin updates, and a monthly development hour for changes and improvements.</p>
          <ul class="svc-del-list"><li>Managed WordPress/server hosting</li><li>SSL + CDN configuration</li><li>Daily automated backups</li><li>Security monitoring &amp; malware scanning</li><li>Monthly plugin &amp; theme updates</li><li>Priority support &amp; monthly dev hour</li></ul>
        </div>
      </div>
    </div>
  </section>

  <!-- PROCESS -->
  <section class="sec" style="background:var(--bg)">
    <div class="con">
      <div class="TAG rv">Build Process</div>
      <h2 class="H2 rv d1">No surprises.<br>No <em class="lm">missed deadlines.</em></h2>
      <div class="svc-process-timeline rv d2">
        <div class="svc-pt-step"><div class="svc-pt-num">01</div><h4 class="svc-pt-title">Discovery &amp; Scope</h4><p class="svc-pt-desc">Requirements, user flows, technical constraints — all documented in a written specification before any design or code begins. Fixed scope, fixed price.</p></div>
        <div class="svc-pt-step"><div class="svc-pt-num">02</div><h4 class="svc-pt-title">Design in Figma</h4><p class="svc-pt-desc">Every page designed and signed off in Figma before we write a line of code. You'll see desktop and mobile views for every template — nothing is left to imagination.</p></div>
        <div class="svc-pt-step"><div class="svc-pt-num">03</div><h4 class="svc-pt-title">Build &amp; QA</h4><p class="svc-pt-desc">Developed in sprints with weekly demos. Cross-browser and cross-device QA. Performance testing against Core Web Vitals targets before anything goes live.</p></div>
        <div class="svc-pt-step"><div class="svc-pt-num">04</div><h4 class="svc-pt-title">Launch &amp; Handover</h4><p class="svc-pt-desc">Managed go-live with a post-launch monitoring window. Full training for your team. Documentation. And we're still here after launch — not on to the next project and unavailable.</p></div>
      </div>
      <!-- TECH STACK -->
      <div style="margin-top:56px">
        <div class="TAG rv d3">Our Tech Stack</div>
        <div class="svc-tools rv d4">
          <span class="svc-tool">WordPress</span><span class="svc-tool">WooCommerce</span><span class="svc-tool">Elementor Pro</span><span class="svc-tool">React</span><span class="svc-tool">Next.js</span><span class="svc-tool">Lightspeed / Ecwid</span><span class="svc-tool">Figma</span><span class="svc-tool">Advanced Custom Fields</span><span class="svc-tool">Contentful</span><span class="svc-tool">WP Travel Engine</span><span class="svc-tool">Cloudflare CDN</span><span class="svc-tool">WPML</span><span class="svc-tool">GA4 + GTM</span><span class="svc-tool">Yoast SEO</span>
        </div>
      </div>
    </div>
  </section>

  <!-- PROJECT EXAMPLES -->
  <section class="sec" style="background:var(--bg2);padding-top:0;padding-bottom:0">
    <div class="con" style="padding-top:88px;padding-bottom:88px">
      <div class="TAG rv">Live Projects</div>
      <h2 class="H2 rv d1">Websites we've built<br>and <em class="lm">launched.</em></h2>
      <div class="svc-proj-strip rv d2">
        <div class="svc-proj-ex" onclick="go('case-nano')">
          <div class="svc-proj-thumb" style="background:#F8F8FA;border:1px solid rgba(10,10,10,.08)">
            <div style="background:#0A0A0A;height:16px;display:flex;align-items:center;gap:4px;padding:0 8px;margin-bottom:8px;width:100%"><div style="width:5px;height:5px;border-radius:50%;background:#FF5F57;opacity:.7"></div><div style="width:5px;height:5px;border-radius:50%;background:#FEBC2E;opacity:.7"></div><div style="width:5px;height:5px;border-radius:50%;background:#28C840;opacity:.7"></div><div style="flex:1;height:7px;background:rgba(255,255,255,.08);border-radius:3px;margin:0 6px"></div></div>
            <div style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:14px;color:#0A0A0A;letter-spacing:-.02em">NANO<span style="color:rgba(10,10,10,.35)">TECH</span></div>
            <div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(10,10,10,.4);letter-spacing:.06em;margin-top:3px">Lightspeed / Ecwid Store</div>
          </div>
          <div class="svc-proj-client">Nano-Tech UK</div>
          <div class="svc-proj-scope">Lightspeed E-Commerce Theme · London</div>
          <div class="svc-proj-link">View Case Study</div>
        </div>
        <div class="svc-proj-ex" onclick="go('case-vann')">
          <div class="svc-proj-thumb" style="background:linear-gradient(135deg,#0A1A0C,#162810)">
            <div style="background:rgba(0,0,0,.4);height:14px;display:flex;align-items:center;gap:4px;padding:0 7px;margin-bottom:7px;width:100%"><div style="width:4px;height:4px;border-radius:50%;background:#FF5F57;opacity:.6"></div><div style="width:4px;height:4px;border-radius:50%;background:#FEBC2E;opacity:.6"></div><div style="width:4px;height:4px;border-radius:50%;background:#28C840;opacity:.6"></div><div style="flex:1;height:6px;background:rgba(255,255,255,.04);border-radius:3px;margin:0 5px"></div></div>
            <div style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:14px;color:#52B788;letter-spacing:-.02em">VANN<span style="color:rgba(216,243,220,.4)">TRAILS</span></div>
            <div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(82,183,136,.4);letter-spacing:.06em;margin-top:3px">WordPress + WP Travel Engine</div>
          </div>
          <div class="svc-proj-client">VannTrails</div>
          <div class="svc-proj-scope">WordPress + WP Travel Engine · India</div>
          <div class="svc-proj-link">View Case Study</div>
        </div>
        <div class="svc-proj-ex" onclick="go('case-peak')">
          <div class="svc-proj-thumb" style="background:linear-gradient(135deg,#030A18,#060F20)">
            <div style="background:rgba(0,0,0,.45);height:14px;display:flex;align-items:center;gap:4px;padding:0 7px;margin-bottom:7px;width:100%"><div style="width:4px;height:4px;border-radius:50%;background:#FF5F57;opacity:.6"></div><div style="width:4px;height:4px;border-radius:50%;background:#FEBC2E;opacity:.6"></div><div style="width:4px;height:4px;border-radius:50%;background:#28C840;opacity:.6"></div><div style="flex:1;height:6px;background:rgba(0,155,58,.06);border-radius:3px;margin:0 5px"></div></div>
            <div style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:14px;color:#009B3A;letter-spacing:-.02em">PEAK <span style="color:rgba(238,242,245,.35)">IQ</span></div>
            <div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(0,155,58,.4);letter-spacing:.06em;margin-top:3px">WordPress + Custom Code</div>
          </div>
          <div class="svc-proj-client">Peak Innovations</div>
          <div class="svc-proj-scope">WordPress + Custom Code · Iraq</div>
          <div class="svc-proj-link">View Case Study</div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="sec" style="background:var(--bg)">
    <div class="con" style="max-width:860px">
      <div class="TAG rv">Common Questions</div>
      <h2 class="H2 rv d1">Web development FAQs<br>answered <em class="lm">plainly.</em></h2>
      <div class="svc-faq-list rv d2">
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">Do you work with existing platforms or only build from scratch?</div><div class="svc-faq-a">Both. We build custom from scratch, but we also work within existing platforms — including Elementor, Lightspeed, WooCommerce, and most major CMS systems. If you already have a platform, we'll tell you honestly whether it's worth keeping or replacing.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">How long does a typical website project take?</div><div class="svc-faq-a">A typical WordPress brochure site takes 6–10 weeks from scope to launch. E-commerce builds run 8–14 weeks. More complex web applications are scoped individually. The biggest variable is client feedback speed — we build schedules around your review process.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">Will I be able to update the site myself after launch?</div><div class="svc-faq-a">Yes — all WordPress builds are set up with the content management in mind. We configure the CMS so non-technical users can update pages, add blog posts, manage products, and edit content without touching code. We also provide a training session and documentation.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">Do you provide ongoing hosting and maintenance?</div><div class="svc-faq-a">Yes. We manage hosting for all sites we build — SSL, CDN, daily backups, security monitoring, plugin updates, and a monthly development hour for edits and improvements. You get a website that actually stays maintained, not one that's quietly breaking in the background.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">What's the cost of a typical website build?</div><div class="svc-faq-a">WordPress brochure sites typically range from £3,000–£8,000. E-commerce builds run £6,000–£18,000 depending on catalogue size and custom functionality. Web applications are scoped individually. We provide a detailed fixed quote after a discovery call — not a ballpark figure that grows with the project.</div></div>
      </div>
    </div>
  </section>

  <div class="cta-sec"><div class="cta-in rv"><div class="TAG" style="justify-content:center">Ready to Build?</div><h2 class="H2">Let's build your<br>digital <em class="lm">product.</em></h2><p class="LEAD" style="margin-top:18px">Tell us what you need to build. We'll scope it, price it, and start it — properly.</p><div class="cta-btns"><a href="#" class="btn btn-lm" onclick="go('contact')">Start Your Build</a><a href="#" class="btn btn-ot" onclick="go('work')">See Live Sites</a></div></div></div>
</div>
<div class="pg" id="pg-svc-growth">
  <div class="bcr"><a href="#" onclick="go('home')">Home</a><span>/</span><a href="#" onclick="go('services')">Services</a><span>/</span>Growth &amp; Analytics</div>

  <div class="svc-hero-lrg" style="background:var(--bg)">
    <div class="svc-abstract-hero" style="background:linear-gradient(150deg,#04040A 0%,#060812 55%,#08091A 100%)">
      <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(197,212,0,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(197,212,0,.04) 1px,transparent 1px);background-size:64px 64px"></div>
      <!-- Abstract bar chart composition -->
      <div style="position:absolute;right:60px;bottom:60px;display:flex;align-items:flex-end;gap:8px;height:140px;opacity:.15">
        <div style="width:18px;background:rgba(31,79,255,.4);height:30%;border-radius:2px 2px 0 0"></div>
        <div style="width:18px;background:rgba(31,79,255,.5);height:42%;border-radius:2px 2px 0 0"></div>
        <div style="width:18px;background:rgba(197,212,0,.3);height:55%;border-radius:2px 2px 0 0"></div>
        <div style="width:18px;background:rgba(197,212,0,.5);height:68%;border-radius:2px 2px 0 0"></div>
        <div style="width:18px;background:rgba(197,212,0,.6);height:78%;border-radius:2px 2px 0 0"></div>
        <div style="width:18px;background:var(--lm);height:95%;border-radius:2px 2px 0 0"></div>
      </div>
    </div>
    <div class="svc-page-content">
      <div class="TAG rv">Growth &amp; Analytics</div>
      <h1 class="H1 rv d1">Grow smarter.<br>Not just <em class="lm">faster.</em></h1>
      <p class="LEAD rv d2" style="max-width:560px;margin-top:22px">Vanity metrics are over. We set up the measurement infrastructure, run the experiments, and deliver the insight that makes your next move obvious — not more reports you won't read.</p>
      <div class="svc-stat-row rv d3">
        <div class="svc-stat-chip"><div class="svc-chip-v">10+</div><div class="svc-chip-l">Sites Optimised</div></div>
        <div class="svc-stat-chip"><div class="svc-chip-v">3×</div><div class="svc-chip-l">Avg. CVR Uplift</div></div>
        <div class="svc-stat-chip"><div class="svc-chip-v">GA4</div><div class="svc-chip-l">Certified Setup</div></div>
        <div class="svc-stat-chip"><div class="svc-chip-v">30D</div><div class="svc-chip-l">First Report Cycle</div></div>
      </div>
    </div>
  </div>

  <!-- SERVICES -->
  <section class="sec" style="background:var(--bg2)">
    <div class="con">
      <div class="TAG rv">What We Deliver</div>
      <h2 class="H2 rv d1">Every lever that<br>drives <em class="lm">compounding growth.</em></h2>
      <div class="svc-del-grid rv d2">
        <div class="svc-del-card">
          <div class="svc-del-num">01</div>
          <div class="svc-del-title">Technical SEO &amp; On-Page Optimisation</div>
          <p class="svc-del-desc">The foundation that everything else builds on. We fix the technical issues that prevent Google from properly indexing and ranking your site, then optimise every page for the keywords that drive qualified traffic.</p>
          <ul class="svc-del-list"><li>Full technical SEO audit</li><li>Core Web Vitals &amp; page speed fixes</li><li>Schema markup implementation</li><li>XML sitemap &amp; robots.txt optimisation</li><li>Internal linking architecture</li><li>Bilingual SEO (EN + AR where applicable)</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">02</div>
          <div class="svc-del-title">Keyword Research &amp; Content Strategy</div>
          <p class="svc-del-desc">Ranking for the wrong keywords is as useless as ranking for nothing. We research the exact terms your ideal customers are searching, map them to your site structure, and build a content plan that captures them at every stage of the funnel.</p>
          <ul class="svc-del-list"><li>Keyword research (primary + long-tail)</li><li>Competitor keyword gap analysis</li><li>Search intent mapping</li><li>Content topic cluster strategy</li><li>On-page copy optimisation</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">03</div>
          <div class="svc-del-title">Analytics Setup &amp; Configuration</div>
          <p class="svc-del-desc">Most businesses are flying blind because their analytics aren't set up correctly. We install and configure GA4, Google Tag Manager, and supporting tools so you can trust every number you see in your dashboard.</p>
          <ul class="svc-del-list"><li>Google Analytics 4 setup &amp; migration</li><li>Google Tag Manager configuration</li><li>Conversion tracking (forms, calls, sales)</li><li>Google Search Console setup</li><li>Hotjar / Microsoft Clarity heatmaps</li><li>Custom dashboard build (Looker Studio)</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">04</div>
          <div class="svc-del-title">Conversion Rate Optimisation (CRO)</div>
          <p class="svc-del-desc">More traffic isn't always the answer. Often the fastest win is converting more of the visitors you already have. We run structured CRO programmes — hypothesis-led, data-validated, and tracked against real revenue.</p>
          <ul class="svc-del-list"><li>Heatmap &amp; session recording analysis</li><li>User journey funnel analysis</li><li>CRO hypothesis framework</li><li>A/B &amp; multivariate testing</li><li>Landing page redesign &amp; testing</li><li>Form optimisation</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">05</div>
          <div class="svc-del-title">Monthly Reporting &amp; Insight</div>
          <p class="svc-del-desc">Reports that tell a story, not just show numbers. Every month we send a plain-English performance summary — what changed, why it changed, what we're doing about it, and what we're testing next.</p>
          <ul class="svc-del-list"><li>Monthly performance report (plain English)</li><li>Key metric tracking vs. targets</li><li>Traffic, ranking &amp; conversion trends</li><li>Next-month action plan</li><li>Live dashboard access (Looker Studio)</li></ul>
        </div>
        <div class="svc-del-card">
          <div class="svc-del-num">06</div>
          <div class="svc-del-title">Growth Strategy &amp; Roadmap</div>
          <p class="svc-del-desc">Quarterly strategy sessions that step back from the day-to-day and look at the bigger picture. Where are the untapped channels? Where is growth stalling? What's the next big lever? We answer these with data, not instinct.</p>
          <ul class="svc-del-list"><li>Quarterly growth review &amp; roadmap</li><li>New channel opportunity analysis</li><li>Benchmark tracking vs. competitors</li><li>12-month growth forecasting</li><li>Budget allocation recommendations</li></ul>
        </div>
      </div>
    </div>
  </section>

  <!-- PROCESS -->
  <section class="sec" style="background:var(--bg)">
    <div class="con">
      <div class="TAG rv">How We Work</div>
      <h2 class="H2 rv d1">Measure first.<br><em class="lm">Spend second.</em></h2>
      <div class="svc-process-timeline rv d2">
        <div class="svc-pt-step"><div class="svc-pt-num">01</div><h4 class="svc-pt-title">Measure Everything</h4><p class="svc-pt-desc">We audit your analytics setup and plug every gap. If you can't measure it, you can't improve it — and most businesses can't measure half of what matters.</p></div>
        <div class="svc-pt-step"><div class="svc-pt-num">02</div><h4 class="svc-pt-title">Find the Levers</h4><p class="svc-pt-desc">Data review, user research, funnel analysis — we systematically identify where visitors are dropping off and why, then prioritise the interventions with the highest potential impact.</p></div>
        <div class="svc-pt-step"><div class="svc-pt-num">03</div><h4 class="svc-pt-title">Run Experiments</h4><p class="svc-pt-desc">Structured A/B tests with clear hypotheses, control groups, and statistical significance thresholds. We validate before we scale — never gut-feel optimisation.</p></div>
        <div class="svc-pt-step"><div class="svc-pt-num">04</div><h4 class="svc-pt-title">Report &amp; Iterate</h4><p class="svc-pt-desc">Monthly reports in plain English. Quarterly strategy sessions to recalibrate the roadmap. Growth isn't a project — it's a programme.</p></div>
      </div>
      <!-- TOOLS -->
      <div style="margin-top:56px">
        <div class="TAG rv d3">Tools We Use</div>
        <div class="svc-tools rv d4">
          <span class="svc-tool">Google Analytics 4</span><span class="svc-tool">Google Search Console</span><span class="svc-tool">Google Tag Manager</span><span class="svc-tool">Looker Studio</span><span class="svc-tool">Hotjar</span><span class="svc-tool">Microsoft Clarity</span><span class="svc-tool">Ahrefs</span><span class="svc-tool">SEMrush</span><span class="svc-tool">Screaming Frog</span><span class="svc-tool">Optimizely</span><span class="svc-tool">Google Optimize</span><span class="svc-tool">PageSpeed Insights</span>
        </div>
      </div>
    </div>
  </section>

  <!-- PROJECT EXAMPLES -->
  <section class="sec" style="background:var(--bg2);padding-top:0;padding-bottom:0">
    <div class="con" style="padding-top:88px;padding-bottom:88px">
      <div class="TAG rv">Growth Work</div>
      <h2 class="H2 rv d1">SEO &amp; growth delivered<br>for <em class="lm">real clients.</em></h2>
      <div class="svc-proj-strip rv d2">
        <div class="svc-proj-ex" onclick="go('case-peak')">
          <div class="svc-proj-thumb" style="background:linear-gradient(135deg,#030A18,#060F20);display:flex;flex-direction:column;justify-content:center;padding:16px">
            <div style="font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;color:rgba(0,155,58,.6);letter-spacing:.08em;margin-bottom:10px">SEO RANKINGS · IRAQ</div>
            <div style="display:flex;flex-direction:column;gap:5px">
              <div style="display:flex;align-items:center;gap:8px"><div style="height:3px;background:rgba(0,155,58,.7);border-radius:1px;flex:1"></div><div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(0,155,58,.6)">#1</div></div>
              <div style="display:flex;align-items:center;gap:8px"><div style="height:3px;background:rgba(0,155,58,.5);border-radius:1px;width:80%"></div><div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(0,155,58,.5)">#3</div></div>
              <div style="display:flex;align-items:center;gap:8px"><div style="height:3px;background:rgba(0,155,58,.35);border-radius:1px;width:65%"></div><div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(0,155,58,.4)">#5</div></div>
            </div>
          </div>
          <div class="svc-proj-client">Peak Innovations</div>
          <div class="svc-proj-scope">Bilingual SEO (EN+AR) · Iraq</div>
          <div class="svc-proj-link">View Case Study</div>
        </div>
        <div class="svc-proj-ex" onclick="go('case-nano')">
          <div class="svc-proj-thumb" style="background:#F8F8FA;display:flex;flex-direction:column;justify-content:center;padding:16px">
            <div style="font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;color:rgba(13,20,64,.55);letter-spacing:.08em;margin-bottom:10px">LOCAL SEO · LONDON</div>
            <div style="display:flex;flex-direction:column;gap:5px">
              <div style="display:flex;align-items:center;gap:8px"><div style="height:3px;background:rgba(13,20,64,.5);border-radius:1px;flex:1"></div><div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(13,20,64,.5)">W8</div></div>
              <div style="display:flex;align-items:center;gap:8px"><div style="height:3px;background:rgba(13,20,64,.35);border-radius:1px;width:75%"></div><div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(13,20,64,.4)">W2</div></div>
              <div style="display:flex;align-items:center;gap:8px"><div style="height:3px;background:rgba(13,20,64,.25);border-radius:1px;width:55%"></div><div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(13,20,64,.3)">UK</div></div>
            </div>
          </div>
          <div class="svc-proj-client">Nano-Tech UK</div>
          <div class="svc-proj-scope">Local SEO — Kensington + Paddington</div>
          <div class="svc-proj-link">View Case Study</div>
        </div>
        <div class="svc-proj-ex" onclick="go('case-7gate')">
          <div class="svc-proj-thumb" style="background:linear-gradient(135deg,#0D0B08,#1A1400);display:flex;flex-direction:column;justify-content:center;padding:16px">
            <div style="font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;color:rgba(212,175,55,.6);letter-spacing:.08em;margin-bottom:10px">GOOGLE ADS · UAE</div>
            <div style="display:flex;flex-direction:column;gap:5px">
              <div style="display:flex;align-items:center;gap:8px"><div style="height:3px;background:rgba(212,175,55,.6);border-radius:1px;flex:1"></div><div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(212,175,55,.6)">Ad 1</div></div>
              <div style="display:flex;align-items:center;gap:8px"><div style="height:3px;background:rgba(212,175,55,.4);border-radius:1px;width:80%"></div><div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(212,175,55,.4)">Ad 2</div></div>
              <div style="display:flex;align-items:center;gap:8px"><div style="height:3px;background:rgba(212,175,55,.25);border-radius:1px;width:60%"></div><div style="font-family:'Unbounded',sans-serif;font-size:7px;color:rgba(212,175,55,.3)">Ad 3</div></div>
            </div>
          </div>
          <div class="svc-proj-client">7 Gate Car Rental</div>
          <div class="svc-proj-scope">Google Ads + SEO · Dubai, UAE</div>
          <div class="svc-proj-link">View Case Study</div>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="sec" style="background:var(--bg)">
    <div class="con" style="max-width:860px">
      <div class="TAG rv">Common Questions</div>
      <h2 class="H2 rv d1">Growth &amp; SEO FAQs<br>answered <em class="lm">plainly.</em></h2>
      <div class="svc-faq-list rv d2">
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">How long does SEO take to show results?</div><div class="svc-faq-a">Honest answer: 3–6 months for meaningful organic ranking improvements, 6–12 months for significant traffic growth. SEO is a compounding investment — the returns grow over time, unlike paid ads that stop when the budget does. We set realistic timelines upfront and show you early indicators so you're not waiting in the dark.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">My analytics are already set up — do I need a new setup?</div><div class="svc-faq-a">In our experience, most 'set up' analytics accounts are tracking between 40–70% of what's actually happening on the site. We audit first — and the audit always finds gaps. We'll tell you exactly what's missing and what it's costing you in blind spots before you commit to anything.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">What's the difference between CRO and just redesigning the website?</div><div class="svc-faq-a">A redesign is a guess. CRO is a structured process of measuring, hypothesising, testing, and validating. We don't change things because they look better — we change them because the data suggests they'll perform better, and we prove it with an A/B test before rolling anything out site-wide.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">Do you offer one-off audits or only ongoing retainers?</div><div class="svc-faq-a">Both. We offer standalone technical SEO audits, GA4 setup audits, and CRO audits as fixed-price one-off projects. Many clients start with an audit, then move to an ongoing retainer once they see what we find. There's no obligation to continue.</div></div>
        <div class="svc-faq-item" onclick="this.classList.toggle('open')"><div class="svc-faq-q">Can you work with an existing agency or in-house team?</div><div class="svc-faq-a">Yes — we collaborate well with in-house teams and other agencies. We can handle the analytics and SEO foundation while your team runs content, or vice versa. We'll define the split clearly so nothing falls in the gap between us.</div></div>
      </div>
    </div>
  </section>

  <div class="cta-sec"><div class="cta-in rv"><div class="TAG" style="justify-content:center">Ready to Grow?</div><h2 class="H2">Let's unlock your<br><em class="lm">growth ceiling.</em></h2><p class="LEAD" style="margin-top:18px">Book a free audit call. We'll look at your analytics and SEO setup and tell you exactly what we find — before any commitment.</p><div class="cta-btns"><a href="#" class="btn btn-lm" onclick="go('contact')">Book a Free Audit</a><a href="#" class="btn btn-ot" onclick="go('work')">See Growth Work</a></div></div></div>
</div>
<div class="pg" id="pg-work">
  <div class="wk-hero">
    <div class="TAG rv">Our Work</div>
    <h1 class="H1 rv d1">Real clients.<br>Real <em class="lm">results.</em></h1>
    <p class="LEAD rv d2" style="max-width:500px;margin-top:18px">Five active client projects spanning branding, web development, SEO, e-commerce, and full-service digital marketing — across Iraq, UK, UAE, India and globally.</p>
    <div class="wf-w rv d3">
      <button class="wf-b on" onclick="filterPF(this,'all')">All Projects</button>
      <button class="wf-b" onclick="filterPF(this,'development')">Web Dev</button>
      <button class="wf-b" onclick="filterPF(this,'seo')">SEO</button>
      <button class="wf-b" onclick="filterPF(this,'branding')">Branding</button>
      <button class="wf-b" onclick="filterPF(this,'marketing')">Marketing</button>
      <button class="wf-b" onclick="filterPF(this,'ecommerce')">E-Commerce</button>
    </div>
  </div>

  <div class="pf-g" id="pf-grid">

    <!-- 01 PEAK INNOVATIONS -->
    <div class="pf-i wide rv" data-cat="development seo" onclick="go('case-peak')" style="cursor:none">
      <div class="pf-th">
        <!-- browser chrome -->
        <div class="pf-browser" style="background:rgba(8,12,30,.8)">
          <div class="pf-dots"><div class="pf-dot" style="background:#FF5F57"></div><div class="pf-dot" style="background:#FEBC2E"></div><div class="pf-dot" style="background:#28C840"></div></div>
          <div class="pf-url-bar"><span class="pf-url-txt">peakinnovations.iq</span></div>
        </div>
        <!-- screen -->
        <div class="pf-screen" style="background:linear-gradient(140deg,#050D22 0%,#081840 50%,#0A2260 100%)">
          <div class="pf-sc-nav" style="background:rgba(0,0,0,.3);border-bottom:1px solid rgba(255,255,255,.06)">
            <div class="pf-sc-logo" style="color:#fff">PEAK <span style="color:#009B3A">INNOVATIONS</span></div>
            <div class="pf-sc-links"><div class="pf-sc-link" style="width:36px;background:rgba(255,255,255,.2)"></div><div class="pf-sc-link" style="width:44px;background:rgba(255,255,255,.2)"></div><div class="pf-sc-link" style="width:32px;background:rgba(255,255,255,.2)"></div><div class="pf-sc-link" style="width:50px;background:rgba(255,255,255,.2)"></div></div>
            <div class="pf-sc-btn" style="background:#009B3A;border-radius:2px"></div>
          </div>
          <div class="pf-sc-hero" style="padding:20px 28px">
            <div class="pf-sc-tag" style="color:rgba(0,155,58,.8)">IRAQ MARKET SPECIALISTS</div>
            <div class="pf-sc-h" style="color:#fff">Empowering Business.<br>Delivering Solutions.</div>
            <div class="pf-sc-sub" style="color:rgba(255,255,255,.5)">At Peak Innovations, we help companies enter and thrive in the Iraqi market — backed by years of experience and a powerful family business network.</div>
            <div class="pf-sc-actions">
              <div class="pf-sc-ab" style="background:#009B3A;color:#fff">Book Consultation</div>
              <div class="pf-sc-ab" style="background:rgba(255,255,255,.08);color:rgba(255,255,255,.6)">Our Services</div>
            </div>
          </div>
          <div class="pf-sc-cards">
            <div class="pf-sc-card" style="background:rgba(0,155,58,.18)"></div>
            <div class="pf-sc-card" style="background:rgba(206,17,38,.14)"></div>
            <div class="pf-sc-card" style="background:rgba(255,255,255,.07)"></div>
            <div class="pf-sc-card" style="background:rgba(0,155,58,.14)"></div>
            <div class="pf-sc-card" style="background:rgba(255,255,255,.07)"></div>
            <div class="pf-sc-card" style="background:rgba(206,17,38,.1)"></div>
          </div>
          <!-- deco orbs -->
          <div class="pf-deco" style="width:260px;height:260px;background:radial-gradient(circle,rgba(0,155,58,.12) 0%,transparent 70%);top:-80px;right:-60px"></div>
          <div class="pf-deco" style="width:160px;height:160px;background:radial-gradient(circle,rgba(206,17,38,.08) 0%,transparent 70%);bottom:-40px;left:30px"></div>
        </div>
        <div class="pf-ov">
          <div class="pf-ov-cat">Iraq · B2B Consultancy</div>
          <div class="pf-ov-nm">Peak Innovations</div>
          <div class="pf-ov-tags">
            <span class="pf-ov-t2">Website Design</span><span class="pf-ov-t2">SEO Optimisation</span><span class="pf-ov-t2">Design System</span><span class="pf-ov-t2">Custom Code</span>
          </div>
          <a href="#" onclick="go('case-peak')" class="pf-ov-lk">View Case Study</a>
        </div>
      </div>
      <div class="pf-m">
        <div class="pf-m-left"><div class="pf-cat">Web Design + SEO + Custom Code</div><div class="pf-t">Peak Innovations</div><div class="pf-y">Iraq — B2B Market Entry Consultancy</div></div>
        <div class="pf-arr">→</div>
      </div>
    </div>

    <!-- 02 NANO-TECH -->
    <div class="pf-i rv d1" data-cat="ecommerce marketing seo" onclick="go('case-nano')" style="cursor:none">
      <div class="pf-th">
        <div class="pf-browser" style="background:rgba(6,8,14,.9)">
          <div class="pf-dots"><div class="pf-dot" style="background:#FF5F57"></div><div class="pf-dot" style="background:#FEBC2E"></div><div class="pf-dot" style="background:#28C840"></div></div>
          <div class="pf-url-bar"><span class="pf-url-txt">nano-tech.uk</span></div>
        </div>
        <div class="pf-screen" style="background:linear-gradient(140deg,#070B18 0%,#0C1228 55%,#111830 100%)">
          <div class="pf-sc-nav" style="background:rgba(0,0,0,.4);border-bottom:1px solid rgba(255,255,255,.06)">
            <div class="pf-sc-logo" style="color:#fff;font-size:11px">NANO <span style="color:rgba(31,79,255,.9)">TECH</span></div>
            <div class="pf-sc-links"><div class="pf-sc-link" style="width:30px;background:rgba(255,255,255,.2)"></div><div class="pf-sc-link" style="width:40px;background:rgba(255,255,255,.2)"></div><div class="pf-sc-link" style="width:36px;background:rgba(255,255,255,.2)"></div></div>
            <div class="pf-sc-btn" style="background:var(--bl);border-radius:2px"></div>
          </div>
          <div class="pf-sc-hero">
            <div class="pf-sc-tag" style="color:rgba(77,115,255,.9)">LONDON'S PREMIUM TECH STORE</div>
            <div class="pf-sc-h" style="color:#fff">Quality Phones.<br>Top Brands.</div>
            <div class="pf-sc-sub" style="color:rgba(255,255,255,.45)">Kensington & Paddington · Same-Day Delivery · Expert Repairs</div>
            <div class="pf-sc-actions">
              <div class="pf-sc-ab" style="background:var(--bl);color:#fff">Shop Now</div>
              <div class="pf-sc-ab" style="background:rgba(255,255,255,.07);color:rgba(255,255,255,.5)">Book Repair</div>
            </div>
          </div>
          <div class="pf-sc-cards">
            <div class="pf-sc-card" style="background:rgba(31,79,255,.22)"></div>
            <div class="pf-sc-card" style="background:rgba(255,255,255,.08)"></div>
            <div class="pf-sc-card" style="background:rgba(31,79,255,.14)"></div>
          </div>
          <div class="pf-deco" style="width:220px;height:220px;background:radial-gradient(circle,rgba(31,79,255,.14) 0%,transparent 70%);top:-60px;right:-50px"></div>
        </div>
        <div class="pf-ov">
          <div class="pf-ov-cat">London · Tech Retail E-Commerce</div>
          <div class="pf-ov-nm">Nano-Tech UK</div>
          <div class="pf-ov-tags">
            <span class="pf-ov-t2">Design System</span><span class="pf-ov-t2">SEO</span><span class="pf-ov-t2">Social Media</span><span class="pf-ov-t2">Marketing & Ads</span><span class="pf-ov-t2">Lightspeed/Ecwid Theme</span>
          </div>
          <a href="#" onclick="go('case-nano')" class="pf-ov-lk">View Case Study</a>
        </div>
      </div>
      <div class="pf-m">
        <div class="pf-m-left"><div class="pf-cat">E-Commerce + Social Media + SEO</div><div class="pf-t">Nano-Tech UK</div><div class="pf-y">London — Premium Tech Retail</div></div>
        <div class="pf-arr">→</div>
      </div>
    </div>

    <!-- 03 7 GATE CAR RENTAL -->
    <div class="pf-i rv d2" data-cat="branding marketing development seo" onclick="go('case-7gate')" style="cursor:none">
      <div class="pf-th">
        <div class="pf-browser" style="background:rgba(10,7,0,.9)">
          <div class="pf-dots"><div class="pf-dot" style="background:#FF5F57"></div><div class="pf-dot" style="background:#FEBC2E"></div><div class="pf-dot" style="background:#28C840"></div></div>
          <div class="pf-url-bar"><span class="pf-url-txt">7gatecarrental.com</span></div>
        </div>
        <div class="pf-screen" style="background:linear-gradient(140deg,#0D0900 0%,#1A1200 55%,#231800 100%)">
          <div class="pf-sc-nav" style="background:rgba(0,0,0,.5);border-bottom:1px solid rgba(201,169,110,.1)">
            <div class="pf-sc-logo" style="color:#C9A96E;font-size:9px;letter-spacing:.04em">7 GATE <span style="color:rgba(255,255,255,.6);font-size:7px">CAR RENTAL</span></div>
            <div class="pf-sc-links"><div class="pf-sc-link" style="width:34px;background:rgba(201,169,110,.25)"></div><div class="pf-sc-link" style="width:28px;background:rgba(201,169,110,.2)"></div><div class="pf-sc-link" style="width:40px;background:rgba(201,169,110,.2)"></div></div>
            <div class="pf-sc-btn" style="background:#C9A96E;border-radius:2px"></div>
          </div>
          <div class="pf-sc-hero">
            <div class="pf-sc-tag" style="color:rgba(201,169,110,.7)">DUBAI & ABU DHABI · LUXURY FLEET</div>
            <div class="pf-sc-h" style="color:#fff">Luxury in Every Car,<br>Perfection in Every Detail.</div>
            <div class="pf-sc-sub" style="color:rgba(255,255,255,.4)">Ferrari · Lamborghini · Porsche · Mercedes · BMW — flexible rentals, exceptional service.</div>
            <div class="pf-sc-actions">
              <div class="pf-sc-ab" style="background:#C9A96E;color:#0D0900">Rent Now</div>
              <div class="pf-sc-ab" style="background:rgba(201,169,110,.08);color:rgba(201,169,110,.6)">View Fleet</div>
            </div>
          </div>
          <div class="pf-sc-cards">
            <div class="pf-sc-card" style="background:rgba(201,169,110,.16)"></div>
            <div class="pf-sc-card" style="background:rgba(201,169,110,.1)"></div>
            <div class="pf-sc-card" style="background:rgba(201,169,110,.08)"></div>
          </div>
          <div class="pf-deco" style="width:200px;height:200px;background:radial-gradient(circle,rgba(201,169,110,.1) 0%,transparent 70%);top:-50px;right:-40px"></div>
        </div>
        <div class="pf-ov">
          <div class="pf-ov-cat">Dubai · Luxury Car Rental</div>
          <div class="pf-ov-nm">7 Gate Car Rental</div>
          <div class="pf-ov-tags">
            <span class="pf-ov-t2">Branding</span><span class="pf-ov-t2">Social Media</span><span class="pf-ov-t2">WordPress</span><span class="pf-ov-t2">SEO</span><span class="pf-ov-t2">Marketing</span><span class="pf-ov-t2">Hosting</span>
          </div>
          <a href="#" onclick="go('case-7gate')" class="pf-ov-lk">View Case Study</a>
        </div>
      </div>
      <div class="pf-m">
        <div class="pf-m-left"><div class="pf-cat">Full-Service · Branding + Dev + Marketing</div><div class="pf-t">7 Gate Car Rental</div><div class="pf-y">Dubai, UAE — Luxury Automotive</div></div>
        <div class="pf-arr">→</div>
      </div>
    </div>

    <!-- 04 VANNTRAILS -->
    <div class="pf-i rv d1" data-cat="branding development" onclick="go('case-vann')" style="cursor:none">
      <div class="pf-th">
        <div class="pf-browser" style="background:rgba(4,8,4,.9)">
          <div class="pf-dots"><div class="pf-dot" style="background:#FF5F57"></div><div class="pf-dot" style="background:#FEBC2E"></div><div class="pf-dot" style="background:#28C840"></div></div>
          <div class="pf-url-bar"><span class="pf-url-txt">vanntrails.com</span></div>
        </div>
        <div class="pf-screen" style="background:linear-gradient(140deg,#040C04 0%,#081808 55%,#0C2410 100%)">
          <div class="pf-sc-nav" style="background:rgba(0,0,0,.4);border-bottom:1px solid rgba(120,200,80,.08)">
            <div class="pf-sc-logo" style="color:#fff;font-size:10px;letter-spacing:.02em">VANN<span style="color:rgba(120,200,80,.8)">TRAILS</span></div>
            <div class="pf-sc-links"><div class="pf-sc-link" style="width:32px;background:rgba(120,200,80,.2)"></div><div class="pf-sc-link" style="width:42px;background:rgba(120,200,80,.15)"></div><div class="pf-sc-link" style="width:36px;background:rgba(120,200,80,.15)"></div></div>
            <div class="pf-sc-btn" style="background:rgba(120,200,80,.7);border-radius:2px"></div>
          </div>
          <div class="pf-sc-hero">
            <div class="pf-sc-tag" style="color:rgba(120,200,80,.7)">WHERE THE WILD LEADS</div>
            <div class="pf-sc-h" style="color:#fff">The Ultimate<br>Safari Adventure</div>
            <div class="pf-sc-sub" style="color:rgba(255,255,255,.4)">Expert-led safaris · Luxury & comfort · Tailor-made journeys · Responsible tourism.</div>
            <div class="pf-sc-actions">
              <div class="pf-sc-ab" style="background:rgba(120,200,80,.75);color:#040C04">Book Now</div>
              <div class="pf-sc-ab" style="background:rgba(120,200,80,.08);color:rgba(120,200,80,.6)">Explore Trips</div>
            </div>
          </div>
          <div class="pf-sc-cards">
            <div class="pf-sc-card" style="background:rgba(120,200,80,.14)"></div>
            <div class="pf-sc-card" style="background:rgba(120,200,80,.09)"></div>
            <div class="pf-sc-card" style="background:rgba(255,255,255,.05)"></div>
          </div>
          <div class="pf-deco" style="width:190px;height:190px;background:radial-gradient(circle,rgba(80,160,40,.12) 0%,transparent 70%);top:-50px;right:-40px"></div>
        </div>
        <div class="pf-ov">
          <div class="pf-ov-cat">India · Safari & Adventure Travel</div>
          <div class="pf-ov-nm">VannTrails</div>
          <div class="pf-ov-tags">
            <span class="pf-ov-t2">WordPress Design</span><span class="pf-ov-t2">Hosting</span><span class="pf-ov-t2">Logo Design</span><span class="pf-ov-t2">Branding</span>
          </div>
          <a href="#" onclick="go('case-vann')" class="pf-ov-lk">View Case Study</a>
        </div>
      </div>
      <div class="pf-m">
        <div class="pf-m-left"><div class="pf-cat">Branding + WordPress + Logo Design</div><div class="pf-t">VannTrails</div><div class="pf-y">India — Safari & Adventure Travel</div></div>
        <div class="pf-arr">→</div>
      </div>
    </div>

    <!-- 05 ASHA LAVA -->
    <div class="pf-i rv d2" data-cat="development seo" onclick="go('case-asha')" style="cursor:none">
      <div class="pf-th">
        <div class="pf-browser" style="background:rgba(8,4,12,.9)">
          <div class="pf-dots"><div class="pf-dot" style="background:#FF5F57"></div><div class="pf-dot" style="background:#FEBC2E"></div><div class="pf-dot" style="background:#28C840"></div></div>
          <div class="pf-url-bar"><span class="pf-url-txt">ashalava.com</span></div>
        </div>
        <div class="pf-screen" style="background:linear-gradient(140deg,#060310 0%,#0D0520 55%,#140830 100%)">
          <div class="pf-sc-nav" style="background:rgba(0,0,0,.4);border-bottom:1px solid rgba(180,100,255,.08)">
            <div class="pf-sc-logo" style="color:#fff;font-size:10px;font-weight:300;letter-spacing:.08em">ASHA <span style="color:rgba(200,140,255,.8)">LAVA</span></div>
            <div class="pf-sc-links"><div class="pf-sc-link" style="width:30px;background:rgba(180,100,255,.2)"></div><div class="pf-sc-link" style="width:40px;background:rgba(180,100,255,.15)"></div><div class="pf-sc-link" style="width:52px;background:rgba(180,100,255,.15)"></div></div>
            <div class="pf-sc-btn" style="background:rgba(180,100,255,.55);border-radius:100px"></div>
          </div>
          <div class="pf-sc-hero" style="align-items:center;text-align:center">
            <div class="pf-sc-tag" style="color:rgba(200,140,255,.65)">✦ ART · ANTHROPOLOGY · EMBODIMENT ✦</div>
            <div class="pf-sc-h" style="color:#fff;font-weight:300">Asha Lava Universe<br><span style="color:rgba(200,140,255,.7);font-size:.7em">Where Creative Energy Takes Form</span></div>
            <div class="pf-sc-sub" style="color:rgba(255,255,255,.4);max-width:220px;text-align:center;margin:0 auto">An ecosystem born from 30+ years of lived artistic practice and global exploration.</div>
            <div class="pf-sc-actions" style="justify-content:center">
              <div class="pf-sc-ab" style="background:rgba(180,100,255,.5);color:#fff;border-radius:100px">Book a Session</div>
            </div>
          </div>
          <div class="pf-sc-cards">
            <div class="pf-sc-card" style="background:rgba(180,100,255,.12)"></div>
            <div class="pf-sc-card" style="background:rgba(180,100,255,.08)"></div>
            <div class="pf-sc-card" style="background:rgba(255,255,255,.05)"></div>
          </div>
          <div class="pf-deco" style="width:220px;height:220px;background:radial-gradient(circle,rgba(140,60,220,.14) 0%,transparent 70%);top:-60px;right:-50px"></div>
          <div class="pf-deco" style="width:140px;height:140px;background:radial-gradient(circle,rgba(255,140,80,.07) 0%,transparent 70%);bottom:-30px;left:20px"></div>
        </div>
        <div class="pf-ov">
          <div class="pf-ov-cat">Global · Art, Anthropology & Embodiment</div>
          <div class="pf-ov-nm">Asha Lava Universe</div>
          <div class="pf-ov-tags">
            <span class="pf-ov-t2">WordPress Design</span><span class="pf-ov-t2">SEO Optimisation</span>
          </div>
          <a href="#" onclick="go('case-asha')" class="pf-ov-lk">View Case Study</a>
        </div>
      </div>
      <div class="pf-m">
        <div class="pf-m-left"><div class="pf-cat">WordPress Design + SEO Optimisation</div><div class="pf-t">Asha Lava Universe</div><div class="pf-y">Global — Art, Anthropology & Embodiment</div></div>
        <div class="pf-arr">→</div>
      </div>
    </div>

    <!-- 06 VIP NUMBERS -->
    <div class="pf-i rv d3" data-cat="development ecommerce" onclick="go('case-vip')" style="cursor:none">
      <div class="pf-th">
        <div class="pf-browser" style="background:#1d1d1d">
          <div class="pf-dots"><div class="pf-dot" style="background:#FF5F57"></div><div class="pf-dot" style="background:#FEBC2E"></div><div class="pf-dot" style="background:#28C840"></div></div>
          <div class="pf-url-bar"><span class="pf-url-txt">VIP Numbers · Shopify</span></div>
        </div>
        <div class="pf-screen" style="background:#141414">
          <div class="pf-sc-nav" style="background:#fff;border-bottom:1px solid #e6e1cf">
            <div class="pf-sc-logo" style="color:#141414;font-size:9px">VIP <span style="color:#a78919">NUMBERS</span></div>
            <div class="pf-sc-links"><div class="pf-sc-link" style="width:30px;background:#d4c16c"></div><div class="pf-sc-link" style="width:40px;background:#e6e1cf"></div><div class="pf-sc-link" style="width:34px;background:#e6e1cf"></div></div>
            <div class="pf-sc-btn" style="background:linear-gradient(90deg,#d4c16c,#a78919);border-radius:100px"></div>
          </div>
          <div class="pf-sc-hero">
            <div class="pf-sc-tag" style="color:#d4c16c">UK MOBILE NUMBERS</div>
            <div class="pf-sc-h" style="color:#fff">VIP <span style="background:linear-gradient(90deg,#d4c16c,#a78919);-webkit-background-clip:text;background-clip:text;color:transparent">Numbers</span></div>
            <div class="pf-sc-sub" style="color:rgba(255,255,255,.45)">A premium mobile number store.</div>
            <div class="pf-sc-actions"><div class="pf-sc-ab" style="background:linear-gradient(90deg,#d4c16c,#a78919);color:#1a1400;border-radius:100px">Create my number</div></div>
          </div>
          <div style="background:linear-gradient(90deg,#d4c16c,#a78919);padding:5px 8px;display:flex;gap:5px;overflow:hidden">
            <div style="background:#fff;border-radius:2px;padding:3px 6px;font-size:6px;font-weight:700;color:#141414;white-space:nowrap">077722060001 &nbsp; £699</div>
            <div style="background:#fff;border-radius:2px;padding:3px 6px;font-size:6px;font-weight:700;color:#141414;white-space:nowrap">077722060001 &nbsp; £699</div>
            <div style="background:#fff;border-radius:2px;padding:3px 6px;font-size:6px;font-weight:700;color:#141414;white-space:nowrap">077722060001 &nbsp; £699</div>
          </div>
          <div class="pf-deco" style="width:200px;height:200px;background:radial-gradient(circle,rgba(212,193,108,.16) 0%,transparent 70%);top:-60px;right:-50px"></div>
        </div>
        <div class="pf-ov">
          <div class="pf-ov-cat">UK · Premium Mobile Numbers</div>
          <div class="pf-ov-nm">VIP Numbers</div>
          <div class="pf-ov-tags"><span class="pf-ov-t2">Figma Design</span><span class="pf-ov-t2">Shopify Custom Code</span></div>
          <a href="#" onclick="go('case-vip')" class="pf-ov-lk">View Case Study</a>
        </div>
      </div>
      <div class="pf-m">
        <div class="pf-m-left"><div class="pf-cat">Figma Design + Shopify Custom Code</div><div class="pf-t">VIP Numbers</div><div class="pf-y">UK — Premium Mobile Number Store</div></div>
        <div class="pf-arr">→</div>
      </div>
    </div>

  </div><!-- /pf-g -->

  <div class="cta-sec" style="margin-top:0"><div class="cta-in rv"><div class="TAG" style="justify-content:center">Ready to Join This List?</div><h2 class="H2">Your brand could be <em class="lm">next.</em></h2><p class="LEAD" style="margin-top:16px">We take on a limited number of new projects each month. Let's talk about yours.</p><div class="cta-btns"><a href="#" class="btn btn-lm" onclick="go('contact')">Start Your Project</a><a href="#" class="btn btn-ot" onclick="go('services')">Explore Services</a></div></div></div>
</div>

<!-- ═══ ABOUT ═══ -->
<div class="pg" id="pg-about">
  <div class="ab-hero">
    <div><div class="TAG rv">About ASAG Creatives</div><h1 class="H1 rv d1">We are<br><em class="lm">ASAG.</em></h1><p class="LEAD rv d2" style="margin-top:22px;max-width:420px">A creative studio built by people who got frustrated by agencies that separated design from strategy from development. So we fixed it.</p></div>
    <div class="rv d3"><div class="ab-logo">ASAG</div><div class="ab-since">Est. 2012 — London, UK</div></div>
  </div>
  <div class="ab-miss"><div class="ab-mg">
    <div><div class="TAG rv">Our Mission</div><h2 class="ab-mq rv d1">We believe <em>design is the most powerful business tool</em> most companies underuse.</h2><p class="LEAD rv d2" style="font-size:15px">ASAG Creatives was founded on one conviction: that brilliant creative work and commercial results are not in conflict. When built together from the start, they compound.</p></div>
    <div class="av-w rv d2">
      <div class="av"><div class="av-n">01</div><div><h4>Radical Clarity</h4><p>We say what we think. No watered-down opinions, no yes-saying. If your idea has a flaw, we'll find it before the market does.</p></div></div>
      <div class="av"><div class="av-n">02</div><div><h4>Performance-First</h4><p>Everything we design is designed to do something. Beautiful work that doesn't convert is just decoration.</p></div></div>
      <div class="av"><div class="av-n">03</div><div><h4>Deep Partnership</h4><p>We don't do transactional. Our best work comes from long-term relationships where we truly understand your business.</p></div></div>
      <div class="av"><div class="av-n">04</div><div><h4>No Bullshit</h4><p>Transparent pricing, honest timelines, real results. If we can't deliver something, we'll tell you before you ask.</p></div></div>
    </div>
  </div></div>
  <div class="tm-sec"><div class="con"><div class="TAG rv">The Team</div><h2 class="H2 rv d1">The people<br>behind the work.</h2>
    <div class="tm-g">
      <div class="tm-c rv d1"><div class="tm-av ta1">AO</div><div class="tm-i"><div class="tm-nm">Ade Okonkwo</div><div class="tm-rl">Founder & Creative Director</div><p class="tm-bi">12 years in brand strategy. Former creative lead at two FTSE 100 companies before founding ASAG.</p></div></div>
      <div class="tm-c rv d2"><div class="tm-av ta2">SK</div><div class="tm-i"><div class="tm-nm">Sarah Kim</div><div class="tm-rl">Head of Development</div><p class="tm-bi">Full-stack engineer with a design eye. Built products used by millions across fintech and retail.</p></div></div>
      <div class="tm-c rv d3"><div class="tm-av ta3">JM</div><div class="tm-i"><div class="tm-nm">James Mensah</div><div class="tm-rl">Marketing Director</div><p class="tm-bi">Managed £50M+ in media spend across Google, Meta, and programmatic. Now puts that power to work for clients.</p></div></div>
      <div class="tm-c rv d4"><div class="tm-av ta4">RP</div><div class="tm-i"><div class="tm-nm">Riya Patel</div><div class="tm-rl">Head of Brand Design</div><p class="tm-bi">D&AD award winner. Led rebrands for challenger brands across Europe and the Middle East.</p></div></div>
    </div>
  </div></div>
  <div class="cta-sec"><div class="cta-in rv"><h2 class="H2">Want to work <em class="lm">together?</em></h2><div class="cta-btns"><a href="#" class="btn btn-lm" onclick="go('contact')">Get In Touch</a><a href="#" class="btn btn-ot" onclick="go('careers')">Join the Team</a></div></div></div>
</div>

<!-- ═══ PROCESS ═══ -->
<div class="pg" id="pg-process">
  <div class="pr-hero"><div class="pr-bg" aria-hidden="true">PROCESS</div><div style="position:relative;z-index:1;max-width:680px"><div class="TAG rv">How We Work</div><h1 class="H1 rv d1">A process built<br>to eliminate<br>surprises.</h1><p class="LEAD rv d2" style="margin-top:20px">Four phases. Refined across 200+ projects. It works.</p></div></div>
  <div class="pr-sec"><div class="con">
    <div class="psb rv"><div class="psb-n">01</div><div><h2 class="psb-tt">Discover & <em>Define</em></h2><p class="psb-d">Before we pick up a pencil or open a code editor, we spend time understanding your business, your audience, and what success actually looks like. This is where most agencies cut corners — and why most projects fail.</p></div><ul class="psb-its"><li>Stakeholder discovery workshops</li><li>Competitor & market analysis</li><li>User research & persona development</li><li>Brand audit (for existing businesses)</li><li>Technical requirements gathering</li><li>Scope & timeline definition</li></ul></div>
    <div class="psb rv"><div class="psb-n">02</div><div><h2 class="psb-tt">Strategy & <em>Direction</em></h2><p class="psb-d">Brand positioning, campaign strategy, technical architecture — all locked in before execution begins. We present our direction and workshop it with you until we're all rowing in the same direction.</p></div><ul class="psb-its"><li>Brand positioning & strategy document</li><li>Creative brief & direction</li><li>Content & campaign strategy</li><li>Technical architecture plan</li><li>KPI & success metric definition</li><li>Project roadmap & milestones</li></ul></div>
    <div class="psb rv"><div class="psb-n">03</div><div><h2 class="psb-tt">Design, Build & <em>Refine</em></h2><p class="psb-d">Designers and developers work in parallel, not in sequence. You get regular check-ins and demos — not silence followed by a big reveal. Feedback is collected, incorporated, and we move forward together.</p></div><ul class="psb-its"><li>Weekly progress demos</li><li>Structured feedback rounds (max 3)</li><li>Cross-device QA testing</li><li>Performance & accessibility testing</li><li>Stakeholder review sessions</li><li>Final sign-off & pre-launch checklist</li></ul></div>
    <div class="psb rv"><div class="psb-n">04</div><div><h2 class="psb-tt">Launch & <em>Grow</em></h2><p class="psb-d">We handle the launch meticulously. After go-live, we stay close — monitoring performance, making optimisations, and building on what we've created. The relationship gets more valuable over time, not less.</p></div><ul class="psb-its"><li>Managed launch & deployment</li><li>Performance monitoring (30 days)</li><li>Team training & documentation</li><li>Post-launch analytics review</li><li>Ongoing retainer options</li><li>Quarterly growth roadmap reviews</li></ul></div>
  </div></div>
  <div class="cta-sec"><div class="cta-in rv"><h2 class="H2">Ready to start <em class="lm">phase one?</em></h2><div class="cta-btns"><a href="#" class="btn btn-lm" onclick="go('contact')">Book a Discovery Call</a></div></div></div>
</div>

<!-- ═══ BLOG ═══ -->
<div class="pg" id="pg-blog">
  <div class="bl-hero"><div class="TAG rv">ASAG Insights</div><h1 class="H1 rv d1">Ideas worth <em class="lm">reading.</em></h1><p class="LEAD rv d2" style="max-width:420px;margin-top:18px">Strategy, design, and growth thinking from the ASAG team. Practical, opinionated, and always worth your time.</p></div>
  <div class="bl-g">
    <div class="bc rv" onclick="go('blog-post')"><div class="bc-th c1">BRAND</div><div class="bc-bd"><div class="bc-ct">Brand Strategy</div><h3 class="bc-tt">Why Most Rebrands Fail (And How to Make Sure Yours Doesn't)</h3><p class="bc-ex">A rebrand is never just a logo change. Here's the strategic framework we use to make sure brand investments actually stick.</p><div class="bc-ft"><span class="bc-au">Ade Okonkwo</span><span class="bc-dt">May 2025</span></div></div></div>
    <div class="bc rv d1" onclick="go('blog-post')"><div class="bc-th c2">GROWTH</div><div class="bc-bd"><div class="bc-ct">Growth & Analytics</div><h3 class="bc-tt">The 5 GA4 Reports Every Marketing Director Should Read Weekly</h3><p class="bc-ex">Most GA4 dashboards are full of noise. We cut through to the five reports that actually drive smarter decisions.</p><div class="bc-ft"><span class="bc-au">James Mensah</span><span class="bc-dt">Apr 2025</span></div></div></div>
    <div class="bc rv d2" onclick="go('blog-post')"><div class="bc-th c3">WEB</div><div class="bc-bd"><div class="bc-ct">Web Development</div><h3 class="bc-tt">WordPress vs Headless: Which Architecture Is Right for Your Business?</h3><p class="bc-ex">The headless hype is real, but it's not for everyone. Our honest breakdown of when it makes sense and when it doesn't.</p><div class="bc-ft"><span class="bc-au">Sarah Kim</span><span class="bc-dt">Mar 2025</span></div></div></div>
    <div class="bc rv" onclick="go('blog-post')"><div class="bc-th c4">CRO</div><div class="bc-bd"><div class="bc-ct">Conversion Optimisation</div><h3 class="bc-tt">How We Tripled a Client's Conversion Rate in 90 Days</h3><p class="bc-ex">A step-by-step breakdown of the CRO programme that moved a fintech client's CVR from 1.2% to 4.1%.</p><div class="bc-ft"><span class="bc-au">James Mensah</span><span class="bc-dt">Feb 2025</span></div></div></div>
    <div class="bc rv d1" onclick="go('blog-post')"><div class="bc-th c5">DESIGN</div><div class="bc-bd"><div class="bc-ct">Design Thinking</div><h3 class="bc-tt">The Brutalist Design Trend: Bold Statement or Brand Suicide?</h3><p class="bc-ex">Brutalism is everywhere right now. Which brands it works for, which it doesn't, and what the trend tells us about modern aesthetics.</p><div class="bc-ft"><span class="bc-au">Riya Patel</span><span class="bc-dt">Jan 2025</span></div></div></div>
    <div class="bc rv d2" onclick="go('blog-post')"><div class="bc-th c7">ADS</div><div class="bc-bd"><div class="bc-ct">Digital Marketing</div><h3 class="bc-tt">Meta Ads in 2025: What's Actually Working Right Now</h3><p class="bc-ex">The platform has changed. Here's what's delivering results in Meta advertising based on real campaign data from our clients.</p><div class="bc-ft"><span class="bc-au">James Mensah</span><span class="bc-dt">Jan 2025</span></div></div></div>
  </div>
</div>

<!-- ═══ BLOG POST ═══ -->
<div class="pg" id="pg-blog-post">
  <div class="bp-w"><div class="bcr" style="padding-left:0;padding-right:0"><a href="#" onclick="go('blog')">Blog</a><span>/</span>Brand Strategy</div>
    <div class="bp-hero"><div class="bc-ct rv" style="font-size:11px;margin-bottom:22px">Brand Strategy</div>
      <h1 class="H1 rv d1" style="font-size:clamp(30px,4vw,58px);margin-bottom:18px">Why Most Rebrands Fail (And How to Make Sure Yours Doesn't)</h1>
      <p class="LEAD rv d2" style="font-size:16px;margin-bottom:28px">A rebrand is one of the most expensive strategic decisions a business can make. Here's the framework we use across every rebrand engagement to ensure the investment sticks.</p>
      <div class="bp-meta rv d3"><div class="bp-av">AO</div><div><div style="font-weight:500;font-size:13px">Ade Okonkwo — Founder & Creative Director</div><div style="font-size:11px;color:var(--mu);margin-top:2px">15 May 2025 · 8 min read</div></div></div>
    </div>
    <div class="bp-cnt">
      <h2>The uncomfortable truth about rebrands</h2>
      <p>Most rebrands fail. Not immediately — they fail quietly, over 18 months, as the new logo fails to connect with customers, the team can't remember the new guidelines, and the business slides back to its old habits. The visual assets change, but nothing else does.</p>
      <p>After leading over 60 rebrand projects, we've identified the consistent failure points — and the frameworks that prevent them. This article covers both.</p>
      <div class="bp-pull">A logo doesn't make a brand. A brand is the gut feeling someone has when they see your logo — and that has to be earned.</div>
      <h2>Why rebrands fail: the four causes</h2>
      <h3>1. They start with design, not strategy</h3>
      <p>The most common mistake: jumping to visual exploration before the strategic foundations are in place. What does the brand stand for? Who is it for? What does it promise? Without answers to these questions, design becomes subjective decoration rather than strategic communication.</p>
      <h3>2. Internal alignment is treated as an afterthought</h3>
      <p>A brand lives or dies by how well your team understands and uses it. When internal stakeholders aren't involved in the process, they don't feel ownership — and <strong>adoption suffers</strong>. We've seen brands with exceptional visual work completely undermined by a sales team that never got the memo.</p>
      <h3>3. The guidelines are unusable</h3>
      <p>A 200-page brand bible that lives in a Dropbox folder nobody can find is not a brand system. Effective brand systems are designed for the people who use them — marketing coordinators, social media managers, external partners. They need to be accessible, practical, and forgiving enough that good-enough usage is easy.</p>
      <h2>Our five-phase rebrand framework</h2>
      <p>Over the years, we've refined a process that consistently delivers rebrands that stick. It has five non-negotiable phases, and skipping any one of them is where the risk lives.</p>
      <p>We start with a discovery audit, move through positioning strategy, visual exploration, system build, and finally what we call the "activation" phase — where we help the business actually deploy the new brand internally before it goes public. That last phase is where most agencies stop, and where most rebrands die.</p>
    </div>
    <div style="padding:52px 0 72px;border-top:1px solid var(--bd);margin-top:52px">
      <div class="TAG" style="justify-content:flex-start;margin-bottom:14px">Ready to Rebrand?</div>
      <h3 class="H3" style="margin-bottom:14px">Let's make sure yours is one that works.</h3>
      <a href="#" class="btn btn-lm" onclick="go('contact')">Start a Brand Project</a>
    </div>
  </div>
</div>

<!-- ═══ CONTACT ═══ -->
<div class="pg" id="pg-contact">
  <div class="ct-w">
    <div class="ct-l">
      <div class="ct-in"><div class="TAG rv">Get In Touch</div><h2 class="H2 rv d1">Let's build<br>something<br>remarkable.</h2><p class="LEAD rv d2">Tell us about your project and we'll come back to you within 24 hours with honest thoughts on how we'd approach it.</p>
        <div class="ci-w rv d3"><div><div class="ci-lb">Email</div><div class="ci-vl">hello@asagcreatives.com</div></div><div><div class="ci-lb">Phone</div><div class="ci-vl">+44 20 1234 5678</div></div><div><div class="ci-lb">Studio</div><div class="ci-vl">Shoreditch, London, UK</div></div><div><div class="ci-lb">Hours</div><div class="ci-vl">Mon–Fri, 9am–6pm GMT</div></div></div>
      </div>
      <div class="ct-soc rv"><a href="#" class="csc">in</a><a href="#" class="csc">X</a><a href="#" class="csc">ig</a><a href="#" class="csc">be</a></div>
    </div>
    <div class="ct-r"><h3 class="cf-tt rv">Tell us about your project</h3>
      <div class="cf-rw rv d1"><div class="cf-g"><label class="cf-lb">First Name</label><input class="cf-in" type="text" placeholder="Jane"></div><div class="cf-g"><label class="cf-lb">Last Name</label><input class="cf-in" type="text" placeholder="Smith"></div></div>
      <div class="cf-g rv d1"><label class="cf-lb">Email Address</label><input class="cf-in" type="email" placeholder="jane@company.com"></div>
      <div class="cf-g rv d2"><label class="cf-lb">Company</label><input class="cf-in" type="text" placeholder="Your Company Ltd"></div>
      <div class="cf-g rv d2"><label class="cf-lb">Service Interested In</label><select class="cf-sl"><option>Brand & Identity</option><option>Digital Marketing</option><option>Web Development</option><option>Growth & Analytics</option><option>Full-Service Retainer</option><option>Something Else</option></select></div>
      <div class="cf-g rv d3"><label class="cf-lb">Budget Range</label><select class="cf-sl"><option>£5,000 – £15,000</option><option>£15,000 – £50,000</option><option>£50,000 – £100,000</option><option>£100,000+</option><option>Let's discuss</option></select></div>
      <div class="cf-g rv d3"><label class="cf-lb">Tell Us More</label><textarea class="cf-ta" placeholder="What are you building? What's the challenge? What does success look like?"></textarea></div>
      <div class="cf-ck rv d4"><input type="checkbox" id="agree"><label for="agree">I agree to ASAG Creatives' <a href="#" onclick="go('privacy')">Privacy Policy</a> and am happy to be contacted about my enquiry.</label></div>
      <button class="cf-sb rv d4" onclick="submitForm(this)">Send Enquiry →</button>
    </div>
  </div>
</div>

<!-- ═══ CAREERS ═══ -->
<div class="pg" id="pg-careers">
  <div class="ca-hero"><div class="TAG rv">Careers at ASAG</div><h1 class="H1 rv d1">Work with<br>the <em class="lm">best.</em></h1><p class="LEAD rv d2" style="max-width:460px;margin-top:18px">We're a team of 18 creatives, developers, and strategists in Shoreditch. We hire smart, opinionated people who care deeply about craft.</p>
    <div class="pk-g" style="margin-top:48px">
      <div class="pk rv d1"><div style="width:32px;height:32px;border:1.5px solid rgba(197,212,0,.2);border-radius:3px;display:flex;align-items:center;justify-content:center;font-family:var(--fd);font-size:9px;font-weight:700;color:var(--lm);margin-bottom:14px">FLX</div><h4 class="pk-tt">Flexible Working</h4><p class="pk-d">Hybrid by default. Come into the studio 2–3 days a week and work from wherever you're most productive otherwise.</p></div>
      <div class="pk rv d2"><div style="width:32px;height:32px;border:1.5px solid rgba(197,212,0,.2);border-radius:3px;display:flex;align-items:center;justify-content:center;font-family:var(--fd);font-size:9px;font-weight:700;color:var(--lm);margin-bottom:14px">LRN</div><h4 class="pk-tt">Learning Budget</h4><p class="pk-d">£1,500/year for courses, conferences, and books. We invest in making you better at what you do.</p></div>
      <div class="pk rv d3"><div style="width:32px;height:32px;border:1.5px solid rgba(197,212,0,.2);border-radius:3px;display:flex;align-items:center;justify-content:center;font-family:var(--fd);font-size:9px;font-weight:700;color:var(--lm);margin-bottom:14px">PAY</div><h4 class="pk-tt">Competitive Salary</h4><p class="pk-d">We benchmark annually and pay at or above market. We don't want you thinking about money when you should be thinking about work.</p></div>
      <div class="pk rv"><div style="width:32px;height:32px;border:1.5px solid rgba(197,212,0,.2);border-radius:3px;display:flex;align-items:center;justify-content:center;font-family:var(--fd);font-size:9px;font-weight:700;color:var(--lm);margin-bottom:14px">WFH</div><h4 class="pk-tt">Remote Weeks</h4><p class="pk-d">4 work-from-anywhere weeks per year. Take your laptop somewhere interesting.</p></div>
      <div class="pk rv d1"><div style="width:32px;height:32px;border:1.5px solid rgba(197,212,0,.2);border-radius:3px;display:flex;align-items:center;justify-content:center;font-family:var(--fd);font-size:9px;font-weight:700;color:var(--lm);margin-bottom:14px">HLT</div><h4 class="pk-tt">Health & Wellbeing</h4><p class="pk-d">Private health insurance, gym contribution, and mental health support through our wellbeing programme.</p></div>
      <div class="pk rv d2"><div style="width:32px;height:32px;border:1.5px solid rgba(197,212,0,.2);border-radius:3px;display:flex;align-items:center;justify-content:center;font-family:var(--fd);font-size:9px;font-weight:700;color:var(--lm);margin-bottom:14px">CLT</div><h4 class="pk-tt">Great Culture</h4><p class="pk-d">Monthly team socials, quarterly off-sites, and an annual team trip. We work hard and celebrate properly.</p></div>
    </div>
  </div>
  <div class="jb-sec"><div class="con"><div class="TAG rv">Open Roles</div><h2 class="H2 rv d1" style="margin-bottom:44px">Current Openings</h2>
    <div class="jb-i rv"><div><div class="jb-tt">Senior Brand Designer</div><div class="jb-tgs"><span class="jtg jtg-d">Brand</span><span class="jtg">Full-time</span><span class="jtg">London / Hybrid</span></div></div><a href="#" class="jb-ap" onclick="go('contact')">Apply Now</a></div>
    <div class="jb-i rv d1"><div><div class="jb-tt">WordPress Developer</div><div class="jb-tgs"><span class="jtg jtg-d">Development</span><span class="jtg">Full-time</span><span class="jtg">Remote</span></div></div><a href="#" class="jb-ap" onclick="go('contact')">Apply Now</a></div>
    <div class="jb-i rv d2"><div><div class="jb-tt">Performance Marketing Manager</div><div class="jb-tgs"><span class="jtg jtg-d">Marketing</span><span class="jtg">Full-time</span><span class="jtg">London / Hybrid</span></div></div><a href="#" class="jb-ap" onclick="go('contact')">Apply Now</a></div>
    <div class="jb-i rv d3"><div><div class="jb-tt">UX/UI Designer</div><div class="jb-tgs"><span class="jtg jtg-d">Design</span><span class="jtg">Full-time</span><span class="jtg">Hybrid</span></div></div><a href="#" class="jb-ap" onclick="go('contact')">Apply Now</a></div>
    <div class="jb-i rv d4"><div><div class="jb-tt">Junior Copywriter</div><div class="jb-tgs"><span class="jtg jtg-d">Marketing</span><span class="jtg">Full-time</span><span class="jtg">London</span></div></div><a href="#" class="jb-ap" onclick="go('contact')">Apply Now</a></div>
  </div></div>
  <div class="cta-sec"><div class="cta-in rv"><h2 class="H2">Don't see your role? <em class="lm">Send us your CV anyway.</em></h2><div class="cta-btns"><a href="mailto:careers@asagcreatives.com" class="btn btn-lm">Send Your CV</a></div></div></div>
</div>

<!-- ═══ PRIVACY ═══ -->
<div class="pg" id="pg-privacy">
  <div class="lg-w"><h1>Privacy Policy</h1><div class="lg-dt">Last updated: May 2025</div><p>ASAG Creatives Ltd ("we", "us", "our") is committed to protecting your personal data. This policy explains how we collect, use, and protect information provided through this website.</p><h2>Information We Collect</h2><p>We collect information you voluntarily provide through our contact form, including your name, email address, company name, and project details. We also collect standard analytics data via Google Analytics.</p><ul><li>Contact information (name, email, phone)</li><li>Company and project information</li><li>Website usage data (anonymous analytics)</li><li>Cookie data (see Cookie Policy below)</li></ul><h2>How We Use Your Information</h2><p>We use your contact information solely to respond to your enquiry and, with your consent, to send relevant updates about our services. We do not sell, rent, or share your personal data with third parties for marketing purposes.</p><h2>Data Retention</h2><p>We retain your personal data for as long as necessary to fulfil the purpose for which it was collected, or as required by law. Contact enquiry data is typically retained for 3 years.</p><h2>Your Rights</h2><p>Under GDPR, you have the right to access, correct, or delete your personal data, and to object to or restrict its processing. Email us at privacy@asagcreatives.com.</p><h2>Contact</h2><p>ASAG Creatives Ltd, Shoreditch, London, UK. Email: privacy@asagcreatives.com</p></div>
</div>

<!-- ═══ TERMS ═══ -->
<div class="pg" id="pg-terms">
  <div class="lg-w"><h1>Terms of Service</h1><div class="lg-dt">Last updated: May 2025</div><p>By accessing this website, you agree to these Terms of Service. Please read them carefully before using the site.</p><h2>Use of This Website</h2><p>This website is operated by ASAG Creatives Ltd. You may use this site for lawful purposes only. You must not use it in any way that breaches applicable local, national, or international laws or regulations.</p><h2>Intellectual Property</h2><p>All content on this website — including text, images, logos, and design — is owned by or licensed to ASAG Creatives Ltd and is protected by copyright law. You may not reproduce any content without prior written permission.</p><h2>Liability</h2><p>We take reasonable care to ensure the information on this site is accurate and up to date, but we make no warranties about its completeness or accuracy.</p><h2>Governing Law</h2><p>These terms are governed by the laws of England and Wales. Any disputes shall be subject to the exclusive jurisdiction of the courts of England and Wales.</p><h2>Contact</h2><p>ASAG Creatives Ltd, Shoreditch, London, UK — hello@asagcreatives.com</p></div>
</div>


<!-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  SHARED CASE STUDY DESIGN SYSTEM
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ -->



<div class="pg" id="pg-case-peak">

<div style="position:fixed;top:0;left:0;right:0;z-index:9999;height:48px;display:flex;align-items:center;justify-content:space-between;padding:0 32px;background:rgba(0,0,0,.85);backdrop-filter:blur(16px);border-bottom:1px solid rgba(255,255,255,.1)" id="peak-back-bar">
  <button onclick="go('work')" style="font-family:'Unbounded',sans-serif;font-size:9px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;background:none;border:none;cursor:pointer;color:rgba(255,255,255,.45);display:flex;align-items:center;gap:7px;transition:color .2s" onmouseenter="this.style.color='#e8d100'" onmouseleave="this.style.color='rgba(255,255,255,.45)'">← Back to Work</button>
  <a href="https://peakinnovations.iq" target="_blank" style="font-family:'Unbounded',sans-serif;font-size:9px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#e8d100;border:1px solid rgba(232,209,0,.3);padding:6px 16px;border-radius:2px;text-decoration:none">Live Site ↗</a>
</div>
<div style="height:48px"></div>
<div class="peak-body"><header class="site-header">
  <div class="wrap">
    <a class="brand" href="#" onclick="go('home')" aria-label="ASAG Creatives home">ASAG CREATIVES</a>
    <nav class="nav" aria-label="Main">
      <a href="#" onclick="go('work')" aria-current="page">Work</a>
      <a href="#" onclick="go('about')">About</a>
      <a class="btn" href="#" onclick="go('contact')"><span>Start a project</span></a>
    </nav>
  </div>
</header>

<main>
  <!-- Hero -->
  <section class="hero">
    <div class="wrap">
      <p class="crumbs"><a href="#" onclick="go('work')">Work</a> / Website design and development</p>
      <h1>A website that makes Iraq's market <em>easier to enter</em></h1>
      <p class="lede">ASAG Creatives designed in Figma and built with custom code the website for Peak Innovations, a Baghdad consultancy that helps companies import products, win tenders and launch brands in Iraq.</p>
      <div class="actions">
        <a class="btn" href="https://peakinnovations.iq" target="_blank" rel="noopener"><span>View the live site</span></a>
        <a class="btn ghost" href="#process"><span>See the process</span></a>
      </div>

      <dl class="facts">
        <div><dt>Client</dt><dd>Peak Innovations</dd></div>
        <div><dt>Industry</dt><dd>Trade consultancy, Iraq</dd></div>
        <div><dt>Our role</dt><dd>UI/UX design and front-end development</dd></div>
        <div><dt>Pages</dt><dd>Home, About us, Products/Services, Enquiry</dd></div>
        <div><dt>Tools</dt><dd>Figma and custom code</dd></div>
      </dl>
    </div>
  </section>

  <div class="wrap">
    <figure>
      <div class="frame">
        <div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq</b></div>
        <img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/peak-innovations-homepage-hero-with-the--93a419.webp' ) ); ?>" width="1600" height="1042" alt="Peak Innovations homepage hero with the headline Empowering Business. Delivering Solutions. and a Book a FREE consultation button">
      </div>
    </figure>
  </div>

  <!-- Overview -->
  <section class="block">
    <div class="wrap two">
      <h2>About the project</h2>
      <div>
        <p>Peak Innovations describes itself as a legacy of business excellence rooted in Baghdad's historic trading center. Today it helps companies enter and thrive in the Iraqi market, whether they want to import specific products, bid for a government or NGO tender, or launch a brand, with a family business network behind them across several sectors.</p>
        <p>The brand is bilingual. Its logo pairs an A-shaped mark with the company name in Arabic and English, so the website had to feel natural to local partners and international clients alike.</p>
        <p class="pull">Our brief: turn a wide, multi-service business into a site that a busy decision-maker understands in seconds.</p>
        <p>We designed the core pages in Figma, covering Home, About us, Products/Services and Enquiry, then built them in custom code.</p>
      </div>
    </div>
  </section>

  <!-- Challenge -->
  <section class="block tight">
    <div class="wrap two">
      <h2>The challenge</h2>
      <div>
        <p>A medical equipment supplier, a retail franchise and a tender bidder all arrive with different questions, but they share one worry: can this team deliver in Iraq? The site had to answer that quickly, without burying visitors in detail.</p>
        <ul class="rows">
          <li><strong>A wide offer</strong><span>LPG engineering, Border Ready Advice, Bespoke Consultancy, tender support and five consultancy use cases, all under one roof.</span></li>
          <li><strong>Two audiences</strong><span>International companies looking for a trusted way in, and local partners who expect a polished, bilingual brand.</span></li>
          <li><strong>Trust before contact</strong><span>For a consultancy, the website is the first proof of professionalism.</span></li>
          <li><strong>One outcome</strong><span>Every page should lead to a free consultation.</span></li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Process -->
  <section class="block alt" id="process">
    <div class="wrap two">
      <h2>Our process</h2>
      <ol class="steps">
        <li>
          <div>
            <h3>Discovery and content structure</h3>
            <p>We worked with the Peak Innovations team to understand their clients, rank their services and decide what each page needed to say first.</p>
          </div>
        </li>
        <li>
          <div>
            <h3>Wireframes</h3>
            <p>We mapped a clear path through the site: what Peak does, which sectors it serves, how it works, and how to book a consultation.</p>
          </div>
        </li>
        <li>
          <div>
            <h3>Visual design in Figma</h3>
            <p>We designed every page in Figma using layered dark surfaces, grayscale photography and a single yellow accent for actions.</p>
          </div>
        </li>
        <li>
          <div>
            <h3>Custom development</h3>
            <p>We built the pages in custom code so each section matches the design closely and the site stays lightweight and easy to extend.</p>
          </div>
        </li>
        <li>
          <div>
            <h3>Testing and launch</h3>
            <p>We tested layouts across screen sizes, checked the enquiry flow from button to form, and launched at peakinnovations.iq.</p>
          </div>
        </li>
      </ol>
    </div>
  </section>

  <!-- Brand and visual direction -->
  <section class="block">
    <div class="wrap two">
      <h2>Visual direction</h2>
      <div>
        <p>The bilingual logo lockup set the tone: strong, geometric and calm. We built the interface around it so the mark always had room to breathe.</p>
        <div class="logo-stage">
          <img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/peak-innovations-logo-a-shaped-mark-with-4e0880.webp' ) ); ?>" width="590" height="190" alt="Peak Innovations logo: A-shaped mark with the name in Arabic and English">
        </div>
        <ul class="rows" style="margin-top:32px">
          <li><strong>Layered dark surfaces</strong><span>A near-black base with two grey panel levels separates sections and cards without heavy borders.</span></li>
          <li><strong>One accent for action</strong><span>Yellow is reserved for buttons, the active menu underline, check icons and the top edge of key cards, so the eye always finds the next step.</span></li>
          <li><strong>Grayscale photography</strong><span>Every photo is converted to black and white, which makes different images feel like one set and keeps attention on the content.</span></li>
          <li><strong>Large headlines, quiet labels</strong><span>Big Poppins headlines carry the message; small, widely spaced labels name each section without competing.</span></li>
          <li><strong>Image and text splits</strong><span>Sections alternate a photo with a short block of text, which keeps long service descriptions easy to scan.</span></li>
        </ul>
      </div>
    </div>
  </section>

  <section class="block tight">
    <div class="wrap">
      <h2 class="sub">The design system</h2>
      <p style="color:var(--muted)">Colours below were sampled from the final Figma designs. Two typefaces do the rest.</p>
      <div class="swatches">
        <div class="swatch" style="background:#000000"><strong>Navigation black</strong><span>#000000</span></div>
        <div class="swatch" style="background:#131313"><strong>Base</strong><span>#131313</span></div>
        <div class="swatch" style="background:#1d1d1d"><strong>Surface</strong><span>#1D1D1D</span></div>
        <div class="swatch" style="background:#2c2c2c"><strong>Panel</strong><span>#2C2C2C</span></div>
        <div class="swatch" style="background:#e8d100;color:#000"><strong>Accent yellow</strong><span>#E8D100</span></div>
        <div class="swatch" style="background:#ffffff;color:#000"><strong>White</strong><span>#FFFFFF</span></div>
      </div>
      <div class="specimens">
        <div class="specimen poppins">
          <div class="aa">Aa</div>
          <h3>Poppins</h3>
          <p>Headlines and buttons. Geometric and confident, set tight at large sizes.</p>
          <div class="alpha" style="font-family:'Poppins',sans-serif;font-weight:500">ABCDEFGHIJKLMNOPQRSTUVWXYZ abcdefghijklmnopqrstuvwxyz 0123456789</div>
        </div>
        <div class="specimen inter">
          <div class="aa">Aa</div>
          <h3>Inter</h3>
          <p>Body copy and interface text. Clear and easy to read at small sizes.</p>
          <div class="alpha" style="font-family:'Inter',sans-serif">ABCDEFGHIJKLMNOPQRSTUVWXYZ abcdefghijklmnopqrstuvwxyz 0123456789</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Page by page -->
  <section class="block alt">
    <div class="wrap">
      <h2 class="sub" style="font-size:clamp(1.7rem,3vw,2.4rem);margin-bottom:12px">Page by page</h2>
      <p style="color:var(--muted)">Each page follows the same rhythm: a confident opening, short proof, clear services, and a call to action.</p>

      <!-- HOME -->
      <div class="page-block">
        <h3 class="sub">Home</h3>
        <p>The homepage does three jobs in one scroll: say what Peak does, show where it works, and offer a way to talk. The hero pairs a soft grayscale portrait with a direct headline and a short paragraph covering importing, tenders and brand launches.</p>
        <div class="stack">
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home-page-section-industries-peak-innova-f4cdd9.webp' ) ); ?>" width="1600" height="719" alt="Home page section: industries Peak Innovations serves, with five sector icons" loading="lazy"></div>
            <figcaption>Sectors sit under a plain statement, with five featured industries and a line reminding visitors that Peak covers more.</figcaption>
          </figure>
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home-page-section-lpg-solutions-and-engi-bd10fb.webp' ) ); ?>" width="1600" height="802" alt="Home page section: LPG Solutions and Engineering with a checklist and a pressure gauge photo" loading="lazy"></div>
            <figcaption>LPG Solutions &amp; Engineering uses a checklist beside a close-up gauge photo, turning technical services into scannable points.</figcaption>
          </figure>
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home-page-section-consultancy-services-w-d5e62b.webp' ) ); ?>" width="1600" height="989" alt="Home page section: consultancy services with Border Ready Advice and Bespoke Consultancy cards" loading="lazy"></div>
            <figcaption>Two cards with a yellow top edge explain Border Ready Advice and Bespoke Consultancy side by side, followed by a single “Know more” action.</figcaption>
          </figure>
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/home-page-closing-section-let-s-work-tog-5b7f6d.webp' ) ); ?>" width="1600" height="657" alt="Home page closing section: Let's work together with a Book a call button" loading="lazy"></div>
            <figcaption>The page closes with a light, split section that breaks the dark rhythm and invites visitors to book a call.</figcaption>
          </figure>
        </div>
      </div>

      <!-- SERVICES -->
      <div class="page-block">
        <h3 class="sub">Products and services</h3>
        <p>The services page goes deeper for visitors who are ready to compare. It opens on import and export consultancy, then moves through tender support, benefits, the two consultancy products and five detailed use cases.</p>
        <div class="stack">
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq/services</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/services-page-hero-import-and-export-con-3af45c.webp' ) ); ?>" width="1600" height="698" alt="Services page hero: Import and Export Consultancy Services" loading="lazy"></div>
          </figure>
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq/services</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/services-page-section-government-and-ngo-f67e86.webp' ) ); ?>" width="1600" height="645" alt="Services page section: Government and NGO tender support consulting" loading="lazy"></div>
            <figcaption>A centred, text-only block gives tender support room to explain the process without distraction.</figcaption>
          </figure>
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq/services</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/services-page-section-benefits-of-import-cec277.webp' ) ); ?>" width="1600" height="814" alt="Services page section: benefits of import and export consultancy with a team photo" loading="lazy"></div>
            <figcaption>Benefits become a yellow-checked list beside a team photo, so the value is clear at a glance.</figcaption>
          </figure>
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq/services</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/services-page-section-supercharge-your-k-2dd5b6.webp' ) ); ?>" width="1600" height="857" alt="Services page section: Supercharge your knowledge, with the two consultancy cards" loading="lazy"></div>
          </figure>
          <figure>
            <p class="scroll-note">Scroll inside the frame to see the full use cases section.</p>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq/services</b></div>
              <div class="scroll-frame" tabindex="0" role="region" aria-label="Scrollable screenshot of the five use cases on the services page">
                <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/services-page-use-cases-product-sourcing-244490.webp' ) ); ?>" width="1600" height="3243" alt="Services page use cases: Product Sourcing and Import Management, Project and Technical Consulting, Market Entry and Brand Launch, Business Development and Local Representation, and Data and Research Across All Industries" loading="lazy">
              </div>
            </div>
            <figcaption>The five use cases alternate image and text left to right. The rhythm keeps a long page lively, and the grayscale photos stay consistent.</figcaption>
          </figure>
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq/services</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/services-page-closing-take-the-worry-out-9dc8ba.webp' ) ); ?>" width="1600" height="1005" alt="Services page closing: Take the Worry Out of Importing and Exporting call to action and a client testimonial" loading="lazy"></div>
            <figcaption>A final call to action sits above a client testimonial, so social proof is the last thing visitors read before the footer.</figcaption>
          </figure>
        </div>
      </div>

      <!-- ABOUT -->
      <div class="page-block">
        <h3 class="sub">About us</h3>
        <p>The About page tells the story of a legacy firm in a modern way. Heritage appears in the copy, while the design stays clean and contemporary.</p>
        <div class="stack">
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq/about</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/about-page-hero-with-the-peak-innovation-4aa73e.webp' ) ); ?>" width="1512" height="430" alt="About page hero with the Peak Innovations bilingual logo on a textured dark background" loading="lazy"></div>
            <figcaption>Each inner page opens with the same textured banner and logo lockup, keeping the brand present on every page.</figcaption>
          </figure>
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq/about</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/about-page-intro-we-lead-your-business-t-edcb5c.webp' ) ); ?>" width="1512" height="740" alt="About page intro: We Lead Your Business To The Victory, with mission, vision and values tabs and an office photo" loading="lazy"></div>
            <figcaption>Mission, vision and values live in tabs, which keeps the introduction short while still giving curious visitors the full story. A small “Online” card over the photo adds a human touch.</figcaption>
          </figure>
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq/about</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/about-page-statistics-strip-10-years-exp-8e698a.webp' ) ); ?>" width="1512" height="222" alt="About page statistics strip: 10+ years experience, 99% accuracy rate, 100+ positive reviews, 50+ trusted partners" loading="lazy"></div>
            <figcaption>A four-up statistics strip with fine dividers puts the firm's key claims in one glance.</figcaption>
          </figure>
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq/about</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/about-page-why-peak-innovations-six-card-358e8e.webp' ) ); ?>" width="1512" height="780" alt="About page: Why Peak Innovations, six cards covering streamline trade, consulting, universal strategies, problem solving, family of business pioneers and trusted partnership" loading="lazy"></div>
            <figcaption>“Why Peak Innovations?” uses six equal cards with an icon, a short description and a “Discover More” link, a clean grid for six different strengths.</figcaption>
          </figure>
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq/about</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/about-page-closing-banner-let-s-work-on--7c1b70.webp' ) ); ?>" width="1512" height="444" alt="About page closing banner: Let's Work On The Next Big Thing Together with a Book a FREE Call button" loading="lazy"></div>
            <figcaption>A script-style “Together” adds warmth to the closing banner above a bold call to book a free call.</figcaption>
          </figure>
        </div>
      </div>

      <!-- ENQUIRY -->
      <div class="page-block">
        <h3 class="sub">Enquiry</h3>
        <p>Every button on the site leads here, so the form had to be quick and serious. It asks for first and last name, work email, phone, interest, company, message and supporting documents, with clear required markers.</p>
        <div class="stack">
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq/enquiry</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/enquiry-page-hero-with-the-peak-innovati-e837c2.webp' ) ); ?>" width="1600" height="410" alt="Enquiry page hero with the Peak Innovations logo" loading="lazy"></div>
          </figure>
          <figure>
            <div class="frame"><div class="bar"><i></i><i></i><i></i><b>peakinnovations.iq/enquiry</b></div>
              <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/enquiry-form-with-name-work-email-phone--912707.webp' ) ); ?>" width="1600" height="1100" alt="Enquiry form with name, work email, phone, interest, company, message and document upload, beside contact details and registered office" loading="lazy"></div>
            <figcaption>The headline “Let's discuss your needs and get your team border ready” frames the form, while a contact panel lists phone, email and the registered office in Jadriya, Baghdad.</figcaption>
          </figure>
        </div>
        <ul class="rows" style="margin-top:32px">
          <li><strong>Work emails only</strong><span>A short note under the email field explains that free email domains are not accepted, which filters spam and sets expectations before submission.</span></li>
          <li><strong>Interest selector</strong><span>A single “I'm interested in…” field routes each enquiry to the right service.</span></li>
          <li><strong>Documents up front</strong><span>An upload field asks visitors to share documents at the start, so the first call is productive.</span></li>
          <li><strong>Privacy in plain words</strong><span>A short consent paragraph and a Privacy Policy link sit directly above the submit button.</span></li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Development -->
  <section class="block">
    <div class="wrap two">
      <h2>Development</h2>
      <div>
        <p>We moved the Figma designs into custom code rather than a page-builder template. That kept the markup clean, let us match the design closely, and gives Peak Innovations a site they can grow without fighting a theme.</p>
        <ul class="rows">
          <li><strong>Designed in Figma</strong><span>Every page and section was designed and reviewed in Figma before any code was written.</span></li>
          <li><strong>Built with custom code</strong><span>Hand-coded pages follow the design system for colour, type and spacing.</span></li>
          <li><strong>Responsive layouts</strong><span>Sections adapt from large desktop screens down to phones.</span></li>
          <li><strong>Language switch</strong><span>The header includes an English and Arabic toggle, reflecting the bilingual brand.</span></li>
          <li><strong>Consistent components</strong><span>Buttons, cards, checklists and section banners are reused across pages, so new pages can be added quickly.</span></li>
          <li><strong>One conversion path</strong><span>Every “Book a FREE consultation” and “Book a call” button leads to the same enquiry page.</span></li>
        </ul>
      </div>
    </div>
  </section>

  <!-- What the design delivers -->
  <section class="block alt">
    <div class="wrap">
      <h2 style="font-size:clamp(1.7rem,3vw,2.4rem);margin-bottom:clamp(28px,4vw,48px)">What the site delivers</h2>
      <div class="result-row">
        <div class="fig">4</div>
        <p>Core pages designed and built: Home, About us, Products/Services and Enquiry, all sharing one design system.</p>
      </div>
      <div class="result-row">
        <div class="fig">3</div>
        <p>Service lines explained in plain language on the homepage: LPG Solutions &amp; Engineering, Border Ready Advice and Bespoke Consultancy.</p>
      </div>
      <div class="result-row">
        <div class="fig">1</div>
        <p>Clear next step. Every call to action leads to the same enquiry page.</p>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="block cta">
    <div class="wrap">
      <h2>Need a website that earns trust?</h2>
      <p>Tell us about your business and we'll design and build a site that explains what you do and brings in the right enquiries.</p>
      <div class="actions">
        <a class="btn" href="#" onclick="go('contact')"><span>Start a project</span></a>
        <a class="btn ghost" href="https://peakinnovations.iq" target="_blank" rel="noopener"><span>Visit peakinnovations.iq</span></a>
      </div>
    </div>
  </section>
</main>

<footer class="site-footer">
  <div class="wrap">
    <span>ASAG Creatives</span>
    <span>&copy; <span id="y">2026</span> ASAG Creatives. Peak Innovations designs and logo belong to their owner.</span>
    <a href="#" onclick="go('contact')">[your-email]</a>
  </div>
</footer>

</div>

</div>

<div class="pg cs" id="pg-case-nano">

<div style="position:fixed;top:0;left:0;right:0;z-index:9999;height:48px;display:flex;align-items:center;justify-content:space-between;padding:0 32px;background:rgba(0,0,0,.85);backdrop-filter:blur(16px);border-bottom:1px solid rgba(255,255,255,.1)" id="nano-back-bar">
  <button onclick="go('work')" style="font-family:'Unbounded',sans-serif;font-size:9px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;background:none;border:none;cursor:pointer;color:rgba(255,255,255,.45);display:flex;align-items:center;gap:7px;transition:color .2s" onmouseenter="this.style.color='#0057ff'" onmouseleave="this.style.color='rgba(255,255,255,.45)'">← Back to Work</button>
  <a href="https://nano-tech.uk" target="_blank" style="font-family:'Unbounded',sans-serif;font-size:9px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#0057ff;border:1px solid rgba(0,87,255,.3);padding:6px 16px;border-radius:2px;text-decoration:none">Live Site ↗</a>
</div>
<div style="height:48px"></div>
<div class="nano-body">

<header class="top">
  <div class="wrap">
    <a class="brand" href="#" onclick="go('home')">ASAG CREATIVES</a>
    <nav aria-label="Sections">
      <a href="#store">Store</a><a href="#products">Products</a><a href="#sell">Trade-in</a><a href="#details">Details</a><a href="#outcome">Outcome</a>
    </nav>
    <a class="pill" href="https://nano-tech.uk" target="_blank" rel="noopener">Visit nano-tech.uk</a>
  </div>
</header>

<main>
  <!-- Hero -->
  <section class="hero" id="top">
    <div class="wrap">
      <h1>Nano Tech</h1>
      <div class="row">
        <p class="sub">A London tech store, trade-in desk and repair shop, designed and built online.</p>
        <ul class="meta"><li>Web design and development</li><li>Retail and repairs</li><li>English and Arabic</li></ul>
      </div>

      <div class="stack">
        <div class="colL"><div class="frame rv"><div class="bar"><i></i><i></i><i></i></div><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/nano-tech-banner-great-deals-on-refurbis-384c15.webp' ) ); ?>" width="1600" height="408" alt="Nano Tech banner: Great Deals on Refurbished Phones with Nano Tech Approved badges"></div>
<div class="frame rv"><div class="bar"><i></i><i></i><i></i></div><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/nano-tech-iphone-category-grid-0a8f76.webp' ) ); ?>" width="1218" height="1056" alt="Nano Tech iPhone category grid"></div></div>
        <div class="colR"><div class="frame rv"><div class="bar"><i></i><i></i><i></i></div><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/nano-tech-sell-your-device-page-with-tra-5353b9.webp' ) ); ?>" width="1450" height="1340" alt="Nano Tech Sell Your Device page with trade-in form"></div>
<div class="frame rv"><div class="bar"><i></i><i></i><i></i></div><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/trade-in-illustration-any-eligible-phone-cc2c21.webp' ) ); ?>" width="529" height="297" alt="Trade-in illustration: any eligible phone into a new phone"></div></div>
      </div>

      <div class="facts">
        <div><div class="n">2</div><div class="l">London stores</div></div>
        <div><div class="n">2</div><div class="l">Languages, EN and AR</div></div>
        <div><div class="n">6</div><div class="l">Shop sections</div></div>
        <div><div class="n">5</div><div class="l">Trade-in form fields</div></div>
      </div>
    </div>
  </section>

  <!-- Store -->
  <section class="band paper" id="store">
    <div class="wrap">
      <div class="head rv"><h2>Shop by what you need</h2><p>Tall collection tiles, one clear button on each.</p></div>
      <div class="colls rv">
        <figure><img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/collection-tile-brand-new-devices-with-h-6ecc11.webp' ) ); ?>" width="556" height="738" alt="Collection tile: Brand New Devices with headphones, tablet and phone" loading="lazy"></figure>
        <figure><img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/collection-tile-tech-accessories-with-ch-122034.webp' ) ); ?>" width="556" height="738" alt="Collection tile: Tech Accessories with charger, speaker and power banks" loading="lazy"></figure>
        <figure><img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/collection-tile-hands-holding-a-phone-ca-76b231.webp' ) ); ?>" width="554" height="738" alt="Collection tile: hands holding a phone case and a phone" loading="lazy"></figure>
        <figure><img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/collection-tile-nano-loyalty-card-a6fabe.webp' ) ); ?>" width="554" height="738" alt="Collection tile: Nano loyalty card" loading="lazy"></figure>
      </div>
    </div>
  </section>

  <!-- Refurbished banner -->
  <section class="bleed rv" aria-label="Refurbished phones banner">
    <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/great-deals-on-refurbished-phones-nano-t-0ecae0.webp' ) ); ?>" width="1800" height="324" alt="Great Deals on Refurbished Phones: Nano Tech Approved, quality tested and backed by warranty" loading="lazy">
  </section>

  <!-- Products -->
  <section class="band" id="products">
    <div class="wrap">
      <div class="head rv"><h2>Products first</h2><p>Clean shots, bold black labels and honest stock tags.</p></div>
    </div>
    <div class="wall rv" aria-label="Product tiles from the iPhone category">
      <div class="track">
        <div class="tile"><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/iphone-17-6662e2.webp' ) ); ?>" width="360" height="423" alt="iPhone 17"></div><div class="tile"><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/iphone-16-pro-max-cff7ff.webp' ) ); ?>" width="359" height="423" alt="iPhone 16 Pro Max"></div><div class="tile"><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/iphone-16-pro-a2f4c2.webp' ) ); ?>" width="359" height="423" alt="iPhone 16 Pro"></div><div class="tile"><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/iphone-16-plus-694a5f.webp' ) ); ?>" width="360" height="461" alt="iPhone 16 Plus"></div><div class="tile"><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/iphone-15-pro-max-955188.webp' ) ); ?>" width="359" height="461" alt="iPhone 15 Pro Max"></div><div class="tile"><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/iphone-15-plus-bc3947.webp' ) ); ?>" width="359" height="461" alt="iPhone 15 Plus"></div><div class="tile"><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/iphone-15-pro-c86706.webp' ) ); ?>" width="360" height="453" alt="iPhone 15 Pro"></div><div class="tile"><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/iphone-14-pro-max-9de3da.webp' ) ); ?>" width="359" height="453" alt="iPhone 14 Pro Max"></div><div class="tile"><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/iphone-14-pro-max-2301fb.webp' ) ); ?>" width="359" height="453" alt="iPhone 14 Pro Max"></div><div class="tile"><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/iphone-14-pro-7e6d35.webp' ) ); ?>" width="360" height="465" alt="iPhone 14 Pro"></div><div class="tile"><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/iphone-se-3rd-generation-2022-cd4991.webp' ) ); ?>" width="359" height="465" alt="iPhone SE (3rd generation) 2022"></div><div class="tile"><img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/iphone-13-pro-max-230b59.webp' ) ); ?>" width="359" height="465" alt="iPhone 13 Pro Max"></div>
      </div>
    </div>
    <div class="wrap" style="margin-top:clamp(40px,6vw,80px)">
      <div class="annot rv">
        <div class="stage">
          <div class="pane">
            <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/nano-tech-iphone-category-grid-0a8f76.webp' ) ); ?>" width="1218" height="1056" alt="Nano Tech iPhone category grid" loading="lazy">
            <button class="hs" style="left:17.5%;top:35.2%" aria-label="Note 1: black name labels">1<em role="tooltip">Solid black labels name each model.</em></button>
            <button class="hs" style="left:27.4%;top:44.9%" aria-label="Note 2: sold out tag">2<em role="tooltip">A red SOLD OUT tag shows stock before you click.</em></button>
          </div>
          <div class="pane side">
            <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/nano-tech-floating-help-card-with-openin-8f1520.webp' ) ); ?>" width="432" height="435" alt="Nano Tech floating help card with opening hours and a call button" loading="lazy">
            <button class="hs l" style="left:84%;top:88%" aria-label="Note 3: help card">3<em role="tooltip">Opening hours and a one-tap call, always on screen.</em></button>
          </div>
        </div>
        <ol class="legend">
          <li><div><b>Name labels</b><br>A repeatable black rhythm.</div></li>
          <li><div><b>Stock tags</b><br>Sold out stays visible.</div></li>
          <li><div><b>Help pill</b><br>Hours and a call, one tap away.</div></li>
        </ol>
      </div>
    </div>
  </section>

  <!-- Sell -->
  <section class="band dark" id="sell">
    <div class="wrap">
      <div class="head rv"><h2>Trade in, in five fields</h2><p>A short intro, then a focused form.</p></div>
      <div class="sell rv">
        <div class="big"><img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/nano-tech-sell-your-device-page-with-tra-5353b9.webp' ) ); ?>" width="1450" height="1340" alt="Sell Your Device page with introduction and request form" loading="lazy"></div>
        <div class="col">
          <img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/trade-in-illustration-any-eligible-phone-cc2c21.webp' ) ); ?>" width="529" height="297" alt="Illustration: any eligible phone into a new phone" loading="lazy">
          <p class="cap">Email, phone, model, storage and faults. One button: Send Request.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Details -->
  <section class="band paper" id="details">
    <div class="wrap">
      <div class="head rv"><h2>Small details</h2><p>The parts that make a store feel finished.</p></div>
      <div class="details rv">
        <figure class="d1"><div class="box"><img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/header-logo-six-shop-sections-book-repai-b00fd0.webp' ) ); ?>" width="1800" height="78" alt="Header: logo, six shop sections, Book Repair, EN and AR, search, account and bag" loading="lazy"></div><figcaption class="cap">Header: six sections, Book Repair, EN and AR, search, account, bag.</figcaption></figure>
        <figure class="d2"><div class="box"><img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/nano-tech-floating-help-card-with-openin-8f1520.webp' ) ); ?>" width="432" height="435" alt="Floating help card" loading="lazy"></div><figcaption class="cap">Help card with hours and a call button.</figcaption></figure>
        <figure class="d3"><div class="box"><img decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/footer-with-catalogue-links-helpful-link-57fb18.webp' ) ); ?>" width="1523" height="497" alt="Footer with catalogue links, helpful links and both store addresses" loading="lazy"></div><figcaption class="cap">Footer: catalogue, helpful links and both stores.</figcaption></figure>
      </div>
      <div style="margin-top:clamp(40px,6vw,72px)">
        <div class="sw" aria-label="Colours sampled from the live site">
          <div><i style="background:#0e0e0e"></i><b>Ink</b><span>#0E0E0E</span></div>
          <div><i style="background:#222427"></i><b>Charcoal</b><span>#222427</span></div>
          <div><i style="background:#f3f1f0"></i><b>Paper</b><span>#F3F1F0</span></div>
          <div><i style="background:#ffffff"></i><b>White</b><span>#FFFFFF</span></div>
          <div><i style="background:#ec7c78"></i><b>Sold out</b><span>#EC7C78</span></div>
        </div>
        <p class="cap">Platform and stack: <span class="ph">[add, e.g. Shopify theme or custom code]</span></p>
      </div>
    </div>
  </section>

  <!-- Outcome -->
  <section class="band dark" id="outcome">
    <div class="wrap">
      <div class="head rv"><h2>The outcome</h2><p>Add launch results here when you have them.</p></div>
      <div class="out rv">
        <div><div class="n">1</div><div class="l">Store for new, refurbished and accessories</div></div>
        <div><div class="n">1</div><div class="l">Trade-in page with a five-field form</div></div>
        <div><div class="n">1</div><div class="l">Repair button in every header</div></div>
        <div><div class="n">2</div><div class="l">Languages, English and Arabic</div></div>
      </div>
      <p class="cap" style="margin-top:20px"><span class="ph">[Results: orders, trade-in requests, repair bookings, load time]</span></p>
    </div>
  </section>

  <section class="dark cta" style="border-top:1px solid #2a2a2a">
    <div class="wrap">
      <h2>Have a store to put online?</h2>
      <div class="btns">
        <a class="pill" href="#" onclick="go('contact')">Start a project</a>
        <a class="pill ghost" href="https://[your-domain]/work/peak-innovations">Next: Peak Innovations</a>
      </div>
    </div>
  </section>
</main>

<footer class="site">
  <div class="wrap">
    <span>ASAG Creatives</span>
    <span>&copy; <span id="y">2026</span> ASAG Creatives. Nano Tech designs and logo belong to their owner.</span>
    <a href="#" onclick="go('contact')">hello@asagcreatives.com</a>
  </div>
</footer>

</div>

</div>

<div class="pg cs" id="pg-case-7gate" style="background:#0D0B08;color:#F0EBE0">
<div class="cs-nav" style="background:rgba(13,11,8,.92);border-bottom:1px solid rgba(212,175,55,.1)">
  <button class="cs-back" onclick="go('work')" style="color:rgba(240,235,224,.3)" onmouseenter="this.style.color='#D4AF37'" onmouseleave="this.style.color='rgba(240,235,224,.3)'"> Back to Work</button>
  <a href="https://7gatecarrental.com" target="_blank" class="cs-live" style="color:#D4AF37;border-color:rgba(212,175,55,.28)" onmouseenter="this.style.background='rgba(212,175,55,.07)'" onmouseleave="this.style.background='transparent'">Live Site ↗</a>
</div>
<!-- COVER -->
<div class="cs-cover" style="background:linear-gradient(150deg,#0A0800 0%,#110E00 50%,#180F00 100%)">
  <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(212,175,55,.03) 1px,transparent 1px),linear-gradient(90deg,rgba(212,175,55,.03) 1px,transparent 1px);background-size:60px 60px"></div>
  <div style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#D4AF37 0%,#F0D060 50%,#D4AF37 100%)"></div>
  <div style="position:absolute;width:640px;height:640px;border-radius:50%;background:radial-gradient(circle,rgba(212,175,55,.07) 0%,transparent 70%);top:-150px;right:-100px;pointer-events:none"></div>
  <div style="position:absolute;bottom:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,rgba(212,175,55,.2),transparent)"></div>
  <div class="cs-cover-index" style="color:rgba(212,175,55,.6)">Case Study — 03</div>
  <div class="cs-tags">
    <span class="cs-tag" style="color:#D4AF37;border-color:rgba(212,175,55,.28)">Luxury Automotive</span>
    <span class="cs-tag" style="color:rgba(240,235,224,.38);border-color:rgba(240,235,224,.1)">Dubai · Abu Dhabi · UAE</span>
    <span class="cs-tag" style="color:rgba(240,235,224,.38);border-color:rgba(240,235,224,.1)">Full-Service · 6 Deliverables</span>
  </div>
  <div class="cs-name" style="color:#F0EBE0">7 Gate<br>Car <span style="color:#D4AF37">Rental</span></div>
  <div class="cs-meta-row" style="border-top-color:rgba(212,175,55,.1)">
    <div class="cs-meta-item" style="border-right-color:rgba(212,175,55,.08)"><div class="cs-ml" style="color:rgba(212,175,55,.55)">Industry</div><div class="cs-mv">Luxury Car Rental · UAE</div></div>
    <div class="cs-meta-item" style="border-right-color:rgba(212,175,55,.08)"><div class="cs-ml" style="color:rgba(212,175,55,.55)">Location</div><div class="cs-mv">Business Bay, Dubai</div></div>
    <div class="cs-meta-item" style="border-right-color:rgba(212,175,55,.08)"><div class="cs-ml" style="color:rgba(212,175,55,.55)">Platform</div><div class="cs-mv">WordPress + WooCommerce + Elementor</div></div>
    <div class="cs-meta-item"><div class="cs-ml" style="color:rgba(212,175,55,.55)">Website</div><div class="cs-mv">7gatecarrental.com</div></div>
  </div>
</div>
<!-- STATS -->
<div class="cs-stats" style="background:#110E00;border-bottom:1px solid rgba(212,175,55,.08)">
  <div class="cs-stat" style="border-right-color:rgba(212,175,55,.08)"><div class="cs-stat-l" style="color:rgba(212,175,55,.5)">Car Brands Listed</div><div class="cs-stat-v" style="color:#F0EBE0">17</div><div class="cs-stat-s" style="color:rgba(240,235,224,.35)">Audi to Volkswagen — full fleet</div></div>
  <div class="cs-stat" style="border-right-color:rgba(212,175,55,.08)"><div class="cs-stat-l" style="color:rgba(212,175,55,.5)">Deliverables</div><div class="cs-stat-v" style="color:#F0EBE0">6</div><div class="cs-stat-s" style="color:rgba(240,235,224,.35)">Brand to web to marketing</div></div>
  <div class="cs-stat" style="border-right-color:rgba(212,175,55,.08)"><div class="cs-stat-l" style="color:rgba(212,175,55,.5)">Markets</div><div class="cs-stat-v" style="color:#F0EBE0">2</div><div class="cs-stat-s" style="color:rgba(240,235,224,.35)">Dubai & Abu Dhabi</div></div>
  <div class="cs-stat"><div class="cs-stat-l" style="color:rgba(212,175,55,.5)">Engagement</div><div class="cs-stat-v" style="color:#F0EBE0">Ret.</div><div class="cs-stat-s" style="color:rgba(240,235,224,.35)">Ongoing hosting & marketing</div></div>
</div>
<!-- SERVICES -->
<div class="cs-sec" style="background:#0D0B08;border-bottom-color:rgba(212,175,55,.07)">
  <div class="cs-sec-index" style="color:rgba(212,175,55,.6)">01 · Services Delivered</div>
  <h2 class="cs-sec-h" style="color:#F0EBE0">Six deliverables.<br><span style="color:#D4AF37">One luxury brand.</span></h2>
  <div class="cs-svc-grid" style="background:rgba(212,175,55,.04);margin-top:52px">
    <div class="cs-svc-item" style="background:#0D0B08"><div class="cs-svc-num" style="color:#D4AF37">01</div><div class="cs-svc-body"><div class="cs-svc-title" style="color:#F0EBE0">Branding</div><p class="cs-svc-desc" style="color:rgba(240,235,224,.45)">Complete luxury brand identity — logomark, gold-on-black colour system, typographic hierarchy, and brand guidelines positioning 7 Gate as Business Bay Dubai's definitive prestige rental experience. Tagline: "Luxury cars tailored for you."</p><div class="cs-svc-tags"><span class="cs-svc-tag" style="color:#D4AF37;border-color:rgba(212,175,55,.25)">Logo Design</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">Gold Palette</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">Brand Guidelines</span></div></div></div>
    <div class="cs-svc-item" style="background:#0D0B08"><div class="cs-svc-num" style="color:#D4AF37">02</div><div class="cs-svc-body"><div class="cs-svc-title" style="color:#F0EBE0">WordPress Website + Custom Data</div><p class="cs-svc-desc" style="color:rgba(240,235,224,.45)">Full WordPress build using the car-rental theme with WooCommerce + Elementor. Custom vehicle catalogue covering all 17 marques — Audi, BMW, Changan, Ferrari, Geely, GMC, Honda, Hyundai, Jetour, KIA, Lamborghini, Land Rover, Mercedes, Mini, Nissan, Porsche, and Volkswagen. Category pages: Economy, Luxury, Sports, SUV, Exotic.</p><div class="cs-svc-tags"><span class="cs-svc-tag" style="color:#D4AF37;border-color:rgba(212,175,55,.25)">WordPress</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">WooCommerce</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">17 Marques</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">5 Categories</span></div></div></div>
    <div class="cs-svc-item" style="background:#0D0B08"><div class="cs-svc-num" style="color:#D4AF37">03</div><div class="cs-svc-body"><div class="cs-svc-title" style="color:#F0EBE0">Design System</div><p class="cs-svc-desc" style="color:rgba(240,235,224,.45)">Luxury-grade Figma design system covering web components, social media templates, vehicle showcase cards, proposal documents, and print materials — all rooted in the gold-on-black palette that signals premium positioning across every customer touchpoint.</p><div class="cs-svc-tags"><span class="cs-svc-tag" style="color:#D4AF37;border-color:rgba(212,175,55,.25)">Figma System</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">Vehicle Cards</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">Social Templates</span></div></div></div>
    <div class="cs-svc-item" style="background:#0D0B08"><div class="cs-svc-num" style="color:#D4AF37">04</div><div class="cs-svc-body"><div class="cs-svc-title" style="color:#F0EBE0">Social Media Designs</div><p class="cs-svc-desc" style="color:rgba(240,235,224,.45)">Premium Instagram and Facebook creative — vehicle showcases for all 17 marques, Ramadan Special offers (10% discount), long-term rental promotions, loyalty programme content, VIP transfer service highlights, and reusable Story templates.</p><div class="cs-svc-tags"><span class="cs-svc-tag" style="color:#D4AF37;border-color:rgba(212,175,55,.25)">Instagram</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">Facebook</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">Ramadan Campaigns</span></div></div></div>
    <div class="cs-svc-item" style="background:#0D0B08"><div class="cs-svc-num" style="color:#D4AF37">05</div><div class="cs-svc-body"><div class="cs-svc-title" style="color:#F0EBE0">Marketing & Ads</div><p class="cs-svc-desc" style="color:rgba(240,235,224,.45)">Meta and Google campaigns targeting Dubai and Abu Dhabi tourists, business travellers, and UAE residents seeking daily luxury hire, airport transfers, VIP transfers, and long-term rentals with up to 10% off for extended bookings.</p><div class="cs-svc-tags"><span class="cs-svc-tag" style="color:#D4AF37;border-color:rgba(212,175,55,.25)">Meta Ads</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">Google Ads</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">Airport Transfer</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">VIP Transfer</span></div></div></div>
    <div class="cs-svc-item" style="background:#0D0B08"><div class="cs-svc-num" style="color:#D4AF37">06</div><div class="cs-svc-body"><div class="cs-svc-title" style="color:#F0EBE0">SEO + Hosting & Maintenance</div><p class="cs-svc-desc" style="color:rgba(240,235,224,.45)">Technical SEO targeting luxury car rental searches across Dubai and Abu Dhabi — schema markup, speed optimisation, Arabic market keywords. Ongoing managed WordPress hosting, security monitoring, Google Merchant integration, and monthly maintenance.</p><div class="cs-svc-tags"><span class="cs-svc-tag" style="color:#D4AF37;border-color:rgba(212,175,55,.25)">Dubai SEO</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">Managed Hosting</span><span class="cs-svc-tag" style="color:rgba(240,235,224,.4);border-color:rgba(240,235,224,.1)">Monthly Maintenance</span></div></div></div>
  </div>
</div>
<!-- PALETTE -->
<div class="cs-sec" style="background:#110E00;border-bottom-color:rgba(212,175,55,.07)">
  <div class="cs-sec-index" style="color:rgba(212,175,55,.6)">02 · Brand Colour System</div>
  <h2 class="cs-sec-h" style="color:#F0EBE0">Gold on black.<br><span style="color:#D4AF37">Luxury distilled.</span></h2>
  <div class="cs-pal-row" style="margin-top:48px">
    <div class="cs-swatch" style="background:#D4AF37;flex:2.5"><div class="cs-swatch-name" style="color:rgba(13,11,8,.6)">Prestige Gold — Primary</div><div class="cs-swatch-hex" style="color:rgba(13,11,8,.45)">#D4AF37</div></div>
    <div class="cs-swatch" style="background:#F0D060"><div class="cs-swatch-name" style="color:rgba(13,11,8,.55)">Gold Highlight</div><div class="cs-swatch-hex" style="color:rgba(13,11,8,.4)">#F0D060</div></div>
    <div class="cs-swatch" style="background:#0D0B08;border:1px solid rgba(212,175,55,.12)"><div class="cs-swatch-name" style="color:rgba(240,235,224,.5)">Near-Black Warm</div><div class="cs-swatch-hex" style="color:rgba(240,235,224,.38)">#0D0B08</div></div>
    <div class="cs-swatch" style="background:#1A1600"><div class="cs-swatch-name" style="color:rgba(240,235,224,.5)">Dark Gold Surface</div><div class="cs-swatch-hex" style="color:rgba(240,235,224,.35)">#1A1600</div></div>
    <div class="cs-swatch" style="background:#F0EBE0"><div class="cs-swatch-name" style="color:rgba(13,11,8,.55)">Cream Text</div><div class="cs-swatch-hex" style="color:rgba(13,11,8,.4)">#F0EBE0</div></div>
  </div>
  <div class="cs-type-grid">
    <div class="cs-type-item" style="background:#0D0B08"><div class="cs-type-specimen" style="font-family:'Unbounded',sans-serif;font-size:clamp(52px,8vw,96px);color:#D4AF37">Aa</div><div class="cs-type-label" style="color:rgba(212,175,55,.55)">Display · Headings</div><div class="cs-type-name" style="color:rgba(240,235,224,.38)">Unbounded — Authoritative, Prestigious, Commanding</div></div>
    <div class="cs-type-item" style="background:#110E00"><div class="cs-type-specimen" style="font-family:'Outfit',sans-serif;font-size:clamp(52px,8vw,96px);font-weight:300;color:rgba(240,235,224,.38)">Aa</div><div class="cs-type-label" style="color:rgba(212,175,55,.45)">Body · Supporting</div><div class="cs-type-name" style="color:rgba(240,235,224,.3)">Outfit Light — Refined, Understated, Elegant</div></div>
  </div>
</div>
<!-- DESKTOP MOCKUP -->
<div class="cs-sec" style="background:#0D0B08;border-bottom-color:rgba(212,175,55,.07)">
  <div class="cs-sec-index" style="color:rgba(212,175,55,.6)">03 · The Website</div>
  <h2 class="cs-sec-h" style="color:#F0EBE0">As premium as<br>the <span style="color:#D4AF37">fleet itself.</span></h2>
  <div class="cs-browser" style="margin-top:48px;border:1px solid rgba(212,175,55,.14)">
    <div class="cs-bar" style="background:#100D00"><div class="cs-dots"><div class="cs-dot" style="background:#FF5F57"></div><div class="cs-dot" style="background:#FEBC2E"></div><div class="cs-dot" style="background:#28C840"></div></div><div class="cs-url-bar" style="background:rgba(212,175,55,.06)"><span class="cs-url-txt" style="color:rgba(212,175,55,.4)">7gatecarrental.com</span></div></div>
    <div class="class="cs-screen" style="background:#0D0B08">
      <!-- REAL NAV -->
      <div style="background:rgba(0,0,0,.6);padding:10px 20px;display:flex;align-items:center;gap:12px;border-bottom:1px solid rgba(212,175,55,.1)">
        <span style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:11px;color:#D4AF37;letter-spacing:.03em">7GATE</span>
        <div style="display:flex;gap:12px;margin-left:auto">
          <span style="font-size:8.5px;color:rgba(240,235,224,.4)">About us</span>
          <span style="font-size:8.5px;color:rgba(240,235,224,.4)">Contact US</span>
          <span style="font-size:8.5px;color:rgba(240,235,224,.4)">All Cars</span>
          <span style="font-size:8.5px;color:rgba(240,235,224,.4)">Brands ▾</span>
        </div>
        <div style="background:#D4AF37;font-family:'Unbounded',sans-serif;font-size:7px;font-weight:700;padding:7px 13px;border-radius:2px;color:#0D0B08;margin-left:8px;white-space:nowrap">Rent Now</div>
      </div>
      <!-- HERO -->
      <div style="padding:36px 20px;background:linear-gradient(145deg,#0D0B08,#1A1300)">
        <div style="font-size:7.5px;font-weight:700;letter-spacing:.12em;color:rgba(212,175,55,.55);text-transform:uppercase;margin-bottom:12px">DUBAI &amp; ABU DHABI · BUSINESS BAY · LUXURY FLEET</div>
        <div style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:clamp(18px,2.8vw,28px);color:#F0EBE0;letter-spacing:-.03em;line-height:1.05;margin-bottom:10px">Luxury in Every Car,<br>Perfection in Every Detail!</div>
        <div style="font-size:9.5px;color:rgba(240,235,224,.45);margin-bottom:20px;letter-spacing:.01em">Comfort &amp; Safety &nbsp;·&nbsp; Airport Transfer &nbsp;·&nbsp; VIP Transfer &nbsp;·&nbsp; Consultation</div>
        <div style="display:flex;gap:8px;margin-bottom:24px">
          <div style="background:#D4AF37;font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;padding:9px 16px;border-radius:2px;color:#0D0B08;white-space:nowrap">Rent A Car</div>
          <div style="border:1px solid rgba(212,175,55,.25);font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;padding:9px 16px;border-radius:2px;color:rgba(212,175,55,.5)">Learn More</div>
        </div>
        <!-- Real fleet categories -->
        <div style="display:flex;gap:6px;flex-wrap:wrap">
          <div style="border:1px solid rgba(212,175,55,.15);border-radius:2px;padding:7px 14px;font-family:'Unbounded',sans-serif;font-size:7.5px;font-weight:700;color:rgba(212,175,55,.6)">Economy</div>
          <div style="border:1px solid rgba(212,175,55,.2);border-radius:2px;padding:7px 14px;font-family:'Unbounded',sans-serif;font-size:7.5px;font-weight:700;color:rgba(212,175,55,.75);background:rgba(212,175,55,.06)">Luxury</div>
          <div style="border:1px solid rgba(212,175,55,.15);border-radius:2px;padding:7px 14px;font-family:'Unbounded',sans-serif;font-size:7.5px;font-weight:700;color:rgba(212,175,55,.6)">Sports</div>
          <div style="border:1px solid rgba(212,175,55,.15);border-radius:2px;padding:7px 14px;font-family:'Unbounded',sans-serif;font-size:7.5px;font-weight:700;color:rgba(212,175,55,.6)">SUV</div>
          <div style="border:1px solid rgba(212,175,55,.15);border-radius:2px;padding:7px 14px;font-family:'Unbounded',sans-serif;font-size:7.5px;font-weight:700;color:rgba(212,175,55,.6)">Exotic</div>
        </div>
      </div>
      <!-- Special offer bar + brands -->
      <div style="background:rgba(212,175,55,.06);border-top:1px solid rgba(212,175,55,.1);padding:10px 20px;display:flex;align-items:center;gap:16px;flex-wrap:wrap">
        <div style="font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;color:#D4AF37">Ramadan Special — 10% Off All Cars</div>
        <div style="width:1px;height:12px;background:rgba(212,175,55,.2)"></div>
        <div style="font-size:8px;color:rgba(240,235,224,.35)">Up to 10% off for Long-Term Bookings</div>
        <div style="margin-left:auto;font-size:7.5px;color:rgba(240,235,224,.3)">+971 56 700 3030 · info@7gatecarrental.com</div>
      </div>
      <!-- Real brands strip -->
      <div style="background:rgba(0,0,0,.3);padding:10px 20px;border-top:1px solid rgba(212,175,55,.06)">
        <div style="font-family:'Unbounded',sans-serif;font-size:6.5px;font-weight:700;letter-spacing:.1em;color:rgba(212,175,55,.4);margin-bottom:7px">OUR BRANDS:</div>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
          <span style="font-size:7.5px;color:rgba(240,235,224,.25)">AUDI</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">BMW</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">CHANGAN</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">FERRARI</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">GEELY</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">GMC</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">HONDA</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">HYUNDAI</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">KIA</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">LAMBORGHINI</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">LAND ROVER</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">MERCEDES</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">MINI</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">NISSAN</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">PORSCHE</span><span style="font-size:7.5px;color:rgba(240,235,224,.25)">VOLKSWAGEN</span>
        </div>
      </div></div>
    </div>
  </div>
</div>
<!-- MOBILE MOCKUP -->

<!-- RESULTS -->
<div class="pg cs" id="pg-case-vann" style="background:#0A1A0C;color:#D8F3DC">
<div class="cs-nav" style="background:rgba(10,26,12,.92);border-bottom:1px solid rgba(64,145,108,.1)">
  <button class="cs-back" onclick="go('work')" style="color:rgba(216,243,220,.3)" onmouseenter="this.style.color='#52B788'" onmouseleave="this.style.color='rgba(216,243,220,.3)'"> Back to Work</button>
  <a href="https://vanntrails.com" target="_blank" class="cs-live" style="color:#52B788;border-color:rgba(82,183,136,.28)" onmouseenter="this.style.background='rgba(82,183,136,.07)'" onmouseleave="this.style.background='transparent'">Live Site ↗</a>
</div>
<!-- COVER -->
<div class="cs-cover" style="background:linear-gradient(150deg,#06100A 0%,#0A180C 50%,#0E1E10 100%)">
  <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(64,145,108,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(64,145,108,.04) 1px,transparent 1px);background-size:60px 60px"></div>
  <div style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#1B4332 0%,#52B788 50%,#1B4332 100%)"></div>
  <div style="position:absolute;width:600px;height:600px;border-radius:50%;background:radial-gradient(circle,rgba(64,145,108,.08) 0%,transparent 70%);top:-140px;right:-100px;pointer-events:none"></div>
  <div style="position:absolute;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(116,198,157,.05) 0%,transparent 70%);bottom:80px;left:60px;pointer-events:none"></div>
  <div class="cs-cover-index" style="color:rgba(82,183,136,.65)">Case Study — 04</div>
  <div class="cs-tags">
    <span class="cs-tag" style="color:#52B788;border-color:rgba(82,183,136,.28)">Safari & Adventure Travel</span>
    <span class="cs-tag" style="color:rgba(216,243,220,.38);border-color:rgba(216,243,220,.1)">Dehradun, India</span>
    <span class="cs-tag" style="color:rgba(216,243,220,.38);border-color:rgba(216,243,220,.1)">Branding + WordPress + Hosting</span>
  </div>
  <div class="cs-name" style="color:#D8F3DC">Vann<span style="color:#52B788">Trails</span></div>
  <div style="font-size:15px;font-style:italic;color:rgba(82,183,136,.65);margin-bottom:32px;font-weight:300;position:relative;z-index:1">"Where the wild leads"</div>
  <div class="cs-meta-row" style="border-top-color:rgba(64,145,108,.1)">
    <div class="cs-meta-item" style="border-right-color:rgba(64,145,108,.08)"><div class="cs-ml" style="color:rgba(82,183,136,.55)">Industry</div><div class="cs-mv">Safari & Adventure Travel</div></div>
    <div class="cs-meta-item" style="border-right-color:rgba(64,145,108,.08)"><div class="cs-ml" style="color:rgba(82,183,136,.55)">Location</div><div class="cs-mv">120 Shakti Colony, Dehradun 248001</div></div>
    <div class="cs-meta-item" style="border-right-color:rgba(64,145,108,.08)"><div class="cs-ml" style="color:rgba(82,183,136,.55)">Platform</div><div class="cs-mv">WordPress + WP Travel Engine + Elementor</div></div>
    <div class="cs-meta-item"><div class="cs-ml" style="color:rgba(82,183,136,.55)">Website</div><div class="cs-mv">vanntrails.com</div></div>
  </div>
</div>
<!-- STATS -->
<div class="cs-stats" style="background:#0E1E10;border-bottom:1px solid rgba(64,145,108,.08)">
  <div class="cs-stat" style="border-right-color:rgba(64,145,108,.08)"><div class="cs-stat-l" style="color:rgba(82,183,136,.5)">Safari Regions</div><div class="cs-stat-v" style="color:#D8F3DC">3+</div><div class="cs-stat-s" style="color:rgba(216,243,220,.35)">Rajaji · Jim Corbett · Dudhwa</div></div>
  <div class="cs-stat" style="border-right-color:rgba(64,145,108,.08)"><div class="cs-stat-l" style="color:rgba(82,183,136,.5)">Trip Types</div><div class="cs-stat-v" style="color:#D8F3DC">8+</div><div class="cs-stat-s" style="color:rgba(216,243,220,.35)">Jungle · Night · Wildlife · Custom</div></div>
  <div class="cs-stat" style="border-right-color:rgba(64,145,108,.08)"><div class="cs-stat-l" style="color:rgba(82,183,136,.5)">Deliverables</div><div class="cs-stat-v" style="color:#D8F3DC">3</div><div class="cs-stat-s" style="color:rgba(216,243,220,.35)">Logo · Branding · WordPress + Hosting</div></div>
  <div class="cs-stat"><div class="cs-stat-l" style="color:rgba(82,183,136,.5)">Contact</div><div class="cs-stat-v" style="color:#D8F3DC">IND</div><div class="cs-stat-s" style="color:rgba(216,243,220,.35)">+91 7814686001 · Mon–Fri 9–9</div></div>
</div>
<!-- SERVICES -->
<div class="cs-sec" style="background:#0A1A0C;border-bottom-color:rgba(64,145,108,.07)">
  <div class="cs-sec-index" style="color:rgba(82,183,136,.65)">01 · Services Delivered</div>
  <h2 class="cs-sec-h" style="color:#D8F3DC">Three deliverables.<br><span style="color:#52B788">One living brand.</span></h2>
  <div class="cs-svc-grid" style="background:rgba(64,145,108,.05);margin-top:52px">
    <div class="cs-svc-item" style="background:#0A1A0C"><div class="cs-svc-num" style="color:#52B788">01</div><div class="cs-svc-body"><div class="cs-svc-title" style="color:#D8F3DC">Logo Design</div><p class="cs-svc-desc" style="color:rgba(216,243,220,.45)">A custom logomark capturing the spirit of VannTrails — organic forms referencing forest canopy, winding trails, and the dynamic energy of the natural world. Delivered across all required formats for digital, print, and vehicle livery applications.</p><div class="cs-svc-tags"><span class="cs-svc-tag" style="color:#52B788;border-color:rgba(82,183,136,.25)">Primary Logo</span><span class="cs-svc-tag" style="color:rgba(216,243,220,.4);border-color:rgba(216,243,220,.1)">Icon Variant</span><span class="cs-svc-tag" style="color:rgba(216,243,220,.4);border-color:rgba(216,243,220,.1)">SVG · PNG · PDF</span><span class="cs-svc-tag" style="color:rgba(216,243,220,.4);border-color:rgba(216,243,220,.1)">Colour + Mono</span></div></div></div>
    <div class="cs-svc-item" style="background:#0A1A0C"><div class="cs-svc-num" style="color:#52B788">02</div><div class="cs-svc-body"><div class="cs-svc-title" style="color:#D8F3DC">Branding</div><p class="cs-svc-desc" style="color:rgba(216,243,220,.45)">Complete brand identity rooted in the landscapes of Uttarakhand — a forest-green and earth-tone colour palette, earthy typography, the "Where the Wild Leads" brand voice, and comprehensive brand guidelines covering digital and physical applications across all touchpoints.</p><div class="cs-svc-tags"><span class="cs-svc-tag" style="color:#52B788;border-color:rgba(82,183,136,.25)">Colour Palette</span><span class="cs-svc-tag" style="color:rgba(216,243,220,.4);border-color:rgba(216,243,220,.1)">Typography System</span><span class="cs-svc-tag" style="color:rgba(216,243,220,.4);border-color:rgba(216,243,220,.1)">Brand Voice</span><span class="cs-svc-tag" style="color:rgba(216,243,220,.4);border-color:rgba(216,243,220,.1)">Guidelines PDF</span></div></div></div>
    <div class="cs-svc-item" style="background:#0A1A0C"><div class="cs-svc-num" style="color:#52B788">03</div><div class="cs-svc-body"><div class="cs-svc-title" style="color:#D8F3DC">WordPress Website + Hosting</div><p class="cs-svc-desc" style="color:rgba(216,243,220,.45)">Full WordPress website built with WP Travel Engine and Elementor — trip explorer, destination pages for Rajaji National Park, Jim Corbett, and Dudhwa, photography galleries, a customer testimonials system, and an enquiry form routing directly to the team at +91 7814686001. Hosted on ASAG's infrastructure with SSL, CDN, and daily backups.</p><div class="cs-svc-tags"><span class="cs-svc-tag" style="color:#52B788;border-color:rgba(82,183,136,.25)">WP Travel Engine</span><span class="cs-svc-tag" style="color:rgba(216,243,220,.4);border-color:rgba(216,243,220,.1)">Elementor</span><span class="cs-svc-tag" style="color:rgba(216,243,220,.4);border-color:rgba(216,243,220,.1)">Photo Galleries</span><span class="cs-svc-tag" style="color:rgba(216,243,220,.4);border-color:rgba(216,243,220,.1)">SSL + CDN + Backups</span></div></div></div>
  </div>
</div>
<!-- PALETTE -->
<div class="cs-sec" style="background:#0E1E10;border-bottom-color:rgba(64,145,108,.07)">
  <div class="cs-sec-index" style="color:rgba(82,183,136,.65)">02 · Brand Colour System</div>
  <h2 class="cs-sec-h" style="color:#D8F3DC">Born from the<br><span style="color:#52B788">forest floor.</span></h2>
  <div class="cs-pal-row" style="margin-top:48px">
    <div class="cs-swatch" style="background:#1B4332;flex:2"><div class="cs-swatch-name" style="color:rgba(216,243,220,.7)">Deep Forest — Dark</div><div class="cs-swatch-hex" style="color:rgba(216,243,220,.5)">#1B4332</div></div>
    <div class="cs-swatch" style="background:#40916C"><div class="cs-swatch-name" style="color:rgba(216,243,220,.8)">Forest Green — Mid</div><div class="cs-swatch-hex" style="color:rgba(216,243,220,.6)">#40916C</div></div>
    <div class="cs-swatch" style="background:#52B788"><div class="cs-swatch-name" style="color:rgba(10,26,12,.6)">Primary — Brand Green</div><div class="cs-swatch-hex" style="color:rgba(10,26,12,.45)">#52B788</div></div>
    <div class="cs-swatch" style="background:#74C69D"><div class="cs-swatch-name" style="color:rgba(10,26,12,.55)">Leaf Bright</div><div class="cs-swatch-hex" style="color:rgba(10,26,12,.4)">#74C69D</div></div>
    <div class="cs-swatch" style="background:#D8F3DC"><div class="cs-swatch-name" style="color:rgba(10,26,12,.55)">Mist Cream</div><div class="cs-swatch-hex" style="color:rgba(10,26,12,.4)">#D8F3DC</div></div>
  </div>
  <div class="cs-type-grid">
    <div class="cs-type-item" style="background:#0A1A0C"><div class="cs-type-specimen" style="font-family:'Unbounded',sans-serif;font-size:clamp(52px,8vw,96px);color:#52B788">Aa</div><div class="cs-type-label" style="color:rgba(82,183,136,.6)">Display · Headings</div><div class="cs-type-name" style="color:rgba(216,243,220,.38)">Unbounded — Adventurous, Bold, Wild</div></div>
    <div class="cs-type-item" style="background:#0E1E10"><div class="cs-type-specimen" style="font-family:'Outfit',sans-serif;font-size:clamp(52px,8vw,96px);font-weight:300;color:rgba(216,243,220,.4)">Aa</div><div class="cs-type-label" style="color:rgba(82,183,136,.5)">Body · Supporting</div><div class="cs-type-name" style="color:rgba(216,243,220,.3)">Outfit Light — Natural, Warm, Inviting</div></div>
  </div>
</div>
<!-- DESKTOP MOCKUP -->
<div class="cs-sec" style="background:#0A1A0C;border-bottom-color:rgba(64,145,108,.07)">
  <div class="cs-sec-index" style="color:rgba(82,183,136,.65)">03 · The Website</div>
  <h2 class="cs-sec-h" style="color:#D8F3DC">Feel the wild<br><span style="color:#52B788">before you arrive.</span></h2>
  <div class="cs-browser" style="margin-top:48px;border:1px solid rgba(64,145,108,.12)">
    <div class="cs-bar" style="background:#162810"><div class="cs-dots"><div class="cs-dot" style="background:#FF5F57"></div><div class="cs-dot" style="background:#FEBC2E"></div><div class="cs-dot" style="background:#28C840"></div></div><div class="cs-url-bar" style="background:rgba(64,145,108,.07)"><span class="cs-url-txt" style="color:rgba(82,183,136,.45)">vanntrails.com</span></div></div>
    <div class="class="cs-screen" style="background:linear-gradient(150deg,#06100A,#0A180C)">
      <!-- REAL NAV -->
      <div style="background:rgba(0,0,0,.5);padding:10px 20px;display:flex;align-items:center;gap:14px;border-bottom:1px solid rgba(82,183,136,.08)">
        <div style="display:flex;align-items:center;gap:4px">
          <span style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:10px;color:#52B788;letter-spacing:-.02em">VANN</span><span style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:10px;color:rgba(216,243,220,.4);letter-spacing:-.02em">TRAILS</span>
        </div>
        <div style="display:flex;gap:12px;margin-left:auto">
          <span style="font-size:8.5px;color:rgba(216,243,220,.38)">Home</span>
          <span style="font-size:8.5px;color:rgba(216,243,220,.38)">About Us</span>
          <span style="font-size:8.5px;color:rgba(216,243,220,.38)">Trip Types</span>
          <span style="font-size:8.5px;color:rgba(216,243,220,.38)">Contact</span>
          <span style="font-size:8.5px;color:rgba(216,243,220,.38)">FAQ's</span>
        </div>
        <div style="background:rgba(82,183,136,.75);font-family:'Unbounded',sans-serif;font-size:7px;font-weight:700;padding:7px 13px;border-radius:2px;color:#060C08;margin-left:8px">Book now</div>
      </div>
      <!-- HERO -->
      <div style="padding:36px 20px 20px">
        <div style="font-size:8px;font-weight:700;letter-spacing:.14em;color:rgba(82,183,136,.6);text-transform:uppercase;margin-bottom:10px;font-family:'Unbounded',sans-serif">WHERE THE WILD LEADS</div>
        <div style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:clamp(18px,2.8vw,28px);color:#D8F3DC;letter-spacing:-.03em;line-height:1.04;margin-bottom:12px">Find Your Perfect<br>Safari Adventure!</div>
        <div style="font-size:9.5px;color:rgba(216,243,220,.42);line-height:1.72;margin-bottom:20px;max-width:380px">Expert-led safaris · Luxury wilderness stays · Tailor-made journeys · Responsible tourism. Rajaji National Park, Jim Corbett, Dudhwa.</div>
        <div style="display:flex;gap:8px;margin-bottom:24px">
          <div style="background:rgba(82,183,136,.75);font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;padding:9px 16px;border-radius:2px;color:#060C08">Explore Package</div>
          <div style="border:1px solid rgba(82,183,136,.2);font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;padding:9px 16px;border-radius:2px;color:rgba(82,183,136,.5)">About Us</div>
        </div>
        <!-- Real trip types -->
        <div style="display:flex;flex-direction:column;gap:8px">
          <div style="background:rgba(82,183,136,.08);border:1px solid rgba(82,183,136,.12);border-radius:3px;padding:12px 14px;display:flex;align-items:center;gap:12px">
            <div style="width:8px;height:8px;border-radius:50%;background:#52B788;flex-shrink:0"></div>
            <div><div style="font-family:'Unbounded',sans-serif;font-size:8.5px;font-weight:700;color:rgba(216,243,220,.8)">Jungle Safari — Rajaji National Park</div><div style="font-size:7.5px;color:rgba(216,243,220,.38);margin-top:2px">Tracking tigers · Half &amp; full day expeditions</div></div>
          </div>
          <div style="background:rgba(82,183,136,.05);border:1px solid rgba(82,183,136,.09);border-radius:3px;padding:12px 14px;display:flex;align-items:center;gap:12px">
            <div style="width:8px;height:8px;border-radius:50%;background:rgba(82,183,136,.5);flex-shrink:0"></div>
            <div><div style="font-family:'Unbounded',sans-serif;font-size:8.5px;font-weight:700;color:rgba(216,243,220,.75)">Wildlife Safari — Jim Corbett &amp; Dudhwa</div><div style="font-size:7.5px;color:rgba(216,243,220,.38);margin-top:2px">Elephant sightings by the river · Expert guides</div></div>
          </div>
          <div style="background:rgba(116,198,157,.04);border:1px solid rgba(116,198,157,.08);border-radius:3px;padding:12px 14px;display:flex;align-items:center;gap:12px">
            <div style="width:8px;height:8px;border-radius:50%;background:rgba(116,198,157,.5);flex-shrink:0"></div>
            <div><div style="font-family:'Unbounded',sans-serif;font-size:8.5px;font-weight:700;color:rgba(216,243,220,.75)">Night Safari — Under the Stars</div><div style="font-size:7.5px;color:rgba(216,243,220,.38);margin-top:2px">Experience the thrill of the wild after dark</div></div>
          </div>
        </div>
      </div>
      <!-- Address strip -->
      <div style="background:rgba(0,0,0,.2);border-top:1px solid rgba(82,183,136,.06);padding:9px 20px;display:flex;gap:16px;flex-wrap:wrap;align-items:center">
        <div style="font-size:8px;color:rgba(216,243,220,.35)">120 Shakti Colony New Cantt Road, Dehradun 248001</div>
        <div style="margin-left:auto;font-size:8px;color:rgba(216,243,220,.3)">+91 7814686001 · Mon–Fri 9:00 am–9:00 pm</div>
      </div></div>
    </div>
  </div>
</div>
<!-- MOBILE -->

<!-- RESULTS -->
<div class="pg cs" id="pg-case-asha" style="background:#120C08;color:#F0E8DC">
<div class="cs-nav" style="background:rgba(18,12,8,.92);border-bottom:1px solid rgba(196,131,58,.1)">
  <button class="cs-back" onclick="go('work')" style="color:rgba(240,232,220,.3)" onmouseenter="this.style.color='#C4833A'" onmouseleave="this.style.color='rgba(240,232,220,.3)'"> Back to Work</button>
  <a href="https://ashalava.com" target="_blank" class="cs-live" style="color:#C4833A;border-color:rgba(196,131,58,.28)" onmouseenter="this.style.background='rgba(196,131,58,.07)'" onmouseleave="this.style.background='transparent'">Live Site ↗</a>
</div>
<!-- COVER -->
<div class="cs-cover" style="background:linear-gradient(150deg,#0E0906 0%,#160D08 50%,#1A1008 100%)">
  <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(196,131,58,.03) 1px,transparent 1px),linear-gradient(90deg,rgba(196,131,58,.03) 1px,transparent 1px);background-size:60px 60px"></div>
  <div style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#C4833A 0%,#E8B070 50%,#C4833A 100%)"></div>
  <div style="position:absolute;width:640px;height:640px;border-radius:50%;background:radial-gradient(circle,rgba(196,131,58,.07) 0%,transparent 70%);top:-150px;right:-100px;pointer-events:none"></div>
  <div style="position:absolute;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(196,131,58,.04) 0%,transparent 70%);bottom:80px;left:60px;pointer-events:none"></div>
  <div class="cs-cover-index" style="color:rgba(196,131,58,.6)">Case Study — 05</div>
  <div style="font-family:'Unbounded',sans-serif;font-size:9px;font-weight:400;letter-spacing:.2em;color:rgba(196,131,58,.5);margin-bottom:16px;position:relative;z-index:1">✦ ART · ANTHROPOLOGY · EMBODIMENT ✦</div>
  <div class="cs-tags">
    <span class="cs-tag" style="color:#C4833A;border-color:rgba(196,131,58,.28)">Creative Arts · Anthropology</span>
    <span class="cs-tag" style="color:rgba(240,232,220,.38);border-color:rgba(240,232,220,.1)">Global — 4 Continents</span>
    <span class="cs-tag" style="color:rgba(240,232,220,.38);border-color:rgba(240,232,220,.1)">WordPress + SEO</span>
  </div>
  <div class="cs-name" style="color:#F0E8DC">Asha<br><span style="color:#C4833A">Lava</span></div>
  <div class="cs-meta-row" style="border-top-color:rgba(196,131,58,.1)">
    <div class="cs-meta-item" style="border-right-color:rgba(196,131,58,.08)"><div class="cs-ml" style="color:rgba(196,131,58,.55)">Founded By</div><div class="cs-mv">Renata Novaes</div></div>
    <div class="cs-meta-item" style="border-right-color:rgba(196,131,58,.08)"><div class="cs-ml" style="color:rgba(196,131,58,.55)">Practice</div><div class="cs-mv">30+ Years · 4 Continents</div></div>
    <div class="cs-meta-item" style="border-right-color:rgba(196,131,58,.08)"><div class="cs-ml" style="color:rgba(196,131,58,.55)">Platform</div><div class="cs-mv">WordPress + Elementor 4.2.4</div></div>
    <div class="cs-meta-item"><div class="cs-ml" style="color:rgba(196,131,58,.55)">Website</div><div class="cs-mv">ashalava.com</div></div>
  </div>
</div>
<!-- STATS -->
<div class="cs-stats" style="background:#1A1008;border-bottom:1px solid rgba(196,131,58,.08)">
  <div class="cs-stat" style="border-right-color:rgba(196,131,58,.08)"><div class="cs-stat-l" style="color:rgba(196,131,58,.5)">Years of Practice</div><div class="cs-stat-v" style="color:#F0E8DC">30+</div><div class="cs-stat-s" style="color:rgba(240,232,220,.35)">Theatre, cinema, movement & research</div></div>
  <div class="cs-stat" style="border-right-color:rgba(196,131,58,.08)"><div class="cs-stat-l" style="color:rgba(196,131,58,.5)">Global Chapters</div><div class="cs-stat-v" style="color:#F0E8DC">7+</div><div class="cs-stat-s" style="color:rgba(240,232,220,.35)">London, Dubai, Bali, Berlin, Portugal…</div></div>
  <div class="cs-stat" style="border-right-color:rgba(196,131,58,.08)"><div class="cs-stat-l" style="color:rgba(196,131,58,.5)">Voices Transformed</div><div class="cs-stat-v" style="color:#F0E8DC">100+</div><div class="cs-stat-s" style="color:rgba(240,232,220,.35)">Artists, founders, hoteliers & visionaries</div></div>
  <div class="cs-stat"><div class="cs-stat-l" style="color:rgba(196,131,58,.5)">Digital Experience</div><div class="cs-stat-v" style="color:#F0E8DC">ASAG</div><div class="cs-stat-s" style="color:rgba(240,232,220,.35)">Designed by ASAG Creatives</div></div>
</div>
<!-- SERVICES -->
<div class="cs-sec" style="background:#120C08;border-bottom-color:rgba(196,131,58,.07)">
  <div class="cs-sec-index" style="color:rgba(196,131,58,.6)">01 · Services Delivered</div>
  <h2 class="cs-sec-h" style="color:#F0E8DC">A sanctuary designed<br><span style="color:#C4833A">to be felt.</span></h2>
  <div class="cs-svc-grid" style="background:rgba(196,131,58,.04);margin-top:52px">
    <div class="cs-svc-item" style="background:#120C08">
      <div class="cs-svc-num" style="color:#C4833A">01</div>
      <div class="cs-svc-body">
        <div class="cs-svc-title" style="color:#F0E8DC">WordPress Website Design</div>
        <p class="cs-svc-desc" style="color:rgba(240,232,220,.45)">An atmospheric, unhurried WordPress website built in Elementor — with full-screen storytelling sections, animated entrance, photo gallery archives, and a visual language drawn from warm ambers and candlelit darks. The site needed to feel like entering a sacred space, not scrolling a portfolio.</p>
        <p class="cs-svc-desc" style="color:rgba(240,232,220,.38)">Pages delivered: About · Practice (Offerings) · Research & Travels · Photography & Poetry · Booking & Contact</p>
        <div class="cs-svc-tags"><span class="cs-svc-tag" style="color:#C4833A;border-color:rgba(196,131,58,.25)">WordPress</span><span class="cs-svc-tag" style="color:rgba(240,232,220,.4);border-color:rgba(240,232,220,.1)">Elementor 4.2.4</span><span class="cs-svc-tag" style="color:rgba(240,232,220,.4);border-color:rgba(240,232,220,.1)">5 Key Pages</span><span class="cs-svc-tag" style="color:rgba(240,232,220,.4);border-color:rgba(240,232,220,.1)">Photo Gallery Archive</span><span class="cs-svc-tag" style="color:rgba(240,232,220,.4);border-color:rgba(240,232,220,.1)">Testimonials System</span></div>
      </div>
    </div>
    <div class="cs-svc-item" style="background:#120C08">
      <div class="cs-svc-num" style="color:#C4833A">02</div>
      <div class="cs-svc-body">
        <div class="cs-svc-title" style="color:#F0E8DC">SEO Optimisation</div>
        <p class="cs-svc-desc" style="color:rgba(240,232,220,.45)">The challenge: making deeply personal creative work discoverable globally without flattening its interiority. An intent-led, technically rigorous SEO strategy reaching the right people — those genuinely seeking transformation — across London, Dubai, Bali, Berlin, Portugal, Barcelona, Riyadh, Copenhagen, Milan, Marrakech, New York, and Amsterdam.</p>
        <div class="cs-svc-tags"><span class="cs-svc-tag" style="color:#C4833A;border-color:rgba(196,131,58,.25)">Somatic Movement</span><span class="cs-svc-tag" style="color:rgba(240,232,220,.4);border-color:rgba(240,232,220,.1)">Embodied Practice</span><span class="cs-svc-tag" style="color:rgba(240,232,220,.4);border-color:rgba(240,232,220,.1)">Creative Mentorship</span><span class="cs-svc-tag" style="color:rgba(240,232,220,.4);border-color:rgba(240,232,220,.1)">Retreat Concept Creation</span><span class="cs-svc-tag" style="color:rgba(240,232,220,.4);border-color:rgba(240,232,220,.1)">Core Web Vitals</span><span class="cs-svc-tag" style="color:rgba(240,232,220,.4);border-color:rgba(240,232,220,.1)">GA4 + GSC Setup</span></div>
      </div>
    </div>
  </div>
</div>
<!-- PALETTE -->
<div class="cs-sec" style="background:#1A1008;border-bottom-color:rgba(196,131,58,.07)">
  <div class="cs-sec-index" style="color:rgba(196,131,58,.6)">02 · Brand Colour System</div>
  <h2 class="cs-sec-h" style="color:#F0E8DC">Warm amber.<br><span style="color:#C4833A">Candlelit dark.</span></h2>
  <div class="cs-pal-row" style="margin-top:48px">
    <div class="cs-swatch" style="background:#C4833A;flex:2.5"><div class="cs-swatch-name" style="color:rgba(18,12,8,.6)">Warm Amber — Primary</div><div class="cs-swatch-hex" style="color:rgba(18,12,8,.45)">#C4833A</div></div>
    <div class="cs-swatch" style="background:#E8B070"><div class="cs-swatch-name" style="color:rgba(18,12,8,.55)">Amber Light</div><div class="cs-swatch-hex" style="color:rgba(18,12,8,.4)">#E8B070</div></div>
    <div class="cs-swatch" style="background:#120C08;border:1px solid rgba(196,131,58,.12)"><div class="cs-swatch-name" style="color:rgba(240,232,220,.5)">Deep Warm Black</div><div class="cs-swatch-hex" style="color:rgba(240,232,220,.38)">#120C08</div></div>
    <div class="cs-swatch" style="background:#1A1008"><div class="cs-swatch-name" style="color:rgba(240,232,220,.5)">Warm Surface</div><div class="cs-swatch-hex" style="color:rgba(240,232,220,.35)">#1A1008</div></div>
    <div class="cs-swatch" style="background:#F0E8DC"><div class="cs-swatch-name" style="color:rgba(18,12,8,.55)">Warm Cream</div><div class="cs-swatch-hex" style="color:rgba(18,12,8,.4)">#F0E8DC</div></div>
  </div>
  <div class="cs-type-grid">
    <div class="cs-type-item" style="background:#120C08">
      <div class="cs-type-specimen" style="font-family:'Unbounded',sans-serif;font-size:clamp(52px,8vw,96px);font-weight:300;color:#C4833A;letter-spacing:.02em">Aa</div>
      <div class="cs-type-label" style="color:rgba(196,131,58,.6)">Display · Light Weight</div>
      <div class="cs-type-name" style="color:rgba(240,232,220,.38)">Unbounded Light — Contemplative, Sacred, Spacious</div>
    </div>
    <div class="cs-type-item" style="background:#1A1008">
      <div class="cs-type-specimen" style="font-family:'Outfit',sans-serif;font-size:clamp(52px,8vw,96px);font-weight:300;color:rgba(240,232,220,.38)">Aa</div>
      <div class="cs-type-label" style="color:rgba(196,131,58,.45)">Body · Supporting</div>
      <div class="cs-type-name" style="color:rgba(240,232,220,.3)">Outfit Light — Flowing, Warm, Welcoming</div>
    </div>
  </div>
</div>
<!-- DESKTOP MOCKUP -->
<div class="cs-sec" style="background:#120C08;border-bottom-color:rgba(196,131,58,.07)">
  <div class="cs-sec-index" style="color:rgba(196,131,58,.6)">03 · The Website</div>
  <h2 class="cs-sec-h" style="color:#F0E8DC">Enter a space.<br><span style="color:#C4833A">Feel something.</span></h2>
  <div class="cs-browser" style="margin-top:48px;border:1px solid rgba(196,131,58,.14)">
    <div class="cs-bar" style="background:#1E1408"><div class="cs-dots"><div class="cs-dot" style="background:#FF5F57"></div><div class="cs-dot" style="background:#FEBC2E"></div><div class="cs-dot" style="background:#28C840"></div></div><div class="cs-url-bar" style="background:rgba(196,131,58,.06)"><span class="cs-url-txt" style="color:rgba(196,131,58,.4)">ashalava.com</span></div></div>
    <div class="class="cs-screen" style="background:linear-gradient(150deg,#0E0906,#160D08,#1A1008)">
      <!-- REAL NAV -->
      <div style="background:rgba(0,0,0,.5);padding:10px 20px;display:flex;align-items:center;gap:12px;border-bottom:1px solid rgba(196,131,58,.08)">
        <span style="font-family:'Unbounded',sans-serif;font-weight:300;font-size:11px;color:#F0E8DC;letter-spacing:.1em">ASHA <span style="color:#C4833A">LAVA</span></span>
        <div style="display:flex;gap:10px;margin-left:auto">
          <span style="font-size:8px;color:rgba(240,232,220,.35)">About</span>
          <span style="font-size:8px;color:rgba(240,232,220,.35)">Practice</span>
          <span style="font-size:8px;color:rgba(240,232,220,.35)">Research &amp; Travels</span>
          <span style="font-size:8px;color:rgba(240,232,220,.35)">Photography &amp; Poetry</span>
          <span style="font-size:8px;color:rgba(240,232,220,.35)">Booking &amp; Contact</span>
        </div>
        <div style="background:rgba(196,131,58,.4);font-family:'Unbounded',sans-serif;font-size:7px;font-weight:700;padding:7px 13px;border-radius:100px;color:#F0E8DC;margin-left:8px;white-space:nowrap">Book a Session</div>
      </div>
      <!-- HERO — centred, ceremonial -->
      <div style="padding:40px 20px;text-align:center;position:relative">
        <div style="position:absolute;inset:0;background:radial-gradient(ellipse 60% 50% at 50% 30%,rgba(196,131,58,.05) 0%,transparent 70%);pointer-events:none"></div>
        <div style="font-family:'Unbounded',sans-serif;font-size:8px;font-weight:400;letter-spacing:.22em;color:rgba(196,131,58,.55);margin-bottom:18px;position:relative">✦ ART · ANTHROPOLOGY · EMBODIMENT ✦</div>
        <div style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:clamp(20px,3.5vw,36px);color:#F0E8DC;line-height:1.02;letter-spacing:-.04em;margin-bottom:8px;position:relative">Asha Lava Universe</div>
        <div style="font-family:'Unbounded',sans-serif;font-weight:300;font-size:clamp(9px,1.4vw,13px);color:#C4833A;letter-spacing:.08em;margin-bottom:8px;position:relative">A Creative Universe</div>
        <div style="font-size:9.5px;color:rgba(240,232,220,.4);max-width:360px;margin:0 auto 20px;line-height:1.75;position:relative">Where Creative Energy Takes Form — an ecosystem born from 30+ years of lived artistic practice and global exploration across four continents.</div>
        <div style="display:flex;justify-content:center;gap:10px;position:relative">
          <div style="background:rgba(196,131,58,.4);font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;padding:9px 20px;border-radius:100px;color:#F0E8DC">Book a Session</div>
          <div style="border:1px solid rgba(196,131,58,.22);font-family:'Unbounded',sans-serif;font-size:8px;font-weight:700;padding:9px 20px;border-radius:100px;color:rgba(196,131,58,.5)">Explore the Universe</div>
        </div>
      </div>
      <!-- Real stats row -->
      <div style="display:grid;grid-template-columns:repeat(3,1fr);border-top:1px solid rgba(196,131,58,.08);background:rgba(0,0,0,.2)">
        <div style="padding:14px;text-align:center;border-right:1px solid rgba(196,131,58,.07)">
          <div style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:20px;color:#C4833A;letter-spacing:-.03em">30+</div>
          <div style="font-family:'Unbounded',sans-serif;font-size:6.5px;font-weight:700;color:rgba(240,232,220,.35);margin-top:3px;letter-spacing:.08em">YEARS OF PRACTICE</div>
        </div>
        <div style="padding:14px;text-align:center;border-right:1px solid rgba(196,131,58,.07)">
          <div style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:20px;color:#C4833A;letter-spacing:-.03em">7+</div>
          <div style="font-family:'Unbounded',sans-serif;font-size:6.5px;font-weight:700;color:rgba(240,232,220,.35);margin-top:3px;letter-spacing:.08em">GLOBAL CHAPTERS</div>
        </div>
        <div style="padding:14px;text-align:center">
          <div style="font-family:'Unbounded',sans-serif;font-weight:900;font-size:20px;color:#C4833A;letter-spacing:-.03em">100+</div>
          <div style="font-family:'Unbounded',sans-serif;font-size:6.5px;font-weight:700;color:rgba(240,232,220,.35);margin-top:3px;letter-spacing:.08em">VOICES TRANSFORMED</div>
        </div>
      </div>
      <!-- Real offerings -->
      <div style="padding:14px 20px;display:grid;grid-template-columns:1fr 1fr;gap:8px;background:rgba(0,0,0,.15)">
        <div style="background:rgba(196,131,58,.07);border:1px solid rgba(196,131,58,.12);border-radius:3px;padding:14px">
          <div style="font-family:'Unbounded',sans-serif;font-size:7.5px;font-weight:700;color:rgba(196,131,58,.7);margin-bottom:6px;letter-spacing:.04em">INDIVIDUAL MENTORSHIP</div>
          <div style="font-size:9px;color:rgba(240,232,220,.4);line-height:1.6">One-to-One Creative &amp; Somatic Practice · Creative Unblocking for artists, practitioners and seekers.</div>
        </div>
        <div style="background:rgba(196,131,58,.05);border:1px solid rgba(196,131,58,.09);border-radius:3px;padding:14px">
          <div style="font-family:'Unbounded',sans-serif;font-size:7.5px;font-weight:700;color:rgba(196,131,58,.65);margin-bottom:6px;letter-spacing:.04em">★ FLAGSHIP · CREATIVE CONCEPT CREATION</div>
          <div style="font-size:9px;color:rgba(240,232,220,.4);line-height:1.6">For founders, hoteliers and visionaries — a transformative creative process unlike any other.</div>
        </div>
      </div>
      <!-- Contact strip -->
      <div style="background:rgba(0,0,0,.2);border-top:1px solid rgba(196,131,58,.06);padding:9px 20px;display:flex;gap:16px;align-items:center">
        <div style="font-size:8px;color:rgba(240,232,220,.3)">@ashalavauniverse</div>
        <div style="font-size:8px;color:rgba(240,232,220,.25)">renatashalava@gmail.com</div>
      </div></div>
    </div>
  </div>
</div>
<!-- MOBILE MOCKUP -->

<!-- RESULTS -->
<div class="pg" id="pg-case-vip">
  <div id="vip-bar" style="height:48px;display:flex;align-items:center;justify-content:space-between;padding:0 32px;background:#000;border-bottom:1px solid rgba(255,255,255,.1)">
    <button onclick="go('work')" style="font-family:'Unbounded',sans-serif;font-size:9px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;background:none;border:none;cursor:pointer;color:rgba(255,255,255,.5);transition:color .2s" onmouseenter="this.style.color='#d4c16c'" onmouseleave="this.style.color='rgba(255,255,255,.5)'">&larr; Back to Work</button>
    <span style="font-family:'Unbounded',sans-serif;font-size:9px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#d4c16c">VIP Numbers</span>
  </div>
  <iframe id="vip-frame" data-src="<?php echo esc_url( get_theme_file_uri( 'assets/case/vip-numbers.html' ) ); ?>" title="VIP Numbers case study" style="display:block;width:100%;height:calc(100vh - 48px);border:0;background:#fff"></iframe>
  
</div>
</div>
</div><!-- /app -->

<!-- ═══ FOOTER ═══ -->
<footer id="gfoot">

<div class="gf-top">
 <div class="gf-cta"><div class="gf-k">Got a project?</div><h3>Tell us what you're building.</h3><a href="#" class="gf-btn" onclick="go('contact');return false">Start a project →</a></div>
 <div class="gf-cols">
  <div class="gf-col"><span class="gf-tag">Menu</span><a href="#" onclick="go('home');return false">Home</a><a href="#" onclick="go('work');return false">Work</a><a href="#" onclick="go('about');return false">About</a><a href="#" onclick="go('process');return false">Process</a><a href="#" onclick="go('blog');return false">Blog</a><a href="#" onclick="go('careers');return false">Careers</a><a href="#" onclick="go('contact');return false">Get in touch</a></div>
  <div class="gf-col"><span class="gf-tag">Services</span><a href="#" onclick="go('svc-brand');return false">Brand &amp; identity</a><a href="#" onclick="go('svc-mkt');return false">Digital marketing</a><a href="#" onclick="go('svc-dev');return false">Web development</a><a href="#" onclick="go('svc-growth');return false">Growth &amp; analytics</a></div>
  <div class="gf-col"><span class="gf-tag">Projects</span><a href="#" onclick="go('case-peak');return false">Peak Innovations</a><a href="#" onclick="go('case-nano');return false">Nano Tech</a><a href="#" onclick="go('case-7gate');return false">7 Gate Car Rental</a><a href="#" onclick="go('case-vann');return false">VannTrails</a><a href="#" onclick="go('case-asha');return false">Asha Lava</a><a href="#" onclick="go('case-vip');return false">VIP Numbers</a></div>
 </div>
</div>
<div class="gf-mark" aria-hidden="true"><span>A</span><span>S</span><span>A</span><span>G</span></div>
<div class="gf-bar"><div class="gf-pr"><span class="gf-trk"><i class="gf-fill" id="gf-fill"></i></span><a href="#" id="gf-lbl" onclick="go('contact');return false">Keep scrolling</a></div><div class="gf-leg"><a href="#" onclick="go('privacy');return false">Privacy</a><a href="#" onclick="go('terms');return false">Terms</a><span>© 2026 ASAG Creatives</span></div></div>
</footer>
