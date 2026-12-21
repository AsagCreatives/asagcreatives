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
