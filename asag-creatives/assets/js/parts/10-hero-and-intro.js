(function(){var rm=matchMedia('(prefers-reduced-motion:reduce)').matches;
var c=document.getElementById('hv-dots'),sec=document.querySelector('.hero-sec');
if(c&&sec){var x=c.getContext('2d'),W=0,H=0,mx=-999,my=-999,S=matchMedia('(max-width:700px)').matches?26:30,DPR=Math.min(devicePixelRatio||1,2),T0=performance.now(),vis=true;
 function rs(){W=sec.clientWidth;H=sec.clientHeight;c.width=W*DPR;c.height=H*DPR;x.setTransform(DPR,0,0,DPR,0,0);}rs();addEventListener('resize',rs);
 if('IntersectionObserver' in window)new IntersectionObserver(function(e){vis=e[0].isIntersecting;}).observe(sec);
 sec.addEventListener('mousemove',function(e){var r=sec.getBoundingClientRect();mx=e.clientX-r.left;my=e.clientY-r.top;});sec.addEventListener('mouseleave',function(){mx=my=-999;});
 (function d(now){if(vis&&sec.offsetParent!==null){if(W!==sec.clientWidth||H!==sec.clientHeight)rs();
  var t=rm?0:(now-T0)/1000,cols=Math.ceil(W/S)+2,rows=Math.ceil(H/S)+2,i,j,x0,y0,w,xx,y,s,dx,dy,q,cc,al;x.clearRect(0,0,W,H);
  for(j=0;j<rows;j++)for(i=0;i<cols;i++){x0=i*S;y0=j*S;
   w=Math.sin(x0*.0075+t*.9+y0*.004)+Math.sin(y0*.011-t*.7+x0*.003)*.8+Math.sin((x0+y0)*.005+t*.5)*.6;
   xx=x0+Math.cos(y0*.01+t*.6)*9;y=y0+w*26;dx=xx-mx;dy=y-my;q=Math.max(0,1-Math.sqrt(dx*dx+dy*dy)/220);y-=q*q*34;
   s=.5+w/4.8;cc=Math.min(1,Math.max(0,xx/W+(s-.5)*.3));al=Math.min(1,(.16+s*.5)*(.4+.6*xx/W)+q*.55);
   x.fillStyle='rgba('+Math.round(197-166*cc)+','+Math.round(212-133*cc)+','+Math.round(255*cc)+','+al.toFixed(2)+')';
   x.beginPath();x.arc(xx,y,.9+s*1.7+q*3,0,6.283);x.fill();}}
  requestAnimationFrame(d);})(T0);}
var el=document.getElementById('intro');if(!el)return;if(rm){el.remove();return;}

var Wd=document.getElementById('in-w'),L=document.getElementById('in-l'),n=document.getElementById('in-n'),b=document.getElementById('in-b'),SS=document.getElementById('in-s'),sub=document.getElementById('in-sub');
for(var i=0;i<8;i++){var s=document.createElement('i');s.style.top=(i*12.5)+'vh';s.style.setProperty('--i',i);s.style.setProperty('--s',i%2?1:-1);SS.appendChild(s);}
function set(t,l){Wd.textContent=t;Wd.dataset.t=t;if(l)L.textContent=l;}
['BRAND','MARKETING','WEB','GROWTH'].forEach(function(w,i){setTimeout(function(){set(w,'Loading '+w.toLowerCase());el.className=i%2?'fl2':'fl1';setTimeout(function(){el.className='';},90);},350+i*320);});
setTimeout(function(){set('ASAG','Studio ready');sub.textContent='CREATIVES — LONDON';Wd.classList.add('heavy');setTimeout(function(){Wd.classList.remove('heavy');},450);},1750);
var t0=performance.now();(function tick(now){var q=Math.min(1,(now-t0)/2300);n.textContent=String(Math.round(q*100)).padStart(3,'0');b.style.width=(q*100)+'%';if(q<1)requestAnimationFrame(tick);})(t0);
setTimeout(function(){el.classList.add('tear');setTimeout(function(){if(window.__go0)window.__go0('home');else{var ph=document.getElementById('pg-home');if(ph)ph.classList.add('on');}},180);setTimeout(function(){el.remove();document.body.style.overflow='';},1200);},2500);
})();
