from pathlib import Path
import html,json,re,xml.etree.ElementTree as ET
ROOT=Path(__file__).resolve().parents[1];ASSETS=ROOT/'docs/assets'
DARK='#073365';BLUE='#0B6C8C';TEAL='#087B83';PALE='#F4F8FC';WHITE='#FFFFFF';MUTED='#456277'
class Canvas:
 def __init__(self,title,subtitle,height=700,width=1200):
  self.width=width;self.height=height;self.parts=[f'<svg xmlns="http://www.w3.org/2000/svg" width="{width}" height="{height}" viewBox="0 0 {width} {height}" role="img" aria-labelledby="title desc">',f'<title id="title">{html.escape(title)}</title><desc id="desc">{html.escape(subtitle)}</desc>',f'<rect width="{width}" height="{height}" rx="20" fill="{PALE}"/>','<defs><marker id="arrow" markerWidth="8" markerHeight="8" refX="7" refY="4" orient="auto"><path d="M0 0 L8 4 L0 8Z" fill="'+TEAL+'"/></marker></defs>',f'<g font-family="Segoe UI,Arial,sans-serif" fill="{DARK}">'];self.text(36,48,title,30,True);self.text(36,80,subtitle,17,color=MUTED)
 def text(self,x,y,text,size=18,bold=False,color=DARK,anchor='start'):
  self.parts.append(f'<text x="{x}" y="{y}" fill="{color}" font-size="{size}" font-weight="{700 if bold else 400}" text-anchor="{anchor}">{html.escape(str(text))}</text>')
 def box(self,x,y,w,h,title,lines=(),accent=False):
  self.parts.append(f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="12" fill="{WHITE}" stroke="{TEAL if accent else BLUE}" stroke-width="2"/>');self.text(x+18,y+33,title,20,True)
  for i,line in enumerate(lines):self.text(x+18,y+63+26*i,line,17,color=MUTED)
 def arrow(self,x1,y1,x2,y2,label='',dashed=False,via=()):
  points=[(x1,y1),*via,(x2,y2)];p='M'+' L'.join(f'{x},{y}' for x,y in points);dash=' stroke-dasharray="7 5"' if dashed else '';self.parts.append(f'<path d="{p}" fill="none" stroke="{TEAL}" stroke-width="2"{dash} marker-end="url(#arrow)"/>')
  if label:self.text((x1+x2)/2,(y1+y2)/2-10,label,15,color=TEAL,anchor='middle')
 def save(self,name):ASSETS.mkdir(parents=True,exist_ok=True);(ASSETS/name).write_text(''.join(self.parts)+'</g></svg>\n',encoding='utf8',newline='\n')
def files_label(number):
 return 'файл' if number%10==1 and number%100!=11 else 'файла' if number%10 in [2,3,4] and number%100 not in [12,13,14] else 'файлов'
def build():
 c=Canvas('Архитектура ГдеОстаться','Поиск жилья, три кабинета и связанные данные',760)
 for x,title,lines in [(40,'Посетитель',['Поиск и каталог','Карточки и информация']),(440,'Гость',['Поездки и избранное','Отзывы и переписка']),(840,'Владелец и администратор',['Объекты и заявки','Показатели и параметры'])]:
  c.box(x,130,320,120,title,lines);c.arrow(x+160,250,x+160,330)
 c.box(40,330,1120,110,'Веб-приложение PHP',['Маршруты • сессии и роли • страницы, анкеты, JSON API'],True)
 c.arrow(350,440,350,520,'SQL');c.arrow(850,440,850,520,'Файлы')
 c.box(40,520,620,130,'MySQL',['16 таблиц • 1 представление • 6870 записей','Объекты, участники, заявки, отзывы и сообщения'])
 c.box(740,520,420,130,'Локальные ресурсы',['Фотографии, стили и шрифты','Сценарии интерфейса'])
 c.save('readme-platform-architecture.svg')
 c=Canvas('Серверная часть ГдеОстаться','HTTPS, маршрутизация и хранение',760)
 c.box(40,140,280,115,'Браузер',['HTML, CSS и JavaScript']);c.arrow(320,195,430,195,'HTTPS')
 c.box(430,140,320,115,'Nginx',['Ресурсы и защита путей']);c.arrow(750,195,870,195,'FastCGI')
 c.box(870,140,290,115,'PHP FPM 8.3',['web/router.php'])
 c.arrow(1015,255,1015,355);c.box(430,355,730,115,'Приложение',['Сессия → роль → параметры → обработчик → ответ'],True)
 c.arrow(600,470,600,550,'PDO');c.arrow(1000,470,1000,550,'Чтение')
 c.box(430,550,350,125,'MySQL 8.0',['Изолированные учётные данные','Доступ SELECT']);c.box(840,550,320,125,'Файловая система',['Фотографии и ресурсы','Конфигурация вне web/'])
 c.box(40,355,280,180,'Внешний конфиг',['GDE_DATABASE_CONFIG','GDE_BASE_URL','Секреты вне Git']);c.arrow(320,420,430,420)
 c.save('readme-server-architecture.svg')
 inv=json.loads((ROOT/'docs/REPOSITORY_INVENTORY.json').read_text())
 c=Canvas('Структура ГдеОстаться',str(inv['files_count'])+' '+files_label(inv['files_count'])+' • '+str(inv['directories_count_excluding_root'])+' каталогов без корня',760)
 for i,(name,title) in enumerate([('web','Приложение и ресурсы'),('database','Дамп и структура'),('docs','Полные каталоги'),('screenshots','Интерфейсы по ролям'),('deploy','Настройки размещения'),('tools','Проверки поставки')]):
  row=next((r for r in inv['directories'] if r['path']==name),{});x=40+(i%3)*390;y=140+(i//3)*205;count=row.get('recursive_files',0);c.box(x,y,340,145,name+'/',[title,str(count)+' '+files_label(count)+' в поддереве'])
 c.text(40,650,'Корень: README, версия, история и условия использования.',18,color=MUTED)
 c.text(40,690,'Полный список: docs/FILE_CATALOG.md и docs/DIRECTORY_CATALOG.md.',18,color=MUTED);c.save('readme-structure.svg')
 c=Canvas('Основные связи базы данных','Обзор 7 из 16 таблиц • полная схема в database/schema.sql',850)
 boxes=[(40,140,'owners','Собственники'),(440,140,'properties','Объекты'),(840,140,'property_images','Фотографии'),(40,410,'guests','Гости'),(440,410,'booking_requests','Заявки'),(840,410,'booking_messages','Сообщения'),(440,680,'guest_reviews','Отзывы')]
 for x,y,name,title in boxes:c.box(x,y,320,100,name,[title])
 c.arrow(360,190,440,190);c.arrow(760,190,840,190);c.arrow(600,240,600,410)
 c.arrow(360,460,440,460);c.arrow(760,460,840,460)
 c.arrow(200,510,440,730,via=[(200,730)]);c.arrow(760,190,600,680,via=[(790,190),(790,650),(600,650)])
 c.text(840,720,'Стрелки: внешний ключ',17,color=TEAL);c.text(840,750,'Родитель → дочерняя таблица',16,color=MUTED);c.save('readme-er.svg')
 icons=['php','mysql','javascript','html5','css3','nginx','linux','git','github'];c=Canvas('Технологии ГдеОстаться','Основные технологии приложения и сопровождения',430)
 for i,name in enumerate(icons):
  x=70+(i%5)*225;y=120+(i//5)*145;raw=(ASSETS/'technology-logos'/ (name+'.svg')).read_text();svg=ET.fromstring(raw);vb=svg.get('viewBox','0 0 128 128');inner=''.join(ET.tostring(ch,encoding='unicode') for ch in svg)
  for ident in re.findall(r'id="([^"]+)"',inner):inner=inner.replace('id="'+ident+'"','id="'+name+'-'+ident+'"').replace('url(#'+ident+')','url(#'+name+'-'+ident+')')
  labels={'php':'PHP','mysql':'MySQL','javascript':'JavaScript','html5':'HTML5','css3':'CSS3','nginx':'Nginx','linux':'Linux','git':'Git','github':'GitHub'}
  c.parts.append('<svg x="'+str(x)+'" y="'+str(y)+'" width="70" height="70" viewBox="'+vb+'">'+inner+'</svg>');c.text(x+35,y+100,labels[name],16,anchor='middle')
 c.save('readme-technologies.svg')
if __name__=='__main__':build()
