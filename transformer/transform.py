from pathlib import Path
import re

src = Path('src')
build = Path('build')

files = sorted(src.glob('*.md'))
i = 0
for file in files:
    i += 1
    page_name = re.sub(r'^[0-9\.]*', '', file.stem)
    page_dir = build / f'{i:02d}.{page_name}'
    page_dir.mkdir()
    dst_file = page_dir / 'default.md'
    open(dst_file, 'w').write(f"""---
title: {page_name.replace('_', ' ')}
body_classes: title-center title-h1h2
---
{open(file).read()}""")


