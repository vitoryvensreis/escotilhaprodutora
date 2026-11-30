'use strict';
const media=document.querySelector('.cinema-media'),toggle=document.querySelector('.background-toggle');
const dialog=document.querySelector('#video-dialog');
let apiPromise;
function youtubeAPI(){
 if(window.YT?.Player)return Promise.resolve(window.YT);
 if(!apiPromise)apiPromise=new Promise((resolve,reject)=>{
  const script=document.createElement('script');script.src='https://www.youtube.com/iframe_api';script.referrerPolicy='strict-origin-when-cross-origin';
  const timeout=setTimeout(()=>reject(new Error('API indisponível')),12000);
  window.onYouTubeIframeAPIReady=()=>{clearTimeout(timeout);resolve(window.YT);};
  script.onerror=()=>{clearTimeout(timeout);reject(new Error('API indisponível'));};
  document.head.append(script);
 });
 return apiPromise;
}
function iframe(id,title,background){
 const f=document.createElement('iframe');
 f.referrerPolicy='strict-origin-when-cross-origin';
 const params=new URLSearchParams({enablejsapi:'1',origin:location.origin,playsinline:'1',rel:'0',autoplay:'1'});
 if(background){params.set('mute','1');params.set('controls','0');params.set('loop','1');params.set('playlist',id);params.set('disablekb','1');}
 f.src='https://www.youtube-nocookie.com/embed/'+id+'?'+params;
 f.title=title;f.allow='autoplay; encrypted-media; picture-in-picture; fullscreen';f.allowFullscreen=!background;
 if(background){f.tabIndex=-1;f.setAttribute('aria-hidden','true');}
 return f;
}
let backgroundWanted=false,bgPlayer=null,bgSerial=0,bgTimer;
function stopBackground(){
 bgSerial++;clearTimeout(bgTimer);
 if(bgPlayer){try{bgPlayer.destroy();}catch{}bgPlayer=null;}
 media?.querySelector('iframe')?.remove();media?.classList.remove('is-playing');
}
function updateToggle(){if(toggle){toggle.textContent=backgroundWanted?'Pausar fundo':'Reproduzir fundo';toggle.setAttribute('aria-pressed',String(backgroundWanted));}}
function startBackground(){
 if(!media||!backgroundWanted||dialog?.open||document.hidden)return;
 stopBackground();const serial=bgSerial;
 const fail=()=>{if(serial!==bgSerial)return;stopBackground();backgroundWanted=false;updateToggle();};
 const f=iframe(media.dataset.featured,'Vídeo de fundo',true);media.append(f);
 bgTimer=setTimeout(fail,18000);
 youtubeAPI().then(YT=>{
  if(serial!==bgSerial||!f.isConnected)return;
  bgPlayer=new YT.Player(f,{events:{onReady:e=>{e.target.mute();e.target.playVideo();},onStateChange:e=>{if(serial===bgSerial&&e.data===YT.PlayerState.PLAYING){clearTimeout(bgTimer);media.classList.add('is-playing');}},onError:fail,onAutoplayBlocked:fail}});
 }).catch(fail);
}
if(media&&toggle){
 toggle.hidden=false;const reduced=matchMedia('(prefers-reduced-motion: reduce)');
 backgroundWanted=!reduced.matches&&!navigator.connection?.saveData;updateToggle();
 if(backgroundWanted)startBackground();
 toggle.addEventListener('click',()=>{backgroundWanted=!backgroundWanted;updateToggle();if(backgroundWanted)startBackground();else stopBackground();});
 reduced.addEventListener?.('change',e=>{if(e.matches){backgroundWanted=false;stopBackground();updateToggle();}});
 document.addEventListener('visibilitychange',()=>{if(document.hidden)stopBackground();else if(backgroundWanted)startBackground();});
}
if(dialog&&typeof dialog.showModal==='function'){
 const mount=dialog.querySelector('.dialog-player'),status=dialog.querySelector('.player-status'),external=dialog.querySelector('.external-video'),close=dialog.querySelector('.dialog-close');
 let activePlayer=null,serial=0,trigger=null;
 document.querySelectorAll('.video-trigger').forEach(a=>a.addEventListener('click',e=>{
  if(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey||e.button!==0)return;
  const id=a.dataset.video;if(!/^[A-Za-z0-9_-]{11}$/.test(id||''))return;e.preventDefault();
  trigger=a;stopBackground();const current=++serial;status.hidden=true;mount.replaceChildren();
  dialog.querySelector('h2').textContent=a.dataset.title;external.href='https://www.youtube.com/watch?v='+id;
  const f=iframe(id,a.dataset.title,false);mount.append(f);dialog.showModal();close.focus();
  youtubeAPI().then(YT=>{if(current!==serial||!dialog.open)return;activePlayer=new YT.Player(f,{events:{onError:()=>{if(current!==serial)return;status.textContent='O YouTube não conseguiu reproduzir este vídeo aqui. Você pode assistir pelo link abaixo.';status.hidden=false;},onAutoplayBlocked:()=>{if(current!==serial)return;status.textContent='Pressione reproduzir no player para iniciar.';status.hidden=false;}}});}).catch(()=>{if(current===serial){status.textContent='Se o player não iniciar, use o link do YouTube.';status.hidden=false;}});
 }));
 close.addEventListener('click',()=>dialog.close());
 dialog.addEventListener('click',e=>{if(e.target===dialog){const r=dialog.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)dialog.close();}});
 dialog.addEventListener('close',()=>{serial++;if(activePlayer){try{activePlayer.destroy();}catch{}activePlayer=null;}mount.replaceChildren();trigger?.focus();if(backgroundWanted)startBackground();});
}
