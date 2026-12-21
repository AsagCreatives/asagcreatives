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
