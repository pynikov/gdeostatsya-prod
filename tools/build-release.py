from pathlib import Path
import json,hashlib
root=Path(__file__).resolve().parents[1]
files=sorted([root/'README.md',root/'CHANGELOG.md',root/'LICENSE',root/'NOTICE',root/'VERSION',*root.glob('docs/*.md'),*root.glob('docs/assets/*.svg'),*root.glob('docs/assets/wdsr/*'),*root.glob('database/*')])
rows=[{'path':p.relative_to(root).as_posix(),'sha256':hashlib.sha256(p.read_bytes()).hexdigest()} for p in files if p.is_file()]
register=root/'docs/DOCUMENT_REGISTER.json';register.write_text(json.dumps({'version':'1.0.0','documents':rows},ensure_ascii=False,indent=2)+'\n',encoding='utf8',newline='\n')
rows.append({'path':register.relative_to(root).as_posix(),'sha256':hashlib.sha256(register.read_bytes()).hexdigest()})
(root/'docs/SHA256SUMS.txt').write_text(''.join(x['sha256']+'  '+x['path']+'\n' for x in rows),encoding='utf8',newline='\n')
print('Release documents:',len(rows))
