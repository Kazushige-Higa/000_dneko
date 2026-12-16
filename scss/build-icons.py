"""Run from the project root with fonttools[woff] and @fortawesome/fontawesome-free@6.1.2.
python scss/build-icons.py /path/to/node_modules/@fortawesome/fontawesome-free
"""
import re
import shutil
import sys
from pathlib import Path

from fontTools import subset
from fontTools.ttLib import TTFont

package = Path(sys.argv[1])
dest = Path('css/icons')
dest.mkdir(exist_ok=True)
shutil.copyfile(package / 'LICENSE.txt', dest / 'LICENSE.txt')
sources = [*Path('.').glob('*.php'), *Path('js').glob('*.js'), *Path('scss').glob('*.scss'),
           *Path('css').glob('*.css')]
names = set()
points = set()
for source in sources:
    content = source.read_text()
    names.update(re.findall(r'fa-[a-z0-9-]+', content))
    points.update(int(x, 16) for x in re.findall(r'\\([ef][0-9a-f]{3})', content, re.I))

original = (package / 'css/all.css').read_text()
rules = ['/* Dneko icon subset. Font Awesome Free 6.1.2, Copyright 2022 Fonticons, Inc. See LICENSE.txt. */']
for name, code in re.findall(r'\.(fa-[a-z0-9-]+)::?before\s*\{\s*content: "([^"]+)"', original):
    if name in names:
        points.add(int(code[1:], 16) if code.startswith('\\') else ord(code))
        rules.append(f'.{name}::before{{content:"{code}"}}')

for style, weight in [('brands',400), ('regular',400), ('solid',900)]:
    font = TTFont(package / f'webfonts/fa-{style}-{weight}.ttf')
    font.flavor = 'woff2'
    select = subset.Subsetter()
    select.populate(unicodes=points)
    select.subset(font)
    family = 'Dneko Brands' if style == 'brands' else 'Dneko Icons'
    for record in font['name'].names:
        if record.nameID in (1,3,4,6,16):
            title = family if record.nameID in (1,16) else family + ' ' + style
            record.string = title.replace(' ', '') if record.nameID == 6 else title
    font.save(dest / f'{style}.woff2')
    # Existing pseudo-elements use the older CSS family names.
    aliases = ['Font Awesome 5 Brands'] if style == 'brands' else ['Font Awesome 5 Free','Font Awesome 6 Free','FontAwesome']
    for alias in [family, *aliases]:
        rules.append(f'@font-face{{font-family:"{alias}";font-style:normal;font-weight:{weight};font-display:block;src:url({style}.woff2) format("woff2")}}')
rules.extend([
    '.fa,.fas,.fa-solid,.far,.fa-regular,.fab,.fa-brands{display:inline-block;line-height:1;font-style:normal;font-variant:normal;text-rendering:auto;-webkit-font-smoothing:antialiased}',
    '.fa,.fas,.fa-solid{font-family:"Dneko Icons";font-weight:900}',
    '.far,.fa-regular{font-family:"Dneko Icons";font-weight:400}',
    '.fab,.fa-brands{font-family:"Dneko Brands";font-weight:400}',
])
(dest / 'icons.css').write_text('\n'.join(rules)+'\n')
