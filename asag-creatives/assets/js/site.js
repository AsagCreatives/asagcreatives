document.getElementById('y').textContent = new Date().getFullYear();
;

(function(){
  var y = document.getElementById('y');
  if(y) y.textContent = new Date().getFullYear();
})();

;
document.documentElement.classList.add('js');
;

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

;

(function(){
  var y = document.getElementById('y');
  if(y) y.textContent = new Date().getFullYear();
})();

;

// ══════════════════ CURSOR ══════════════════
const cd=document.getElementById('cur-d'), cr=document.getElementById('cur-r');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;});
(function ac(){rx+=(mx-rx)*.1;ry+=(my-ry)*.1;cd.style.left=mx+'px';cd.style.top=my+'px';cr.style.left=rx+'px';cr.style.top=ry+'px';requestAnimationFrame(ac);})();
document.querySelectorAll('a,button,.hwk,.bc,.pf-i,.tm-c,.jb-i,.wf-b,.csc,.fsc,.hsvc').forEach(el=>{
  el.addEventListener('mouseenter',()=>document.body.classList.add('ch'));
  el.addEventListener('mouseleave',()=>document.body.classList.remove('ch'));
});

// ══════════════════ NAV ══════════════════
window.addEventListener('scroll',()=>document.getElementById('nav').classList.toggle('sk',scrollY>50));
function openMob(){document.getElementById('mobnav').classList.add('op');}
function closeMob(){document.getElementById('mobnav').classList.remove('op');}

// ══════════════════ ROUTER ══════════════════
function loadVip(){
  const f=document.getElementById('vip-frame');
  if(f&&!f.dataset.ready){f.dataset.ready='1';f.src=f.dataset.src;}
}
function go(page){
  document.querySelectorAll('.pg').forEach(p=>p.classList.remove('on'));
  document.body.classList.toggle('in-vip',page==='case-vip');document.body.classList.toggle('in-case',page.indexOf('case-')===0);
  if(page==='case-vip')loadVip();
  const t=document.getElementById('pg-'+page);
  if(t){t.classList.add('on');window.scrollTo({top:0,behavior:'instant'});initRV();initCU();}
  document.querySelectorAll('[data-pg]').forEach(a=>a.classList.toggle('act',a.dataset.pg===page));
  // show/hide footer
  const noFoot=['contact','case-peak','case-nano','case-7gate','case-vann','case-asha','case-vip'];
  document.getElementById('gfoot').style.display=noFoot.includes(page)?'none':'';
  // re-attach cursor hover for case study page buttons
  document.querySelectorAll('.pg.on a, .pg.on button').forEach(el=>{
    el.addEventListener('mouseenter',()=>document.body.classList.add('ch'));
    el.addEventListener('mouseleave',()=>document.body.classList.remove('ch'));
  });
}

// ══════════════════ REVEAL ══════════════════
function initRV(){
  const obs=new IntersectionObserver(entries=>{entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('on');obs.unobserve(e.target);}});},{threshold:.08,rootMargin:'0px 0px -40px 0px'});
  document.querySelectorAll('.pg.on .rv:not(.on)').forEach(el=>obs.observe(el));
}
initRV();

// ══════════════════ COUNT UP ══════════════════
function initCU(){
  const obs=new IntersectionObserver(entries=>{entries.forEach(e=>{if(!e.isIntersecting)return;const el=e.target;el.classList.add('done');const t=+el.dataset.t;let c=0;const s=t/55;const ti=setInterval(()=>{c+=s;if(c>=t){c=t;clearInterval(ti);}el.textContent=Math.floor(c);},22);obs.unobserve(el);});},{threshold:.5});
  document.querySelectorAll('.pg.on .cu:not(.done)').forEach(el=>obs.observe(el));
}
initCU();

// ══════════════════ PORTFOLIO FILTER ══════════════════
function filterPF(btn,cat){
  document.querySelectorAll('.wf-b').forEach(b=>b.classList.remove('on'));btn.classList.add('on');
  document.querySelectorAll('.pf-i').forEach(i=>{
    const cats=(i.dataset.cat||'').split(' ');
    i.style.display=(cat==='all'||cats.includes(cat))?'':'none';
    // wide class for full-width on 2-col only when visible
    if(cat==='all'){i.classList.toggle('wide',i.id==='proj-peak'||i.hasAttribute('data-wide'));}
    else{i.classList.remove('wide');}
  });
}

// ══════════════════ FORM ══════════════════
function submitForm(btn){
  btn.textContent='Sending...';btn.style.opacity='.6';
  setTimeout(()=>{btn.textContent='✓ Sent! We\'ll be in touch within 24hrs.';btn.style.background='var(--bl)';btn.style.color='#fff';btn.style.opacity='1';},1600);
}

// ══════════════════ HERO FLUID (WebGL) ══════════════════
(function(){
  const canvas=document.getElementById('hero-canvas');
  const rcvs=document.getElementById('rings-cvs');
  if(!canvas)return;
  const gl=canvas.getContext('webgl')||canvas.getContext('experimental-webgl');
  if(!gl){canvas.style.display='none';return;}

  let W,H;
  function rsz(){W=canvas.width=canvas.offsetWidth;H=canvas.height=canvas.offsetHeight;rcvs.width=W;rcvs.height=H;}
  rsz();
  window.addEventListener('resize',()=>{rsz();initFB();});

  const SIM=192;
  function mkShader(t,s){const sh=gl.createShader(t);gl.shaderSource(sh,s);gl.compileShader(sh);return sh;}
  function mkProg(vs,fs){const p=gl.createProgram();gl.attachShader(p,mkShader(gl.VERTEX_SHADER,vs));gl.attachShader(p,mkShader(gl.FRAGMENT_SHADER,fs));gl.linkProgram(p);return p;}
  const VS=`attribute vec2 p;varying vec2 uv;void main(){uv=(p+1.0)*.5;gl_Position=vec4(p,0,1);}`;
  const advFS=`precision highp float;uniform sampler2D uV,uS;uniform vec2 uT;uniform float uDt,uDs;varying vec2 uv;void main(){vec2 v=texture2D(uV,uv).xy;vec2 p=uv-uDt*v*uT;gl_FragColor=uDs*texture2D(uS,p);}`;
  const divFS=`precision highp float;uniform sampler2D uV;uniform vec2 uT;varying vec2 uv;void main(){float L=texture2D(uV,uv-vec2(uT.x,0)).x,R=texture2D(uV,uv+vec2(uT.x,0)).x,T=texture2D(uV,uv+vec2(0,uT.y)).y,B=texture2D(uV,uv-vec2(0,uT.y)).y;gl_FragColor=vec4(.5*(R-L+T-B),0,0,1);}`;
  const pFS=`precision highp float;uniform sampler2D uP,uD;uniform vec2 uT;varying vec2 uv;void main(){float L=texture2D(uP,uv-vec2(uT.x,0)).x,R=texture2D(uP,uv+vec2(uT.x,0)).x,T=texture2D(uP,uv+vec2(0,uT.y)).x,B=texture2D(uP,uv-vec2(0,uT.y)).x,d=texture2D(uD,uv).x;gl_FragColor=vec4((L+R+T+B-d)*.25,0,0,1);}`;
  const gsFS=`precision highp float;uniform sampler2D uP,uV;uniform vec2 uT;varying vec2 uv;void main(){float L=texture2D(uP,uv-vec2(uT.x,0)).x,R=texture2D(uP,uv+vec2(uT.x,0)).x,T=texture2D(uP,uv+vec2(0,uT.y)).x,B=texture2D(uP,uv-vec2(0,uT.y)).x;vec2 v=texture2D(uV,uv).xy;v-=vec2(R-L,T-B)*.5;gl_FragColor=vec4(v,0,1);}`;
  const spFS=`precision highp float;uniform sampler2D uTg;uniform vec2 uPt;uniform vec3 uC;uniform float uR,uAsp;varying vec2 uv;void main(){vec2 p=uv-uPt;p.x*=uAsp;float s=exp(-dot(p,p)/uR);gl_FragColor=vec4(texture2D(uTg,uv).rgb+s*uC,1);}`;
  const dsFS=`precision highp float;uniform sampler2D uTx;uniform float uBr;varying vec2 uv;void main(){vec4 c=texture2D(uTx,uv);gl_FragColor=vec4(c.rgb*(uBr*.01),1);}`;
  const curlFS=`precision highp float;uniform sampler2D uV;uniform vec2 uT;varying vec2 uv;void main(){float L=texture2D(uV,uv-vec2(uT.x,0)).y,R=texture2D(uV,uv+vec2(uT.x,0)).y,T=texture2D(uV,uv+vec2(0,uT.y)).x,B=texture2D(uV,uv-vec2(0,uT.y)).x;gl_FragColor=vec4(.5*(R-L-(T-B)),0,0,1);}`;
  const vortFS=`precision highp float;uniform sampler2D uV,uCurl;uniform vec2 uT;uniform float uCS,uDt;varying vec2 uv;void main(){float L=texture2D(uCurl,uv-vec2(uT.x,0)).x,R=texture2D(uCurl,uv+vec2(uT.x,0)).x,T=texture2D(uCurl,uv+vec2(0,uT.y)).x,B=texture2D(uCurl,uv-vec2(0,uT.y)).x,C=texture2D(uCurl,uv).x;vec2 f=vec2(abs(T)-abs(B),abs(R)-abs(L));f/=length(f)+.0001;f*=uCS*C;vec2 v=texture2D(uV,uv).xy;gl_FragColor=vec4(v+f*uDt,0,1);}`;

  const pr={adv:mkProg(VS,advFS),div:mkProg(VS,divFS),prs:mkProg(VS,pFS),gs:mkProg(VS,gsFS),sp:mkProg(VS,spFS),ds:mkProg(VS,dsFS),curl:mkProg(VS,curlFS),vort:mkProg(VS,vortFS)};

  const qb=gl.createBuffer();gl.bindBuffer(gl.ARRAY_BUFFER,qb);gl.bufferData(gl.ARRAY_BUFFER,new Float32Array([-1,-1,1,-1,-1,1,1,1]),gl.STATIC_DRAW);
  function dq(p){gl.useProgram(p);gl.bindBuffer(gl.ARRAY_BUFFER,qb);const l=gl.getAttribLocation(p,'p');gl.enableVertexAttribArray(l);gl.vertexAttribPointer(l,2,gl.FLOAT,false,0,0);gl.drawArrays(gl.TRIANGLE_STRIP,0,4);}
  function u1(p,n,v){gl.uniform1f(gl.getUniformLocation(p,n),v);}
  function u2(p,n,x,y){gl.uniform2f(gl.getUniformLocation(p,n),x,y);}
  function u3(p,n,x,y,z){gl.uniform3f(gl.getUniformLocation(p,n),x,y,z);}
  function bt(p,n,t,u){gl.activeTexture(gl.TEXTURE0+u);gl.bindTexture(gl.TEXTURE_2D,t);gl.uniform1i(gl.getUniformLocation(p,n),u);}

  function mkFB(w,h){const tx=gl.createTexture();gl.bindTexture(gl.TEXTURE_2D,tx);gl.texImage2D(gl.TEXTURE_2D,0,gl.RGBA,w,h,0,gl.RGBA,gl.UNSIGNED_BYTE,null);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MIN_FILTER,gl.LINEAR);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_S,gl.CLAMP_TO_EDGE);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_WRAP_T,gl.CLAMP_TO_EDGE);const fb=gl.createFramebuffer();gl.bindFramebuffer(gl.FRAMEBUFFER,fb);gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0,gl.TEXTURE_2D,tx,0);return{fb,tx};}
  function mkD(w,h){return{a:mkFB(w,h),b:mkFB(w,h)};}
  function sw(d){const t=d.a;d.a=d.b;d.b=t;}

  let fV,fDy,fP,fDv,fCu;
  function initFB(){fV=mkD(SIM,SIM);fDy=mkD(W,H);fP=mkD(SIM,SIM);fDv=mkFB(SIM,SIM);fCu=mkFB(SIM,SIM);}
  initFB();

  const palASG=[[0.12,0.31,1.0],[0.77,0.83,0.0],[0.3,0.5,1.0],[1.0,1.0,0.1]];
  let lTime=performance.now();

  function step(){
    const now=performance.now(),dt=Math.min((now-lTime)*.001,.016);lTime=now;
    const tx=1/SIM,ty=1/SIM;

    gl.bindFramebuffer(gl.FRAMEBUFFER,fCu.fb);gl.viewport(0,0,SIM,SIM);gl.useProgram(pr.curl);u2(pr.curl,'uT',tx,ty);bt(pr.curl,'uV',fV.a.tx,0);dq(pr.curl);
    gl.bindFramebuffer(gl.FRAMEBUFFER,fV.b.fb);gl.useProgram(pr.vort);u2(pr.vort,'uT',tx,ty);u1(pr.vort,'uCS',18);u1(pr.vort,'uDt',dt);bt(pr.vort,'uV',fV.a.tx,0);bt(pr.vort,'uCurl',fCu.tx,1);dq(pr.vort);sw(fV);
    gl.bindFramebuffer(gl.FRAMEBUFFER,fDv.fb);gl.useProgram(pr.div);u2(pr.div,'uT',tx,ty);bt(pr.div,'uV',fV.a.tx,0);dq(pr.div);
    for(let i=0;i<6;i++){gl.bindFramebuffer(gl.FRAMEBUFFER,fP.b.fb);gl.useProgram(pr.prs);u2(pr.prs,'uT',tx,ty);bt(pr.prs,'uP',fP.a.tx,0);bt(pr.prs,'uD',fDv.tx,1);dq(pr.prs);sw(fP);}
    gl.bindFramebuffer(gl.FRAMEBUFFER,fV.b.fb);gl.useProgram(pr.gs);u2(pr.gs,'uT',tx,ty);bt(pr.gs,'uP',fP.a.tx,0);bt(pr.gs,'uV',fV.a.tx,1);dq(pr.gs);sw(fV);
    gl.bindFramebuffer(gl.FRAMEBUFFER,fV.b.fb);gl.useProgram(pr.adv);u2(pr.adv,'uT',tx,ty);u1(pr.adv,'uDt',dt);u1(pr.adv,'uDs',.995);bt(pr.adv,'uV',fV.a.tx,0);bt(pr.adv,'uS',fV.a.tx,1);dq(pr.adv);sw(fV);
    gl.bindFramebuffer(gl.FRAMEBUFFER,fDy.b.fb);gl.viewport(0,0,W,H);gl.useProgram(pr.adv);u2(pr.adv,'uT',1/W,1/H);u1(pr.adv,'uDt',dt);u1(pr.adv,'uDs',.972);bt(pr.adv,'uV',fV.a.tx,0);bt(pr.adv,'uS',fDy.a.tx,1);dq(pr.adv);sw(fDy);
    gl.bindFramebuffer(gl.FRAMEBUFFER,null);gl.viewport(0,0,W,H);gl.useProgram(pr.ds);u1(pr.ds,'uBr',120);bt(pr.ds,'uTx',fDy.a.tx,0);dq(pr.ds);
  }

  function splat(x,y,dx,dy){
    const t=Date.now()*.001;const i=Math.floor(t*0.4)%palASG.length;const c=palASG[i];
    gl.bindFramebuffer(gl.FRAMEBUFFER,fV.b.fb);gl.viewport(0,0,SIM,SIM);gl.useProgram(pr.sp);u2(pr.sp,'uPt',x/W,1-y/H);u3(pr.sp,'uC',dx*.06,-dy*.06,0);u1(pr.sp,'uR',.0024);u1(pr.sp,'uAsp',W/H);bt(pr.sp,'uTg',fV.a.tx,0);dq(pr.sp);sw(fV);
    gl.bindFramebuffer(gl.FRAMEBUFFER,fDy.b.fb);gl.viewport(0,0,W,H);gl.useProgram(pr.sp);u2(pr.sp,'uPt',x/W,1-y/H);u3(pr.sp,'uC',c[0]*.22,c[1]*.22,c[2]*.22);u1(pr.sp,'uR',.00012);u1(pr.sp,'uAsp',W/H);bt(pr.sp,'uTg',fDy.a.tx,0);dq(pr.sp);sw(fDy);
    // satellite splat
    if(Math.random()<.35){const a=Math.random()*Math.PI*2,r=50+Math.random()*80;const c2=palASG[(i+1)%palASG.length];const sx=x+Math.cos(a)*r,sy=y+Math.sin(a)*r;gl.bindFramebuffer(gl.FRAMEBUFFER,fDy.b.fb);gl.viewport(0,0,W,H);gl.useProgram(pr.sp);u2(pr.sp,'uPt',sx/W,1-sy/H);u3(pr.sp,'uC',c2[0]*.08,c2[1]*.08,c2[2]*.08);u1(pr.sp,'uR',.00005);u1(pr.sp,'uAsp',W/H);bt(pr.sp,'uTg',fDy.a.tx,0);dq(pr.sp);sw(fDy);}
  }

  let pmx=W/2,pmy=H/2;
  const heroEl=document.querySelector('.hero-sec');
  if(heroEl){
    heroEl.addEventListener('mousemove',e=>{
      const r=heroEl.getBoundingClientRect();
      const cx=e.clientX-r.left,cy=e.clientY-r.top;
      splat(cx,cy,cx-pmx,cy-pmy);pmx=cx;pmy=cy;
    });
    heroEl.addEventListener('touchmove',e=>{
      e.preventDefault();
      const r=heroEl.getBoundingClientRect();
      const t=e.touches[0];splat(t.clientX-r.left,t.clientY-r.top,t.clientX-pmx,t.clientY-pmy);pmx=t.clientX;pmy=t.clientY;
    },{passive:false});
  }

  // auto splats for ambient motion
  setInterval(()=>{
    const t=Date.now()*.0005;
    const x=W/2+Math.cos(t)*W*.32+Math.sin(t*1.6)*W*.08;
    const y=H/2+Math.sin(t)*H*.28+Math.cos(t*2.0)*H*.08;
    splat(x,y,Math.cos(t*2)*60,Math.sin(t*2)*60);
  },180);

  // 3D RINGS
  const rctx=rcvs.getContext('2d');
  let rang=0;
  function drawRings(){
    rctx.clearRect(0,0,W,H);
    rang+=.0008;
    const cx=W/2,cy=H*.45;
    const cols=[[31,79,255],[197,212,0],[77,115,255]];
    for(let i=0;i<5;i++){
      const t=rang+i*Math.PI*.4;
      const rx=Math.cos(t*.7)*W*.22,ry=Math.sin(t*1.1)*H*.16;
      const rz=Math.sin(t*.9)*.5+.5;
      const baseR=Math.min(W,H)*.12+i*Math.min(W,H)*.03;
      const sc=.3+rz*.7;
      const c=cols[i%cols.length];
      const al=(0.06+rz*.12);
      rctx.beginPath();
      rctx.ellipse(cx+rx*.25,cy+ry*.25,baseR*sc*1.4,baseR*sc*.45,t*.28,0,Math.PI*2);
      rctx.strokeStyle=`rgba(${c[0]},${c[1]},${c[2]},${al*2.5})`;
      rctx.lineWidth=.8+rz*1.8;
      rctx.stroke();
    }
  }

  (function loop(){
    if(document.getElementById('pg-home')&&document.getElementById('pg-home').classList.contains('on')){step();drawRings();}
    requestAnimationFrame(loop);
  })();

  // initial splats
  setTimeout(()=>{for(let i=0;i<12;i++){setTimeout(()=>{splat(W*(.1+Math.random()*.8),H*(.1+Math.random()*.8),(Math.random()-.5)*160,(Math.random()-.5)*160);},i*70);}},400);
})();

// ══════════════════ MAGNETIC BTNS ══════════════════
document.querySelectorAll('.btn-lm,.btn-bl,.n-cta').forEach(b=>{
  b.addEventListener('mousemove',e=>{const r=b.getBoundingClientRect();const x=e.clientX-r.left-r.width/2,y=e.clientY-r.top-r.height/2;b.style.transform=`translate(${x*.14}px,${y*.14}px) translateY(-2px)`;});
  b.addEventListener('mouseleave',()=>{b.style.transform='';});
});

;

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

;

(function(){
var SVC={brand:['pg-svc-brand','Brand & identity','#1F4FFF'],mkt:['pg-svc-mkt','Digital marketing','#C5D400'],dev:['pg-svc-dev','Web development','#F3EFE6'],growth:['pg-svc-growth','Growth & analytics','#C5D400']};
var fan=document.getElementById('sv-fan'),op=document.getElementById('sv-open'),body=document.getElementById('sv-body'),tabs=document.getElementById('sv-tabs'),cur=null;
Object.keys(SVC).forEach(function(k){var b=document.createElement('button');b.type='button';b.className='sv-tab';b.dataset.k=k;b.textContent=SVC[k][1];b.onclick=function(){openSvc(k);};tabs.appendChild(b);});
var x=document.createElement('button');x.type='button';x.className='sv-tab sv-x';x.textContent='Close ✕';x.onclick=function(){closeSvc();};tabs.appendChild(x);
function openSvc(k){var s=SVC[k];if(!s)return;var src=document.getElementById(s[0]),c=src.cloneNode(true);c.removeAttribute('id');c.className='sv-pg';
 c.querySelectorAll('.bcr').forEach(function(n){n.remove();});body.innerHTML='';body.appendChild(c);op.hidden=false;op.style.setProperty('--ac',s[2]);fan.classList.add('has-open');
 document.querySelectorAll('.sv-card').forEach(function(d){d.classList.toggle('on',d.dataset.k===k);});tabs.querySelectorAll('.sv-tab').forEach(function(t){t.classList.toggle('on',t.dataset.k===k);});
 var first=!cur;cur=k;op.scrollIntoView({behavior:'smooth',block:'start'});}
function closeSvc(){op.hidden=true;body.innerHTML='';cur=null;fan.classList.remove('has-open');document.querySelectorAll('.sv-card').forEach(function(d){d.classList.remove('on');});fan.scrollIntoView({behavior:'smooth',block:'center'});}
window.openSvc=openSvc;
document.querySelectorAll('.sv-card').forEach(function(d){d.addEventListener('click',function(){openSvc(d.dataset.k);});});
var g1=window.go,MAP={'svc-brand':'brand','svc-mkt':'mkt','svc-dev':'dev','svc-growth':'growth'};
function home(){return document.getElementById('pg-home').classList.contains('on');}
window.go=function(p){
 if(MAP[p]){if(home()){openSvc(MAP[p]);}else{g1('home');setTimeout(function(){openSvc(MAP[p]);},1050);}return;}
 if(p==='services'){if(home()){fan.scrollIntoView({behavior:'smooth',block:'center'});}else{g1('home');setTimeout(function(){fan.scrollIntoView({behavior:'smooth',block:'center'});},1050);}return;}
 g1(p);};
var rm=matchMedia('(prefers-reduced-motion:reduce)').matches,sh=document.querySelectorAll('.hv-s');
if(!rm)document.addEventListener('mousemove',function(e){var mx=e.clientX/innerWidth-.5,my=e.clientY/innerHeight-.5;sh.forEach(function(s){var d=+s.dataset.d;s.style.transform='translate('+(mx*d*2)+'px,'+(my*d*2)+'px)';});});

})();

;

(function(){var f=document.getElementById('gf-fill'),l=document.getElementById('gf-lbl');if(!f)return;
function u(){var m=document.documentElement.scrollHeight-innerHeight,p=m>0?Math.min(1,scrollY/m):1;f.style.width=(p*100)+'%';l.textContent=p>.97?'The end. Say hello →':'Keep scrolling';}
addEventListener('scroll',u,{passive:true});addEventListener('resize',u);u();})();

;

(function(){var rm=matchMedia('(prefers-reduced-motion:reduce)').matches;
var c=document.getElementById('hv-dots'),sec=document.querySelector('.hero-sec');
if(c&&sec&&!rm){var x=c.getContext('2d'),W,H,mx=-999,my=-999,S=34;
 function rs(){W=c.width=sec.clientWidth;H=c.height=sec.clientHeight;}rs();addEventListener('resize',rs);
 sec.addEventListener('mousemove',function(e){var r=sec.getBoundingClientRect();mx=e.clientX-r.left;my=e.clientY-r.top;});sec.addEventListener('mouseleave',function(){mx=my=-999;});
 (function d(){if(sec.offsetParent!==null){if(W!==sec.clientWidth||H!==sec.clientHeight)rs();x.clearRect(0,0,W,H);
  for(var i=S/2;i<W;i+=S)for(var j=S/2;j<H;j+=S){var dx=i-mx,dy=j-my,q=Math.max(0,1-Math.sqrt(dx*dx+dy*dy)/200);x.fillStyle=q>0?'rgba(197,212,0,'+(.25+q*.75)+')':'rgba(243,239,230,.12)';x.beginPath();x.arc(i,j,1.2+q*3.6,0,6.283);x.fill();}}
  requestAnimationFrame(d);})();}
var el=document.getElementById('intro');if(!el)return;if(rm){el.remove();return;}

var Wd=document.getElementById('in-w'),L=document.getElementById('in-l'),n=document.getElementById('in-n'),b=document.getElementById('in-b'),SS=document.getElementById('in-s'),sub=document.getElementById('in-sub');
for(var i=0;i<8;i++){var s=document.createElement('i');s.style.top=(i*12.5)+'vh';s.style.setProperty('--i',i);s.style.setProperty('--s',i%2?1:-1);SS.appendChild(s);}
function set(t,l){Wd.textContent=t;Wd.dataset.t=t;if(l)L.textContent=l;}
['BRAND','MARKETING','WEB','GROWTH'].forEach(function(w,i){setTimeout(function(){set(w,'Loading '+w.toLowerCase());el.className=i%2?'fl2':'fl1';setTimeout(function(){el.className='';},90);},350+i*320);});
setTimeout(function(){set('ASAG','Studio ready');sub.textContent='CREATIVES — LONDON';Wd.classList.add('heavy');setTimeout(function(){Wd.classList.remove('heavy');},450);},1750);
var t0=performance.now();(function tick(now){var q=Math.min(1,(now-t0)/2300);n.textContent=String(Math.round(q*100)).padStart(3,'0');b.style.width=(q*100)+'%';if(q<1)requestAnimationFrame(tick);})(t0);
setTimeout(function(){el.classList.add('tear');setTimeout(function(){if(window.__go0)window.__go0('home');},180);setTimeout(function(){el.remove();document.body.style.overflow='';},1200);},2500);
})();

;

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

;

(function(){var s=document.querySelector('.hero-sec');if(!s)return;
function f(e){var t=e.touches[0];if(t)s.dispatchEvent(new MouseEvent('mousemove',{clientX:t.clientX,clientY:t.clientY}));}
s.addEventListener('touchstart',f,{passive:true});s.addEventListener('touchmove',f,{passive:true});
s.addEventListener('touchend',function(){s.dispatchEvent(new MouseEvent('mouseleave'));},{passive:true});})();

;
setTimeout(function(){var e=document.getElementById('intro');if(e)e.remove();document.body.style.overflow='';document.documentElement.style.overflow='';},5000);