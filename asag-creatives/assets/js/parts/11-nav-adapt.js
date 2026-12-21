(function(){
var nav=document.getElementById('nav');if(!nav)return;
var items=[].slice.call(nav.querySelectorAll('.n-logo,.n-links>li>a,.n-cta,.hambg')),orb=nav.querySelector('.n-orb'),cta=nav.querySelector('.n-cta');
function rgb(s){var m=s.match(/rgba?\(([^)]+)\)/);if(!m)return null;var p=m[1].split(',').map(parseFloat);return[p[0],p[1],p[2],p.length>3?p[3]:1];}
function under(x,y){
 var nb=rgb(getComputedStyle(nav).backgroundColor);if(nb&&nb[3]>.6)return nb;
 var els=document.elementsFromPoint(x,y);
 for(var i=0;i<els.length;i++){var e=els[i];if(nav.contains(e)||e.id==='intro')continue;if(e.tagName==='CANVAS'&&e.style.position==='fixed')continue;
  for(var c=e;c&&c!==document.documentElement;c=c.parentElement){var b=rgb(getComputedStyle(c).backgroundColor);if(b&&b[3]>.6)return b;}}
 return[14,14,17,1];}
function tone(b){return(.2126*b[0]+.7152*b[1]+.0722*b[2])/255>.6?'d':'l';}
function kind(b){if(b[2]>150&&b[2]>b[0]*1.5&&b[2]>b[1]*1.2)return'bl';if(b[1]>150&&b[0]>120&&b[2]<110)return'lm';return'';}
function mid(el){var r=el.getBoundingClientRect();return r.width?[r.left+r.width/2,r.top+r.height/2]:null;}
function update(){
 if(getComputedStyle(nav).display==='none')return;
 items.forEach(function(el){var m=mid(el);if(!m)return;var b=under(m[0],m[1]);el.dataset.tn=tone(b);if(el===cta)el.dataset.k=kind(b);});
 var o=mid(orb);if(o)orb.dataset.k=kind(under(o[0],o[1]));}
var q=false;addEventListener('scroll',function(){if(!q){q=true;requestAnimationFrame(function(){q=false;update();});}},{passive:true});
addEventListener('resize',update);setInterval(function(){if(!document.hidden)update();},250);update();
})();
