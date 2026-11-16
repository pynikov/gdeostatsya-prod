"""Пересчёт текущего дерева Git: файлы, каталоги и назначения; без доступа к серверу."""
from table_layout import responsive_tables
from pathlib import Path,PurePosixPath
from html import escape
from urllib.parse import quote
from urllib.parse import unquote
import subprocess,json,re,argparse,hashlib
ROOT=Path(__file__).resolve().parents[1]
SPECIAL=ROOT.name in {'glavbuh-prod','zemtorgi-prod'}
JSON_PATH='docs/source-inventory.json' if SPECIAL else 'docs/GIT_TREE.json'
FILES_PATH='docs/SOURCE_CATALOG.md' if SPECIAL else 'docs/GIT_FILES.md'
TREE_PATH='docs/REPOSITORY_TREE.md' if SPECIAL else 'docs/GIT_DIRECTORIES.md'
OUTPUTS=[JSON_PATH,FILES_PATH,TREE_PATH]
def plural(n,a,b,c):return str(n)+' '+(a if n%10==1 and n%100!=11 else b if n%10 in [2,3,4] and n%100 not in [12,13,14] else c)
def table(headers,rows,widths=None):
    import html
    if len(headers)==2:
        widths=[330,670]
    elif len(headers)==3:
        widths=[250,250,500]
    else:
        widths=widths or [None]*len(headers)
    if headers in (['Файл','Назначение'],['Каталог','Назначение']):
        headers=['Путь','Назначение']
    cells=[]
    for label,width in zip(headers,widths):
        size=f' width="{width}"' if width else ''
        cells.append(f'<th{size} align="left">{html.escape(label)}</th>')
    lines=['<table width="100%"><thead><tr>'+''.join(cells)+'</tr></thead><tbody>']
    for row in rows:
        cells=[]
        for value in row:
            alignment='right' if value.strip().isdecimal() else 'left'
            cells.append(f'<td align="{alignment}" valign="top">{value}</td>')
        lines.append('<tr>'+''.join(cells)+'</tr>')
    lines.append('</tbody></table>')
    return '\n'.join(lines)+'\n'

def outputs():
    raw=subprocess.check_output(['git','ls-files','-z','--cached','--others','--exclude-standard'],cwd=ROOT)
    files=sorted({x.decode() for x in raw.split(b'\0') if x and (ROOT/x.decode()).is_file()}|set(OUTPUTS))
    directories=sorted({str(p) for name in files for p in PurePosixPath(name).parents if str(p)!='.'})
    previous={}
    old=ROOT/FILES_PATH
    if old.exists():
        for href,description in re.findall(r'<tr><td\b[^>]*>.*?<a href="([^"]+)".*?</td><td\b[^>]*>(.*?)</td></tr>',old.read_text('utf8'),re.S):
            previous[unquote(href).removeprefix('../')]=description
    def purpose(name):
        if name in previous:return previous[name]
        exact={'.editorconfig':'Единые кодировка, окончания строк и правила пробелов.','tools/refresh_repository_catalog.py':'Воспроизводимый пересчёт файлов и каталогов текущего Git-дерева.',JSON_PATH:'Машинный реестр всех файлов Git и прямых количеств каталогов.',FILES_PATH:'Полный перечень файлов Git с назначением каждой записи.',TREE_PATH:'Полное дерево каталогов и правила подсчёта.'}
        if name in exact:return exact[name]
        if name.endswith('.md'):
            try:
                found=re.search(r'^# (.+)$',(ROOT/name).read_text('utf8'),re.M)
                if found:return escape(found[1])+'.'
            except OSError:pass
        group=PurePosixPath(name).parts[0]
        return {'docs':'Документ, схема или реестр сопровождения.','screenshots':'Снимок интерфейса или паспорт набора.','android':'Исходник, ресурс или настройка Android-клиента.','app':'Компонент приложения.','web':'Компонент веб-приложения.','tools':'Инструмент проверки или сопровождения.','tests':'Автоматическая проверка поведения.','server':'Серверный обработчик или инструмент интеграции.','assets':'Локальный графический, шрифтовой или стилевой ресурс.','.github':'Автоматизация GitHub.','releases':'Сохранённый исторический материал выпуска.'}.get(group,'Исходный или конфигурационный файл поставки.')
    rows=[]
    for directory in ['.']+directories:
        rows.append({'path':directory,'direct_files':sum(str(PurePosixPath(x).parent)==directory for x in files),'direct_subdirectories':sum(str(PurePosixPath(x).parent)==directory for x in directories)})
    identity=hashlib.sha256(('\n'.join(files)+'\n').encode()).hexdigest()
    record={'branch':'main','basis':'git ls-files --cached --others --exclude-standard; без .git, игнорируемых зависимостей, runtime и локальных секретов','pathset_sha256':identity,'files':files,'file_count':len(files),'directory_count':len(directories),'directories':directories,'directory_rows':rows,'root_counted_as_directory':False}
    note=f'Текущее дерево ветки main: {plural(len(files),"файл","файла","файлов")} · {plural(len(directories),"каталог","каталога","каталогов")}. Корень учтён отдельной строкой, не дополнительным каталогом. Полный SHA опубликованной ревизии доступен в истории файла GitHub; pathset_sha256 в JSON фиксирует точный состав путей.\n\n'
    catalog='# Полный файловый реестр Git\n\n'+note+table(['Файл','Назначение'],[['<a href="../'+quote(name,safe='/._-')+'"><code>'+escape(name)+'</code></a>',purpose(name)] for name in files])
    tree='# Полное дерево каталогов Git\n\n'+note+'Прямые количества относятся только к непосредственным файлам и подкаталогам текущей строки. Полный машинный список: ['+PurePosixPath(JSON_PATH).name+']('+PurePosixPath(JSON_PATH).name+').\n\n'+table(['Каталог','Файлов напрямую','Подкаталогов напрямую'],[['<a href="../'+quote(row['path'],safe='/._-')+'"><code>'+escape(row['path'])+'</code></a>',str(row['direct_files']),str(row['direct_subdirectories'])] for row in rows])
    if ROOT.name=='zemtorgi-prod':tree+='\n## Полный перечень файлов\n\n```text\n'+'\n'.join(files)+'\n```\n'
    result={JSON_PATH:json.dumps(record,ensure_ascii=False,indent=2)+'\n',FILES_PATH:catalog,TREE_PATH:tree}
    readme=(ROOT/'README.md').read_text('utf8')
    found=re.search(r'^## 📂 [^\n]+\n',readme,re.M)
    if found:
        following=re.search(r'^## ',readme[found.end():],re.M);end=found.end()+following.start() if following else len(readme)
        oldblock=readme[found.end():end];tail=''
        separator=oldblock.rfind('\n---')
        if separator>=0:tail=oldblock[separator:]
        else:
            anchor=re.search(r'(\s*<a\s+(?:id|name)=[^>]+></a>\s*)$',oldblock)
            if anchor:tail=anchor[1]
        image=re.search(r'<img[^>]+src="([^"]+\.svg)"',oldblock)
        markdown_image=re.search(r'!\[[^\]]*\]\(([^)]+\.svg)\)',oldblock)
        if image is None:image=markdown_image
        if image:
            svgpath=unquote(image[1]);target=(ROOT/svgpath).resolve()
            if target.is_relative_to(ROOT.resolve()) and target.is_file():
                groups=[('.',sum('/' not in x for x in files))]+[(d,sum(x.startswith(d+'/') for x in files)) for d in directories if '/' not in d]
                fc=plural(len(files),'файл','файла','файлов');dc=plural(len(directories),'каталог','каталога','каталогов')
                def diagram(narrow=False):
                    cols=1 if narrow else 3;width=500 if narrow else 1120;step=108;h=128+((len(groups)+cols-1)//cols)*step
                    svg=f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {width} {h}" role="img"><title>Текущее дерево Git: {fc}, {dc}</title><rect width="{width}" height="{h}" rx="18" fill="#F4F8FC"/><g font-family="Arial,sans-serif" fill="#073365"><text x="24" y="34" font-size="24" font-weight="700">Структура репозитория</text><text x="24" y="64" font-size="18">{fc} · {dc}</text><text x="24" y="90" font-size="15">В папках — файлы рекурсивно; корень — напрямую.</text>'
                    cell=(width-48)//cols
                    for i,(name,count) in enumerate(groups):
                        x=24+i%cols*cell;y=112+i//cols*step
                        svg+=f'<rect x="{x}" y="{y}" width="{cell-12}" height="88" rx="10" fill="white" stroke="#0B6C8C"/><text x="{x+14}" y="{y+31}" font-size="20" font-weight="700">{escape("Корневые файлы" if name=="." else name+"/")}</text><text x="{x+14}" y="{y+62}" font-size="18">{plural(count,"файл","файла","файлов")}</text>'
                    return svg+'</g></svg>\n'
                result[svgpath]=diagram()
                for mobile in re.findall(r'<source[^>]+srcset="([^"]+\.svg)"',oldblock):
                    if (ROOT/unquote(mobile)).is_file():result[unquote(mobile)]=diagram(True)
                pic=re.search(r'<picture>.*?</picture>',oldblock,re.S)
                display=pic.group() if pic else image.group()+'>'
                if not pic:
                    tag=re.search(r'<img\b[^>]*>',oldblock,re.S);display=tag.group() if tag else '<img src="'+svgpath+'" width="100%" alt="Структура проекта">'
                display=re.sub(r'alt="[^"]*"','alt="Структура проекта: '+fc+', '+dc+'"',display)
                returned=next((line for line in oldblock.splitlines() if '↑ К разделам' in line),'[↑ К разделам](#разделы)')
                links=f'[Все файлы и назначения]({FILES_PATH}) · [Все каталоги]({TREE_PATH}) · [Машинный реестр]({JSON_PATH})'
                intro = oldblock.lstrip().split('\n\n',1)[0]
                if intro.startswith('<'):intro='Главные точки входа и каталоги показывают, где искать код приложения, конфигурацию и документацию.'
                body='\n'+intro+'\n\n'+display+'\n\n**'+fc+' · '+dc+'.** Прямые количества относятся только к непосредственным файлам и подкаталогам строки; корень учтён отдельно.\n\n<details>\n<summary><strong>📂 Все каталоги и корень · строк: '+str(len(rows))+'</strong></summary>\n\n'+table(['Каталог','Файлов напрямую','Подкаталогов напрямую'],[['<a href="'+quote(row['path'],safe='/._-')+'"><code>'+escape(row['path'])+'</code></a>',str(row['direct_files']),str(row['direct_subdirectories'])] for row in rows])+'\n</details>\n\n'+links+'\n\n'+returned+'\n'+tail
                result['README.md']=readme[:found.end()]+body+readme[end:]
    return result
def main():
    p=argparse.ArgumentParser(description=__doc__);p.add_argument('--check',action='store_true');a=p.parse_args();bad=[]
    for name,text in outputs().items():
        target=ROOT/name
        if name.endswith('.md'):text=responsive_tables(text,target)
        wanted=text.encode()
        if a.check:
            if not target.exists() or target.read_bytes()!=wanted:bad.append(name)
        else:target.parent.mkdir(parents=True,exist_ok=True);target.write_bytes(wanted)
    if bad:raise SystemExit('Пересчитайте каталоги: '+', '.join(bad))
    print('Каталоги Git '+('проверены' if a.check else 'обновлены'))
if __name__=='__main__':main()
