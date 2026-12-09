import * as T from 'three';
import {RoomEnvironment} from 'three/examples/jsm/environments/RoomEnvironment.js';
import {CraftModel} from './craft';
import {fitAssembly,inspectionRadius,inspectionTilt,workbenchOpeningView} from './framing';
import {motionSteps,positions} from './motion';
import type {Positions} from './motion';
import type {Construction,Visual} from './craft';
import type {WorkbenchShape} from './workbench';
import {RoundedBoxGeometry} from 'three/examples/jsm/geometries/RoundedBoxGeometry.js';
export type Part={id:string;type:string;appearance?:string;max:number;position:number[];size:number[];value:number;label:Record<string,string>;targets:number[];visual?:Visual};
export type RenderState={id:string;parts:Part[];material:string;status:string;construction?:Construction|null;revision?:number;motionPath?:Positions[]};
export type Contact={id:string|null;direction:number;x:number;y:number;drag:boolean;inscription?:string};
type Stroke = { positions: Positions; state: RenderState; duration: number; view?: 'open' | 'closed' };
type Pointer={x:number;y:number;sx:number;sy:number;id:string|null;multi:boolean};
function queuesStrokes(state: RenderState) {
 return state.construction?.assembly === 'workbench-v1' || state.construction?.enclosure === 'concealed';
}
export class PuzzleRenderer {
 private renderer:T.WebGLRenderer;
 private scene=new T.Scene();
 private camera=new T.PerspectiveCamera(38,1,.1,50);
 private object=new T.Group();
 private ray=new T.Raycaster();
 private parts=new Map<string,T.Group>();
 private animation=0;
 private resistanceAnimation=0;
 private strokes: Stroke[] = [];
 private resistanceTarget:T.Group|null=null;
 private resize:ResizeObserver;
 private selected='';
 private disposed=false;
 private textures:T.Texture[]=[];
 private materials:T.Material[]=[];
 private last:RenderState|null=null;
 private pointers=new Map<number,Pointer>();
 private orbit=new T.Spherical(8.4,1.03,.72);
 private look=new T.Vector3(0,.1,0);
 private pinch=0;
 private zoomMax=12;
 private locked=false;
 private cursor='pointer';
 private craft:CraftModel|null=null;
 private environment:T.WebGLRenderTarget|null=null;
 private cameraInput=0;
 private rendered=new Map<string,number>();
 constructor(private host:HTMLElement,private contact:(c:Contact)=>void,private message:(key:string)=>void){
  this.renderer=new T.WebGLRenderer({antialias:devicePixelRatio<2,alpha:true,powerPreference:'low-power'});
  this.renderer.setPixelRatio(Math.min(devicePixelRatio,1.6));this.renderer.setClearColor(0,0);
  this.renderer.shadowMap.enabled=true;this.renderer.shadowMap.type=T.PCFSoftShadowMap;
  const pmrem=new T.PMREMGenerator(this.renderer),room=new RoomEnvironment();this.environment=pmrem.fromScene(room,.04);this.scene.environment=this.environment.texture;room.dispose();pmrem.dispose();
  this.renderer.outputColorSpace=T.SRGBColorSpace;this.renderer.toneMapping=T.ACESFilmicToneMapping;this.renderer.toneMappingExposure=1.25;
  host.prepend(this.renderer.domElement);this.pose();
  this.scene.add(new T.HemisphereLight(0xfff4df,0x526577,3));
  const key=new T.DirectionalLight(0xffe2b2,4);key.position.set(3,6,4);key.castShadow=true;key.shadow.mapSize.set(devicePixelRatio>1?512:1024,devicePixelRatio>1?512:1024);key.shadow.camera.left=-5;key.shadow.camera.right=5;key.shadow.camera.top=5;key.shadow.camera.bottom=-5;key.shadow.normalBias=.03;key.shadow.bias=-.0001;this.scene.add(key);
  const fill=new T.DirectionalLight(0xb5d9ee,2);fill.position.set(-4,2,-3);this.scene.add(fill,this.object);
  const canvas=this.renderer.domElement;
  canvas.addEventListener('pointerdown',this.down);canvas.addEventListener('pointermove',this.move);canvas.addEventListener('pointerup',this.up);canvas.addEventListener('pointercancel',this.cancel);canvas.addEventListener('lostpointercapture',this.cancel);
  canvas.addEventListener('wheel',this.wheel,{passive:false});host.addEventListener('keydown',this.key);
  canvas.addEventListener('webglcontextlost',this.lost);canvas.addEventListener('webglcontextrestored',this.restore);
  this.resize=new ResizeObserver(()=>{
   const r=host.getBoundingClientRect();
   if(r.width<24||r.height<24)return;
   const previousAspect=this.camera.aspect;
   this.camera.aspect=r.width/r.height;
   this.camera.updateProjectionMatrix();
   this.renderer.setSize(r.width,r.height,false);
   if(this.last?.construction?.assembly&&this.craft&&!this.animation){
    const {shape,assembly}=this.last.construction;
    if(this.last.status==='completed')this.frameCompleted(this.endView(this.last).radius);
    else if(assembly==='workbench-v1'){
     const radius=inspectionRadius(shape,this.camera.aspect);
     const zoom=this.orbit.radius/inspectionRadius(shape,previousAspect);
     this.zoomMax=Math.max(12,radius*1.25);
     this.orbit.radius=T.MathUtils.clamp(radius*zoom,5,this.zoomMax);
    }else this.orbit.radius=Math.max(this.orbit.radius,inspectionRadius(shape,this.camera.aspect));
    this.pose();
   }
   this.draw();
  });
  this.resize.observe(host);document.addEventListener('visibilitychange',this.visibility);
 }
 private pose(){this.camera.position.copy(this.look).add(new T.Vector3().setFromSpherical(this.orbit));this.camera.lookAt(this.look);this.camera.updateMatrixWorld();}
 private mat(color:T.ColorRepresentation,metalness=.1,roughness=.65,map?:T.Texture){const m=new T.MeshStandardMaterial({color,metalness,roughness,map});this.materials.push(m);return m;}
 private box(w:number,h:number,d:number,m:T.Material){return new T.Mesh(new RoundedBoxGeometry(w,h,d,2,.035),m);}
 private texture(kind:'wood'|'shadow'|'dial',max=0){
  const c=document.createElement('canvas');c.width=c.height=256;const x=c.getContext('2d')!;
  if(kind==='wood'){x.fillStyle='#bca583';x.fillRect(0,0,256,256);for(let y=0;y<256;y++){const a=.04+.05*(1+Math.sin(y*.33));x.strokeStyle=`rgba(40,22,9,${a})`;x.beginPath();for(let i=0;i<=256;i+=8){const yy=y+Math.sin(i*.026+y*.19)*2;x.lineTo(i,yy);}x.stroke();}}
  else if(kind==='shadow'){const g=x.createRadialGradient(128,128,10,128,128,128);g.addColorStop(0,'#0007');g.addColorStop(.65,'#0003');g.addColorStop(1,'#0000');x.fillStyle=g;x.fillRect(0,0,256,256);}
  else{x.fillStyle='#b38c54';x.beginPath();x.arc(128,128,125,0,Math.PI*2);x.fill();x.fillStyle='#241c13';x.font='bold 30px Georgia';x.textAlign='center';x.textBaseline='middle';for(let i=0;i<=max;i++){const a=i*Math.PI*2/(max+1)-Math.PI/2;x.fillText(String(i),128+Math.cos(a)*88,128+Math.sin(a)*88);}}
  const tex=new T.CanvasTexture(c);tex.colorSpace=T.SRGBColorSpace;this.textures.push(tex);return tex;
 }
 private clear(){cancelAnimationFrame(this.animation);this.animation=0;this.strokes=[];this.zoomMax=12;this.finishResistance();this.rendered.clear();this.craft?.dispose();this.craft=null;this.object.traverse(o=>{if(o instanceof T.Mesh)o.geometry.dispose();});this.object.clear();this.materials.forEach(m=>m.dispose());this.materials=[];this.textures.forEach(t=>t.dispose());this.textures=[];this.parts.clear();}
 private build(state:RenderState){
  this.clear();if(state.construction){if(!this.last?.construction)this.orbit.radius=7.2;this.pose();this.craft=new CraftModel(state);this.object.add(this.craft.root);this.parts=this.craft.parts;if(state.construction.assembly){if(state.status==='completed'){const end=this.endView(state);this.orbit.set(end.radius,end.phi,.72);this.frameCompleted(end.radius);}else{this.look.set(0,.1,0);this.orbit.set(inspectionRadius(state.construction.shape,this.camera.aspect),inspectionTilt(state.construction.shape),.72);}this.pose();}for(const p of state.parts)this.rendered.set(p.id,p.value);const floor=new T.Mesh(new T.PlaneGeometry(7,7),new T.ShadowMaterial({opacity:.22}));floor.rotation.x=-Math.PI/2;floor.position.y=state.construction.shape==='survey-case'?-1.432:['rail-block','covered-rail-block','gauge-clamp','film-magazine'].includes(state.construction.shape)?-.963:-1.15;floor.receiveShadow=true;floor.userData.noHit=true;this.materials.push(floor.material);this.object.add(floor);return;}const wood=this.mat(state.material==='wood'?0x8c6240:state.material==='stone'?0x777d75:0xb39156,state.material==='brass'?.65:.08,.64,state.material==='wood'?this.texture('wood'):undefined);
  const brass=this.mat(0xc9a66b,.75,.3),dark=this.mat(0x26231d,.2,.85),steel=this.mat(0xb6bdba,.86,.26);
  const shadowMat=new T.MeshBasicMaterial({map:this.texture('shadow'),transparent:true,depthWrite:false});this.materials.push(shadowMat);
  const shadow=new T.Mesh(new T.PlaneGeometry(5.6,4.2),shadowMat);shadow.rotation.x=-Math.PI/2;shadow.position.y=-.94;this.object.add(shadow);
  const base=this.box(3,.2,2.2,wood);base.position.y=-.8;this.object.add(base);
  for(const [x,z,w,d] of [[0,-1.02,3,.16],[0,1.02,3,.16],[-1.42,0,.16,2.2],[1.42,0,.16,2.2]]){const wall=this.box(w,1.55,d,wood);wall.position.set(x,0,z);this.object.add(wall);}
  const interior=this.box(2.7,.05,1.9,dark);interior.position.y=-.65;this.object.add(interior);
  for(const z of [-1.12,1.12])for(const x of [-1.22,1.22]){const rail=this.box(.08,1.5,.055,brass);rail.position.set(x,0,z);this.object.add(rail);}
  // Fixed corner rivets are deliberately smaller than interactive screw heads.
  for(const z of [-1.14,1.14])for(const x of [-1.22,1.22])for(const y of [-.62,.62]){const rivet=new T.Mesh(new T.SphereGeometry(.045,8,6),brass);rivet.position.set(x,y,z);this.object.add(rivet);}
  for(const p of state.parts){
   const group=new T.Group();group.userData.part=p.id;const [w,h,d]=p.size;let mesh:T.Mesh;
   if(p.appearance==='screw'){
    mesh=new T.Mesh(new T.CylinderGeometry(w*.5,w*.5,d,24),steel);mesh.rotation.x=Math.PI/2;
    const slot=this.box(w*.65,.045,.025,dark);slot.position.z=d*.52;group.add(slot);
    const collar=new T.Mesh(new T.TorusGeometry(w*.57,.025,8,28),brass);collar.position.z=-d*.3;group.add(collar);
   }else if(p.appearance==='cord'){
    mesh=this.box(w,h,d,this.mat(0xc5a372,.03,.96));
    for(const x of [-w*.4,w*.4]){const tie=this.box(.13,h*1.7,d*1.6,brass);tie.position.x=x;group.add(tie);}
   }else if(p.appearance==='peg'){
    mesh=new T.Mesh(new T.CylinderGeometry(w*.46,w*.4,d*1.8,16),wood);mesh.rotation.x=Math.PI/2;
    const end=this.box(w*.34,.035,.018,dark);end.position.z=d*.95;group.add(end);
   }else if(p.type==='hinge'){
    mesh=this.box(w,h,d,wood);mesh.position.z=1.02;
    const inset=this.box(w*.65,.03,d*.6,brass);inset.position.set(0,.11,1.02);group.add(inset);
   }else if(p.type==='rotator'){
    mesh=new T.Mesh(new T.CylinderGeometry(w/2,w/2,d,32),brass);mesh.rotation.x=Math.PI/2;
    const face=new T.Mesh(new T.CircleGeometry(w*.48,40),this.mat(0xffffff,.5,.55,this.texture('dial',p.max)));face.position.z=d/2+.005;group.add(face);
    const notch=this.box(.07,w*.18,.04,dark);notch.position.set(0,w*.31,d/2+.035);group.add(notch);
   }else if(p.type==='button'||p.type==='lock'){
    mesh=new T.Mesh(new T.CylinderGeometry(w/2,w/2,d,24),brass);mesh.rotation.x=Math.PI/2;
    const notch=this.box(.055,h*.45,.04,dark);notch.position.z=d*.55;group.add(notch);
   }else{mesh=this.box(w,h,d,brass);if(p.type==='slider'){const grip=this.box(w*.5,.04,d*1.1,dark);group.add(grip);}}
   group.add(mesh);this.object.add(group);this.parts.set(p.id,group);this.apply(group,p,p.value);
  }
  if(state.status==='completed'){const gem=new T.Mesh(new T.IcosahedronGeometry(.36,0),this.mat(0xdfbd83,.75,.25));gem.position.y=.1;this.object.add(gem);}
 }
 private apply(g:T.Group,p:Part,v:number){
  this.rendered.set(p.id,v);if(this.craft){this.craft.apply(p,v);return;}g.position.fromArray(p.position);g.rotation.set(0,p.position[2]<-1&&p.type!=='hinge'?Math.PI:0,0);g.scale.setScalar(1);
  if(['rotator','button','lock'].includes(p.type)&&Math.abs(p.position[0])>1.4)g.rotation.y=Math.sign(p.position[0])*Math.PI/2;
  if(p.appearance==='screw'){const normal=new T.Vector3(0,0,1).applyQuaternion(g.quaternion);g.position.addScaledVector(normal,v*.11);g.rotateZ(-v*Math.PI*.7);}
  else if(p.appearance==='cord'){g.scale.x=1-v*.16;g.scale.y=1-v*.6;g.position.y-=v*.35;}
  else if(p.appearance==='peg'){const n=new T.Vector3(0,0,1).applyQuaternion(g.quaternion);g.position.addScaledVector(n,-v*.22);}
  else if(p.type==='slider'){if(Math.abs(p.position[0])>1.4)g.position.z+=v*.65;else g.position.x+=v*.65;}
  else if(p.type==='hinge'){g.position.set(0,.9,-1.02);g.rotation.x=-v*1.65;}
  else if(p.type==='removable'){const n=new T.Vector3(p.position[0],0,p.position[2]).normalize();g.position.addScaledVector(n,v*1.1);}
  else if(p.type==='rotator')g.rotateZ(v*(Math.PI*2/(p.max+1)));
  else if(p.type==='lever')g.rotateZ(v*.9);
  else if(p.type==='lock')g.rotateZ(v*Math.PI/2);
  else if(p.type==='button'){const n=new T.Vector3(0,0,1).applyQuaternion(g.quaternion);g.position.addScaledVector(n,-v*.13);}
 }
 update(state:RenderState){
  if(this.disposed)return;const previous=this.last;
  const adoptingPreview = previous?.status === 'not_started' && state.status === 'in_progress' && queuesStrokes(state) &&
      previous.parts.length === state.parts.length && previous.parts.every((part,i) => part.id === state.parts[i].id && part.value === state.parts[i].value);
  const rebuild=!previous||(!adoptingPreview&&previous.id!==state.id)||previous.material!==state.material||JSON.stringify(previous.construction)!==JSON.stringify(state.construction)||(!state.construction&&previous.parts.map(p=>p.id).join()!==state.parts.map(p=>p.id).join())||(!state.construction&&previous.status!==state.status);
  if(rebuild){this.cancelPointers();this.build(state);this.last=state;const selected=this.selected;this.selected='';this.select(selected);if(!previous||previous.id!==state.id){this.draw();return;}}
  if (queuesStrokes(state) && previous && !rebuild) {
   this.updateAssembly(previous, state);
   return;
  }
  this.craft?.reconcile(state);const changed=!previous||previous.status!==state.status||state.parts.some(p=>previous.parts.find(o=>o.id===p.id)?.value!==p.value);
  if(!changed){this.last=state;return;}
  const old=new Map((previous?.parts??[]).map(p=>[p.id,this.rendered.get(p.id)??p.value]));this.last=state;this.craft?.setState(state);cancelAnimationFrame(this.animation);
  const cameraEpoch=this.cameraInput,openingPhi=this.orbit.phi,openingRadius=this.orbit.radius,openingLook=this.look.clone(),resetting=state.construction?.assembly==='linked-v1'&&previous?.status==='completed'&&state.status==='in_progress',endView=resetting?{radius:inspectionRadius(state.construction!.shape,this.camera.aspect),phi:1.03,y:.1}:this.endView(state);const opening=state.status==='completed'&&previous?.status!=='completed';let endLook=new T.Vector3(0,endView.y,0),endRadius=resetting?endView.radius:Math.max(openingRadius,endView.radius);
  if(opening&&state.construction?.assembly==='linked-v1'&&this.craft){for(const p of state.parts)this.craft.apply(p,p.value);this.craft.linkPose();const fit=fitAssembly(this.craft.root,endView.phi,this.orbit.theta,this.camera.aspect,endRadius);endLook=fit.look;endRadius=fit.radius;this.zoomMax=Math.max(12,endRadius*1.3);for(const p of state.parts)this.craft.apply(p,old.get(p.id)??p.value);this.craft.linkPose();}
  const begin=performance.now(),duration=matchMedia('(prefers-reduced-motion:reduce)').matches?0:opening?1150:state.construction?540:280;
  const tick=()=>{if(this.disposed||document.hidden)return;const t=duration?Math.min(1,(performance.now()-begin)/duration):1,e=t*t*(3-2*t);for(const p of state.parts)this.apply(this.parts.get(p.id)!,p,(old.get(p.id)??p.value)+(p.value-(old.get(p.id)??p.value))*e);this.craft?.linkPose();this.craft?.setCompletion(state.status==='completed'?(opening?Math.max(0,(t-.35)/.65):1):0);if((opening||resetting)&&state.construction&&cameraEpoch===this.cameraInput){this.orbit.phi=openingPhi+(endView.phi-openingPhi)*e;this.orbit.radius=openingRadius+(endRadius-openingRadius)*e;this.look.lerpVectors(openingLook,endLook,e);this.pose();}this.draw();if(t<1)this.animation=requestAnimationFrame(tick);else this.animation=0;};tick();
 }
 private drawAssemblyPose(state: RenderState, values: Positions) {
  for (const part of state.parts) this.apply(this.parts.get(part.id)!, part, values[part.id]);
  this.craft?.linkPose();
 }
 private settleAssembly(state: RenderState, closing = false) {
  cancelAnimationFrame(this.animation);
  this.animation = 0;
  this.strokes = [];
  this.craft?.reconcile(state);
  this.drawAssemblyPose(state, positions(state));
  if (state.status === 'completed') {
   const view = this.endView(state);
   this.orbit.phi = view.phi;
   this.frameCompleted(view.radius);
   this.pose();
  } else if (closing && state.construction) {
   this.look.set(0,.1,0);
   this.orbit.phi = inspectionTilt(state.construction.shape);
   this.orbit.radius = inspectionRadius(state.construction.shape,this.camera.aspect);
   this.pose();
  }
  this.draw();
 }
 private updateAssembly(previous: RenderState, state: RenderState) {
  this.last = state;
  const path = motionSteps(previous, state);
  const closing = previous.status === 'completed' && state.status === 'in_progress';
  if (!path || document.hidden || matchMedia('(prefers-reduced-motion:reduce)').matches) {
   this.settleAssembly(state, closing);
   return;
  }
  if (!path.length) return;
  const opening = state.status === 'completed' && previous.status !== 'completed';
  const duration = path.length > 1 ? Math.max(125, Math.min(325, 2350 / path.length)) : opening ? 1080 : 440;
  path.forEach((values, index) => {
   const last = index === path.length - 1;
   this.strokes.push({ positions: values, state, duration, view: last ? (opening ? 'open' : closing ? 'closed' : undefined) : undefined });
  });
  // Every accepted detent completes before a dependent part can occupy its former space.
  if (!this.animation) this.nextStroke();
 }
 private nextStroke() {
  const step = this.strokes.shift();
  if (!step || this.disposed) { this.animation = 0; return; }
  const { state, positions: target, view } = step;
  this.craft?.reconcile(state);
  const start = Object.fromEntries(state.parts.map(part => [part.id, this.rendered.get(part.id) ?? part.value]));
  const startPhi = this.orbit.phi, startRadius = this.orbit.radius, startLook = this.look.clone();
  const cameraEpoch = this.cameraInput;
  let end: { phi: number; radius: number; look: T.Vector3 } | undefined;
  if (view === 'open' && this.craft) {
   const frame = this.endView(state);
   this.drawAssemblyPose(state, target);
   const fit = fitAssembly(this.craft.root, frame.phi, this.orbit.theta, this.camera.aspect, frame.radius);
   end = { ...fit, phi: frame.phi };
   this.zoomMax = Math.max(12,fit.radius*1.3);
   this.drawAssemblyPose(state, start);
  } else if (view === 'closed') {
   end = { phi: inspectionTilt(state.construction!.shape), radius: inspectionRadius(state.construction!.shape,this.camera.aspect), look: new T.Vector3(0,.1,0) };
  }
  const duration = matchMedia('(prefers-reduced-motion:reduce)').matches ? 0 : step.duration;
  const begin = performance.now();
  const tick = () => {
   if (this.disposed || document.hidden) { this.animation = 0; return; }
   const t = duration ? Math.min(1,(performance.now()-begin)/duration) : 1;
   const ease = t*t*t*(t*(t*6-15)+10);
   const values = Object.fromEntries(state.parts.map(part => [part.id, T.MathUtils.lerp(start[part.id],target[part.id],ease)]));
   this.drawAssemblyPose(state, values);
   if (end && this.cameraInput === cameraEpoch) {
    this.orbit.phi = T.MathUtils.lerp(startPhi,end.phi,ease);
    this.orbit.radius = T.MathUtils.lerp(startRadius,end.radius,ease);
    this.look.lerpVectors(startLook,end.look,ease);
    this.pose();
   }
   this.draw();
   if (t < 1) this.animation = requestAnimationFrame(tick);
   else if (this.strokes.length) this.animation = requestAnimationFrame(() => this.nextStroke());
   else this.animation = 0;
  };
  tick();
 }
 private finishResistance(){cancelAnimationFrame(this.resistanceAnimation);if(this.resistanceTarget)this.resistanceTarget.rotation.set(0,0,0);this.resistanceTarget=null;}
 feedback(id:string){
  if(!this.last?.parts.some(p=>p.id===id)||this.disposed)return;
  this.finishResistance();if(matchMedia('(prefers-reduced-motion:reduce)').matches)return;
  // An unsuccessful push can rock the case; it must not deform a joint or cancel a valid stroke.
  const target=this.craft?.root??this.object;this.resistanceTarget=target;const start=performance.now();
  const tick=()=>{if(this.disposed||document.hidden){this.finishResistance();return;}const t=Math.min(1,(performance.now()-start)/240);target.rotation.z=Math.sin(t*Math.PI*4)*(1-t)*.006;this.draw();if(t<1)this.resistanceAnimation=requestAnimationFrame(tick);else this.finishResistance();};tick();
 }

 select(id:string){if(id===this.selected)return;this.selected=id;for(const [key,g] of this.parts)g.traverse(o=>{if(o instanceof T.Mesh){if(!o.userData.ownMaterial){o.material=o.material.clone();o.userData.ownMaterial=true;this.materials.push(o.material);}if(o.material instanceof T.MeshStandardMaterial){o.material.emissive.set(key===id?0xa97732:0x000000);o.material.emissiveIntensity=key===id?.25:0;}}});this.draw();}
 theme(dark:boolean){this.renderer.toneMappingExposure=dark?1.3:1.15;this.draw();}
 lock(value:boolean){this.locked=value;}
 toolCursor(svg:string){const source=svg.replace('<svg ', '<svg xmlns="http://www.w3.org/2000/svg" ').replace(/currentColor/g,'#c9a66b');this.cursor=`url("data:image/svg+xml,${encodeURIComponent(source)}") 12 12, pointer`;}
 private frameCompleted(minimumRadius:number){if(!this.craft)return;const fit=fitAssembly(this.craft.root,this.orbit.phi,this.orbit.theta,this.camera.aspect,minimumRadius);this.look.copy(fit.look);this.orbit.radius=fit.radius;this.zoomMax=Math.max(12,fit.radius*1.3);}
 reset(){this.cameraInput++;const done=!!this.last?.construction&&this.last.status==='completed';const end=this.last?this.endView(this.last):{radius:8.4,phi:1.03,y:.1};this.look.set(0,done?end.y:.1,0);this.orbit.set(done?end.radius:this.last?.construction?7.2:8.4,done?end.phi:inspectionTilt(this.last?.construction?.shape),.72);if(this.last?.construction?.assembly){if(done)this.frameCompleted(end.radius);else this.orbit.radius=inspectionRadius(this.last.construction.shape,this.camera.aspect);}this.pose();this.draw();}

 private endView(state:RenderState){const shape=state.construction?.shape;if(state.construction?.assembly==='workbench-v1')return workbenchOpeningView(shape as WorkbenchShape);if(state.construction?.assembly==='linked-v1'){if(shape==='cabinet')return{radius:8.8,phi:1.45,y:-.25};if(shape==='vault')return{radius:8.8,phi:1.32,y:-.15};if(shape==='astrolabe')return{radius:8.4,phi:.35,y:.1};if(shape==='reliquary')return{radius:9.4,phi:.73,y:.4};return{radius:shape==='book'||shape==='cylinder'?11.4:9.4,phi:.50,y:.4};}return shape==='vault'||shape==='cabinet'?{radius:8.8,phi:1.25,y:-.1}:shape==='book'||shape==='cylinder'?{radius:11.4,phi:.73,y:.7}:{radius:9.4,phi:.73,y:.4};}
 private draw(){if(!this.disposed&&!document.hidden)this.renderer.render(this.scene,this.camera);}
 private hit(e:PointerEvent):{id:string|null;object:boolean;inscription?:string}{
  const r=this.host.getBoundingClientRect();this.ray.setFromCamera(new T.Vector2((e.clientX-r.left)/r.width*2-1,-(e.clientY-r.top)/r.height*2+1),this.camera);
  const visible=(o:T.Object3D):boolean=>o.visible&&(!o.parent||visible(o.parent));const hits=this.ray.intersectObject(this.object,true).filter(h=>visible(h.object)&&!h.object.userData.noHit&&!(h.object instanceof T.Mesh&&h.object.material instanceof T.MeshBasicMaterial));
  if(!hits.length)return{id:null,object:false};let o:T.Object3D|null=hits[0].object;while(o&&!o.userData.part)o=o.parent;const id=o?.userData.part??null;return{id,object:true,inscription:id?undefined:hits[0].object.userData.inscription};
 }
 private down=(e:PointerEvent)=>{if(e.button!==0)return;this.cameraInput++;const hit=this.hit(e);this.pointers.set(e.pointerId,{x:e.clientX,y:e.clientY,sx:e.clientX,sy:e.clientY,id:hit.id,multi:false});this.renderer.domElement.setPointerCapture(e.pointerId);if(this.pointers.size>1){for(const p of this.pointers.values())p.multi=true;const [a,b]=[...this.pointers.values()];this.pinch=Math.hypot(a.x-b.x,a.y-b.y);}if(hit.id)this.select(hit.id);};
 private move=(e:PointerEvent)=>{
  const p=this.pointers.get(e.pointerId);if(!p){this.renderer.domElement.style.cursor=this.hit(e).id?this.cursor:'grab';return;}
  const dx=e.clientX-p.x,dy=e.clientY-p.y;p.x=e.clientX;p.y=e.clientY;
  if(this.pointers.size>1){const [a,b]=[...this.pointers.values()];const distance=Math.hypot(a.x-b.x,a.y-b.y);if(distance&&this.pinch)this.orbit.radius=T.MathUtils.clamp(this.orbit.radius*this.pinch/distance,5,this.zoomMax);this.pinch=distance;this.pose();this.draw();return;}
  if(p.multi)return;
  if(!p.id){this.orbit.theta-=dx*.008;this.orbit.phi=T.MathUtils.clamp(this.orbit.phi-dy*.008,.15,Math.PI-.15);this.pose();this.draw();}
 };
 private up=(e:PointerEvent)=>{
  const p=this.pointers.get(e.pointerId);if(!p)return;this.pointers.delete(e.pointerId);
  if(p.multi||this.locked)return;
  const dx=e.clientX-p.sx,dy=e.clientY-p.sy,drag=Math.hypot(dx,dy)>10;
  if(!p.id){const hit=this.hit(e);if(!drag&&hit.object)this.contact({id:null,direction:1,x:e.clientX,y:e.clientY,drag:false,inscription:hit.inscription});return;}
  let direction=e.shiftKey?-1:1;let partId=p.id;
  if(drag){const part=this.last?.parts.find(v=>v.id===p.id);if(!part)return;
   if(part.visual?.cross&&Math.abs(dy)>Math.abs(dx)){partId=part.visual.cross;direction=dy>0?-1:1;}
   else if(part.type==='slider'){
    const start=new T.Vector3(...part.position as [number,number,number]);const motion=part.visual?.motion;const travel=motion?.mode==='translate'?new T.Vector3(motion.axis==='x'?motion.travel:0,motion.axis==='y'?motion.travel:0,motion.axis==='z'?motion.travel:0):Math.abs(part.position[0])>1.4?new T.Vector3(0,0,.65):new T.Vector3(.65,0,0);const end=start.clone().add(travel);start.project(this.camera);end.project(this.camera);
    direction=dx*(end.x-start.x)-dy*(end.y-start.y)<0?-1:1;
   }else if(part.type==='hinge')direction=dy>0?-1:1;
   else direction=(Math.abs(dx)>Math.abs(dy)?dx:-dy)<0?-1:1;
  }
  this.contact({id:partId,direction,x:e.clientX,y:e.clientY,drag});
 };
 private cancel=(e:PointerEvent)=>{this.pointers.delete(e.pointerId);};
 private cancelPointers(){this.pointers.clear();}
 private wheel=(e:WheelEvent)=>{if(!e.ctrlKey)return;this.cameraInput++;e.preventDefault();this.orbit.radius=T.MathUtils.clamp(this.orbit.radius+e.deltaY*.01,5,this.zoomMax);this.pose();this.draw();};
 private key=(e:KeyboardEvent)=>{if(e.target!==this.host)return;this.cameraInput++;if(e.key==='ArrowLeft')this.orbit.theta-=.15;else if(e.key==='ArrowRight')this.orbit.theta+=.15;else if(e.key==='ArrowUp')this.orbit.phi=Math.max(.15,this.orbit.phi-.15);else if(e.key==='ArrowDown')this.orbit.phi=Math.min(Math.PI-.15,this.orbit.phi+.15);else if(e.key==='+'||e.key==='=')this.orbit.radius=Math.max(5,this.orbit.radius-.5);else if(e.key==='-')this.orbit.radius=Math.min(this.zoomMax,this.orbit.radius+.5);else return;e.preventDefault();this.pose();this.draw();};
 private lost=(e:Event)=>{e.preventDefault();cancelAnimationFrame(this.animation);this.cancelPointers();this.message('contextLost');};
 private restore=()=>{if(this.last&&queuesStrokes(this.last))this.settleAssembly(this.last);else this.draw();};
 private visibility=()=>{this.cancelPointers();this.finishResistance();if(this.last&&queuesStrokes(this.last)){this.settleAssembly(this.last);return;}if(!document.hidden&&this.last){for(const p of this.last.parts)this.apply(this.parts.get(p.id)!,p,p.value);this.craft?.linkPose();this.craft?.setCompletion(this.last.status==='completed'?1:0);this.draw();}else cancelAnimationFrame(this.animation);};
 dispose(){this.disposed=true;cancelAnimationFrame(this.animation);this.resize.disconnect();this.clear();const c=this.renderer.domElement;c.removeEventListener('pointerdown',this.down);c.removeEventListener('pointermove',this.move);c.removeEventListener('pointerup',this.up);c.removeEventListener('pointercancel',this.cancel);c.removeEventListener('lostpointercapture',this.cancel);c.removeEventListener('wheel',this.wheel);this.host.removeEventListener('keydown',this.key);document.removeEventListener('visibilitychange',this.visibility);c.removeEventListener('webglcontextlost',this.lost);c.removeEventListener('webglcontextrestored',this.restore);this.environment?.dispose();this.renderer.dispose();c.remove();}
}
