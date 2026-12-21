document.getElementById('y').textContent = new Date().getFullYear();
  (function () {
    var tr = document.querySelector('.track');
    if (tr) { [].slice.call(tr.children).forEach(function (n) { var c = n.cloneNode(true); c.setAttribute('aria-hidden', 'true'); c.querySelector('img').alt = ''; tr.appendChild(c); }); }
    var rv = document.querySelectorAll('.rv');
    if (!('IntersectionObserver' in window)) { rv.forEach(function (e) { e.classList.add('in'); }); return; }
    var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }); }, { threshold: .12 });
    rv.forEach(function (e) { io.observe(e); });
    // chapter highlight
    var links = [].slice.call(document.querySelectorAll('.top nav a')), map = {};
    links.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
    var io2 = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting && map[e.target.id]) { links.forEach(function (a) { a.classList.remove('on'); }); map[e.target.id].classList.add('on'); } }); }, { rootMargin: '-40% 0px -55% 0px' });
    Object.keys(map).forEach(function (id) { var el = document.getElementById(id); if (el) io2.observe(el); });
  })();
