'use strict';
function player(id,title,background=false){
 const f=document.createElement('iframe');
 f.src='https://www.youtube-nocookie.com/embed/'+id+(background?'?autoplay=1&mute=1&controls=0&loop=1&playlist='+id+'&playsinline=1&disablekb=1':'?autoplay=1&rel=0');
 f.title=title;f.allow='autoplay; encrypted-media; picture-in-picture; fullscreen';f.allowFullscreen=!background;
 if(background){f.tabIndex=-1;f.setAttribute('aria-hidden','true');}return f;
}
document.querySelectorAll('.video-trigger').forEach(b=>b.addEventListener('click',()=>{const id=b.dataset.video;if(!/^[\w-]{11}$/.test(id||''))return;const f=player(id,b.dataset.title);b.replaceWith(f);f.focus();}));
const media=document.querySelector('.cinema-media'),toggle=document.querySelector('.background-toggle');
if(media&&toggle){let running=false;const set=on=>{media.querySelector('iframe')?.remove();running=on;if(on)media.append(player(media.dataset.featured,'Vídeo de fundo',true));toggle.textContent=on?'Pausar fundo':'Reproduzir fundo';toggle.setAttribute('aria-pressed',String(!on));};set(!matchMedia('(prefers-reduced-motion: reduce)').matches&&!navigator.connection?.saveData);toggle.addEventListener('click',()=>set(!running));}
