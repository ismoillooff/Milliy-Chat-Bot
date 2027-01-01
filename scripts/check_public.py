#!/usr/bin/env python3
"""Check tracked text for embedded Telegram credentials and legacy identities."""
from pathlib import Path
import re
import subprocess
root = Path(__file__).resolve().parents[1]
files = subprocess.check_output(['git', 'ls-files', '-z'], cwd=root).decode().split('\0')
problems = []
for name in filter(None, files):
    p = root / name
    try:
        text = p.read_text()
    except (UnicodeError, IsADirectoryError):
        continue
    if re.search(r'\b\d{6,12}:[A-Za-z0-9_-]{15,}', text):
        problems.append(f'{name}: embedded Telegram token')
    if p.suffix == '.php' and re.search(r'(?i)(?:KreativDeveloper|ChatBot_News|Jamoldinov)', text):
        problems.append(f'{name}: legacy maintainer identity')
if problems:
    raise SystemExit('\n'.join(problems))
print('Public source checks passed')
