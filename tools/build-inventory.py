#!/usr/bin/env python3
"""Обновляет полный реестр состава выпуска из списка файлов Git."""
from table_layout import responsive_tables
from pathlib import Path
import json,subprocess,hashlib,html,re
ROOT=Path(__file__).resolve().parents[1]
OUT=ROOT/'docs/REPOSITORY_INVENTORY.json'
DOC=ROOT/'docs/FILE_CATALOG.md'
DIRECTORIES=ROOT/'docs/DIRECTORY_CATALOG.md'
def collect():
 result=subprocess.run(['git','ls-files','--cached','--others','--exclude-standard','-z'],cwd=ROOT,check=True,capture_output=True).stdout
 paths={p.decode('utf8') for p in result.split(b'\0') if p}
 paths.update([str(p.relative_to(ROOT)).replace('\\','/') for p in (OUT,DOC,DIRECTORIES)])
 return sorted(p for p in paths if (ROOT/p).is_file() or p in {OUT.relative_to(ROOT).as_posix(),DOC.relative_to(ROOT).as_posix(),DIRECTORIES.relative_to(ROOT).as_posix()})
def category(path):
 if path.startswith('web/assets/'):return 'Ресурс интерфейса'
 if path.startswith('web/'):return 'Веб-приложение'
 if path.startswith('database/'):return 'База данных'
 if path.startswith('screenshots/'):return 'Снимок экрана' if path.endswith(('.png','.jpg','.webp')) else 'Каталог экранов'
 if path.startswith('deploy/'):return 'Развёртывание'
 if path.startswith('tools/'):return 'Инструмент сопровождения'
 if path.startswith('docs/assets/'):return 'Иллюстрация или исходный логотип'
 if path.startswith('docs/'):return 'Документация'
 return 'Описание и условия выпуска'
def write(path,text):path.parent.mkdir(parents=True,exist_ok=True);path.write_text(responsive_tables(text,path) if path.suffix=='.md' else text,encoding='utf8',newline='\n')
paths=collect();dirs={'.'}
for path in paths:
 for parent in Path(path).parents:
  if str(parent)!='.':dirs.add(parent.as_posix())
rows=[]
for directory in sorted(dirs,key=lambda p:(p!='.',p)):
 prefix='' if directory=='.' else directory+'/'
 direct_files=sum(p.startswith(prefix) and '/' not in p[len(prefix):] for p in paths)
 direct_dirs=sum(d!='.' and Path(d).parent.as_posix()==directory for d in dirs)
 recursive_files=sum(p.startswith(prefix) for p in paths)
 rows.append({'path':directory,'direct_files':direct_files,'direct_directories':direct_dirs,'recursive_files':recursive_files})
record={'release':(ROOT/'VERSION').read_text().strip(),'count_basis':'Файлы Git, включая подготовленные к первому выпуску; игнорируемые локальные данные исключены. Корень учтён отдельной строкой, не дополнительным каталогом.','files_count':len(paths),'directories_count_excluding_root':len(dirs)-1,'files':[{'path':p,'category':category(p)} for p in paths],'directories':rows}
write(OUT,json.dumps(record,ensure_ascii=False,indent=2)+'\n')
body='# Полный каталог файлов\n\nСостав выпуска '+record['release']+'. Файлов: **'+str(len(paths))+'**. Каталогов без корня: **'+str(len(dirs)-1)+'**. Перечень соответствует [машиночитаемому реестру](REPOSITORY_INVENTORY.json).\n\n<table width="100%"><thead><tr><th width="330" align="left">Путь</th><th width="670" align="left">Назначение</th></tr></thead><tbody>\n'
for p in paths:body+='<tr><td align="left" valign="top"><a href="../'+html.escape(p,quote=True)+'"><code>'+html.escape(p)+'</code></a></td><td align="left" valign="top">'+category(p)+'</td></tr>\n'
write(DOC,body+'</tbody></table>\n')
body='# Полный каталог папок\n\nПрямые количества учитывают только непосредственных детей каталога; рекурсивные включают его поддерево. Корень показан отдельно.\n\n<table width="100%"><thead><tr><th width="550" align="left">Каталог</th><th width="150" align="left">Файлов напрямую</th><th width="150" align="left">Подкаталогов напрямую</th><th width="150" align="left">Файлов рекурсивно</th></tr></thead><tbody>\n'
for row in rows:body+='<tr><td align="left" valign="top"><code>'+html.escape(row['path'])+'</code></td><td align="right" valign="top">'+str(row['direct_files'])+'</td><td align="right" valign="top">'+str(row['direct_directories'])+'</td><td align="right" valign="top">'+str(row['recursive_files'])+'</td></tr>\n'
write(DIRECTORIES,body+'</tbody></table>\n')
def file_label(n):return 'файл' if n%10==1 and n%100!=11 else ('файла' if n%10 in [2,3,4] and n%100 not in [12,13,14] else 'файлов')
readme=(ROOT/'README.md').read_text(encoding='utf8')
start=readme.index('<a id="structure"></a>');end=readme.index('<a id="public"></a>',start)
section=readme[start:end]
count=str(len(paths))+' '+file_label(len(paths));directory_count=str(len(dirs)-1)
section=re.sub(r'(Структура ГдеОстаться: )\d+ [^,]+, \d+ каталогов',lambda m:m[1]+count+', '+directory_count+' каталогов',section)
section=re.sub(r'(\*\*Состав выпуска:\*\* )\d+ \S+ и \d+ каталогов',lambda m:m[1]+count+' и '+directory_count+' каталогов',section)
section=re.sub(r'(📂 Все каталоги · )\d+ каталогов',lambda m:m[1]+directory_count+' каталогов',section)
compact='<table width="100%"><thead><tr><th width="250" align="left">Каталог</th><th width="250" align="left">Файлов напрямую</th><th width="500" align="left">Подкаталогов напрямую</th></tr></thead><tbody>\n'
for row in rows:compact+='<tr><td align="left" valign="top"><code>'+html.escape(row['path'])+'</code></td><td align="right" valign="top">'+str(row['direct_files'])+'</td><td align="right" valign="top">'+str(row['direct_directories'])+'</td></tr>\n'
compact+='</tbody></table>'
section=re.sub(r'<table\b.*?</table>',lambda m:compact,section,count=1,flags=re.S)
write(ROOT/'README.md',readme[:start]+section+readme[end:])
print(json.dumps({'files':len(paths),'directories':len(dirs)-1},ensure_ascii=False))
