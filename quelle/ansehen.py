# Macht Bilder aller Seiten (Computer und Handy) und prüft Verweise: ansehen.py [bilderordner]
import os,re,subprocess,sys,time
from playwright.sync_api import sync_playwright as P
Z=os.path.dirname(os.path.dirname(os.path.abspath(__file__)));B=sys.argv[1] if len(sys.argv)>1 else '/tmp/wz3d-bilder';os.makedirs(B,exist_ok=True);F=0
S=['index.html','gaming/index.html','en/index.html','en/gaming/index.html','impressum.html','datenschutz.html','404.html']
for n in S:
    for h in re.findall(r'(?:href|src)="(/[^"]*)"',open(f'{Z}/{n}').read()):
        q=re.split('[#?]',h)[0];q=Z+q+('index.html' if q.endswith('/') else '')
        if not os.path.exists(q):F+=1;print('FEHLT',n,h)
s=subprocess.Popen([sys.executable,'-m','http.server','8171','-d',Z],stdout=-3,stderr=-3);time.sleep(.7)
with P() as p:
    b=p.chromium.launch(executable_path='/usr/bin/google-chrome',args=['--no-sandbox']) if os.path.exists('/usr/bin/google-chrome') else p.chromium.launch()
    for n in S:
        for w,h in((1440,900),(820,1100),(360,740)):
            g=b.new_page(viewport=dict(width=w,height=h));g.goto('http://localhost:8171/'+n);g.evaluate("document.querySelectorAll('img').forEach(i=>i.loading='eager')");g.wait_for_timeout(700)
            x=g.evaluate('document.documentElement.scrollWidth');F+=x>w;x>w and print('ZU BREIT',n,w,x);g.screenshot(path=f"{B}/{n.replace('/','-')[:-5]}-{w}.png",full_page=True);g.close()
s.kill();print('ALLES OK' if not F else f'FEHLER {F}',B)
