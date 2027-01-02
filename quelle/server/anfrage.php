<?php
// Nimmt Anfragen von wz3d.de/prints/ entgegen und schickt sie als E-Mail an WZ3D. Liegt bei Strato als /web/anfrage/index.php.
// Gespeichert wird keine Anfrage. Gegen Missbrauch zaehlt eine Datei verschluesselte Kennungen, am naechsten Tag faengt sie neu an.
declare(strict_types=1);
const AN='kontakt@wz3d.de',VON='anfrage@wz3d-gaming.de',SEITEN=['https://wz3d.de','https://www.wz3d.de'],JE_STUNDE=5,JE_TAG=80;
header('Content-Type: application/json; charset=utf-8');header('X-Content-Type-Options: nosniff');header('X-Robots-Tag: noindex');header('Cache-Control: no-store');header('Vary: Origin');
function ende(int $c,array $a):void{http_response_code($c);echo json_encode($a);exit;}
$o=$_SERVER['HTTP_ORIGIN']??'';$m=$_SERVER['REQUEST_METHOD']??'GET';
if(!in_array($o,SEITEN,true))ende(403,['fehler'=>'herkunft']);
header('Access-Control-Allow-Origin: '.$o);
if($m==='OPTIONS'){header('Access-Control-Allow-Methods: POST');header('Access-Control-Allow-Headers: Content-Type');header('Access-Control-Max-Age: 86400');http_response_code(204);exit;}
if($m!=='POST')ende(405,['fehler'=>'methode']);
$d=json_decode(file_get_contents('php://input',false,null,0,20000)?:'',true);
if(!is_array($d))ende(400,['fehler'=>'eingabe']);
// Einzeilige Felder verlieren alle Steuerzeichen, damit niemand Mail-Kopfzeilen einschleusen kann
function feld(array $d,string $k,int $max,bool $mehrzeilig=false):string{
  $v=$d[$k]??'';if(!is_string($v)||!preg_match('//u',$v))return '';
  $v=str_replace(["\r\n","\r"],"\n",$v);$v=preg_replace($mehrzeilig?'/[^\P{C}\n]/u':'/\p{C}+/u',$mehrzeilig?'':' ',$v)??'';
  return trim(preg_replace('/^(.{0,'.$max.'}).*$/us','$1',$v)??'');}
// Falle fuer automatische Eintraege: unsichtbares Feld ausgefuellt oder schneller als drei Sekunden
if(feld($d,'webseite',50)!==''||!is_int($d['dauer']??null)||$d['dauer']<3000)ende(200,['ok'=>true]);
$name=feld($d,'name',80);$mail=feld($d,'mail',120);$artikel=feld($d,'artikel',80);
if($name===''||$artikel===''||!filter_var($mail,FILTER_VALIDATE_EMAIL))ende(400,['fehler'=>'kontakt']);
// Zaehler
$datei=__DIR__.'/zaehler.php';$f=@fopen($datei,'c+');
if($f&&flock($f,LOCK_EX)){
  $tag=date('Ymd');$z=json_decode(substr((string)stream_get_contents($f),15)?:'',true);
  if(!is_array($z)||($z['tag']??'')!==$tag)$z=['tag'=>$tag,'salz'=>bin2hex(random_bytes(16)),'n'=>0,'ip'=>[]];
  $k=substr(hash_hmac('sha256',($_SERVER['REMOTE_ADDR']??'').date('H'),$z['salz']),0,20);$c=(int)($z['ip'][$k]??0);
  if($c>=JE_STUNDE||$z['n']>=JE_TAG){fclose($f);ende(429,['fehler'=>'zu viele']);}
  $z['ip'][$k]=$c+1;$z['n']++;ftruncate($f,0);rewind($f);fwrite($f,'<?php exit; ?>'."\n".json_encode($z));fflush($f);flock($f,LOCK_UN);fclose($f);
}else ende(500,['fehler'=>'server']);
$en=($d['sprache']??'')==='en';$t="Neue Anfrage über wz3d.de\n\n";
foreach(['Artikel'=>$artikel,'Größe'=>feld($d,'groesse',80),'Farben'=>feld($d,'farben',1500),'Anzahl'=>feld($d,'anzahl',10),'Nachricht'=>feld($d,'text',3000,true)] as $k=>$v)$t.=$k.': '.($v===''?'keine Angabe':($k==='Nachricht'?"\n".$v:$v))."\n";
$tel=feld($d,'telefon',40);$t.="\nName: $name\nE-Mail: $mail\nTelefon: ".($tel===''?'keine Angabe':$tel)."\nSprache: ".($en?'Englisch':'Deutsch')."\n\nZum Antworten einfach auf „Antworten“ tippen, die Mail geht dann direkt an den Kunden.\n";
$kopf=['From'=>'WZ3D Shop <'.VON.'>','Reply-To'=>$mail,'MIME-Version'=>'1.0','Content-Type'=>'text/plain; charset=utf-8','Content-Transfer-Encoding'=>'base64'];
$betreff='=?UTF-8?B?'.base64_encode('Anfrage: '.feld(['a'=>$artikel],'a',30)).'?=';
if(!@mail(AN,$betreff,chunk_split(base64_encode($t)),$kopf,'-f'.VON))ende(500,['fehler'=>'versand']);
ende(200,['ok'=>true]);
