(function(){
var rm=matchMedia('(prefers-reduced-motion:reduce)').matches;
var real=window.go,busy=false;window.__go0=real;
var pc=document.createElement('canvas');pc.style.cssText='position:fixed;left:0;top:0;width:100%;height:100%;z-index:10000;pointer-events:none;display:none';document.body.appendChild(pc);
var px=pc.getContext('2d'),PW0,PH0,DPR=Math.min(devicePixelRatio||1,1.5),SP=24;
function psz(){PW0=innerWidth;PH0=innerHeight;pc.width=PW0*DPR;pc.height=PH0*DPR;px.setTransform(DPR,0,0,DPR,0,0);}psz();addEventListener('resize',psz);
function lp(a,b,t){return a+(b-a)*t;}
function pcol(t,a){return 'rgba('+Math.round(lp(197,31,t))+','+Math.round(lp(212,79,t))+','+Math.round(lp(0,255,t))+','+a.toFixed(2)+')';}
function pdraw(u,mode,t){
 px.clearRect(0,0,PW0,PH0);
 var band=PW0*.38,F,g,i,j,x0,y0,a,cr,x,y,c,cols=Math.ceil(PW0/SP)+2,rows=Math.ceil(PH0/SP)+2;
 if(mode==0){F=u*(PW0+band);g=px.createLinearGradient(F,0,F-band,0);}else{F=-band+u*(PW0+band);g=px.createLinearGradient(F,0,F+band,0);}
 g.addColorStop(0,'rgba(7,10,28,0)');g.addColorStop(1,'rgba(7,10,28,1)');
 px.fillStyle='rgb(7,10,28)';
 if(mode==0){if(F-band>0)px.fillRect(0,0,F-band,PH0);px.fillStyle=g;px.fillRect(F-band,0,band,PH0);}
 else{if(F+band<PW0)px.fillRect(F+band,0,PW0-(F+band)+2,PH0);px.fillStyle=g;px.fillRect(F,0,band,PH0);}
 for(j=0;j<rows;j++)for(i=0;i<cols;i++){
  x0=i*SP;y0=j*SP;a=mode==0?(F-x0)/band:(x0-F)/band;a=a<0?0:a>1?1:a;if(a<.01)continue;
  cr=a*(1-a)*4;x=x0+cr*20;y=y0+Math.sin(y0*.03+x0*.012+t*3)*cr*16+Math.sin(x0*.02+t*2)*2;c=Math.min(1,x/PW0+cr*.15);
  px.fillStyle=pcol(c,Math.min(1,.22*a+cr*.85));px.beginPath();px.arc(x,y,.9+a*.5+cr*2.4,0,6.283);px.fill();
 }
}
function runPW(cb){pc.style.display='block';var t0=performance.now(),IN=700,OUT=700,did=false;
 (function f(now){var e=now-t0,m=e<IN?0:1,u=m?(e-IN)/OUT:e/IN;u=Math.max(0,Math.min(1,u));u=u*u*(3-2*u);
  if(m&&!did){did=true;cb();}
  pdraw(u,m,e/1000);
  if(e<IN+OUT)requestAnimationFrame(f);else{pc.style.display='none';busy=false;}
 })(t0);}
window.go=function(p){if(busy||rm){real(p);return;}busy=true;runPW(function(){real(p);});};
var c=document.getElementById('wk-clock'),f=new Intl.DateTimeFormat('en-GB',{timeZone:'Europe/London',hour:'2-digit',minute:'2-digit',second:'2-digit'});
function tick(){if(c)c.textContent='London '+f.format(new Date());}tick();setInterval(tick,1000);
var pv=document.getElementById('wk-prev'),pi=document.getElementById('wk-prev-in'),x=0,y=0,tx=0,ty=0;
document.addEventListener('mousemove',function(e){tx=e.clientX;ty=e.clientY;});
if(!rm)(function loop(){var dx=tx-x;x+=dx*.14;y+=(ty-y)*.14;if(pv)pv.style.transform='translate3d('+(x+24)+'px,'+(y-90)+'px,0) rotate('+Math.max(-8,Math.min(8,dx*.05))+'deg)';requestAnimationFrame(loop);})();
var ac=null,snd=false,b=document.getElementById('wk-snd');
if(b)b.addEventListener('click',function(){snd=!snd;b.textContent='Sound: '+(snd?'On':'Off');if(snd&&!ac)ac=new(window.AudioContext||window.webkitAudioContext)();});
function blip(fr){if(!snd||!ac)return;var o=ac.createOscillator(),g=ac.createGain();o.frequency.value=fr;g.gain.value=.03;o.connect(g);g.connect(ac.destination);o.start();g.gain.exponentialRampToValueAtTime(.0001,ac.currentTime+.08);o.stop(ac.currentTime+.09);}
document.querySelectorAll('.wk-list a').forEach(function(a,i){
 a.addEventListener('mouseenter',function(){pi.style.background=a.dataset.bg;pi.style.color=a.dataset.fg;pi.textContent=a.querySelector('.wk-n').textContent;pv.style.opacity=1;blip(360+i*70);});
 a.addEventListener('mouseleave',function(){pv.style.opacity=0;});
});
document.querySelectorAll('.btn-lm,.n-cta').forEach(function(el){
 el.addEventListener('mousemove',function(e){var r=el.getBoundingClientRect();el.style.transform='translate('+((e.clientX-r.left-r.width/2)*.18)+'px,'+((e.clientY-r.top-r.height/2)*.3)+'px)';});
 el.addEventListener('mouseleave',function(){el.style.transform='';});
});
var hl=document.querySelectorAll('.hero-h1 .ln');
if(!rm)document.addEventListener('mousemove',function(e){var mx=e.clientX/innerWidth-.5;hl.forEach(function(l,i){l.style.transform='translateX('+(mx*(14+i*10))+'px)';});});
})();
