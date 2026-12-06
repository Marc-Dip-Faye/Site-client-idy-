<script>
(function(){
'use strict';
var $=function(s,c){return (c||document).querySelector(s)};
var $$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};
var reduced=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
var smooth=reduced?'auto':'smooth';
function esc(s){return String(s||'').replace(/[&<>"']/g,function(ch){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]})}

/* ---------- toasts ---------- */
var toastHost=$('#toastHost');
function showToast(msg,type){
  if(!toastHost)return;
  type=type||'success';
  var icons={success:'i-check',warn:'i-undo',info:'i-info',danger:'i-x'};
  var el=document.createElement('div');
  el.className='toast '+type;
  el.innerHTML='<span class="tile"><svg class="ic"><use href="#'+icons[type]+'"/></svg></span><p>'+esc(msg)+'</p>'+
    '<button class="tx" type="button" aria-label="Fermer"><svg class="ic"><use href="#i-x"/></svg></button>';
  toastHost.appendChild(el);
  while(toastHost.children.length>3)toastHost.removeChild(toastHost.firstChild);
  var done=false;
  function kill(){if(done)return;done=true;el.classList.add('out');setTimeout(function(){el.remove()},300)}
  el.querySelector('.tx').addEventListener('click',kill);
  setTimeout(kill,4200);
}

/* ---------- calques ---------- */
var layerStack=[],lastOpener=null;
function openLayer(el){
  if(!el)return;
  layerStack.push(el);
  if(!lastOpener)lastOpener=document.activeElement;
  el.classList.add('open');el.setAttribute('aria-hidden','false');
  document.documentElement.classList.add('locked');
  var sheet=el.querySelector('.sheet');
  if(sheet){sheet.scrollTop=0;setTimeout(function(){sheet.focus({preventScroll:true})},80)}
}
function closeLayer(el){
  el.classList.remove('open');el.setAttribute('aria-hidden','true');
  var i=layerStack.indexOf(el);if(i>-1)layerStack.splice(i,1);
  if(!layerStack.length){
    document.documentElement.classList.remove('locked');
    if(lastOpener&&lastOpener.focus){try{lastOpener.focus({preventScroll:true})}catch(e){}}
    lastOpener=null;
  }
}
$$('.layer').forEach(function(l){
  l.addEventListener('click',function(e){if(e.target.hasAttribute('data-close'))closeLayer(l)});
});
document.addEventListener('keydown',function(e){
  if(e.key==='Escape'&&layerStack.length)closeLayer(layerStack[layerStack.length-1]);
});

/* ---------- révélations ---------- */
var mobileMotion=window.matchMedia('(hover:none), (max-width:767px), (prefers-reduced-motion:reduce)').matches;
var revealIO=(!mobileMotion&&'IntersectionObserver' in window)?new IntersectionObserver(function(entries){
  entries.forEach(function(en){if(en.isIntersecting){en.target.classList.add('in');revealIO.unobserve(en.target)}});
},{threshold:.12,rootMargin:'0px 0px -5% 0px'}):null;
function watchReveals(root){
  $$('.reveal:not(.in)',root||document).forEach(function(el){
    if(revealIO)revealIO.observe(el);else el.classList.add('in');
  });
}

/* ---------- défilement ---------- */
function headerOffset(){return window.innerWidth<768?64:76}
function scrollToId(id){
  if(id==='accueil'){window.scrollTo({top:0,behavior:smooth});return}
  var el=document.getElementById(id);
  if(!el)return;
  var top=el.getBoundingClientRect().top+window.scrollY-headerOffset()-10;
  window.scrollTo({top:Math.max(top,0),behavior:smooth});
}
document.addEventListener('click',function(e){
  var s=e.target.closest('[data-scroll]');
  if(!s)return;
  var id=s.getAttribute('data-scroll');
  if(id&&document.getElementById(id)){
    e.preventDefault();
    scrollToId(id);
  }
});

/* ---------- infos légales ---------- */
var INFO={
 cgv:{title:'Conditions de réservation',body:'<p><b>Votre demande.</b> Après l’envoi, Idy vérifie la disponibilité et vous recontacte sous 24 h ouvrées pour confirmer le rendez-vous.</p><p><b>Prestations et modalités.</b> Les éléments compris sont listés sur la fiche. Idy vous communique les modalités et éventuels frais avant toute confirmation.</p><p><b>Changement de programme.</b> En cas de météo défavorable ou d’imprévu, Idy vous contacte pour convenir ensemble d’un report ou d’une autre solution.</p>'},
 privacy:{title:'Politique de confidentialité',body:'<p><b>Les informations demandées.</b> Les coordonnées et détails de sortie sont utilisés uniquement pour répondre à votre demande et préparer votre excursion.</p><p><b>Pas de revente.</b> Vos informations ne sont pas utilisées à des fins publicitaires.</p><p><b>Une question sur vos données ?</b> Contactez Idy depuis la page Contact pour demander leur consultation ou leur suppression.</p>'}
};
var infoOverlay=$('#infoOverlay');
$$('[data-info]').forEach(function(b){
  b.addEventListener('click',function(){
    var d=INFO[b.getAttribute('data-info')];
    if(!d||!infoOverlay)return;
    $('#infoTitle').textContent=d.title;
    $('#infoBody').innerHTML=d.body;
    openLayer(infoOverlay);
  });
});
var infoClose=$('#infoClose');
if(infoClose)infoClose.addEventListener('click',function(){closeLayer(infoOverlay)});

/* ---------- newsletter & réseaux ---------- */
var newsForm=$('#newsForm');
if(newsForm)newsForm.addEventListener('submit',function(e){
  e.preventDefault();
  var v=$('#newsEmail').value.trim();
  if(!/^\S+@\S+\.\S+$/.test(v)){showToast('Entrez un email valide pour vous inscrire.','danger');return}
  $('#newsEmail').value='';
  showToast('Bienvenue dans la lettre du baobab. À très vite !','success');
});
$$('[data-social]').forEach(function(b){
  b.addEventListener('click',function(){showToast('Retrouvez-nous @teranga.excursions sur '+b.getAttribute('data-social'),'info')});
});

/* ---------- en-tête ---------- */
var heroPhoto=$('#heroPhoto');
var ticking=false;
function onScroll(){if(!ticking){requestAnimationFrame(updateScroll);ticking=true}}
function updateScroll(){
  ticking=false;
  var y=window.scrollY||window.pageYOffset;
  document.body.classList.toggle('scrolled',y>8);
  if(heroPhoto&&window.innerWidth>=1024&&!reduced){
    var p=Math.min(y*0.08,70);
    heroPhoto.style.transform='translate3d(0,'+p+'px,0)';
  }
}
window.addEventListener('scroll',onScroll,{passive:true});
window.addEventListener('resize',onScroll,{passive:true});

/* ---------- initialisation ---------- */
var yearNow=$('#yearNow');
if(yearNow)yearNow.textContent=new Date().getFullYear();
watchReveals(document);
updateScroll();
})();
</script>
