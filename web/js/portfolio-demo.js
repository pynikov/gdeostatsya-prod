function gdeImageUrl(value){const p=String(value??'').replace(/^\//,'');return /^images\/[A-Za-z0-9_-]+\.(svg|png|jpg|jpeg|webp)$/.test(p)?'/'+p:'/images/housing-XyGvEj587Mc.jpg';}
function gdeEscapeHtml(value){return String(value??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function gdeMarkReadonly(){
 const note='Демонстрация: все данные вымышлены. Просмотр доступен; сохранение, удаление, загрузка файлов и отправка сообщений отключены.';
 if(!document.querySelector('.demo-notice')){const el=document.createElement('aside');el.className='demo-notice';el.setAttribute('role','note');el.textContent=note;document.body.prepend(el);}
 document.querySelectorAll('form').forEach(form=>{if((form.method||'get').toLowerCase()==='post'&&!form.hasAttribute('data-demo-access')){form.querySelectorAll('input,textarea,select,button').forEach(e=>e.disabled=true);form.addEventListener('submit',e=>e.preventDefault());}});
 document.querySelectorAll('[contenteditable]').forEach(e=>e.setAttribute('contenteditable','false'));
 document.querySelectorAll('.favorite-btn').forEach(b=>{if(!b.disabled)b.disabled=true;b.title='В демонстрации избранное доступно только для просмотра'});
 document.querySelectorAll('button').forEach(b=>{if(!b.closest('[data-demo-access]')&&/(?:^|\s)(Сохранить|Удалить|Забронировать|Отправить|Создать|Добавить объект|Оплатить|Подтвердить|Отклонить|Отменить брон|Оставить отзыв|Написать отелю)(?:\s|$)/i.test(b.textContent.trim())){if(!b.disabled)b.disabled=true;b.title='В демонстрации доступен только просмотр';}});
}
document.addEventListener('DOMContentLoaded',()=>{gdeMarkReadonly();let pending=false;new MutationObserver(()=>{if(!pending){pending=true;setTimeout(()=>{pending=false;gdeMarkReadonly()},0)}}).observe(document.body,{childList:true,subtree:true});});

// Only reviewed view actions are dispatched. No eval, Function, or JavaScript URLs.
const gdeViewActions=new Set(['showSection','openBookingChat','loadOwnerBookings','loadBookings','loadReviews','loadFavorites','loadConversations','closeEditReviewModal','closeChatModal','closeBlockDetails','openPhoto','closeLightbox','prevPhoto','nextPhoto','switchTab','showAllReviews','scrollToTop','closeReviewModal','closeBookingModal','toggleBlock','nextBlock','filterBookings']);
document.addEventListener('click',event=>{
 const el=event.target.closest('[data-gde-onclick]');if(!el||el.disabled)return;
 const action=el.getAttribute('data-gde-onclick').trim();
 if(action==='event.stopPropagation()'){event.stopPropagation();return;}
 const m=/^([A-Za-z][A-Za-z0-9_]*)\((.*)\);?$/.exec(action);if(!m||!gdeViewActions.has(m[1]))return;
 const parts=m[2].trim()?m[2].split(',').map(s=>s.trim()):[];const args=[];
 for(const part of parts){if(/^\d{1,8}$/.test(part))args.push(Number(part));else if(/^'[-a-zA-Z0-9_]+'$/.test(part))args.push(part.slice(1,-1));else return;}
 if(typeof window[m[1]]==='function'){event.preventDefault();window[m[1]](...args);}
});
document.addEventListener('change',event=>{const action=event.target.getAttribute('data-gde-onchange');if(action==='filterBookings()'&&typeof window.filterBookings==='function')window.filterBookings();});
