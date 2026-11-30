document.addEventListener('DOMContentLoaded',()=>{
 const btn=document.querySelector('.nav-toggle');
 const nav=document.querySelector('.nav-links');
 if(!btn||!nav) return;

 const setOpen=(open)=>{
  nav.classList.toggle('open',open);
  btn.setAttribute('aria-expanded',open?'true':'false');
  btn.setAttribute('aria-label',open?'Cerrar menú':'Abrir menú');
  const icon=btn.querySelector('.nav-toggle-icon');
  if(icon) icon.textContent=open?'✕':'☰';
 };

 btn.addEventListener('click',(event)=>{
  event.preventDefault();
  event.stopPropagation();
  setOpen(!nav.classList.contains('open'));
 });

 nav.addEventListener('click',(event)=>{
  if(event.target.closest('a')) setOpen(false);
 });

 document.addEventListener('click',(event)=>{
  if(!nav.classList.contains('open')) return;
  if(nav.contains(event.target)||btn.contains(event.target)) return;
  setOpen(false);
 });

 document.addEventListener('keydown',(event)=>{
  if(event.key==='Escape'&&nav.classList.contains('open')){
   setOpen(false);
   btn.focus();
  }
 });

 const mq=window.matchMedia('(min-width:721px)');
 const resetDesktop=()=>{
  if(mq.matches) setOpen(false);
 };
 if(typeof mq.addEventListener==='function') mq.addEventListener('change',resetDesktop);
 else if(typeof mq.addListener==='function') mq.addListener(resetDesktop);
});
