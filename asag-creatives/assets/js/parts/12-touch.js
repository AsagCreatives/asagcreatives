(function(){var s=document.querySelector('.hero-sec');if(!s)return;
function f(e){var t=e.touches[0];if(t)s.dispatchEvent(new MouseEvent('mousemove',{clientX:t.clientX,clientY:t.clientY}));}
s.addEventListener('touchstart',f,{passive:true});s.addEventListener('touchmove',f,{passive:true});
s.addEventListener('touchend',function(){s.dispatchEvent(new MouseEvent('mouseleave'));},{passive:true});})();
