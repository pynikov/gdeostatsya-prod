(() => {
 'use strict';
 function init(){
  const dialog=document.getElementById('demo-presentation');
  if(!dialog||typeof dialog.show!=='function')return;
  function open(fromButton=false){if(dialog.open)return;const before=document.activeElement;dialog.show();if(!fromButton){if(before&&before!==document.body)before.focus({preventScroll:true});else if(dialog.contains(document.activeElement))document.activeElement.blur();}}
  const key='portfolio.presentation.2024-2025.v1';
  let acknowledged=false;
  try{acknowledged=sessionStorage.getItem(key)==='seen';}catch{}
  const badge=document.querySelector('.demo-rail__status b');
  let reopen=null;
  if(badge){
   reopen=document.createElement('button');reopen.type='button';reopen.className='presentation-reopen';reopen.textContent=badge.textContent;
   reopen.setAttribute('aria-haspopup','dialog');reopen.setAttribute('aria-controls',dialog.id);reopen.setAttribute('aria-label','О демоверсии проекта');reopen.title='О демоверсии проекта';
   badge.replaceWith(reopen);
   reopen.addEventListener('click',()=>open(true));
  }
  function remember(){acknowledged=true;try{sessionStorage.setItem(key,'seen');}catch{}}
  dialog.querySelectorAll('[data-presentation-close]').forEach(button=>button.addEventListener('click',()=>dialog.close()));
  dialog.addEventListener('close',remember);
  document.addEventListener('keydown',event=>{if(event.key==='Escape'&&dialog.open)dialog.close();});
  dialog.addEventListener('click',event=>{if(event.target!==dialog)return;const r=dialog.getBoundingClientRect();if(event.clientX<r.left||event.clientX>r.right||event.clientY<r.top||event.clientY>r.bottom)dialog.close();});
  dialog.querySelector('a')?.addEventListener('click',remember);
  if(!acknowledged && !document.querySelector('script[src$="/project-notice.js"]')){if(document.visibilityState==='visible')open();else document.addEventListener('visibilitychange',()=>{if(!acknowledged&&!dialog.open&&document.visibilityState==='visible')open();},{once:true});}
 }
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});else init();
})();
