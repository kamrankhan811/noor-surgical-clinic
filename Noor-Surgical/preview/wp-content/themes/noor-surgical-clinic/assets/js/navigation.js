(function(){'use strict';
var toggle=document.querySelector('.menu-toggle'),menu=document.getElementById('primary-navigation');
if(!toggle||!menu)return;
function close(){toggle.setAttribute('aria-expanded','false');toggle.setAttribute('aria-label','Open navigation');menu.classList.remove('is-open');}
toggle.addEventListener('click',function(){var open=toggle.getAttribute('aria-expanded')==='true';toggle.setAttribute('aria-expanded',String(!open));toggle.setAttribute('aria-label',open?'Open navigation':'Close navigation');menu.classList.toggle('is-open',!open);});
menu.addEventListener('click',function(e){if(e.target.closest('a'))close();});
document.addEventListener('keydown',function(e){if(e.key==='Escape')close();});
})();
