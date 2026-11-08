// One read-only batch for all visible favorite indicators.
document.addEventListener('DOMContentLoaded',async()=>{
 const buttons=[...document.querySelectorAll('.favorite-btn,.favorite-btn-inline')];
 if(!buttons.length)return;
 buttons.forEach(b=>{b.disabled=true;b.title='Избранное в демонстрации доступно только для просмотра'});
 try{
  const response=await fetch('/api/favorites.php');
  const data=await response.json();
  if(response.status===401){buttons.forEach(b=>b.hidden=true);return;}
  if(!response.ok)throw new Error('Favorite indicators unavailable.');
  const ids=new Set((data.favorites||[]).map(p=>Number(p.id)));
  buttons.forEach(b=>{const active=ids.has(Number(b.dataset.propertyId));b.classList.toggle('is-favorite',active);b.textContent=active?'❤️ В избранном':'🤍 Не в избранном';b.setAttribute('aria-pressed',String(active));});
 }catch(error){buttons.forEach(b=>{b.textContent='Избранное недоступно';b.hidden=true});}
});
