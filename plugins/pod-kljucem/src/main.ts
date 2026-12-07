import {t,localized,Lang} from './i18n';
import type {PuzzleRenderer,Part,Contact} from './renderer';
import type {Construction} from './craft';
import type {Tool} from './engine';
import {MechanicalAudio} from './audio';
import {tools,icon,nextTarget} from './tools';
type Round={id:string;day:string;scope:string;revision:number;status:string;title:Record<string,string>;inscription:Record<string,string>|null;story:Record<string,string>;difficulty:string;material:string;construction:Construction|null;parts:Part[];moves:number;hints:Record<string,string>[];resets:number;active:number;canUndo:boolean;potential:number;score:number|null;optimal:number|null;artifact:Record<string,string>|null;puzzle:string;puzzleVersion:number;motionPath?:Record<string,number>[]};
type Boot={day:string;title:Record<string,string>;story:Record<string,string>;difficulty:string;number:number;next:string;round:Round|null;preview:Round;practice:{id:string;title:Record<string,string>}[];archive:{day:string;title:Record<string,string>}[];statistics:{count:number;histogram:number[];compared:number;lower:number;percent:number|null}|null;account:{streak:number;rank:number|null}|null};
const app=document.querySelector<HTMLElement>('#pk-app')!;
const $=<T extends HTMLElement=HTMLElement>(id:string)=>document.getElementById('pk-'+id) as T;
const tr=(key:string)=>t(key,lang);
const loc=(v:Record<string,string>)=>localized(v,lang);
let lang:Lang='sr',round:Round|null=null,boot:Boot|null=null,renderer:PuzzleRenderer|null=null,selected='',busy=false,pending:Record<string,unknown>|null=null,sound=false,audio:MechanicalAudio|null=null,alive=true,rendererLoading=false,rendererFailed=false,activity=Date.now();
let tool:Tool='hand',preview:Round|null=null,bubbleTimer=0,contactAt:Contact|null=null;
let deferredContact:{contact:Contact;tool:Tool}|null=null;
const scene=()=>round??preview;
const currentRound=():Round|null=>round;
let storedTheme=false;try{const l=localStorage.getItem('pk-language');if(l==='sr'||l==='cy'||l==='en')lang=l;sound=localStorage.getItem('pk-sound')==='on';storedTheme=['dark','light'].includes(localStorage.getItem('dnevne-igrice-tema')??'');}catch{}
const channel='BroadcastChannel' in window?new BroadcastChannel('pod-kljucem'):null;
class APIError extends Error{constructor(public code:string,public status:number){super(code);}}
function apiURL(path:string){const base=new URL(app.dataset.api!);if(base.searchParams.has('rest_route')){const [route,query]=path.split('?');base.searchParams.set('rest_route',base.searchParams.get('rest_route')!.replace(/\/?$/,'/')+route);new URLSearchParams(query).forEach((v,k)=>base.searchParams.set(k,v));return base;}return new URL(path,base);}
async function api(path:string,body?:Record<string,unknown>){const headers:Record<string,string>={'X-PK-Token':app.dataset.token!};if(app.dataset.nonce)headers['X-WP-Nonce']=app.dataset.nonce;if(app.dataset.preview)headers['X-PK-Preview']='1';if(body)headers['Content-Type']='application/json';
 const response=await fetch(apiURL(path),{method:body?'POST':'GET',credentials:'same-origin',headers,body:body?JSON.stringify(body):undefined,cache:'no-store'});let data;try{data=await response.json();}catch{throw new APIError('error',response.status);}
 if(!response.ok)throw new APIError(data.code??'error',response.status);return data;
}
function message(key:string){$('message').classList.toggle('pk-message-info',['gate','renderReady','busy','sync'].includes(key));$('message').textContent=tr(key);}
function setBusy(v:boolean){busy=v;app.setAttribute('aria-busy',String(v));renderer?.lock(v?pending?.command!=='heartbeat':!!pending);for(const el of document.querySelectorAll<HTMLButtonElement>('#pk-targets button,#pk-start,#pk-undo,#pk-reset,#pk-hint,#pk-abandon'))el.disabled=v||!!pending; if(!v&&scene())updateControls();}
function beep(kind='tap',completed=round?.status==='completed'){if(!sound)return;try{audio??=new MechanicalAudio();audio.play(kind,completed);}catch{}}
function make(tag:string,text?:string){const e=document.createElement(tag);if(text)e.textContent=text;return e;}
function button(text:string,action:()=>void){const b=document.createElement('button');b.type='button';b.textContent=text;b.addEventListener('click',action);return b;}
function translate(){document.documentElement.lang=lang==='en'?'en':lang==='cy'?'sr-Cyrl':'sr-Latn';document.querySelectorAll<HTMLElement>('[data-i18n]').forEach(e=>e.textContent=tr(e.dataset.i18n!));$('theme').setAttribute('aria-label',tr('theme'));$('sound').textContent=tr(sound?'soundOn':'soundOff');$('sound').setAttribute('aria-label',tr(sound?'soundOn':'soundOff'));$('sound').setAttribute('title',tr(sound?'soundOn':'soundOff'));$('sound').setAttribute('aria-pressed',String(sound));$('stage').setAttribute('aria-label',tr('stageLabel'));$('bubble-close').setAttribute('aria-label',tr('close'));renderTools();document.querySelectorAll<HTMLOptionElement>('#pk-category option').forEach(o=>o.textContent=tr(o.value));$('language').setAttribute('aria-label','Jezik / Language');($('language') as HTMLSelectElement).value=lang;if(boot)showBoot();if(scene())render(false);}
function showBoot(){if(!boot)return;const seconds=Math.max(0,Math.floor((Date.parse(boot.next)-Date.now())/1000));$('next').textContent=String(Math.floor(seconds/3600)).padStart(2,'0')+':'+formatTime(seconds%3600);$('day').textContent=tr('day')+' #'+String(boot.number).padStart(3,'0')+' · '+boot.day;if(!round){$('title').textContent=loc(boot.title);$('story').textContent=loc(boot.story);$('difficulty').textContent=tr(boot.difficulty);}
 $('practice').replaceChildren(...boot.practice.map(p=>button(loc(p.title),()=>switchTo({mode:'practice',puzzle:p.id}))));$('archive').replaceChildren(...(boot.archive.length?boot.archive.map(p=>button(p.day+' · '+loc(p.title),()=>switchTo({mode:'archive',day:p.day}))):[make('p',tr('emptyArchive'))]));}
async function load(){setBusy(true);try{boot=await api('bootstrap'+(app.dataset.preview?'?preview='+encodeURIComponent(app.dataset.preview):''));preview=boot!.preview;showBoot();if(boot!.round&&!app.dataset.preview)round=boot!.round;render(false);message('gate');$('retry').hidden=true;($('start') as HTMLButtonElement).disabled=false;}catch(e){handleError(e);}finally{setBusy(false);}}
async function start(params:Record<string,unknown>={mode:app.dataset.preview?'test':'daily',...(app.dataset.preview?{puzzle:app.dataset.preview}:{})}){if(busy||pending)return;setBusy(true);try{round=await api('start',params);if(round?.scope==='daily'&&boot?.day!==round.day){try{boot=await api('bootstrap');}catch{}}selected='';render(false);$('retry').hidden=true;message('gate');void ensureRenderer();}catch(e){handleError(e);}finally{setBusy(false);}}
async function ensureRenderer(){if(renderer||rendererLoading||rendererFailed||!scene())return;rendererLoading=true;$('render-loading').hidden=false;try{const module=await import('./renderer');if(!alive||!scene())return;renderer=new module.PuzzleRenderer($('stage'),c=>void interact(c),key=>{message(key);if(key==='contextLost')fallback();});renderer.theme(document.documentElement.dataset.pkTheme==='dark');renderer.toolCursor(icon(tool));renderer.update(scene()!);if(selected)renderer.select(selected);$('render-loading').hidden=true;}catch{rendererFailed=true;fallback();}finally{rendererLoading=false;}}
function fallback(){$('render-loading').textContent=tr('webgl');$<HTMLDetailsElement>('accessible').open=true;message('webgl');}
function renderTools(){const focused=(document.activeElement as HTMLElement)?.dataset.tool;$('tools').replaceChildren(...tools.map(value=>{const b=button('',()=>{tool=value;renderTools();});b.innerHTML=icon(value);b.append(make('span',tr('tool_'+value)));b.dataset.tool=value;b.setAttribute('aria-pressed',String(tool===value));b.title=tr('tool_'+value);return b;}));$('stage').dataset.tool=tool;renderer?.toolCursor(icon(tool));if(focused)$('tools').querySelector<HTMLButtonElement>(`[data-tool="${focused}"]`)?.focus();}
function bubble(text:string,at:Contact|null=contactAt){clearTimeout(bubbleTimer);const el=$('bubble'),r=$('stage').getBoundingClientRect();$('bubble-text').textContent=text;el.hidden=false;const x=at?at.x-r.left:r.width/2,y=at?at.y-r.top:r.height*.55;el.style.left=Math.max(12,Math.min(x-110,r.width-el.offsetWidth-12))+'px';el.style.top=Math.max(12,Math.min(y-el.offsetHeight-20,r.height-el.offsetHeight-12))+'px';bubbleTimer=window.setTimeout(()=>el.hidden=true,6500);}
async function interact(c:Contact, chosenTool=tool){
 if(busy && pending?.command==='heartbeat'){
  // Keep a contact made during a timer update. Its move uses the confirmed revision.
  deferredContact={contact:c,tool:chosenTool};
  return;
 }
 if(busy||pending||!scene())return;contactAt=c;
 if(!c.id){if(c.inscription){bubble(tr('engraved')+': '+c.inscription);return;}const inscription=scene()!.inscription;bubble(scene()!.construction?tr('inspect'):inscription?loc(inscription):tr('inspect'));return;}
 selected=c.id;renderer?.select(selected);updateControls();
 if(round&&round.status!=='in_progress'){bubble(tr('finished'));return;}
 const before=scene()!,part=before.parts.find(p=>p.id===c.id);if(!part)return;
 let target=nextTarget(part.value,part.targets,c.direction);
 // A tap toggles simple parts back; dials reverse only by a deliberate gesture.
 if(target===undefined&&!c.drag&&part.type!=='rotator'&&!['screw','cord','peg'].includes(part.appearance??''))target=nextTarget(part.value,part.targets,-c.direction);
 if(target===undefined){bubble(tr('endStop'));return;}
 if(!round){await start();const created=currentRound();if(!created)return;if(created.puzzle!==before.puzzle||created.puzzleVersion!==before.puzzleVersion){bubble(tr('changedPuzzle'));return;}}
 await action('move',{part:c.id,target,tool:chosenTool});
}
function updateControls(){const state=scene();if(!state)return;const round=state;const targetFocus=document.activeElement?.closest('#pk-targets')?((document.activeElement as HTMLElement).dataset.target??null):null;const partSelect=$<HTMLSelectElement>('part');const options=round.parts.map(p=>{const o=document.createElement('option');o.value=p.id;o.textContent=loc(p.label);return o;});if(!round.parts.some(p=>p.id===selected))selected=round.parts[0]?.id??'';
 const focused=document.activeElement===partSelect;partSelect.replaceChildren(...options);partSelect.value=selected;if(focused)partSelect.focus();const p=round.parts.find(p=>p.id===selected);$('control-title').textContent=p?loc(p.label):tr('choose');$('position').textContent=p?tr('position')+' '+p.value+' / '+p.max:'';
 const locked=busy||!!pending||!['in_progress','not_started'].includes(round.status);$('targets').replaceChildren(...(p?.targets??[]).map(target=>{const b=button(tr('to')+' '+target,()=>void fallbackMove(p!.id,target));b.disabled=locked;b.dataset.target=String(target);return b;}));
 ($('undo') as HTMLButtonElement).disabled=locked||round.status==='not_started'||!round.canUndo;($('reset') as HTMLButtonElement).disabled=busy||!!pending||round.status==='not_started'||(round.scope==='daily'&&round.status!=='in_progress');($('hint') as HTMLButtonElement).disabled=locked||round.status==='not_started'||round.hints.length>=3;($('abandon') as HTMLButtonElement).disabled=locked||round.status==='not_started';
 const costs=[5,15,30];$('hint').textContent=round.hints.length>=3?tr('allHints'):tr('hintCost')+' '+(round.hints.length+1)+' · −'+costs[round.hints.length];$('inscription-details').hidden=!round.inscription;$('inscription').textContent=(round.inscription?loc(round.inscription):'')+(round.construction?.marks.length?' '+tr('engraved')+': '+round.construction.marks.join(' · '):'');$('hint-text').replaceChildren(...round.hints.map((h,i)=>make('p',(i+1)+'. '+loc(h))));renderer?.select(selected);if(targetFocus!==null){const target=$('targets').querySelector<HTMLButtonElement>(`button[data-target="${targetFocus}"]`);if(target&&!target.disabled)target.focus();else partSelect.focus();}
}
function render(announce=true){const state=scene();if(!state)return;const round=state;app.classList.add('pk-playing');app.classList.toggle('pk-crafted',!!round.construction);$('welcome').hidden=round.status!=='not_started';$('play').hidden=false;$('title').textContent=loc(round.title);$('story').textContent=loc(round.story);$('difficulty').textContent=tr(round.difficulty);$('moves').textContent=String(round.moves);$('score').textContent=String(round.score??round.potential);$('time').textContent=formatTime(round.active);$('hint-count').textContent=round.hints.length+' / 3';$('daily').hidden=['daily','test-daily','preview'].includes(round.scope);
 if(round.scope.startsWith('practice'))$('day').textContent=tr('practiceMode');else if(round.scope.startsWith('archive'))$('day').textContent=round.day+' · '+tr('archiveMode');else if(round.scope.startsWith('test'))$('day').textContent=tr('test');
 if(round.scope==='daily')$('day').textContent=tr('day')+(boot?.day===round.day?' #'+String(boot.number).padStart(3,'0'):'')+' · '+round.day;updateControls();renderer?.update(round);if(!renderer)void ensureRenderer();if(round.status!=='not_started')renderResult(announce);else $('result').hidden=true;}
function renderResult(announce:boolean){if(!round)return;const result=$('result');result.hidden=round.status==='in_progress';if(result.hidden){result.replaceChildren();return;}result.replaceChildren();
 const title=round.status==='completed'?'done':round.status==='expired'?'expired':'abandoned';result.append(make('h2',tr(title)));
 if(round.status==='completed'){result.append(make('p',tr('artifact')+': '+loc(round.artifact!)));const points=make('p');points.append(make('strong',round.score+' / 100 '+tr('points')));result.append(points,make('p',`${tr('moves')}: ${round.moves} · ${tr('optimal')}: ${round.optimal} · ${tr('time')}: ${formatTime(round.active)}`),make('p',`${tr('help')}: ${round.hints.length} · ${tr('resets')}: ${round.resets}`));}
 const actions=make('div');actions.className='pk-result-actions';if(round.scope==='daily'){const rank=make('a',tr('ranking')) as HTMLAnchorElement;rank.href=app.dataset.ranking!;actions.append(rank);result.append(make('p',tr('signed')));}else if(round.status!=='expired')actions.append(button(tr('restartPractice'),()=>void action('reset')));
 if(round.status==='completed')actions.append(button(tr('share'),()=>void share()));const more=make('a',tr('more')) as HTMLAnchorElement;more.href=new URL('/#katalog',location.href).href;actions.append(more);result.append(actions);
 if(round.scope==='daily'&&round.status==='completed'&&boot?.account){result.append(make('p',`${tr('streak')}: ${boot.account.streak}${boot.account.rank?' · '+tr('ranking')+': '+boot.account.rank+'.':''}`));}
 const chart=(window as unknown as {diRenderDailyScores?:(el:HTMLElement,score:number,data:unknown,options:unknown)=>void}).diRenderDailyScores;
 if(round.scope==='daily'&&round.status==='completed'&&boot?.statistics&&chart){const card=make('section');card.className='di-score-card';result.append(card);chart(card,round.score!,boot.statistics,{language:lang==='cy'?'sr-Cyrl':lang==='en'?'en':'sr',labels:{title:tr('results'),distribution:tr('distribution'),points:tr('points'),range:tr('range'),ownRange:tr('ownRange'),early:tr('early'),better:tr('better')}});}
 document.dispatchEvent(new CustomEvent('dnevneigre:completed',{detail:{game:'pod-kljucem',mode:round.scope,date:round.day,score:round.score,animate:announce}}));if(announce&&!round.construction){result.focus({preventScroll:true});result.scrollIntoView({block:'nearest',behavior:matchMedia('(prefers-reduced-motion:reduce)').matches?'instant':'smooth'});}}
async function action(command:string,params:Record<string,unknown>={}){if(busy||pending||!round)return;pending={id:round.id,revision:round.revision,requestId:crypto.randomUUID(),command,...params};await sendPending();}
async function sendPending(){
 if(!pending||busy)return;
 setBusy(true);
 let accepted=false;
 try {
  const {command,part:partId}=pending;
  const oldPart=round?.parts.find(p=>p.id===partId);
  const updated=await api('action',pending);
  pending=null;
  const terminal=round?.status==='in_progress'&&updated.status!=='in_progress';
  round=updated;
  if(terminal&&round?.scope==='daily'){try{boot=await api('bootstrap');}catch{}}
  render(terminal);$('retry').hidden=true;message('gate');
  if(command==='move'){
   const current=round?.parts.find(p=>p.id===partId);
   if(round?.status!=='completed'&&oldPart?.appearance==='ring'&&oldPart.visual?.face!=='top'&&current)bubble(loc(current.label)+' · '+current.value);
   else bubble(tr(round?.status==='completed'?'unlocked':oldPart?.appearance==='cord'?'cut':oldPart?.appearance==='peg'?'tapped':oldPart?.appearance==='screw'?'unscrewed':'moved'));
  }
  if(command!=='heartbeat')beep(oldPart?.appearance??oldPart?.type??String(command),round?.status==='completed');
  channel?.postMessage({id:round!.id,revision:round!.revision});
  accepted=true;
 }catch(e){
  if(e instanceof APIError&&e.status<500){
   pending=null;
   if(e.code==='pk_conflict'){message('conflict');await resync();}
   else if(e.code==='pk_expired'){await resync();message('expired');}
   else if(e.code==='pk_blocked'||e.code==='pk_tool'){
    renderer?.feedback(String(contactAt?.id??''));beep('blocked',false);bubble(tr(e.code==='pk_tool'?'wrongTool':'blocked'));message('gate');
   }else message(e.code in {'pk_session':1,'pk_rate':1,'pk_owner':1,'pk_unavailable':1}?e.code:'error');
  }else{message('offline');$('retry').hidden=false;}
 }finally{
  const contact=deferredContact;
  deferredContact=null;
  setBusy(false);
  if(accepted&&contact)void interact(contact.contact,contact.tool);
 }
}
async function resync(){if(!round)return;try{round=await api('state?id='+encodeURIComponent(round.id));render(false);$('retry').hidden=true;message('sync');}catch(e){handleError(e);}}
async function fallbackMove(part:string,target:number){contactAt=null;const before=scene();if(!round){await start();const created=currentRound();if(!created||!before||created.puzzle!==before.puzzle||created.puzzleVersion!==before.puzzleVersion)return;}await action('move',{part,target,tool});}
function handleError(e:unknown){message(e instanceof APIError&&['pk_session','pk_rate','pk_owner','pk_unavailable'].includes(e.code)?e.code:'error');$('retry').hidden=false;}
function ask(title:string,copy:string):Promise<boolean>{const dialog=$<HTMLDialogElement>('confirm');$('confirm-title').textContent=title;$('confirm-copy').textContent=copy;return new Promise(resolve=>{const finish=(value:boolean)=>{dialog.close();$('confirm-yes').removeEventListener('click',yes);$('confirm-no').removeEventListener('click',no);dialog.removeEventListener('cancel',cancel);resolve(value);};const yes=()=>finish(true),no=()=>finish(false),cancel=(e:Event)=>{e.preventDefault();finish(false);};$('confirm-yes').addEventListener('click',yes);$('confirm-no').addEventListener('click',no);dialog.addEventListener('cancel',cancel);dialog.showModal();$('confirm-no').focus();});}
async function switchTo(params:Record<string,unknown>){if(busy||pending)return;if(round?.status==='in_progress'&&!await ask(tr('confirm'),tr('switchCopy')))return;await start(params);$('title').scrollIntoView({block:'start'});}
async function share(){if(!round||round.status!=='completed')return;const text=`🔐 ${tr('name')} · ${round.day}\n${loc(round.title)}\n${round.score}/100 ${tr('points')}\n🧩 ${round.moves} ${tr('moves').toLowerCase()}\n⏱️ ${formatTime(round.active)}\n💡 ${round.hints.length}\n${new URL('/pod-kljucem/',location.href)}`;try{if(navigator.share)await navigator.share({text});else{await navigator.clipboard.writeText(text);message('copied');}}catch(e){if(!(e instanceof DOMException&&e.name==='AbortError'))message('copyFail');}}
function formatTime(n:number){return String(Math.floor(n/60)).padStart(2,'0')+':'+String(n%60).padStart(2,'0');}
document.addEventListener('keydown',e=>{if(e.key==='Escape')$('bubble').hidden=true;});
$('bubble-close').addEventListener('click',()=>{$('bubble').hidden=true;});
$('start').addEventListener('click',()=>void start());$('part').addEventListener('change',()=>{selected=($('part') as HTMLSelectElement).value;updateControls();});$('undo').addEventListener('click',()=>void action('undo'));
$('reset').addEventListener('click',async()=>{if(await ask(tr('reset'),tr('resetCopy')))void action('reset');});$('abandon').addEventListener('click',async()=>{if(await ask(tr('abandon'),tr('abandonCopy')))void action('abandon');});$('hint').addEventListener('click',async()=>{if(!round)return;const cost=[5,15,30][round.hints.length];if(await ask(tr('hint'),tr('hintCopy')+' −'+cost))void action('hint');});$('camera').addEventListener('click',()=>renderer?.reset());$('daily').addEventListener('click',()=>void switchTo({mode:'daily'}));
$('sound').addEventListener('click',()=>{sound=!sound;$('sound').setAttribute('aria-pressed',String(sound));$('sound').textContent=tr(sound?'soundOn':'soundOff');$('sound').setAttribute('aria-label',tr(sound?'soundOn':'soundOff'));$('sound').setAttribute('title',tr(sound?'soundOn':'soundOff'));try{localStorage.setItem('pk-sound',sound?'on':'off');}catch{}beep();});$('retry').addEventListener('click',()=>{if(pending)void sendPending();else if(round)void resync();else void load();});
$('language').addEventListener('change',()=>{lang=($('language') as HTMLSelectElement).value as Lang;try{localStorage.setItem('pk-language',lang);}catch{}translate();});$('theme').addEventListener('click',()=>{document.documentElement.dataset.pkTheme=document.documentElement.dataset.pkTheme==='dark'?'light':'dark';storedTheme=true;try{localStorage.setItem('dnevne-igrice-tema',document.documentElement.dataset.pkTheme);}catch{}renderer?.theme(document.documentElement.dataset.pkTheme==='dark');});matchMedia('(prefers-color-scheme:dark)').addEventListener('change',e=>{if(!storedTheme){document.documentElement.dataset.pkTheme=e.matches?'dark':'light';renderer?.theme(e.matches);}});
$('report-open').addEventListener('click',()=>{$<HTMLDialogElement>('report').showModal();});$('report-close').addEventListener('click',()=>$<HTMLDialogElement>('report').close());$('report-form').addEventListener('submit',async e=>{e.preventDefault();if(!round)return;const submit=$('report-form').querySelector<HTMLButtonElement>('[type=submit]')!;submit.disabled=true;try{await api('report',{id:round.id,category:($('category') as HTMLSelectElement).value,description:($('description') as HTMLTextAreaElement).value});$('report-status').textContent=tr('saved');}catch{$('report-status').textContent=tr('reportError');}finally{submit.disabled=false;}});
channel?.addEventListener('message',e=>{if(round?.id===e.data.id&&round!.revision<e.data.revision&&!busy&&!pending)void resync();});
const activityListener=()=>activity=Date.now();document.addEventListener('pointerdown',activityListener,{passive:true});document.addEventListener('keydown',activityListener);const timer=setInterval(()=>{if(boot){const seconds=Math.max(0,Math.floor((Date.parse(boot.next)-Date.now())/1000));$('next').textContent=String(Math.floor(seconds/3600)).padStart(2,'0')+':'+formatTime(seconds%3600);if(seconds===0&&round?.scope==='daily'&&round.status==='in_progress')message('fresh');}if(round?.status==='in_progress'&&!document.hidden&&Date.now()-activity<60000&&Date.now()-activity>4000&&!busy&&!pending)void action('heartbeat');},20000);
window.addEventListener('resize',()=>{$('bubble').hidden=true;});
window.addEventListener('offline',()=>{message('offline');$('retry').hidden=false;});window.addEventListener('online',()=>{$('retry').hidden=false;});window.addEventListener('pagehide',()=>{alive=false;renderer?.dispose();clearInterval(timer);clearTimeout(bubbleTimer);channel?.close();void audio?.close();},{once:true});
translate();void load();
