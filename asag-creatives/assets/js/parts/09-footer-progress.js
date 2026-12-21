(function(){var f=document.getElementById('gf-fill'),l=document.getElementById('gf-lbl');if(!f)return;
function u(){var m=document.documentElement.scrollHeight-innerHeight,p=m>0?Math.min(1,scrollY/m):1;f.style.width=(p*100)+'%';l.textContent=p>.97?'The end. Say hello →':'Keep scrolling';}
addEventListener('scroll',u,{passive:true});addEventListener('resize',u);u();})();
