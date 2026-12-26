#!/usr/bin/env python3
"""Makes WebP copies of the site photos and logos in static/img (run after adding or replacing an image).

Photos get four widths (480, 800, 1200 and the original); logos get one copy. build.py reads
static/img/webp.json and serves the WebP files with srcset; the originals stay for social
previews (og:image), the scripts and the rep sites. Images without a WebP copy (for example
new uploads from the dashboard) keep working as they are.
Needs Pillow:  pip install pillow
"""
import glob, json, os
from PIL import Image

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
IMG = os.path.join(ROOT, "static", "img")
PHOTO_W = (480, 800, 1200)
LOGOS = ("logo.png", "mark.png", "vision-2030.png")
manifest = {}

for path in sorted(glob.glob(os.path.join(IMG, "*.jpg"))):
    name = os.path.splitext(os.path.basename(path))[0]
    im = Image.open(path)
    im.load()
    im = im.convert("RGB")
    widths = []
    for w in PHOTO_W:
        if w < im.width:
            im.resize((w, round(im.height * w / im.width)), Image.LANCZOS).save(os.path.join(IMG, f"{name}-{w}.webp"), "WEBP", quality=82, method=6)
            widths.append(w)
    im.save(os.path.join(IMG, f"{name}.webp"), "WEBP", quality=84, method=6)
    widths.append(im.width)
    manifest[f"img/{name}"] = widths

for logo in LOGOS:
    path = os.path.join(IMG, logo)
    name = os.path.splitext(logo)[0]
    im = Image.open(path)
    im.save(os.path.join(IMG, f"{name}.webp"), "WEBP", quality=90, method=6)
    manifest[f"img/{name}"] = [im.width]

with open(os.path.join(IMG, "webp.json"), "w", encoding="utf8") as f:
    json.dump(manifest, f, indent=1, sort_keys=True)
print(f"{len(manifest)} images -> WebP")
