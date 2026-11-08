from pathlib import Path
import json,re,xml.etree.ElementTree as ET,subprocess,html,urllib.parse,hashlib
root=Path(__file__).resolve().parents[1];errors=[]
paths=[x.decode() for x in subprocess.check_output(['git','ls-files','--cached','--others','--exclude-standard','-z'],cwd=root).split(b'\0') if x]
for rel in paths:
    p=root/rel
    if any(x in p.parts for x in ['private','uploads','blog-uploads','demo-storage']):errors.append('Пользовательские вложения: '+rel)
    if p.suffix in ['.md','.php','.py','.json','.yml','.sql','.css','.js','.svg'] or p.name in ['README','LICENSE','NOTICE','VERSION']:
        text=p.read_bytes().decode('utf-8')
        if '\r' in text:errors.append('Окончания строк: '+rel)
        if re.search(r'-----BEGIN (?:RSA |OPENSSH |EC )?PRIVATE KEY-----|\b(?:ghp_|github_pat_)[A-Za-z0-9_]{20,}|\bAKIA[A-Z0-9]{16}|\bsk-(?:proj-)?[A-Za-z0-9_-]{30,}',text):errors.append('Проверьте секрет: '+rel)
    if p.suffix=='.svg':ET.parse(p)
    if p.suffix=='.md':
        text=p.read_text(encoding='utf8')
        if text.count('<details>')!=text.count('</details>'):errors.append('details: '+rel)
        for url in re.findall(r'(?:href|src)="([^"]+)"|\]\(([^)]+)\)',text):
            target=html.unescape(url[0] or url[1]).split('#')[0]
            if not target or re.match(r'^[a-z]+:',target):continue
            dest=(p.parent/urllib.parse.unquote(target)).resolve()
            if not dest.is_relative_to(root) or not dest.exists():errors.append(rel+' → '+target)
readme=(root/'README.md').read_text(encoding='utf8');assert len(re.findall(r'^## ',readme,re.M))==11
for tag in re.findall(r'<table\b[^>]*>',readme):
    if 'width="100%"' not in tag:errors.append('Ширина таблицы README')
catalog=json.loads((root/'database/catalog.json').read_text());assert len(catalog['tables'])==17 and sum(catalog['tables'].values())==7170
for file in ['schema.sql','demo.sql']:
    tables=set(re.findall(r'CREATE (?:TABLE|VIEW) `([^`]+)`',(root/'database'/file).read_text()))
    if tables!=set(catalog['tables']):errors.append('Неполная схема: '+file+' отсутствуют='+str(set(catalog['tables'])-tables)+' лишние='+str(tables-set(catalog['tables'])))
inventory=json.loads((root/'docs/REPOSITORY_INVENTORY.json').read_text());assert len(set(paths))==inventory['files_count'],(len(set(paths)),inventory['files_count'])
assert set(paths)=={r['path'] for r in inventory['files']}
for line in (root/'docs/SHA256SUMS.txt').read_text().splitlines():
    expected,rel=line.split('  ',1)
    if hashlib.sha256((root/rel).read_bytes()).hexdigest()!=expected:errors.append('Контрольная сумма: '+rel)
print(json.dumps({'files':len(paths),'base_tables':16,'views':1,'stored_rows':6870,'view_rows':300,'errors':errors},ensure_ascii=False));assert not errors
