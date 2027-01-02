(()=>{const D=/*DATEN*/,q=s=>[...document.querySelectorAll(s)],e=s=>document.querySelector(s),g=e('#anfrage'),F=g.querySelector('form'),U='https://wz3d-gaming.de/anfrage/',w=e('.wahl'),z=w.querySelector('span');let auf=0,von=null;
// Farben: Auswahl auf der Seite und im Fenster ist dieselbe
const G=g.querySelector('.palette');q('#farben h3,#farben .farben').forEach(x=>G.append(x.cloneNode(true)));const b=q('.farben button'),gew=new Set();
function zeig(){b.forEach(x=>x.setAttribute('aria-pressed',gew.has(x.dataset.f)));const t=[...gew].join(', ');z.textContent=t||D.leer;w.classList.toggle('an',!!t);g.querySelector('.gewaehlt').textContent=t||D.keine}
b.forEach(x=>{x.type='button';x.onclick=()=>{gew.has(x.dataset.f)?gew.delete(x.dataset.f):gew.add(x.dataset.f);zeig()}});w.querySelector('button').onclick=()=>{gew.clear();zeig()};
// Artikel im Fenster
const A=F.elements.artikel,K=g.querySelector('.groessen'),O=F.elements.andere,OP=O.placeholder;
function artikel(){const a=D.waren[A.value];g.querySelector('.vorschau').src=a.bild;K.innerHTML='';[...a.g.map(x=>x+' cm'),D.egal].forEach((t,i)=>{const l=document.createElement('label'),r=document.createElement('input');r.type='radio';r.name='groesse';r.value=i<a.g.length?t:'';r.checked=!i;l.append(r,t);K.append(l)});K.hidden=!a.g.length;O.placeholder=a.m||OP;O.setAttribute('aria-label',O.placeholder);O.required=!!a.m;feld();F.elements.text.placeholder=a.t}
function feld(){const r=F.querySelector('[name=groesse]:checked');O.hidden=!(K.hidden||!r||!r.value)}
A.onchange=artikel;K.onchange=feld;
function werte(){const r=K.hidden?null:F.querySelector('[name=groesse]:checked'),v=n=>F.elements[n].value.trim();return{artikel:D.waren[A.value].n,groesse:(r&&r.value)||v('andere'),farben:[...gew].join(', '),anzahl:v('anzahl'),text:v('text'),name:v('name'),mail:v('mail'),telefon:v('telefon'),webseite:v('webseite'),sprache:D.sprache,dauer:Math.round(performance.now()-auf)}}
function post(){const d=werte(),L=D.zeilen;return'mailto:kontakt@wz3d.de?subject='+encodeURIComponent(D.betreff+': '+d.artikel)+'&body='+encodeURIComponent([L[0]+': '+d.artikel,L[1]+': '+d.groesse,L[2]+': '+d.farben,L[3]+': '+d.anzahl,L[4]+': '+d.text,'',L[5]+': '+d.name,L[6]+': '+d.mail,L[7]+': '+d.telefon].join('\r\n'))}
function auswahl(n){A.value=Math.max(0,D.waren.findIndex(x=>x.n===n));artikel();zeig();zustand('offen');auf=performance.now();g.showModal();F.scrollTop=0;document.documentElement.classList.add('fest')}
function zustand(s){g.dataset.s=s;const k=g.querySelector('.senden');k.disabled=s==='laeuft';k.textContent=s==='laeuft'?D.laeuft:D.senden}
q('.post').forEach(a=>a.onclick=x=>{x.preventDefault();von=a;auswahl(a.dataset.was)});
g.onclose=()=>{document.documentElement.classList.remove('fest');von&&von.focus({preventScroll:true})};q('#anfrage .zu').forEach(x=>x.onclick=()=>g.close());
// Klick neben das Fenster schliesst nur, solange noch nichts eingetippt ist
g.onmousedown=x=>{if(x.target===g&&!['text','name','mail','telefon'].some(n=>F.elements[n].value))g.close()};
F.onsubmit=async x=>{x.preventDefault();if(g.dataset.s==='laeuft')return;zustand('laeuft');try{const s=new AbortController,t=setTimeout(()=>s.abort(),15000),r=await fetch(U,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(werte()),signal:s.signal});clearTimeout(t);const a=await r.json();if(!r.ok||!a.ok)throw 0;zustand('fertig');g.querySelector('.danke').focus();F.elements.text.value='';gew.clear();zeig()}catch(f){const l=g.querySelector('.ersatz a');l.href=post();zustand('fehler');g.querySelector('.ersatz').scrollIntoView({block:'nearest'})}};
F.oninput=()=>{if(g.dataset.s==='fehler')g.querySelector('.ersatz a').href=post()};
// Kategorien
const t=q('.kat button');t.forEach(x=>x.onclick=()=>{t.forEach(y=>y.setAttribute('aria-pressed',y===x));q('.ware').forEach(a=>a.hidden=!!x.dataset.k&&!a.dataset.k.split(' ').includes(x.dataset.k)&&a.dataset.k!=='immer')});zeig()})()
